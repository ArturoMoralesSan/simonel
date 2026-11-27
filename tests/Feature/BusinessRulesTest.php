<?php

namespace Tests\Feature;

use App\Models\AccountReceivable;
use App\Models\Customer;
use App\Models\CustomerProductPrice;
use App\Models\ProductionOrder;
use App\Models\ProductionOrderItem;
use App\Models\ProductLot;
use App\Models\RawMaterial;
use App\Models\RawMaterialLot;
use App\Models\RawMaterialMovement;
use App\Models\Role;
use App\Models\SellerInventoryAssignment;
use App\Models\SellerInventoryAssignmentLot;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Regla de negocio: compra → lotes de materia prima → orden de producción
 * → lote de producto terminado → asignación a vendedor → venta solo de su
 * asignación y solo a sus clientes. Admin y superadmin pueden hacer todo.
 *
 * Corren contra la base de .env y se revierten al terminar.
 */
class BusinessRulesTest extends TestCase
{
    use DatabaseTransactions;

    /*
    |--------------------------------------------------------------------------
    | Clientes: cada vendedor solo ve los suyos
    |--------------------------------------------------------------------------
    */

    /** @test */
    public function un_vendedor_no_ve_ni_elimina_clientes_de_otro_vendedor()
    {
        [$sellerA, $sellerB] = $this->twoSellers();
        $customerOfB = $this->customerFor($sellerB);

        $this->actingAs($sellerA);

        $this->get('/admin/clientes/' . $customerOfB->id . '/detalles')->assertNotFound();
        $this->get('/admin/clientes/' . $customerOfB->id . '/editar')->assertNotFound();
        $this->deleteJson('/admin/clientes/eliminar/' . $customerOfB->id)->assertNotFound();

        $this->assertNotSoftDeleted('users', ['id' => $customerOfB->user_id]);
    }

    /** @test */
    public function editar_un_cliente_no_permite_tomar_el_control_de_otro_usuario()
    {
        [$seller] = $this->twoSellers();
        $customer = $this->customerFor($seller);
        $superadmin = User::whereHas('role', fn ($q) => $q->where('key_name', 'superadmin'))->firstOrFail();
        $originalEmail = $superadmin->email;

        $this->actingAs($seller)->postJson('/admin/clientes/crear', $this->customerPayload($customer, [
            'user_id' => $superadmin->id,          // manipulado
            'email' => 'robado' . uniqid() . '@example.com',
        ]));

        $superadmin->refresh();
        $this->assertEquals($originalEmail, $superadmin->email);
        $this->assertNotEquals(2, $superadmin->role_id);
    }

    /** @test */
    public function un_vendedor_no_puede_poner_precios_ni_credito_ni_cambiar_de_vendedor()
    {
        [$seller, $otherSeller] = $this->twoSellers();
        $customer = $this->customerFor($seller);
        $pricesBefore = CustomerProductPrice::where('customer_id', $customer->id)->count();

        $this->actingAs($seller)->postJson('/admin/clientes/crear', $this->customerPayload($customer, [
            'seller_id' => $otherSeller->id,
            'price_count' => 1,
            'price1_product_id' => \App\Models\Product::value('id'),
            'price1_price' => 0.01,
            'credit' => 1,
            'credit_limit' => 999999,
            'credit_days' => 365,
        ]));

        $customer->refresh();
        $this->assertEquals($seller->id, $customer->seller_id);
        $this->assertEquals($pricesBefore, CustomerProductPrice::where('customer_id', $customer->id)->count());
        $this->assertFalse(
            \App\Models\CustomerCreditSetting::where('customer_id', $customer->id)->where('credit_limit', 999999)->exists()
        );
    }

    /** @test */
    public function un_vendedor_no_puede_autorizar_credito()
    {
        [$seller] = $this->twoSellers();
        $customer = $this->customerFor($seller);

        $this->actingAs($seller)->postJson('/admin/clientes/autorizar-credito', [
            'customer_id' => $customer->id,
            'reason' => 'prueba',
            'expires_at' => now()->addDay()->toDateString(),
        ])->assertForbidden();
    }

    /*
    |--------------------------------------------------------------------------
    | Ventas: solo a sus clientes
    |--------------------------------------------------------------------------
    */

    /** @test */
    public function un_vendedor_no_puede_venderle_al_cliente_de_otro_vendedor()
    {
        [$sellerA, $sellerB] = $this->twoSellers();
        $customerOfB = $this->customerFor($sellerB);
        $lot = ProductLot::whereHas('product', fn ($q) => $q->where('costo_venta', '>', 0))->firstOrFail();

        $assignment = SellerInventoryAssignment::create([
            'seller_id' => $sellerA->id, 'assignment_date' => today(), 'status' => 'open',
        ]);
        $assignmentLot = SellerInventoryAssignmentLot::create([
            'assignment_id' => $assignment->id, 'product_lot_id' => $lot->id,
            'quantity' => 10, 'available_quantity' => 10,
        ]);

        $products = [['product_id' => $lot->product_id, 'quantity' => 1, 'unit_price' => 0, 'discount' => 0, 'iva' => 0]];
        $total = \App\Services\SalePricing::calculate($customerOfB->user_id, $products)['total'];
        $salesBefore = \App\Models\Sale::count();

        $this->actingAs($sellerA)->postJson('/admin/ventas/crear', [
            'client_id' => $customerOfB->user_id,
            'products' => $products,
            'payments_count' => 1,
            'payment1_pago' => \App\Models\Payment::where('key_name', 'efectivo')->value('id'),
            'payment1_cost' => $total,
        ]);

        $this->assertEquals($salesBefore, \App\Models\Sale::count());
        $this->assertEquals(10, (float) $assignmentLot->fresh()->available_quantity);
    }

    /*
    |--------------------------------------------------------------------------
    | Inventario de vendedor y cobranza
    |--------------------------------------------------------------------------
    */

    /** @test */
    public function un_vendedor_no_puede_asignarse_inventario_ni_ver_el_de_otro()
    {
        [$sellerA, $sellerB] = $this->twoSellers();

        $this->actingAs($sellerA);

        $this->get('/admin/agregar-inventario-vendedores')->assertForbidden();
        $this->postJson('/admin/inventario-vendedores/crear', ['seller_id' => $sellerA->id, 'product_count' => 1])->assertForbidden();
        $this->get('/admin/inventario-vendedores/' . $sellerB->id . '/detalle')->assertForbidden();
        $this->getJson('/api/inventory-sellers?seller=' . $sellerB->id)->assertForbidden();
    }

    /** @test */
    public function un_vendedor_solo_ve_la_cobranza_de_sus_clientes()
    {
        [$sellerA, $sellerB] = $this->twoSellers();
        $customerOfB = $this->customerFor($sellerB);

        $sale = new \App\Models\Sale();
        $sale->user_id = $customerOfB->user_id;
        $sale->seller_id = $sellerB->id;
        $sale->save();

        $account = new AccountReceivable();
        $account->sale_id = $sale->id;
        $account->customer_id = $customerOfB->id;
        $account->seller_id = $sellerB->id;
        $account->issue_date = today();
        $account->due_date = today()->addDays(15);
        $account->original_amount = 100;
        $account->paid_amount = 0;
        $account->balance = 100;
        $account->status = 'Pendiente';
        $account->save();

        $this->actingAs($sellerA);
        $this->get('/admin/cuentas-pendientes/' . $account->id)->assertNotFound();

        $this->actingAs($sellerB);
        $this->get('/admin/cuentas-pendientes/' . $account->id)->assertOk();
    }

    /*
    |--------------------------------------------------------------------------
    | Producción
    |--------------------------------------------------------------------------
    */

    /** @test */
    public function produccion_consume_una_sola_vez_y_al_eliminar_regresa_la_materia_prima()
    {
        $admin = $this->admin();
        [$material, $lotA, $lotB] = $this->rawMaterialWithLots(30, 50);

        // Orden con dos renglones de la misma materia prima: 20 + 25 = 45.
        $order = $this->orderNeeding($material, [20, 25]);

        $this->actingAs($admin);
        $this->callConsume($order);

        // FIFO: 30 del lote A y 15 del lote B. Nada de doble descuento.
        $this->assertEquals(0, (float) $lotA->fresh()->available_quantity);
        $this->assertEquals(35, (float) $lotB->fresh()->available_quantity);
        $this->assertEquals(45, (float) RawMaterialMovement::where('reference_id', $order->id)
            ->where('reference_type', 'production_order')->where('movement_type', 'consumo_produccion')->sum('quantity'));

        // Eliminar: regresa todo y la orden queda cancelada.
        $order->status = 'Producción';
        $order->save();

        $this->deleteJson('/admin/produccion/eliminar/' . $order->id)->assertStatus(204);

        $this->assertEquals(30, (float) $lotA->fresh()->available_quantity);
        $this->assertEquals(50, (float) $lotB->fresh()->available_quantity);
        $this->assertEquals('Cancelada', $order->fresh()->status);
    }

    /** @test */
    public function produccion_no_descuenta_nada_si_falta_materia_prima()
    {
        $this->actingAs($this->admin());
        [$material, $lotA, $lotB] = $this->rawMaterialWithLots(10, 10);
        $order = $this->orderNeeding($material, [25]);

        try {
            $this->callConsume($order);
            $this->fail('Debió avisar que falta materia prima.');
        } catch (\App\Exceptions\BusinessException $e) {
            $this->assertStringContainsString('FALTAN', $e->getMessage());
        }

        $this->assertEquals(10, (float) $lotA->fresh()->available_quantity);
        $this->assertEquals(10, (float) $lotB->fresh()->available_quantity);
    }

    /** @test */
    public function no_se_elimina_una_orden_cuyo_lote_ya_se_asigno()
    {
        $admin = $this->admin();
        [$material] = $this->rawMaterialWithLots(100, 0);
        $order = $this->orderNeeding($material, [10]);
        $order->status = 'Finalizada';
        $order->save();

        $this->actingAs($admin);
        $this->callConsume($order);

        $productLot = ProductLot::create([
            'product_id' => \App\Models\Product::value('id'),
            'production_order_id' => $order->id,
            'warehouse_id' => Warehouse::value('id'),
            'lot_number' => 'TEST-' . uniqid(),
            'production_date' => today(),
            'expiration_date' => today()->addDays(30),
            'initial_quantity' => 10,
            'available_quantity' => 10,
            'cost_per_unit' => 1,
            'total_cost' => 10,
            'status' => 'Disponible',
            'active' => 1,
        ]);

        [$seller] = $this->twoSellers();
        $assignment = SellerInventoryAssignment::create([
            'seller_id' => $seller->id, 'assignment_date' => today()->subDays(5), 'status' => 'closed',
        ]);
        SellerInventoryAssignmentLot::create([
            'assignment_id' => $assignment->id, 'product_lot_id' => $productLot->id,
            'quantity' => 1, 'available_quantity' => 0,
        ]);

        $this->deleteJson('/admin/produccion/eliminar/' . $order->id)->assertStatus(422);
        $this->assertEquals('Finalizada', $order->fresh()->status);
    }

    /** @test */
    public function un_vendedor_no_puede_eliminar_ordenes_de_produccion()
    {
        [$seller] = $this->twoSellers();
        $order = ProductionOrder::firstOrFail();

        $this->actingAs($seller)->deleteJson('/admin/produccion/eliminar/' . $order->id)->assertForbidden();
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    private function admin(): User
    {
        return User::whereHas('role', fn ($q) => $q->where('key_name', 'admin'))
            ->whereNull('deleted_at')->firstOrFail();
    }

    private function twoSellers(): array
    {
        $role = Role::where('key_name', 'vendedores')->firstOrFail();
        $sellers = User::where('role_id', $role->id)->whereNull('deleted_at')->limit(2)->get();

        while ($sellers->count() < 2) {
            $sellers->push(User::create([
                'name' => 'Vendedor prueba',
                'email' => 'vendedor' . uniqid() . '@example.com',
                'password' => bcrypt('secret'),
                'role_id' => $role->id,
            ]));
        }

        return [$sellers[0], $sellers[1]];
    }

    private function customerFor(User $seller): Customer
    {
        $user = User::create([
            'name' => 'Cliente prueba',
            'email' => 'cliente' . uniqid() . '@example.com',
            'password' => bcrypt('secret'),
            'role_id' => 2,
        ]);

        $customer = new Customer();
        $customer->user_id = $user->id;
        $customer->business_name = 'Cliente prueba ' . uniqid();
        $customer->trade_name = 'Prueba ' . uniqid();
        $customer->customer_type = 'mayorista';
        $customer->seller_id = $seller->id;
        $customer->save();

        return $customer;
    }

    private function customerPayload(Customer $customer, array $override = []): array
    {
        return array_merge([
            'customer_id' => $customer->id,
            'user_id' => $customer->user_id,
            'business_name' => $customer->business_name,
            'trade_name' => $customer->trade_name,
            'customer_type' => $customer->customer_type,
            'email' => 'cliente' . uniqid() . '@example.com',
            'phone' => '6180000000',
            'rfc' => 'XAXX010101000',
            'postal_code' => '34000',
            'state' => 'Durango',
            'municipality' => 'Durango',
            'population' => 'Durango',
            'price_count' => 0,
        ], $override);
    }

    private function rawMaterialWithLots(float $qtyA, float $qtyB): array
    {
        $material = RawMaterial::firstOrFail();

        // Aislamos la prueba: los demás lotes de esa materia prima quedan sin existencia.
        RawMaterialLot::where('raw_material_id', $material->id)->update(['available_quantity' => 0]);

        $make = fn ($qty, $date) => RawMaterialLot::create([
            'raw_material_id' => $material->id,
            'warehouse_id' => Warehouse::value('id'),
            'lot_number' => 'TEST-' . uniqid(),
            'entry_date' => $date,
            'initial_quantity' => $qty,
            'available_quantity' => $qty,
            'cost' => 0,
            'status' => 'Disponible',
        ]);

        return [$material, $make($qtyA, today()->subDays(2)), $make($qtyB, today()->subDay())];
    }

    private function orderNeeding(RawMaterial $material, array $quantities): ProductionOrder
    {
        $order = new ProductionOrder();
        $order->order_number = 'TEST-' . uniqid();
        $order->issue_date = today();
        $order->delivery_date = today();
        $order->status = 'Autorizada';
        $order->estimated_cost = 0;
        $order->active = 1;
        $order->save();

        foreach ($quantities as $qty) {
            ProductionOrderItem::create([
                'production_order_id' => $order->id,
                'raw_material_id' => $material->id,
                'quantity' => $qty,
                'unit' => 'kg',
                'estimated_cost' => 0,
            ]);
        }

        return $order;
    }

    private function callConsume(ProductionOrder $order): void
    {
        $controller = app(\App\Http\Controllers\Admin\ProductionOrderController::class);
        $method = new \ReflectionMethod($controller, 'consumeRawMaterials');
        $method->setAccessible(true);
        $method->invoke($controller, $order);
    }
}
