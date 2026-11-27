<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\RawMaterial;
use App\Models\RawMaterialLot;
use App\Models\Role;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Corren contra la base de .env y se revierten al terminar.
 */
class PurchasesAndNotificationsTest extends TestCase
{
    use DatabaseTransactions;

    /** @test */
    public function editar_una_compra_respeta_lo_que_ya_consumio_produccion()
    {
        [$purchase, $lot] = $this->createPurchase(100);

        // Producción consume 30.
        $lot->update(['available_quantity' => 70]);

        // Subir la compra a 120: el disponible debe quedar 120 - 30 = 90.
        $this->postJson('/admin/compras/crear', $this->payload([$this->item(120)], $purchase->id));
        $this->assertEquals(90, (float) $lot->fresh()->available_quantity);
        $this->assertEquals(120, (float) $lot->fresh()->initial_quantity);

        // Bajarla a 20 (menos de lo consumido) no se permite.
        $this->postJson('/admin/compras/crear', $this->payload([$this->item(20)], $purchase->id));
        $this->assertEquals(120, (float) $lot->fresh()->initial_quantity);
    }

    /** @test */
    public function no_se_puede_eliminar_una_compra_ya_usada_en_produccion()
    {
        [$purchase, $lot] = $this->createPurchase(100);
        $lot->update(['available_quantity' => 99]);

        $this->deleteJson('/admin/compras/eliminar/' . $purchase->id)
            ->assertStatus(422)
            ->assertJsonFragment(['message' => 'No se pudo eliminar la compra. El lote ' . $lot->lot_number . ' de esta compra ya se usó en producción; no se puede eliminar la compra.']);

        $this->assertNotNull(RawMaterialLot::find($lot->id));
        $this->assertNotSoftDeleted('purchases', ['id' => $purchase->id]);
    }

    /** @test */
    public function eliminar_una_compra_sin_usar_borra_sus_lotes()
    {
        [$purchase, $lot] = $this->createPurchase(100);

        $this->deleteJson('/admin/compras/eliminar/' . $purchase->id)->assertStatus(204);

        $this->assertNull(RawMaterialLot::find($lot->id));
        $this->assertEquals(0, PurchaseItem::where('purchase_id', $purchase->id)->count());
        $this->assertSoftDeleted('purchases', ['id' => $purchase->id]);
    }

    /** @test */
    public function quitar_un_renglon_al_editar_borra_su_lote()
    {
        $materials = RawMaterial::orderBy('id')->limit(2)->pluck('id');

        if ($materials->count() < 2) {
            $this->markTestSkipped('Se necesitan dos materias primas.');
        }

        $this->actingAs($this->admin());

        $this->postJson('/admin/compras/crear', $this->payload([
            $this->item(10, $materials[0]),
            $this->item(20, $materials[1]),
        ]));

        $purchase = Purchase::latest('id')->firstOrFail();
        $this->assertEquals(2, RawMaterialLot::where('purchase_id', $purchase->id)->count());

        // Se edita dejando solo la primera materia prima.
        $this->postJson('/admin/compras/crear', $this->payload([$this->item(10, $materials[0])], $purchase->id));

        $this->assertEquals(1, RawMaterialLot::where('purchase_id', $purchase->id)->count());
        $this->assertEquals(1, PurchaseItem::where('purchase_id', $purchase->id)->count());
    }

    /** @test */
    public function un_vendedor_no_puede_eliminar_compras()
    {
        [$purchase] = $this->createPurchase(10);
        $seller = User::whereHas('role', fn ($q) => $q->where('key_name', 'vendedores'))->first();

        if (!$seller) {
            $this->markTestSkipped('No hay vendedores.');
        }

        $this->actingAs($seller)
            ->deleteJson('/admin/compras/eliminar/' . $purchase->id)
            ->assertStatus(403);
    }

    /** @test */
    public function marcar_notificaciones_como_leidas_solo_afecta_al_usuario_actual()
    {
        $admin = $this->admin();
        $other = User::where('id', '!=', $admin->id)->whereNull('deleted_at')->firstOrFail();

        $notification = Notification::create(['message' => 'Prueba ' . uniqid(), 'read' => false]);

        $this->actingAs($admin)->postJson('/api/notifications/read')->assertOk();

        $this->actingAs($admin)->getJson('/api/notifications')
            ->assertJsonMissing(['id' => $notification->id]);

        $this->actingAs($other)->getJson('/api/notifications')
            ->assertJsonFragment(['id' => $notification->id]);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    private function admin(): User
    {
        $role = Role::where('key_name', 'admin')->firstOrFail();

        return User::where('role_id', $role->id)->whereNull('deleted_at')->firstOrFail();
    }

    private function createPurchase(float $quantity): array
    {
        $this->actingAs($this->admin());

        $this->postJson('/admin/compras/crear', $this->payload([$this->item($quantity)]));

        $purchase = Purchase::latest('id')->firstOrFail();
        $lot = RawMaterialLot::where('purchase_id', $purchase->id)->firstOrFail();

        $this->assertEquals($quantity, (float) $lot->available_quantity);

        return [$purchase, $lot];
    }

    private function item(float $quantity, $rawMaterialId = null): array
    {
        return [
            'raw_material_id' => $rawMaterialId ?? RawMaterial::orderBy('id')->value('id'),
            'warehouse_id' => Warehouse::orderBy('id')->value('id'),
            'quantity' => $quantity,
            'unit_cost' => 50,
        ];
    }

    private function payload(array $items, $purchaseId = null): array
    {
        $data = [
            'supplier_id' => Supplier::orderBy('id')->value('id'),
            'purchase_date' => today()->toDateString(),
            'invoice_number' => 'TEST-' . uniqid(),
            'item_count' => count($items),
        ];

        if ($purchaseId) {
            $data['purchase_id'] = $purchaseId;
        }

        foreach (array_values($items) as $k => $item) {
            $i = $k + 1;
            $data["item{$i}_raw_material_id"] = $item['raw_material_id'];
            $data["item{$i}_warehouse_id"] = $item['warehouse_id'];
            $data["item{$i}_quantity"] = $item['quantity'];
            $data["item{$i}_unit_cost"] = $item['unit_cost'];
        }

        return $data;
    }
}
