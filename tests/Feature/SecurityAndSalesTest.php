<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\ProductLot;
use App\Models\Role;
use App\Models\Sale;
use App\Models\SaleProduct;
use App\Models\SellerInventoryAssignment;
use App\Models\SellerInventoryAssignmentLot;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Estas pruebas corren contra la base configurada en .env y cada una se
 * revierte al terminar (DatabaseTransactions): no dejan datos.
 */
class SecurityAndSalesTest extends TestCase
{
    use DatabaseTransactions;

    /** @test */
    public function las_rutas_del_panel_requieren_sesion()
    {
        foreach ([
            '/api/notifications',
            '/api/inventory-clients',
            '/api/inventory-sellers',
            '/api/inventory-warehouse',
            '/api/postal-code?cp=01000',
            '/notas/1',
        ] as $url) {
            $this->getJson($url)->assertStatus(401);
        }
    }

    /** @test */
    public function un_usuario_que_no_es_superadmin_no_puede_cambiarse_de_rol()
    {
        $seller = $this->sellerWithCustomer()[0];
        $superadminRole = Role::where('key_name', 'superadmin')->firstOrFail();

        $this->actingAs($seller)
            ->postJson('/admin/cambiar-rol', ['role_id' => $superadminRole->id])
            ->assertStatus(403);

        $this->assertNotEquals($superadminRole->id, $seller->fresh()->role_id);
    }

    /** @test */
    public function el_superadmin_puede_actuar_como_otro_rol_sin_perder_el_suyo()
    {
        $superadminRole = Role::where('key_name', 'superadmin')->firstOrFail();
        $sellerRole = Role::where('key_name', 'vendedores')->firstOrFail();
        $admin = User::where('role_id', $superadminRole->id)->firstOrFail();

        $this->actingAs($admin)
            ->postJson('/admin/cambiar-rol', ['role_id' => $sellerRole->id])
            ->assertStatus(204);

        // En la base sigue siendo superadmin...
        $this->assertEquals($superadminRole->id, $admin->fresh()->role_id);

        // ...pero en el panel ya actúa como vendedor.
        $this->get('/admin/reportes')->assertStatus(403);

        // Y puede regresar a su rol.
        $this->postJson('/admin/cambiar-rol', ['role_id' => $superadminRole->id])
            ->assertStatus(204);
        $this->get('/admin/reportes')->assertStatus(200);
    }

    /** @test */
    public function un_vendedor_no_puede_ver_reportes()
    {
        $seller = $this->sellerWithCustomer()[0];

        $this->actingAs($seller)->get('/admin/reportes')->assertStatus(403);
    }

    /** @test */
    public function crear_editar_y_eliminar_una_venta_mantiene_el_inventario_correcto()
    {
        [$seller, $customer] = $this->sellerWithCustomer();
        [$assignmentLot, $productId] = $this->openAssignment($seller, 10);

        $this->actingAs($seller);

        // Crear: 3 piezas. El navegador manda precio 0 a propósito.
        $this->postJson('/admin/ventas/crear', $this->salePayload($customer, $productId, 3))
            ->assertStatus(204);

        $sale = Sale::where('seller_id', $seller->id)->latest('id')->firstOrFail();
        $this->assertEquals(7, (float) $assignmentLot->fresh()->available_quantity);

        $line = SaleProduct::where('sale_id', $sale->id)->firstOrFail();
        $this->assertGreaterThan(0, (float) $line->base_price, 'El precio debe venir del servidor, no del navegador');

        // Editar: 5 piezas. Debe quedar 10 - 5, no 10 - 3 - 5.
        $this->postJson('/admin/ventas/crear', $this->salePayload($customer, $productId, 5, $sale->id))
            ->assertStatus(204);
        $this->assertEquals(5, (float) $assignmentLot->fresh()->available_quantity);

        // Eliminar: regresa todo.
        $this->deleteJson('/admin/ventas/eliminar/' . $sale->id)->assertStatus(204);
        $this->assertEquals(10, (float) $assignmentLot->fresh()->available_quantity);
        $this->assertSoftDeleted('sales', ['id' => $sale->id]);
    }

    /** @test */
    public function no_se_acepta_una_venta_con_pagos_menores_al_total()
    {
        [$seller, $customer] = $this->sellerWithCustomer();
        [$assignmentLot, $productId] = $this->openAssignment($seller, 10);

        $before = Sale::count();

        $payload = $this->salePayload($customer, $productId, 3);
        $payload['payment1_cost'] = 0.01;

        $this->actingAs($seller)->postJson('/admin/ventas/crear', $payload);

        $this->assertEquals($before, Sale::count());
        $this->assertEquals(10, (float) $assignmentLot->fresh()->available_quantity);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    private function sellerWithCustomer(): array
    {
        $customer = Customer::whereHas('user', fn ($q) => $q->whereNull('deleted_at'))
            ->whereNotNull('seller_id')
            ->whereHas('seller', fn ($q) => $q->whereHas('role', fn ($r) => $r->where('key_name', 'vendedores')))
            ->first();

        if (!$customer) {
            $this->markTestSkipped('No hay un cliente asignado a un usuario con rol "vendedores".');
        }

        return [User::findOrFail($customer->seller_id), $customer];
    }

    private function openAssignment(User $seller, float $quantity): array
    {
        $lot = ProductLot::whereHas('product', fn ($q) => $q->where('costo_venta', '>', 0))->first();

        if (!$lot) {
            $this->markTestSkipped('No hay lotes de producto con costo_venta.');
        }

        SellerInventoryAssignment::where('seller_id', $seller->id)
            ->whereDate('assignment_date', today())
            ->update(['status' => 'closed']);

        $assignment = SellerInventoryAssignment::create([
            'seller_id' => $seller->id,
            'assignment_date' => today(),
            'status' => 'open',
        ]);

        $assignmentLot = SellerInventoryAssignmentLot::create([
            'assignment_id' => $assignment->id,
            'product_lot_id' => $lot->id,
            'quantity' => $quantity,
            'available_quantity' => $quantity,
        ]);

        return [$assignmentLot, $lot->product_id];
    }

    private function salePayload(Customer $customer, $productId, float $quantity, $saleId = null): array
    {
        $cash = Payment::where('key_name', 'efectivo')->firstOrFail();

        $products = [[
            'product_id' => $productId,
            'quantity' => $quantity,
            'unit_price' => 0,
            'discount' => 0,
            'iva' => 0,
        ]];

        $total = \App\Services\SalePricing::calculate($customer->user_id, $products)['total'];

        return array_filter([
            'sale_id' => $saleId,
            'client_id' => $customer->user_id,
            'products' => $products,
            'payments_count' => 1,
            'payment1_pago' => $cash->id,
            'payment1_cost' => $total,
            // Valores "manipulados" del navegador: el servidor debe ignorarlos.
            'gross_amount' => 0,
            'discounts' => 0,
        ], fn ($v) => $v !== null);
    }
}
