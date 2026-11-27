<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductionOrder;
use App\Models\ProductRecipe;
use App\Models\ProductionOrderYield;
use App\Models\ProductionOrderItem;
use App\Models\ProductionOrderProduct;
use App\Models\RawMaterialMovement;
use App\Models\RawMaterialLot;
use App\Models\ProductLot;
use App\Models\Warehouse;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\ProductionOrderRequest;
use DB;
use PDF; 


class ProductionOrderController extends Controller
{
    public function index()
    {
        abort_unless(Gate::allows('view.productionorders') || Gate::allows('create.productionorders'), 403);

        $actual_month = Carbon::now()->month;
        $actual_year  = Carbon::now()->year;

        $search = request('search');
        $month  = request('month') ?? $actual_month;
        $year   = request('year') ?? $actual_year;

        $years = collect([]);

        for ($año = 2025; $año <= $actual_year; $año++) {
            $years[$año] = $año;
        }

        $months = collect([
            '1'  => 'Enero',
            '2'  => 'Febrero',
            '3'  => 'Marzo',
            '4'  => 'Abril',
            '5'  => 'Mayo',
            '6'  => 'Junio',
            '7'  => 'Julio',
            '8'  => 'Agosto',
            '9'  => 'Septiembre',
            '10' => 'Octubre',
            '11' => 'Noviembre',
            '12' => 'Diciembre',
        ]);

        $statusLabels = [
            'creada'      => 'Ordenadas',
            'autorizada'  => 'Autorizadas',
            'produccion'  => 'Producción',
            'finalizada'  => 'Finalizadas',
        ];

        $ordersByStatus = collect([]);

        foreach ($statusLabels as $status => $label) {

            $query = ProductionOrder::with(['products.manufactured','authorizer'])
            ->where('status', $status)
            ->whereMonth('issue_date', $month)
            ->whereYear('issue_date', $year)
            ->orderBy('order_number', 'DESC');

            if ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('order_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('products.manufactured',
                        function ($q2) use ($search) {
                            $q2->where('name', 'LIKE', "%{$search}%"
                            );
                        }
                    );
                });
            }

            $paginatedOrders = $query->paginate(10)->appends(request()->all());

            $items = collect($paginatedOrders->items())->map(function ($order) {

            $order->products_list = $order->products->map(function ($item) {

                if (!$item->manufactured) {
                    return 'Producto no definido';
                }

                $product = $item->manufactured;

                $label = $product->name;

                if (!empty($product->description)) {
                    $label .= ' (' . $product->description . ')';
                }

                $label .= ' (' . number_format($item->quantity, 3) . ')';

                return $label;

            })->implode(', ');

            $order->total_quantity = $order->products->sum('quantity');

            return $order;
        });

            $ordersByStatus[$status] = ['items' => $items, 'links' => $paginatedOrders->links('layout.pagination')];
        }

        return view('admin.produccion.index',
            compact(
                'years',
                'months',
                'actual_month',
                'actual_year',
                'ordersByStatus',
                'statusLabels'
            )
        );
    }

    public function details($id)
    {
        abort_unless(Gate::allows('view.productionorders') || Gate::allows('create.productionorders'), 403);

        $order = ProductionOrder::with(['products', 'items.rawMaterial','authorizer'

        ])->findOrFail($id);

        return view('admin.produccion.detalles', compact('order'));
    }

    public function pdf($id)
    {
        abort_unless(
            Gate::allows('view.productionorders') ||
            Gate::allows('create.productionorders'),
            403
        );

        $order = ProductionOrder::with([
            'products.manufactured',
            'items.rawMaterial',
            'authorizer',
            'yields',
        ])->findOrFail($id);

        $pdf = PDF::loadView('admin.pdf.orderproduction', compact('order'));

        return $pdf->stream(
            'orden-produccion-' . $order->order_number . '.pdf'
        );
    }


    public function create()
    {
        abort_unless(Gate::allows('create.productionorders'), 403);

        $recipes = ProductRecipe::with('manufactured')
            ->where('active', 1)
            ->get()
            ->mapWithKeys(function ($recipe) {

                if (!$recipe->manufactured) {
                    return [$recipe->id => 'Sin producto'];
                }

                $product = $recipe->manufactured;

                $label = $product->name;

                if (!empty($product->description)) {
                    $label .= ' (' . $product->description . ')';
                }

                return [$recipe->id => $label];
            });

        $statusLabels = collect([
            'Creada'       => 'Creada',
            'Autorizada'  => 'Autorizada',
            'Producción' => 'Producción',
            'Finalizada'   => 'Finalizada',
            'Cancelada'   => 'Cancelada',
        ]);

        return view(
            'admin.produccion.crear',
            compact(
                'recipes',
                'statusLabels'
            )
        );
    }


    public function save(ProductionOrderRequest $request)
    {
        abort_unless(
            Gate::allows('view.productionorders') ||
            Gate::allows('create.productionorders'),
            403
        );

        DB::beginTransaction();

        try {

            $productionOrder = new ProductionOrder();
            $productionOrder->order_number = $this->generateOrderNumber();
            $productionOrder->issue_date = $request->issue_date;
            $productionOrder->delivery_date = $request->delivery_date;
            $productionOrder->status = $request->status;
            $productionOrder->notes = $request->notes;
            $productionOrder->estimated_cost = 0;
            $productionOrder->active = 1;
            $productionOrder->combo_weight = $request->combo_weight;
            $productionOrder->save();

            $rawMaterials = [];
            $totalCost = 0;

            /*
            |--------------------------------------------------------------------------
            | ITEMS DE PRODUCCIÓN (DESDE RECETAS)
            |--------------------------------------------------------------------------
            */

            for ($i = 1; $i <= $request->item_count; $i++) {

                $recipeId = $request->input("item{$i}_recipes_id");
                $quantity = (float) $request->input("item{$i}_quantity");

                if (!$recipeId || !$quantity) {
                    continue;
                }

                $recipe = ProductRecipe::with(['manufactured','items.rawMaterial'])->findOrFail($recipeId);

                $manufactured = $recipe->manufactured;

                if (!$manufactured) {
                    throw new \App\Exceptions\BusinessException("La receta ID {$recipeId} no tiene producto manufacturado.");
                }

                if (!$recipe->yield_quantity || $recipe->yield_quantity <= 0) {
                    throw new \App\Exceptions\BusinessException("La receta de {$manufactured->name} no tiene yield válido.");
                }

                /*
                |--------------------------------------------------------------------------
                | PRODUCCIÓN PRODUCT
                |--------------------------------------------------------------------------
                */

                $productionProduct = new ProductionOrderProduct();
                $productionProduct->production_order_id = $productionOrder->id;
                $productionProduct->manufactured_product_id = $manufactured->id;
                $productionProduct->product_recipe_id = $recipe->id;
                $productionProduct->quantity = $quantity;
                $productionProduct->estimated_cost = 0;
                $productionProduct->save();

                $factor = $quantity / $recipe->yield_quantity;

                $productCost = 0;

                /*
                |--------------------------------------------------------------------------
                | COSTEO DE MATERIAS PRIMAS
                |--------------------------------------------------------------------------
                */

                foreach ($recipe->items as $item) {

                    $requiredQuantity = $item->quantity * $factor;
                    $cost = $requiredQuantity * $item->rawMaterial->cost;

                    $productCost += $cost;

                    if (!isset($rawMaterials[$item->raw_material_id])) {
                        $rawMaterials[$item->raw_material_id] = [
                            'raw_material_id' => $item->raw_material_id,
                            'quantity' => 0,
                            'unit' => $item->rawMaterial->unit ?? 'unit',
                            'estimated_cost' => 0
                        ];
                    }

                    $rawMaterials[$item->raw_material_id]['quantity'] += $requiredQuantity;
                    $rawMaterials[$item->raw_material_id]['estimated_cost'] += $cost;
                }

                $productionProduct->estimated_cost = $productCost;
                $productionProduct->save();

                $totalCost += $productCost;
            }

            /*
            |--------------------------------------------------------------------------
            | AGRUPAR MATERIA PRIMA
            |--------------------------------------------------------------------------
            */

            foreach ($rawMaterials as $material) {

                ProductionOrderItem::create([
                    'production_order_id' => $productionOrder->id,
                    'raw_material_id' => $material['raw_material_id'],
                    'quantity' => $material['quantity'],
                    'unit' => $material['unit'],
                    'estimated_cost' => $material['estimated_cost'],
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | COSTO TOTAL
            |--------------------------------------------------------------------------
            */

            $productionOrder->estimated_cost = $totalCost;
            $productionOrder->save();

            /*
            |--------------------------------------------------------------------------
            | GUARDAR DESPIECE / YIELDS
            |--------------------------------------------------------------------------
            */
            
            if ($request->has('yields')) {
                foreach ($request->yields as $yield) {

                    if (
                        empty($yield['quantity']) ||
                        $yield['quantity'] <= 0
                    ) {
                        continue;
                    }

                    ProductionOrderYield::create([
                        'production_order_id' => $productionOrder->id,
                        'type' => $yield['type'],
                        'quantity' => $yield['quantity'],
                        'unit' => $yield['unit'],
                    ]);
                }
            }

            DB::commit();

            alert('Se ha generado la orden de producción.');

            return response('', 204, [
                'Redirect-To' => url('admin/produccion')
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            alert($this->userErrorMessage($e), 'danger');

            return response('', 204, [
                'Redirect-To' => url('admin/produccion')
            ]);
        }
    }
    

    
    public function edit($id)
    {
        abort_unless(Gate::allows('view.productionorders') || Gate::allows('create.productionorders'), 403);

        $order = ProductionOrder::with([
            'products',
            'items.rawMaterial',
            'yields'
        ])->findOrFail($id);


        /*
        |--------------------------------------------------------------------------
        | RECETAS DISPONIBLES
        |--------------------------------------------------------------------------
        */

        $recipes = ProductRecipe::with('manufactured')
            ->where('active', 1)
            ->get()
            ->mapWithKeys(function ($recipe) {

                if (!$recipe->manufactured) {
                    return [$recipe->id => 'Sin producto'];
                }

                $product = $recipe->manufactured;

                $label = $product->name;

                if (!empty($product->description)) {
                    $label .= ' (' . $product->description . ')';
                }

                return [$recipe->id => $label];
            });

        /*
        |--------------------------------------------------------------------------
        | ESTADOS
        |--------------------------------------------------------------------------
        */

        $statusLabels = collect([
            'Creada'     => 'Creada',
            'Autorizada' => 'Autorizada',
            'Producción' => 'Producción',
            'Finalizada' => 'Finalizada',
            'Cancelada'  => 'Cancelada',
        ]);

        /*
        |--------------------------------------------------------------------------
        | PRODUCTOS ASIGNADOS
        |--------------------------------------------------------------------------
        */

        $assignedRecipes = $order->products->map(function ($product) {
            return [
                'id'                => $product->id,
                'product_recipe_id' => $product->product_recipe_id,
                'manufactured_name' => optional($product->manufactured)->name,
                'quantity'          => $product->quantity,
                'estimated_cost'    => $product->estimated_cost,
            ];
        })->values()->toArray();

        return view(
            'admin.produccion.editar',
            compact(
                'order',
                'recipes',
                'statusLabels',
                'assignedRecipes'
            )
        );
    }

    // public function update(ProductionOrderRequest $request, $id)
    // {
    //     abort_unless(
    //         Gate::allows('view.productionorders') ||
    //         Gate::allows('create.productionorders'),
    //         403
    //     );

    //     DB::beginTransaction();

    //     try {

    //         $productionOrder = ProductionOrder::with([
    //             'products.recipe.product',
    //             'items.rawMaterial'
    //         ])->findOrFail($id);

    //         $oldStatus = $productionOrder->status;

    //         $productionOrder->issue_date = $request->issue_date;
    //         $productionOrder->delivery_date = $request->delivery_date;
    //         $productionOrder->status = $request->status;
    //         $productionOrder->notes = $request->notes;

    //         if (
    //             $oldStatus != 'Autorizada' &&
    //             $request->status == 'Autorizada'
    //         ) {
    //             $productionOrder->authorized_by = auth()->id();
    //         }

    //         $productionOrder->estimated_cost = 0;
    //         $productionOrder->save();

    //         /*
    //         |--------------------------------------------------------------------------
    //         | Limpiar detalle anterior
    //         |--------------------------------------------------------------------------
    //         */

    //         $productionOrder->products()->delete();
    //         $productionOrder->items()->delete();

    //         /*
    //         |--------------------------------------------------------------------------
    //         | Reconstruir productos y materias primas
    //         |--------------------------------------------------------------------------
    //         */

    //         $rawMaterials = [];
    //         $totalCost = 0;

    //         for ($i = 1; $i <= $request->item_count; $i++) {

    //             $recipeId = $request->input(
    //                 'item' . $i . '_recipes_id'
    //             );

    //             $quantity = (float) $request->input(
    //                 'item' . $i . '_quantity'
    //             );

    //             if (!$recipeId || !$quantity) {
    //                 continue;
    //             }

    //             $recipe = ProductRecipe::with([
    //                 'product',
    //                 'items.rawMaterial'
    //             ])->findOrFail($recipeId);

    //             $productionProduct = new ProductionOrderProduct;
    //             $productionProduct->production_order_id =
    //                 $productionOrder->id;

    //             $productionProduct->product_id =
    //                 $recipe->product_id;

    //             $productionProduct->product_recipe_id =
    //                 $recipe->id;

    //             $productionProduct->quantity =
    //                 $quantity;

    //             $productionProduct->estimated_cost = 0;

    //             $productionProduct->save();

    //             $factor =
    //                 $quantity /
    //                 $recipe->yield_quantity;

    //             $productCost = 0;

    //             foreach ($recipe->items as $recipeItem) {

    //                 $requiredQuantity =
    //                     $recipeItem->quantity * $factor;

    //                 $cost =
    //                     $requiredQuantity *
    //                     $recipeItem->rawMaterial->cost;

    //                 $productCost += $cost;

    //                 if (
    //                     !isset(
    //                         $rawMaterials[
    //                             $recipeItem->raw_material_id
    //                         ]
    //                     )
    //                 ) {

    //                     $rawMaterials[
    //                         $recipeItem->raw_material_id
    //                     ] = [

    //                         'raw_material_id' =>
    //                             $recipeItem->raw_material_id,

    //                         'quantity' => 0,

    //                         'unit' =>
    //                             $recipeItem->unit,

    //                         'estimated_cost' => 0
    //                     ];
    //                 }

    //                 $rawMaterials[
    //                     $recipeItem->raw_material_id
    //                 ]['quantity'] += $requiredQuantity;

    //                 $rawMaterials[
    //                     $recipeItem->raw_material_id
    //                 ]['estimated_cost'] += $cost;
    //             }

    //             $productionProduct->estimated_cost =
    //                 $productCost;

    //             $productionProduct->save();

    //             $totalCost += $productCost;
    //         }

    //         foreach ($rawMaterials as $material) {

    //             $item = new ProductionOrderItem;
    //             $item->production_order_id =
    //                 $productionOrder->id;

    //             $item->raw_material_id =
    //                 $material['raw_material_id'];

    //             $item->quantity =
    //                 $material['quantity'];

    //             $item->unit =
    //                 $material['unit'];

    //             $item->estimated_cost =
    //                 $material['estimated_cost'];

    //             $item->save();
    //         }

    //         $productionOrder->estimated_cost =
    //             $totalCost;

    //         $productionOrder->save();

    //         /*
    //         |--------------------------------------------------------------------------
    //         | Cambio a Producción
    //         |--------------------------------------------------------------------------
    //         */

    //         if (
    //             $oldStatus != 'Producción' &&
    //             $request->status == 'Producción'
    //         ) {

    //             $productionOrder->load('items.rawMaterial');

    //             $stockErrors = [];

    //             foreach ($productionOrder->items as $item) {

    //                 $required = $item->quantity;

    //                 $availableStock = RawMaterialLot::where(
    //                     'raw_material_id',
    //                     $item->raw_material_id
    //                 )
    //                 ->where('available_quantity', '>', 0)
    //                 ->sum('available_quantity');

    //                 if ($availableStock < $required) {

    //                     $stockErrors[] =
    //                         $item->rawMaterial->name .
    //                         ' (Faltan: ' .
    //                         number_format(
    //                             $required - $availableStock,
    //                             3
    //                         ) .
    //                         ' ' .
    //                         $item->unit .
    //                         ', Disponible: ' .
    //                         number_format(
    //                             $availableStock,
    //                             3
    //                         ) .
    //                         ' ' .
    //                         $item->unit .
    //                         ')';
    //                 }
    //             }

    //             if (!empty($stockErrors)) {

    //                 throw new \App\Exceptions\BusinessException(
    //                     'No es posible iniciar la producción.<br>' .
    //                     implode('<br>', $stockErrors)
    //                 );
    //             }

    //             foreach ($productionOrder->items as $item) {

    //                 $remaining = $item->quantity;

    //                 $lots = RawMaterialLot::where(
    //                     'raw_material_id',
    //                     $item->raw_material_id
    //                 )
    //                 ->where('available_quantity', '>', 0)
    //                 ->orderBy('entry_date')
    //                 ->orderBy('id')
    //                 ->get();

    //                 foreach ($lots as $lot) {

    //                     if ($remaining <= 0) {
    //                         break;
    //                     }

    //                     $consume = min(
    //                         $remaining,
    //                         $lot->available_quantity
    //                     );

    //                     $lot->available_quantity -= $consume;

    //                     if ($lot->available_quantity <= 0) {

    //                         $lot->available_quantity = 0;
    //                         $lot->status = 'Consumido';
    //                     }

    //                     $lot->save();

    //                     RawMaterialMovement::create([
    //                         'raw_material_id'     => $item->raw_material_id,
    //                         'raw_material_lot_id' => $lot->id,
    //                         'movement_type'       => 'consumo_produccion',
    //                         'quantity'            => -$consume,
    //                         'reference_type'      => 'production_order',
    //                         'reference_id'        => $productionOrder->id,
    //                         'created_by'          => auth()->id(),
    //                     ]);

    //                     $remaining -= $consume;
    //                 }
    //             }
    //         }

    //         /*
    //         |--------------------------------------------------------------------------
    //         | Cambio a Finalizada
    //         |--------------------------------------------------------------------------
    //         */

    //         if (
    //             $oldStatus != 'Finalizada' &&
    //             $request->status == 'Finalizada'
    //         ) {

    //             $productionOrder->load(
    //                 'products.recipe.product'
    //             );

    //             foreach (
    //                 $productionOrder->products
    //                 as $productionProduct
    //             ) {

    //                 $product =
    //                     $productionProduct->recipe->product;

    //                 $lotNumber =
    //                     strtoupper(
    //                         substr(
    //                             $product->name,
    //                             0,
    //                             3
    //                         )
    //                     )
    //                     . '-'
    //                     . now()->format('Ymd')
    //                     . '-'
    //                     . str_pad(
    //                         $productionOrder->id,
    //                         5,
    //                         '0',
    //                         STR_PAD_LEFT
    //                     )
    //                     . '-'
    //                     . $productionProduct->id;

    //                 ProductLot::create([

    //                     'product_id' =>
    //                         $product->id,

    //                     'production_order_id' =>
    //                         $productionOrder->id,

    //                     'warehouse_id' => 4,

    //                     'lot_number' =>
    //                         $lotNumber,

    //                     'production_date' =>
    //                         now(),

    //                     'expiration_date' =>
    //                         now()->addDays(
    //                             $product->expiration_days ?? 30
    //                         ),

    //                     'initial_quantity' =>
    //                         $productionProduct->quantity,

    //                     'available_quantity' =>
    //                         $productionProduct->quantity,

    //                     'cost_per_unit' =>
    //                         (
    //                             $productionProduct->estimated_cost
    //                             /
    //                             max(
    //                                 $productionProduct->quantity,
    //                                 1
    //                             )
    //                         ),

    //                     'total_cost' =>
    //                         $productionProduct->estimated_cost,

    //                     'status' => 'Disponible',

    //                     'active' => 1,
    //                 ]);
    //             }
    //         }

    //         DB::commit();

    //         alert('Se ha actualizado la orden de producción.');

    //         return response('', 204, [
    //             'Redirect-To' => url('admin/produccion')
    //         ]);

    //     } catch (\Exception $e) {

    //         DB::rollBack();

    //         alert($e->getMessage(), 'danger');

    //         return response('', 204, [
    //             'Redirect-To' => url('admin/produccion')
    //         ]);
    //     }
    // }
    public function update(ProductionOrderRequest $request, $id)
    {
        abort_unless(Gate::allows('view.productionorders') || Gate::allows('create.productionorders'), 403);

        DB::beginTransaction();

        try {

            $productionOrder = ProductionOrder::with(['products', 'items'])->findOrFail($id);

            $oldStatus = $productionOrder->status;

            $productionOrder->issue_date = $request->issue_date;
            $productionOrder->delivery_date = $request->delivery_date;
            $productionOrder->status = $request->status;
            $productionOrder->notes = $request->notes;
            $productionOrder->combo_weight = $request->combo_weight;

            if ($oldStatus !== 'Autorizada' && $request->status === 'Autorizada') {
                $productionOrder->authorized_by = auth()->id();
            }

            $productionOrder->estimated_cost = 0;
            $productionOrder->save();

            /*
            |--------------------------------------------------------------------------
            | LIMPIAR DETALLE
            |--------------------------------------------------------------------------
            */
            $productionOrder->products()->delete();
            $productionOrder->items()->delete();
            $productionOrder->yields()->delete();

            $rawMaterials = [];
            $totalCost = 0;

            /*
            |--------------------------------------------------------------------------
            | RECONSTRUIR DESDE RECETAS (IGUAL QUE SAVE)
            |--------------------------------------------------------------------------
            */

            for ($i = 1; $i <= $request->item_count; $i++) {

                $recipeId = $request->input("item{$i}_recipes_id");
                $quantity = (float) $request->input("item{$i}_quantity");

                if (!$recipeId || !$quantity) {
                    continue;
                }

                $recipe = ProductRecipe::with(['manufactured', 'items.rawMaterial'])->findOrFail($recipeId);

                $manufactured = $recipe->manufactured;

                if (!$manufactured) {
                    throw new \App\Exceptions\BusinessException("La receta no tiene producto.");
                }

                if (!$recipe->yield_quantity || $recipe->yield_quantity <= 0) {
                    throw new \App\Exceptions\BusinessException("La receta de {$manufactured->name} no tiene cantidad válida.");
                }

                $productionProduct = new ProductionOrderProduct();
                $productionProduct->production_order_id = $productionOrder->id;
                $productionProduct->manufactured_product_id = $manufactured->id;
                $productionProduct->product_recipe_id = $recipe->id;
                $productionProduct->quantity = $quantity;
                $productionProduct->estimated_cost = 0;
                $productionProduct->save();

                $factor = $quantity / $recipe->yield_quantity;

                $productCost = 0;

                foreach ($recipe->items as $item) {

                    $requiredQuantity = $item->quantity * $factor;
                    $cost = $requiredQuantity * $item->rawMaterial->cost;

                    $productCost += $cost;

                    if (!isset($rawMaterials[$item->raw_material_id])) {
                        $rawMaterials[$item->raw_material_id] = [
                            'raw_material_id' => $item->raw_material_id,
                            'quantity' => 0,
                            'unit' => $item->rawMaterial->unit ?? 'unit',
                            'estimated_cost' => 0
                        ];
                    }

                    $rawMaterials[$item->raw_material_id]['quantity'] += $requiredQuantity;
                    $rawMaterials[$item->raw_material_id]['estimated_cost'] += $cost;
                }

                $productionProduct->estimated_cost = $productCost;
                $productionProduct->save();

                /*
                |--------------------------------------------------------------------------
                | GUARDAR DESPIECE / YIELDS
                |--------------------------------------------------------------------------
                */

                if ($request->has('yields')) {

                    foreach ($request->yields as $yield) {

                        if (
                            empty($yield['quantity']) ||
                            $yield['quantity'] <= 0
                        ) {
                            continue;
                        }

                        ProductionOrderYield::create([
                            'production_order_id' => $productionOrder->id,
                            'type' => $yield['type'],
                            'quantity' => $yield['quantity'],
                            'unit' => $yield['unit'],
                        ]);
                    }
                }

                $totalCost += $productCost;
            }

            /*
            |--------------------------------------------------------------------------
            | AGRUPAR MATERIAS PRIMAS
            |--------------------------------------------------------------------------
            */
            foreach ($rawMaterials as $material) {

                ProductionOrderItem::create([
                    'production_order_id' => $productionOrder->id,
                    'raw_material_id' => $material['raw_material_id'],
                    'quantity' => $material['quantity'],
                    'unit' => $material['unit'],
                    'estimated_cost' => $material['estimated_cost'],
                ]);
            }

            $productionOrder->estimated_cost = $totalCost;
            $productionOrder->save();

            /*
            |--------------------------------------------------------------------------
            | VALIDAR INVENTARIO ANTES DE PASAR A PRODUCCIÓN
            |--------------------------------------------------------------------------
            */

            if ($oldStatus !== 'Producción' && $request->status === 'Producción') {

                $rawMaterials = [];
                $missingMaterials = [];

                /*
                |--------------------------------------------------------------------------
                | OBTENER TODAS LAS MATERIAS PRIMAS DE LAS RECETAS
                |--------------------------------------------------------------------------
                */

                for ($i = 1; $i <= $request->item_count; $i++) {

                    $recipeId = $request->input("item{$i}_recipes_id");
                    $quantity = (float) $request->input("item{$i}_quantity");

                    if (!$recipeId || $quantity <= 0) {
                        continue;
                    }

                    $recipe = ProductRecipe::with([
                        'manufactured',
                        'items.rawMaterial'
                    ])->findOrFail($recipeId);

                    if (!$recipe->yield_quantity || $recipe->yield_quantity <= 0) {
                        throw new \App\Exceptions\BusinessException(
                            "La receta {$recipe->id} no tiene una cantidad de rendimiento válida."
                        );
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Factor de producción
                    |--------------------------------------------------------------------------
                    */

                    $factor = $quantity / $recipe->yield_quantity;


                    foreach ($recipe->items as $recipeItem) {

                        $requiredQuantity =
                            (float) $recipeItem->quantity * $factor;

                        $rawMaterialId = $recipeItem->raw_material_id;

                        $materialName =
                            $recipeItem->rawMaterial->name ?? 'Materia prima';


                        /*
                        |--------------------------------------------------------------------------
                        | Agrupar materias primas repetidas
                        |--------------------------------------------------------------------------
                        */

                        if (!isset($rawMaterials[$rawMaterialId])) {

                            $rawMaterials[$rawMaterialId] = [
                                'raw_material_id' => $rawMaterialId,
                                'name' => $materialName,
                                'quantity' => 0,
                            ];

                        }

                        $rawMaterials[$rawMaterialId]['quantity']
                            += $requiredQuantity;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | DESCONTAR MATERIA PRIMA DE LOS LOTES
                    |--------------------------------------------------------------------------
                    */

                    foreach ($rawMaterials as $material) {

                        $requiredQuantity = (float) $material['quantity'];

                        $lots = RawMaterialLot::where(
                                'raw_material_id',
                                $material['raw_material_id']
                            )
                            ->where('available_quantity', '>', 0)
                            ->orderBy('entry_date')
                            ->lockForUpdate()
                            ->get();

                        foreach ($lots as $lot) {

                            if ($requiredQuantity <= 0) {
                                break;
                            }

                            $availableQuantity = (float) $lot->available_quantity;

                            /*
                            |--------------------------------------------------------------------------
                            | CANTIDAD A DESCONTAR DEL LOTE
                            |--------------------------------------------------------------------------
                            */

                            $quantityToDiscount = min(
                                $requiredQuantity,
                                $availableQuantity
                            );

                            /*
                            |--------------------------------------------------------------------------
                            | ACTUALIZAR LOTE
                            |--------------------------------------------------------------------------
                            */

                            $lot->available_quantity =
                                $availableQuantity - $quantityToDiscount;

                            $lot->save();

                            /*
                            |--------------------------------------------------------------------------
                            | RESTAR LO DESCONTADO DE LO REQUERIDO
                            |--------------------------------------------------------------------------
                            */

                            $requiredQuantity -= $quantityToDiscount;
                        }
                    }
                }


                /*
                |--------------------------------------------------------------------------
                | REVISAR TODOS LOS LOTES
                |--------------------------------------------------------------------------
                */

                foreach ($rawMaterials as $material) {

                    $requiredQuantity =
                        (float) $material['quantity'];

                    /*
                    |--------------------------------------------------------------------------
                    | Buscar lotes disponibles
                    |--------------------------------------------------------------------------
                    */

                    $lots = RawMaterialLot::where(
                            'raw_material_id',
                            $material['raw_material_id']
                        )
                        ->where('available_quantity', '>', 0)
                        ->orderBy('entry_date')
                        ->lockForUpdate()
                        ->get();


                    /*
                    |--------------------------------------------------------------------------
                    | NO EXISTEN LOTES
                    |--------------------------------------------------------------------------
                    */

                    if ($lots->isEmpty()) {

                        $missingMaterials[] =
                            "• {$material['name']}: " .
                            "requiere " .
                            number_format($requiredQuantity, 2) .
                            " → SIN LOTES DISPONIBLES";

                        continue;
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | SUMAR CANTIDAD DE TODOS LOS LOTES
                    |--------------------------------------------------------------------------
                    */

                    $availableQuantity = $lots->sum(function ($lot) {

                        return (float) $lot->available_quantity;

                    });


                    /*
                    |--------------------------------------------------------------------------
                    | NO HAY SUFICIENTE
                    |--------------------------------------------------------------------------
                    */

                    if ($availableQuantity < $requiredQuantity) {

                        $missingQuantity =
                            $requiredQuantity - $availableQuantity;

                        $missingMaterials[] =
                            "• {$material['name']}: " .
                            "requiere " .
                            number_format($requiredQuantity, 2) .
                            ", disponible " .
                            number_format($availableQuantity, 2) .
                            " → FALTAN " .
                            number_format($missingQuantity, 2);
                    }
                }


                /*
                |--------------------------------------------------------------------------
                | MOSTRAR TODO LO QUE FALTA
                |--------------------------------------------------------------------------
                */

                if (!empty($missingMaterials)) {

                    $message =
                        "No se puede iniciar la producción:\n\n" .
                        implode("\n", $missingMaterials);

                    throw new \App\Exceptions\BusinessException($message);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | FINALIZADA
            |--------------------------------------------------------------------------
            */
            if ($oldStatus !== 'Finalizada' && $request->status === 'Finalizada') {

                $warehouse = Warehouse::where(
                    'warehouse_type',
                    'Productos terminados'
                )->first();

                if (!$warehouse) {
                    throw new \App\Exceptions\BusinessException(
                        'No se puede finalizar la orden de producción porque no existe un tipo de almacén: Productos terminados.'
                    );
                }

                $productionOrder->load('products.manufactured');

                foreach ($productionOrder->products as $product) {

                    $manufactured = $product->manufactured;

                    $lotNumber =
                        strtoupper(substr($manufactured->name, 0, 3)) .
                        '-' . now()->format('Ymd') .
                        '-' . str_pad($productionOrder->id, 5, '0', STR_PAD_LEFT) .
                        '-' . $product->id;

                    if (!$product->manufactured || !$product->manufactured->product) {
                        throw new \App\Exceptions\BusinessException(
                            "El producto fabricado {$product->manufactured->name} requiere un producto de venta para crear el lote de producto terminado."
                        );
                    }

                    $productid = $product->manufactured->product->id;


                    ProductLot::create([
                        'product_id' => $productid,
                        'production_order_id' => $productionOrder->id,
                        'warehouse_id' => $warehouse->id,
                        'lot_number' => $lotNumber,
                        'production_date' => now(),
                        'expiration_date' => now()->addDays(30),
                        'initial_quantity' => $product->quantity,
                        'available_quantity' => $product->quantity,
                        'cost_per_unit' => $product->estimated_cost / max($product->quantity, 1),
                        'total_cost' => $product->estimated_cost,
                        'status' => 'Disponible',
                        'active' => 1,
                    ]);
                }
            }

            DB::commit();

            alert('Se ha actualizado la orden de producción.');

            return response('', 204, [
                'Redirect-To' => url('admin/produccion')
            ]);

        } catch (\Exception $e) {
            
            DB::rollBack();

            alert($this->userErrorMessage($e), 'danger');

            return response('', 204, [
                'Redirect-To' => url('admin/produccion')
            ]);
        }
    }


    public function delete($id)
    {
        abort_unless(
            Gate::allows('delete.productionorders'),
            403
        );

        $order = ProductionOrder::findOrFail($id);

        $order->active = 0;
        $order->save();

        alert('La orden de producción ha sido eliminada.');

        return response('', 204);
    }

    private function generateOrderNumber()
    {
        $lastOrder = ProductionOrder::latest('id')->first();
        $nextId = $lastOrder ? $lastOrder->id + 1 : 1;
        return 'OP-' . now()->format('Y') . '-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
    }
}
