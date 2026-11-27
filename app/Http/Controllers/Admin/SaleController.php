<?php

namespace App\Http\Controllers\Admin;

use Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\SaleRequest;
use App\Http\Requests\OrderRequest;
use App\Models\Sale;
use App\Models\User;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Payment;
use App\Models\AccountReceivable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;
use PDF;
use App\Mail\SaleMail;
use Illuminate\Support\Facades\Mail;
use Luecano\NumeroALetras\NumeroALetras;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Models\SellerInventoryAssignment;
use App\Models\SellerInventoryAssignmentLot;
use App\Models\SellerInventoryMovement;

class SaleController extends Controller
{
    public function index()
    {
        abort_unless(
            Gate::allows('view.quotations') ||
            Gate::allows('create.quotations'),
            403
        );

        $actual_day = Carbon::now()->day;
        $actual_month = Carbon::now()->month;
        $actual_year = Carbon::now()->year;

        $search = request('search');
        $day = request('day', $actual_day);
        $month = request('month', $actual_month);
        $year = request('year', $actual_year);

        $years = collect();

        for ($año = 2026; $año <= $actual_year; $año++) {
            $years[$año] = $año;
        }

        $months = collect([
            1 => 'Enero',
            2 => 'Febrero',
            3 => 'Marzo',
            4 => 'Abril',
            5 => 'Mayo',
            6 => 'Junio',
            7 => 'Julio',
            8 => 'Agosto',
            9 => 'Septiembre',
            10 => 'Octubre',
            11 => 'Noviembre',
            12 => 'Diciembre',
        ]);

        $days = collect(range(1, 31))->mapWithKeys(function ($day) {
            return [$day => $day];
        });

        $query = Sale::with('products', 'user')
            ->whereDay('created_at', $day)
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->latest()
            ->when(
                !Auth::user()->isSuperAdmin() &&
                !Auth::user()->isAdmin(),
                function ($query) {
                    if (Auth::user()->isCustomer()) {
                        $query->where('user_id', Auth::id());
                    } else {
                        $query->whereHas('user.customer', function ($q) {
                            $q->where('seller_id', Auth::id());
                        });
                    }
                }
            );

        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where(function ($q2) use ($search) {
                    $q2->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('last_name', 'LIKE', "%{$search}%");
                });
            });
        }

        $sales = $query->paginate(20)->appends(request()->query());

        $saleItems = collect($sales->items());
        $links = $sales->links('layout.pagination');

        return view('admin.ventas.index', compact(
            'years',
            'months',
            'days',
            'actual_day',
            'actual_month',
            'actual_year',
            'saleItems',
            'links'
        ));
    }

    public function create()
    {
        abort_unless(
            Gate::allows('view.quotations') ||
            Gate::allows('create.quotations'),
            403
        );

        if (Auth::user()->isCustomer()) {
            $users = Customer::where('user_id', Auth::id())
                ->whereHas('user', function ($query) {
                    $query->whereNull('deleted_at');
                })
                ->with('productPrices')
                ->get();
        } elseif (
            Auth::user()->isSuperAdmin() ||
            Auth::user()->isAdmin()
        ) {
            $users = Customer::whereHas('user', function ($query) {
                $query->whereNull('deleted_at');
            })
                ->with('productPrices')
                ->orderBy('trade_name')
                ->get();
        } else {
            $users = Customer::where('seller_id', Auth::id())
                ->whereHas('user', function ($query) {
                    $query->whereNull('deleted_at');
                })
                ->with('productPrices')
                ->orderBy('trade_name')
                ->get();
        }

        $users = $users->mapWithKeys(function ($customer) {
            return [
                $customer->user_id => [
                    'id' => $customer->user_id,
                    'name' => $customer->trade_name .
                        ' (' . $customer->business_name . ')',
                    'product_prices' => $customer->productPrices
                        ->map(function ($price) {
                            return [
                                'product_id' => $price->product_id,
                                'price' => $price->price,
                            ];
                        })
                        ->values()
                        ->toArray(),
                ],
            ];
        });

        $payments = Payment::pluck('name', 'id');

        $products = Product::select('products.*')
            ->leftJoin(
                'manufactured_products',
                'manufactured_products.id',
                '=',
                'products.manufactured_product_id'
            )
            ->with('manufactured')
            ->orderBy('manufactured_products.name')
            ->get();

        return view(
            'admin.ventas.crear',
            compact('users', 'products', 'payments')
        );
    }

    public function order($id)
    {
        abort_unless(
            Gate::allows('view.quotations') ||
            Gate::allows('create.quotations'),
            403
        );

        if (Auth::user()->isCustomer()) {
            return redirect('admin/ventas');
        }

        $sale = Sale::with([
            'products.product.manufactured',
            'user',
            'payments',
        ])->findOrFail($id);

        $status = collect([
            'accepted' => 'Aceptada',
            'paid' => 'Pagada',
            'assortment' => 'Surtida',
            'credit' => 'Crédito',
        ]);

        $paid = collect([
            '1' => 'Pagado',
            '0' => 'No pagado',
        ]);

        $payments = Payment::pluck('name', 'id');

        return view(
            'admin.ventas.orden',
            compact('sale', 'status', 'paid', 'payments')
        );
    }

    public function factura(Request $request, $id)
    {
        $request->validate([
            'factura' => 'nullable|string|max:30',
        ]);

        $sale = Sale::findOrFail($id);

        $sale->factura = $request->factura;
        $sale->save();

        return response('', 204, [
            'Redirect-To' => url('admin/ventas/orden/' . $sale->id),
        ]);
    }

    public function save(SaleRequest $request)
    {
        abort_unless(
            Gate::allows(
                $request->sale_id ? 'edit.quotations' : 'create.quotations'
            ),
            403
        );

        if ($request->sale_id) {
            $this->authorizeSaleOwnership(Sale::findOrFail($request->sale_id));
        }

        $validated = $request->validated();

        DB::beginTransaction();

        try {
            $this->validateCustomerCredit($validated);

            if (!$request->sale_id) {
                $sale = new Sale();
                $sale->seller_id = Auth::id();

                $assignment = $this->findOpenAssignment(
                    $sale->seller_id,
                    today()
                );
            } else {
                $sale = Sale::lockForUpdate()->findOrFail($request->sale_id);

                // Al editar se conserva el vendedor original y se trabaja
                // sobre el inventario del día en que se hizo la venta.
                $sale->seller_id = $sale->seller_id ?: Auth::id();

                $assignment = $this->findOpenAssignment(
                    $sale->seller_id,
                    $sale->created_at ?? today()
                );

                // Regresamos al inventario del vendedor lo que la venta
                // había descontado, antes de volver a descontarlo.
                $this->revertSaleInventory($sale, $assignment);
            }

            // Regla de negocio: el vendedor solo vende a sus propios clientes.
            $isOwnCustomer = Customer::where('user_id', $validated['client_id'])
                ->where('seller_id', $sale->seller_id)
                ->exists();

            if (!$isOwnCustomer) {
                throw new \App\Exceptions\BusinessException(
                    'El cliente seleccionado no está asignado a este vendedor.'
                );
            }

            $this->validateProductsStock($validated, $assignment);

            $sale->user_id = $validated['client_id'];
            $sale->comment = $validated['comment'] ?? null;
            $sale->save();

            $totals = $this->saveProducts($sale, $validated);

            // Montos calculados en el servidor, no los que manda el navegador.
            $sale->gross_amount = $totals['gross'];
            $sale->discount = $totals['discounts'];
            $sale->total_sale_price = $totals['subtotal'];
            $sale->iva = $totals['iva'];
            $sale->total_with_iva = $totals['total'];

            $formatter = new NumeroALetras();
            $formatter->conector = 'Y';

            $sale->letter = $formatter->toMoney(
                $totals['total'],
                2,
                'pesos',
                'centavos'
            );

            $sale->status = $this->savePayments($sale, $request, $totals['total']);
            $sale->save();

            $this->syncAccountReceivable($sale);

            $this->handleSale($sale, $assignment);

            DB::commit();

            alert(
                !$request->sale_id
                    ? 'Se ha creado la venta.'
                    : 'Se ha actualizado la venta.'
            );

            return response('', 204, [
                'Redirect-To' => url('admin/ventas'),
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            alert(
                $this->userErrorMessage($e, 'No se pudo guardar la venta.'),
                'danger'
            );

            return response('', 204, [
                'Redirect-To' => url('admin/ventas'),
            ]);
        }
    }

    /**
     * Inventario de vendedor abierto para el vendedor y día indicados.
     */
    private function findOpenAssignment($sellerId, $date)
    {
        $date = Carbon::parse($date)->toDateString();

        $assignment = SellerInventoryAssignment::query()
            ->where('seller_id', $sellerId)
            ->where('status', 'open')
            ->whereDate('assignment_date', $date)
            ->lockForUpdate()
            ->first();

        if (!$assignment) {
            throw new \App\Exceptions\BusinessException(
                $date === today()->toDateString()
                    ? 'No hay un inventario de vendedor abierto para el día de hoy.'
                    : 'El inventario de vendedor del ' . $date .
                      ' ya está cerrado, por lo que esta venta no se puede editar.'
            );
        }

        return $assignment;
    }

    /**
     * Regresa al inventario del vendedor los lotes que consumió la venta
     * y borra el registro de esos lotes para volver a calcularlos.
     */
    private function revertSaleInventory(Sale $sale, SellerInventoryAssignment $assignment)
    {
        $saleProducts = \App\Models\SaleProduct::with('lots')
            ->where('sale_id', $sale->id)
            ->get();

        foreach ($saleProducts as $saleProduct) {
            if ($saleProduct->lots->isEmpty() && (float) $saleProduct->quantity > 0) {
                throw new \App\Exceptions\BusinessException(
                    'Esta venta se registró antes de que el sistema guardara ' .
                    'los lotes vendidos, así que no se puede editar sin ' .
                    'descuadrar el inventario.'
                );
            }

            foreach ($saleProduct->lots as $saleLot) {
                $assignmentLot = SellerInventoryAssignmentLot::query()
                    ->where('assignment_id', $assignment->id)
                    ->where('product_lot_id', $saleLot->product_lot_id)
                    ->lockForUpdate()
                    ->first();

                if (!$assignmentLot) {
                    throw new \App\Exceptions\BusinessException(
                        'No se encontró el lote original en el inventario del ' .
                        'vendedor; no se puede editar la venta.'
                    );
                }

                $assignmentLot->available_quantity += (float) $saleLot->quantity;
                $assignmentLot->save();

                // Movimiento negativo: anula la salida por venta anterior.
                SellerInventoryMovement::create([
                    'assignment_id' => $assignment->id,
                    'seller_id' => $assignment->seller_id,
                    'product_lot_id' => $saleLot->product_lot_id,
                    'type' => 'sale',
                    'quantity' => -1 * (float) $saleLot->quantity,
                ]);

                $saleLot->delete();
            }
        }
    }

    private function validateProductsStock($validated, SellerInventoryAssignment $assignment)
    {
        foreach ($validated['products'] as $item) {
            $product = Product::with('manufactured')
                ->find($item['product_id']);

            if (!$product) {
                throw new \App\Exceptions\BusinessException('El producto no existe.');
            }

            $quantityRequested = (float) $item['quantity'];

            $available = $assignment->lots()
                ->whereHas('productLot', function ($query) use ($product) {
                    $query->where('product_id', $product->id);
                })
                ->sum('available_quantity');

            if ($available < $quantityRequested) {
                $name = $product->manufactured
                    ? $product->manufactured->name
                    : $product->name;

                throw new \App\Exceptions\BusinessException(
                    "Stock insuficiente para '{$name}'. " .
                    'Disponible en tu inventario: ' .
                    number_format($available, 2) .
                    ', solicitado: ' .
                    number_format($quantityRequested, 2) .
                    '.'
                );
            }
        }
    }

    private function saveProducts(Sale $sale, array $validated)
    {
        \App\Models\SaleProduct::where('sale_id', $sale->id)->delete();

        // Precios y totales calculados en el servidor (ver SalePricing).
        $totals = \App\Services\SalePricing::calculate(
            $sale->user_id,
            $validated['products']
        );

        foreach ($totals['lines'] as $line) {
            \App\Models\SaleProduct::create([
                'sale_id' => $sale->id,
                'product_id' => $line['product_id'],
                'quantity' => $line['quantity'],
                'base_price' => $line['unit_price'],
                'discount' => $line['discount'],
                'iva' => $line['iva'],
                'subtotal' => $line['subtotal'],
                'total_with_iva' => $line['total_with_iva'],
            ]);
        }

        return $totals;
    }

    private function savePayments(Sale $sale, Request $request, float $total)
    {
        $status = 'paid';
        $paid = 0;

        $sale->payments()->detach();

        for ($i = 1; $i <= (int) $request->payments_count; $i++) {
            $paymentId = $request->input("payment{$i}_pago");

            if (!$paymentId) {
                continue;
            }

            $cost = (float) $request->input("payment{$i}_cost", 0);
            $paid += $cost;

            $sale->payments()->attach($paymentId, [
                'cost' => $cost,
            ]);

            if (Payment::isCredit($paymentId)) {
                $status = 'credit';
            }
        }

        if (abs($paid - $total) > 0.05) {
            throw new \App\Exceptions\BusinessException(
                'Los pagos suman $' . number_format($paid, 2) .
                ' pero el total de la venta es $' . number_format($total, 2) . '.'
            );
        }

        if ($status == 'paid') {
            $sale->is_paid = 1;
            $sale->finish_date = now()->format('Y-m-d');
        } else {
            $sale->is_paid = 0;
            $sale->finish_date = null;
        }

        $sale->status = $status;

        return $status;
    }

    private function handleSale(Sale $sale, SellerInventoryAssignment $assignment)
    {
        $sellerId = $assignment->seller_id;

        $sale->load('products.product.manufactured');

        foreach ($sale->products as $saleProduct) {
            $remaining = (float) $saleProduct->quantity;

            $assignmentLots = SellerInventoryAssignmentLot::query()
                ->where('assignment_id', $assignment->id)
                ->whereHas('productLot', function ($query) use ($saleProduct) {
                    $query->where('product_id', $saleProduct->product_id);
                })
                ->where('available_quantity', '>', 0)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $available = $assignmentLots->sum('available_quantity');

            if ($available < $remaining) {
                $name = $saleProduct->product->manufactured
                    ? $saleProduct->product->manufactured->name
                    : $saleProduct->product->name;

                throw new \App\Exceptions\BusinessException(
                    "No hay existencia suficiente de '{$name}'. " .
                    'Disponible: ' . number_format($available, 2) .
                    ', solicitado: ' . number_format($remaining, 2) . '.'
                );
            }

            foreach ($assignmentLots as $assignmentLot) {
                if ($remaining <= 0) {
                    break;
                }

                $consume = min(
                    $remaining,
                    (float) $assignmentLot->available_quantity
                );

                $assignmentLot->available_quantity -= $consume;

                if ($assignmentLot->available_quantity < 0) {
                    $assignmentLot->available_quantity = 0;
                }

                $assignmentLot->save();

                SellerInventoryMovement::create([
                    'assignment_id' => $assignment->id,
                    'seller_id' => $sellerId,
                    'product_lot_id' => $assignmentLot->product_lot_id,
                    'type' => 'sale',
                    'quantity' => $consume,
                ]);

                // Guardamos qué lote se vendió: permite revertir al editar
                // y da trazabilidad del lote hasta el cliente.
                \App\Models\SaleProductLot::create([
                    'sale_product_id' => $saleProduct->id,
                    'product_lot_id' => $assignmentLot->product_lot_id,
                    'quantity' => $consume,
                ]);

                $remaining -= $consume;
            }

            if ($remaining > 0) {
                throw new \App\Exceptions\BusinessException(
                    'No fue posible completar la venta del producto ID ' .
                    $saleProduct->product_id . '.'
                );
            }
        }
    }

    private function syncAccountReceivable(Sale $sale)
    {
        $account = $sale->accountReceivable;

        if ($sale->status != 'credit') {
            if ($account) {
                $account->delete();
            }

            return;
        }

        $customer = Customer::with('creditSetting')
            ->where('user_id', $sale->user_id)
            ->whereHas('user', function ($query) {
                $query->whereNull('deleted_at');
            })
            ->first();

        if (!$customer) {
            throw new \App\Exceptions\BusinessException('No existe el cliente.');
        }

        if (!$customer->creditSetting) {
            throw new \App\Exceptions\BusinessException(
                'El cliente no tiene configuración de crédito.'
            );
        }

        if (!$account) {
            $account = new AccountReceivable();
            $account->sale_id = $sale->id;
        }

        $account->customer_id = $customer->id;
        $account->seller_id = $customer->seller_id;

        $issueDate = $sale->created_at ?? now();

        $account->issue_date = $issueDate->format('Y-m-d');
        $account->due_date = $issueDate
            ->copy()
            ->addDays($customer->creditSetting->credit_days)
            ->format('Y-m-d');

        $account->original_amount = $sale->total_with_iva;

        if (!$account->exists) {
            $account->paid_amount = 0;
            $account->balance = $sale->total_with_iva;
            $account->status = 'Pendiente';
        } else {
            $account->balance =
                $sale->total_with_iva - $account->paid_amount;

            if ($account->balance <= 0) {
                $account->balance = 0;
                $account->status = 'Pagada';
            } elseif ($account->paid_amount > 0) {
                $account->status = 'Parcial';
            } else {
                $account->status = 'Pendiente';
            }
        }

        $account->save();
    }

    private function validateCustomerCredit($data)
    {
        $clientId = $data['client_id'] ?? null;

        // User::find() excluye usuarios eliminados lógicamente
        // cuando el modelo User utiliza SoftDeletes.
        $user = User::find($clientId);

        if (!$user) {
            throw new \App\Exceptions\BusinessException(
                'No se encontró el usuario seleccionado (ID ' .
                $clientId .
                '). Revisa que el usuario exista y no esté eliminado.'
            );
        }

        $customer = Customer::where('user_id', $user->id)
            ->whereHas('user', function ($query) {
                $query->whereNull('deleted_at');
            })
            ->first();

        if (!$customer) {
            return;
        }

        if ($customer->customer_type !== 'minorista') {
            return;
        }

        $isCreditSimonel = false;

        for ($i = 1; $i <= (int) ($data['payments_count'] ?? 0); $i++) {
            if (Payment::isCredit($data["payment{$i}_pago"] ?? null)) {
                $isCreditSimonel = true;
                break;
            }
        }

        if (!$isCreditSimonel) {
            return;
        }

        $debt = AccountReceivable::where('customer_id', $customer->id)
            ->where('balance', '>', 0)
            ->sum('balance');

        if ($debt > 0) {
            $authorization = $customer->creditAuthorizations()
                ->where(function ($q) {
                    $q->whereNull('expires_at')
                        ->orWhere('expires_at', '>=', now());
                })
                ->latest()
                ->first();

            if (!$authorization) {
                throw new \App\Exceptions\BusinessException(
                    'El cliente tiene una deuda pendiente de $' .
                    number_format($debt, 2) .
                    ' y no cuenta con autorización de crédito.'
                );
            }
        }
    }

    public function orderupdate(OrderRequest $request, $id)
    {
        abort_unless(
            Gate::allows('view.quotations') ||
            Gate::allows('create.quotations'),
            403
        );

        DB::beginTransaction();

        try {
            $sale = Sale::with([
                'products.product',
                'user',
                'payments',
            ])->findOrFail($id);

            if ($request->filled('status')) {
                $sale->status = $request->status;
            }

            if ($request->has('comment')) {
                $sale->comment = $request->comment;
            }

            if ($request->status === 'paid') {
                $sale->status = 'paid';
                $sale->is_paid = 1;
                $sale->finish_date = now()->format('Y-m-d');
            }

            $sale->payments()->detach();

            for (
                $i = 1;
                $i <= (int) $request->payments_count;
                $i++
            ) {
                $paymentId = $request->input("payment{$i}_pago");

                if (!$paymentId) {
                    continue;
                }

                $sale->payments()->attach($paymentId, [
                    'cost' => $request->input("payment{$i}_cost", 0),
                ]);
            }

            $sale->save();

            DB::commit();

            alert('Se ha actualizado la orden.');

            return response('', 204, [
                'Redirect-To' => url('admin/ventas'),
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            alert($this->userErrorMessage($e), 'danger');

            return response('', 204, [
                'Redirect-To' => url('admin/ventas'),
            ]);
        }
    }

    public function edit($id)
    {
        abort_unless(
            Gate::allows('view.quotations') ||
            Gate::allows('create.quotations'),
            403
        );

        $sale = Sale::with(['products', 'user'])->findOrFail($id);

        if (
            $sale->status != 'quoted' ||
            (
                Auth::user()->isCustomer() &&
                $sale->user_id != Auth::id()
            )
        ) {
            return redirect('admin/ventas');
        }

        if (Auth::user()->isCustomer()) {
            $users = Customer::where('user_id', Auth::id())
                ->whereHas('user', function ($query) {
                    $query->whereNull('deleted_at');
                })
                ->selectRaw(
                    "CONCAT(trade_name,' (', business_name, ')') as full_name, user_id"
                )
                ->pluck('full_name', 'user_id');
        } else {
            $users = Customer::whereHas('user', function ($query) {
                $query->whereNull('deleted_at');
            })
                ->selectRaw(
                    "CONCAT(trade_name, ' (', business_name, ')' ) as full_name, user_id"
                )
                ->pluck('full_name', 'user_id');
        }

        $products = Product::select('products.*')
            ->leftJoin(
                'manufactured_products',
                'manufactured_products.id',
                '=',
                'products.manufactured_product_id'
            )
            ->orderBy('manufactured_products.name')
            ->with('manufactured')
            ->get();

        return view(
            'admin.ventas.editar',
            compact('sale', 'users', 'products')
        );
    }

    public function delete($id)
    {
        abort_unless(Gate::allows('delete.quotations'), 403);

        $sale = Sale::findOrFail($id);

        $this->authorizeSaleOwnership($sale);

        try {
            DB::transaction(function () use ($sale) {
                $sale = Sale::lockForUpdate()->findOrFail($sale->id);

                $account = $sale->accountReceivable;

                if ($account && (float) $account->paid_amount > 0) {
                    throw new \App\Exceptions\BusinessException(
                        'La venta ya tiene abonos registrados en cobranza; ' .
                        'no se puede eliminar.'
                    );
                }

                // Regresa el producto al inventario del vendedor.
                $assignment = $this->findOpenAssignment(
                    $sale->seller_id,
                    $sale->created_at ?? today()
                );

                $this->revertSaleInventory($sale, $assignment);

                \App\Models\SaleProduct::where('sale_id', $sale->id)->delete();

                if ($account) {
                    $account->delete();
                }

                $sale->delete();
            });
        } catch (\Throwable $e) {
            return response()->json([
                'message' => $this->userErrorMessage($e, 'No se pudo eliminar la venta.'),
            ], 422);
        }

        return response('', 204);
    }

    /**
     * Admin y superadmin pueden tocar cualquier venta; los demás solo
     * las que ellos hicieron.
     */
    private function authorizeSaleOwnership(Sale $sale)
    {
        $user = Auth::user();

        if ($user->isSuperAdmin() || $user->isAdmin()) {
            return;
        }

        abort_unless((int) $sale->seller_id === (int) $user->id, 403);
    }

    public function sendSaleMail($sale)
    {
        $pdf = PDF::loadView('admin.pdf.notesale', compact('sale'));

        $pdfPath = storage_path(
            "app/public/cotizacion_{$sale->id}.pdf"
        );

        $pdf->save($pdfPath);

        $admins = User::where('role_id', '1')
            ->pluck('email')
            ->toArray();

        if (!empty($sale->user->email)) {
            Mail::to($sale->user->email)
                ->bcc($admins)
                ->send(new SaleMail($sale, $pdfPath));
        } else {
            Mail::bcc($admins)
                ->send(new SaleMail($sale, $pdfPath));
        }

        return back()->with('success', 'Correo enviado con éxito.');
    }
}
