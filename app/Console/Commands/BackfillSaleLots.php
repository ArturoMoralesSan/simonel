<?php

namespace App\Console\Commands;

use App\Models\SaleProduct;
use App\Models\SaleProductLot;
use App\Models\SellerInventoryMovement;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Las ventas hechas antes de guardar sale_product_lots no se pueden editar
 * ni eliminar sin descuadrar el inventario. Este comando reconstruye sus
 * lotes a partir de los movimientos "sale" del inventario del vendedor,
 * que se crearon en la misma transacción que la venta.
 *
 * Por defecto solo muestra lo que haría. Con --apply guarda los cambios.
 */
class BackfillSaleLots extends Command
{
    protected $signature = 'simonel:backfill-sale-lots {--apply : Guardar los lotes encontrados}';

    protected $description = 'Reconstruye los lotes vendidos de ventas anteriores a sale_product_lots';

    public function handle()
    {
        $apply = (bool) $this->option('apply');

        $saleProducts = SaleProduct::query()
            ->whereDoesntHave('lots')
            ->whereHas('sale', fn ($q) => $q->whereNull('deleted_at'))
            ->where('quantity', '>', 0)
            ->with('sale')
            ->orderBy('id')
            ->get();

        if ($saleProducts->isEmpty()) {
            $this->info('No hay ventas sin lotes. Nada que hacer.');

            return 0;
        }

        // Movimientos ya usados en esta corrida, para no asignar uno dos veces.
        $claimed = [];
        $matched = 0;
        $unmatched = [];

        foreach ($saleProducts as $saleProduct) {
            $sale = $saleProduct->sale;
            $when = $saleProduct->created_at ?? $sale->created_at;

            if (!$sale->seller_id || !$when) {
                $unmatched[] = [$sale->id, $saleProduct->id, 'sin vendedor o fecha'];
                continue;
            }

            $movements = SellerInventoryMovement::query()
                ->where('type', 'sale')
                ->where('seller_id', $sale->seller_id)
                ->where('quantity', '>', 0)
                ->whereBetween('created_at', [
                    $when->copy()->subSeconds(10),
                    $when->copy()->addSeconds(10),
                ])
                ->whereHas('productLot', function ($q) use ($saleProduct) {
                    $q->where('product_id', $saleProduct->product_id);
                })
                ->whereNotIn('id', $claimed)
                ->orderBy('id')
                ->get();

            // Tomamos movimientos en orden hasta completar la cantidad vendida.
            $needed = (float) $saleProduct->quantity;
            $picked = collect();

            foreach ($movements as $movement) {
                if ($needed <= 0.0001) {
                    break;
                }

                $picked->push($movement);
                $needed -= (float) $movement->quantity;
            }

            if (abs($needed) > 0.001) {
                $unmatched[] = [$sale->id, $saleProduct->id, 'los movimientos no cuadran con la cantidad'];
                continue;
            }

            $matched++;
            $claimed = array_merge($claimed, $picked->pluck('id')->all());

            if ($apply) {
                DB::transaction(function () use ($picked, $saleProduct) {
                    foreach ($picked as $movement) {
                        SaleProductLot::create([
                            'sale_product_id' => $saleProduct->id,
                            'product_lot_id' => $movement->product_lot_id,
                            'quantity' => $movement->quantity,
                        ]);
                    }
                });
            }
        }

        $this->info(
            ($apply ? 'Se reconstruyeron' : 'Se pueden reconstruir') .
            " {$matched} de {$saleProducts->count()} renglones de venta."
        );

        if ($unmatched) {
            $this->warn('No se pudieron reconstruir (revísalos a mano):');
            $this->table(['Venta', 'Renglón', 'Motivo'], $unmatched);
        }

        if (!$apply && $matched) {
            $this->line('Para guardarlos corre: php artisan simonel:backfill-sale-lots --apply');
        }

        return 0;
    }
}
