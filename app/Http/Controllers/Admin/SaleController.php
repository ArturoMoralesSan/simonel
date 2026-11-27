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
            Gate::allows('view.quotations') ||
            Gate::allows('create.quotations'),
            403
        );

        $validated = $request->validated();

        DB::beginTransaction();

        try {
            $this->validateCustomerCredit($validated);

            $this->validateProductsStock($validated);

            if (!$request->sale_id) {
                $sale = new Sale();
            } else {
                $sale = Sale::findOrFail($request->sale_id);
            }

            $sale->user_id = $validated['client_id'];
            $sale->comment = $validated['comment'] ?? null;
            $sale->seller_id = Auth::id();
            $sale->save();

            $totals = $this->saveProducts($sale, $validated);

            $sale->gross_amount = $request->gross_amount;
            $sale->discount = $request->discounts;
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

            $sale->status = $this->savePayments($sale, $request);
            $sale->save();

            $this->syncAccountReceivable($sale);

            $this->handleSale($sale);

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

            report($e);

            alert(
                'Error al procesar la venta. ' . $e->getMessage(),
                'danger'
            );

            return response('', 204, [
                'Redirect-To' => url('admin/ventas'),
            ]);
        }
    }

    private function validateProductsStock($validated)
    {
        $seller = Auth::user();

        $assignment = SellerInventoryAssignment::query()
            ->where('seller_id', $seller->id)
            ->where('status', 'open')
            ->whereDate('assignment_date', today())
            ->first();

        if (!$assignment) {
            throw new Exception(
                'No tienes un inventario de vendedor abierto para el día de hoy.'
            );
        }

        foreach ($validated['products'] as $item) {
            $product = Product::with('manufactured')
                ->find($item['product_id']);

            if (!$product) {
                throw new Exception('El producto no existe.');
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

                throw new Exception(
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

        $subtotal = 0;
        $ivaTotal = 0;

        foreach ($validated['products'] as $product) {
            $quantity = (float) $product['quantity'];
            $unitPrice = (float) $product['unit_price'];
            $discount = (float) ($product['discount'] ?? 0);
            $iva = (float) ($product['iva'] ?? 0);

            $base = $quantity * $unitPrice;
            $discounted = $base - ($base * $discount / 100);
            $ivaAmount = $discounted * $iva / 100;

            $subtotal += $discounted;
            $ivaTotal += $ivaAmount;

            \App\Models\SaleProduct::create([
                'sale_id' => $sale->id,
                'product_id' => $product['product_id'],
                'quantity' => $quantity,
                'base_price' => $unitPrice,
                'discount' => $discount,
                'iva' => $iva,
                'subtotal' => $discounted,
                'total_with_iva' => $discounted + $ivaAmount,
            ]);
        }

        return [
            'subtotal' => $subtotal,
            'iva' => $ivaTotal,
            'total' => $subtotal + $ivaTotal,
        ];
    }

    private function savePayments(Sale $sale, Request $request)
    {
        $status = 'paid';

        $sale->payments()->detach();

        for ($i = 1; $i <= (int) $request->payments_count; $i++) {
            $paymentId = $request->input("payment{$i}_pago");

            if (!$paymentId) {
                continue;
            }

            $sale->payments()->attach($paymentId, [
                'cost' => $request->input("payment{$i}_cost", 0),
            ]);

            if ($paymentId == 9) {
                $status = 'credit';
            }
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

    private function handleSale(Sale $sale)
    {
        $sellerId = Auth::id();

        $assignment = SellerInventoryAssignment::query()
            ->where('seller_id', $sellerId)
            ->where('status', 'open')
            ->whereDate('assignment_date', today())
            ->first();

        if (!$assignment) {
            throw new Exception(
                'No tienes un inventario de vendedor abierto para el día de hoy.'
            );
        }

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

                throw new Exception(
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

                $remaining -= $consume;
            }

            if ($remaining > 0) {
                throw new Exception(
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
            throw new Exception('No existe el cliente.');
        }

        if (!$customer->creditSetting) {
            throw new Exception(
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
            throw new Exception(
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
            if (($data["payment{$i}_pago"] ?? null) == 9) {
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
                throw new Exception(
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

            report($e);

            alert($e->getMessage(), 'danger');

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
        abort_unless(
            Gate::allows('view.quotations') ||
            Gate::allows('create.quotations'),
            403
        );

        $quote = Sale::find($id);

        if (!$quote) {
            abort(404);
        }

        $quote->delete();

        return response('', 204);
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
