<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\TemplateController;
use App\Http\Controllers\Admin\CutController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\InventoryProductController;
use App\Http\Controllers\Admin\TypeController;
use App\Http\Controllers\Admin\MeasureController;
use App\Http\Controllers\Admin\StatisticsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Admin\PdfController;
use App\Http\Controllers\Admin\CalculatorController;
use App\Http\Controllers\Admin\RawMaterialController;
use App\Http\Controllers\Admin\WarehouseController;
use App\Http\Controllers\Admin\LotController;
use App\Http\Controllers\Admin\RecipeController;
use App\Http\Controllers\Admin\ProductionOrderController;
use App\Http\Controllers\Admin\ProductLotController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\ManufacturedProductController;
use App\Http\Controllers\Admin\ExpirationController;
use App\Http\Controllers\Admin\AccountsReceivableController;
use App\Http\Controllers\Admin\CustomerCreditAuthorizationController;
use App\Http\Controllers\Admin\ReportsController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\InitialWarehouseController;
use App\Http\Controllers\Admin\InventorySellerController;
use App\Http\Controllers\Admin\PlanningProjectionController;
use App\Http\Controllers\Admin\PostalCodeController;
use App\Http\Controllers\NotificationController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm']);
Auth::routes(['register' => false]);
Route::get('login/{provider}', [LoginController::class, 'redirectToProvider']);
Route::get('{provider}/callback', [LoginController::class,'handleProviderCallback']);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('notas/{id}', [PdfController::class, 'pdfSale'])->middleware(['auth', 'can:view.quotations']);

// Endpoints JSON del panel. Mantienen la URL /api/... pero requieren sesión.
Route::group(['prefix' => 'api', 'middleware' => ['auth']], function () {
    Route::get('notifications', [NotificationController::class, 'index']);
    Route::post('notifications/read', [NotificationController::class, 'markAsRead']);

    Route::get('inventory-clients', [InventoryController::class, 'getByClient']);
    Route::get('inventory-sellers', [InventorySellerController::class, 'getBySeller']);
    Route::get('inventory-warehouse', [InventoryController::class, 'inventoryWarehouse']);

    Route::get('postal-code', [PostalCodeController::class, 'show']);
});

Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'noCache']], function() {

    Route::post('cambiar-rol', [DashboardController::class, 'switchRole'])->name('admin.switch-role');

    Route::get('/', [DashboardController::class, 'index']);
    Route::get('estadistica-diaria', [DashboardController::class, 'statistics']);

    Route::get('pdf-cliente/{id}', [PdfController::class, 'customers'])->middleware('can:view.statistics');
        
    //perfil
    Route::view('perfil/editar','admin.editar-perfil');
    Route::put('perfil/editar', [ProfileController::class, 'update']);

    //Password
    Route::view('perfil/cambiar-contrasena', 'admin.cambiar-contrasena');
    Route::post('perfil/cambiar-contrasena', [PasswordController::class, 'update']);

    // usuarios
    Route::get('usuarios', [UserController::class, 'index']);
    Route::get('agregar-usuario', [UserController::class, 'create']);
    Route::post('usuarios/crear', [UserController::class, 'save']);
    Route::get('usuarios/{id}/editar',[UserController::class, 'edit']);
    Route::put('usuarios/{id}/actualizar',[UserController::class, 'update']);
    Route::delete('usuarios/eliminar/{id}',[UserController::class, 'destroy']);

    // clientes
    Route::get('clientes', [CustomerController::class, 'index']);
    Route::get('clientes/{id}/detalles',[CustomerController::class, 'details']);
    Route::get('agregar-cliente', [CustomerController::class, 'create']);
    Route::post('clientes/crear', [CustomerController::class, 'save']);
    Route::get('clientes/{id}/editar',[CustomerController::class, 'edit']);
    Route::delete('clientes/eliminar/{id}',[CustomerController::class, 'destroy']);

    Route::post('clientes/autorizar-credito',[CustomerCreditAuthorizationController::class,'store']);

    //permisos
    Route::get('permisos', [PermissionController::class, 'index']);
    Route::view('agregar-permisos', 'admin.permisos.crear');
    Route::post('permiso/crear', [PermissionController::class, 'save']);
    Route::get('permiso/{id}/editar', [PermissionController::class, 'edit']);
    Route::put('permiso/{id}/actualizar', [PermissionController::class, 'update']);
    Route::delete('permiso/eliminar/{id}', [PermissionController::class, 'delete']);

    //roles
    Route::get('roles', [RoleController::class, 'index']);
    Route::get('agregar-roles', [RoleController::class, 'create']);
    Route::post('roles/crear', [RoleController::class, 'save']);
    Route::get('roles/{id}/editar', [RoleController::class, 'edit']);
    Route::put('roles/{id}/actualizar', [RoleController::class, 'update']);
    Route::delete('roles/eliminar/{id}', [RoleController::class, 'delete']);

    //proveedores
    Route::get('proveedores', [SupplierController::class, 'index']);
    Route::view('agregar-proveedores', 'admin.proveedores.crear');
    Route::post('proveedores/crear', [SupplierController::class, 'save']);
    Route::get('proveedores/{id}/editar', [SupplierController::class, 'edit']);
    Route::put('proveedores/{id}/actualizar', [SupplierController::class, 'update']);
    Route::delete('proveedores/eliminar/{id}', [SupplierController::class, 'delete']);

    //compras
    Route::get('compras', [PurchaseController::class, 'index'])->middleware('can:view.purchase');
    Route::get('compras/{id}/detalle', [PurchaseController::class, 'details'])->middleware('can:view.purchase');
    Route::middleware('can:create.purchase')->group(function () {
        Route::get('agregar-compras', [PurchaseController::class, 'create']);
        Route::post('compras/crear', [PurchaseController::class, 'save']);
        Route::get('compras/{id}/editar', [PurchaseController::class, 'edit']);
        Route::put('compras/{id}/actualizar', [PurchaseController::class, 'update']);
    });
    Route::delete('compras/eliminar/{id}', [PurchaseController::class, 'delete'])->middleware('can:delete.purchase');

    //Categorias
    Route::get('categorias', [TypeController::class, 'index']);
    Route::view('agregar-categoria', 'admin.categorias.crear');
    Route::post('categorias/crear', [TypeController::class, 'save']);
    Route::get('categorias/{id}/editar', [TypeController::class, 'edit']);
    Route::put('categorias/{id}/actualizar', [TypeController::class, 'update']);
    Route::delete('categorias/eliminar/{id}', [TypeController::class, 'delete']);

    //Materia prima
    Route::get('materia-prima', [RawMaterialController::class, 'index']);
    Route::get('agregar-materia-prima', [RawMaterialController::class, 'create']);
    Route::post('materia-prima/crear', [RawMaterialController::class, 'save']);
    Route::get('materia-prima/{id}/editar', [RawMaterialController::class, 'edit']);
    Route::put('materia-prima/{id}/actualizar', [RawMaterialController::class, 'update']);
    Route::delete('materia-prima/eliminar/{id}', [RawMaterialController::class, 'delete']);

    //Almacenes
    Route::get('almacenes', [WarehouseController::class, 'index']);
    Route::get('agregar-almacenes', [WarehouseController::class, 'create']);
    Route::post('almacenes/crear', [WarehouseController::class, 'save']);
    Route::get('almacenes/{id}/editar', [WarehouseController::class, 'edit']);
    Route::put('almacenes/{id}/actualizar', [WarehouseController::class, 'update']);
    Route::delete('almacenes/eliminar/{id}', [WarehouseController::class, 'delete']);

    //catalogo de productos
    Route::get('catalogo', [ManufacturedProductController::class, 'index']);
    Route::get('agregar-catalogo', [ManufacturedProductController::class, 'create']);
    Route::post('catalogo/crear', [ManufacturedProductController::class, 'save']);
    Route::get('catalogo/{id}/editar', [ManufacturedProductController::class, 'edit']);
    Route::put('catalogo/{id}/actualizar', [ManufacturedProductController::class, 'update']);
    Route::delete('catalogo/eliminar/{id}', [ManufacturedProductController::class, 'delete']);

    //Lotes
    Route::get('lotes', [LotController::class, 'index']);
    Route::get('agregar-lotes', [LotController::class, 'create']);
    Route::post('lotes/crear', [LotController::class, 'save']);
    Route::get('lotes/{id}/editar', [LotController::class, 'edit']);
    Route::put('lotes/{id}/actualizar', [LotController::class, 'update']);
    Route::delete('lotes/eliminar/{id}', [LotController::class, 'delete']);

    //recetas
    Route::get('recetas', [RecipeController::class, 'index']);
    Route::get('agregar-recetas', [RecipeController::class, 'create']);
    Route::post('recetas/crear', [RecipeController::class, 'save']);
    Route::get('recetas/{id}/editar', [RecipeController::class, 'edit']);
    Route::delete('recetas/eliminar/{id}', [RecipeController::class, 'delete']);
    Route::get('recetas/{id}/detalle',[RecipeController::class, 'details']);

    // orden de producción
    Route::get('produccion', [ProductionOrderController::class, 'index']);
    Route::get('agregar-produccion', [ProductionOrderController::class, 'create']);
    Route::post('produccion/crear', [ProductionOrderController::class, 'save']);
    Route::get('produccion/{id}/editar', [ProductionOrderController::class, 'edit']);
    Route::put('produccion/{id}/actualizar', [ProductionOrderController::class, 'update']);
    Route::delete('produccion/eliminar/{id}', [ProductionOrderController::class, 'delete'])->middleware('admin');
    Route::get('produccion/{id}/detalle',[ProductionOrderController::class, 'details']);
    Route::get('produccion/{id}/pdf',[ProductionOrderController::class, 'pdf'])->name('admin.produccion.pdf');

    // Lote de producto terminado
    Route::get('lotes-producto', [ProductLotController::class, 'index']);
    Route::get('lotes-producto/{id}/detalle',[ProductLotController::class, 'details']);
    Route::get('lotes-producto/{id}/etiqueta',[ProductLotController::class, 'label']);
    
    //Caducidades
    Route::get('caducidades', [ExpirationController::class, 'index'])->name('caducidades.index'); 

    //Cobranza
    Route::get('cuentas-pendientes', [AccountsReceivableController::class, 'index']); 
    Route::get('cuentas-pendientes/{id}', [AccountsReceivableController::class, 'details']); 
    Route::get('cuentas-pendientes/{id}/pago',[AccountsReceivableController::class, 'payment']);
    Route::post('cuentas-pendientes/{id}/pago',[AccountsReceivableController::class, 'save']);

    //Medidas
    Route::get('medidas', [MeasureController::class, 'index']);
    Route::view('agregar-medidas', 'admin.medidas.crear');
    Route::post('medidas/crear', [MeasureController::class, 'save']);
    Route::get('medidas/{id}/editar', [MeasureController::class, 'edit']);
    Route::put('medidas/{id}/actualizar', [MeasureController::class, 'update']);
    Route::delete('medidas/eliminar/{id}', [MeasureController::class, 'delete']);

    //Productos
    Route::get('productos', [ProductController::class, 'index']);
    Route::get('agregar-productos', [ProductController::class, 'create']);
    Route::post('productos/clonar/{id}', [ProductController::class, 'cloneProduct']);
    Route::post('productos/crear', [ProductController::class, 'save']);
    Route::get('productos/{id}/editar', [ProductController::class, 'edit']);
    Route::put('productos/{id}/actualizar', [ProductController::class, 'update']);
    Route::delete('productos/eliminar/{id}', [ProductController::class, 'delete']);

    //inventario por tipo de almacén
    Route::get('inventario-almacen', [InventoryProductController::class, 'index']);
    Route::get('agregar-inventario-almacen', [InventoryController::class, 'inventory']);
    
    Route::post('inventario/crear', [InventoryProductController::class, 'save']);
    Route::get('inventario/{id}/detalle', [InventoryProductController::class, 'details']);
    Route::post('inventario-movimiento/{id}/actualizar', [InventoryProductController::class, 'updateMovement']);
    Route::post('inventario/{id}/actualizar', [InventoryProductController::class, 'update']);
    Route::delete('inventario/eliminar/{id}', [InventoryProductController::class, 'delete']);

    Route::get('inventario-vendedores', [InventorySellerController::class, 'index']);
    Route::get('inventario-vendedores/{id}/detalle', [InventorySellerController::class, 'details']);

    // Asignar, corregir, eliminar y cerrar asignaciones: solo admin/superadmin.
    Route::middleware('admin')->group(function () {
        Route::get('agregar-inventario-vendedores', [InventorySellerController::class, 'create']);
        Route::post('inventario-vendedores/crear', [InventorySellerController::class, 'storeMovement']);
        Route::post('inventario-vendedores-movimiento/{id}/actualizar', [InventorySellerController::class, 'updateMovement']);
        Route::delete('inventario-vendedores/eliminar/{id}', [InventorySellerController::class, 'delete']);
    });
    Route::post('inventario-vendedores/{id}/cerrar', [InventorySellerController::class, 'close'])->middleware('admin')
    ->name('admin.inventario-vendedores.close');
     //inventario por sucursales de autoservicio
    Route::get('inventario-clientes', [InventoryController::class, 'index']);
    Route::get('agregar-inventario-clientes', [InventoryController::class, 'create']);
    Route::post('inventario-clientes/crear', [InventoryController::class, 'storeMovement']);
    Route::get('inventario-clientes/{id}/detalle', [InventoryController::class, 'details']);
    Route::get('inventario-clientes/{id}/editar', [InventoryController::class, 'edit']);
    Route::post('inventario-clientes/{id}/actualizar', [InventoryController::class, 'update']);
    Route::delete('inventario-clientes/eliminar/{id}', [InventoryController::class, 'delete']);

    Route::get('inventario-inicial', [InitialWarehouseController::class,'create'])->name('admin.inventario-inicial.create');

    Route::post('inventario-inicial', [InitialWarehouseController::class,'save'])->name('admin.inventario-inicial.save');
    
    Route::get('inventario-general',[InventoryController::class, 'inventoryGeneral'])
    ->name('admin.inventario-general');
    Route::get('/inventario-general-clientes',[InventoryController::class, 'inventoryByClients'])
    ->name('inventory.clients');

    //Ventas
    Route::get('ventas', [SaleController::class, 'index'])->middleware('can:view.quotations');
    Route::get('ventas/orden/{id}', [SaleController::class, 'order'])->middleware('can:view.quotations');
    Route::put('ventas/orden/{id}/actualizar', [SaleController::class, 'orderupdate'])->middleware('can:create.quotations');

    Route::get('agregar-venta', [SaleController::class, 'create'])->middleware('can:create.quotations');
    // save() distingue crear/editar y revisa el permiso correspondiente.
    Route::post('ventas/crear', [SaleController::class, 'save']);
    Route::get('ventas/{id}/editar', [SaleController::class, 'edit'])->middleware('can:edit.quotations');
    Route::delete('ventas/eliminar/{id}', [SaleController::class, 'delete'])->middleware('can:delete.quotations');

    Route::post('ventas/orden/{id}/factura', [SaleController::class, 'factura'])->middleware('can:create.quotations');


    //Acabados
    Route::get('acabados', [CutController::class, 'index']);
    Route::view('agregar-acabado', 'admin.acabados.crear');
    Route::post('acabados/crear', [CutController::class, 'save']);
    Route::get('acabados/{id}/editar', [CutController::class, 'edit']);
    Route::put('acabados/{id}/actualizar', [CutController::class, 'update']);
    Route::delete('acabados/eliminar/{id}', [CutController::class, 'delete']);

    //Tipo de pago
    Route::get('tipos-pagos', [PaymentController::class, 'index']);
    Route::view('agregar-tipo-pago', 'admin.pagos.crear');
    Route::post('tipos-pagos/crear', [PaymentController::class, 'save']);
    Route::get('tipos-pagos/{id}/editar', [PaymentController::class, 'edit']);
    Route::put('tipos-pagos/{id}/actualizar', [PaymentController::class, 'update']);
    Route::delete('tipos-pagos/eliminar/{id}', [PaymentController::class, 'delete']);


    //Usuarios
    Route::get('usuarios', [UserController::class, 'index']);

    //reportes
    Route::middleware('can:view.statistics')->group(function () {
        Route::get('reportes', [ReportsController::class, 'index']);
        Route::get('reportes/vendedor/{id}', [ReportsController::class, 'printSeller']);
        Route::get('reportes/producto/{id}', [ReportsController::class, 'printProduct']);
        Route::get('reportes/cliente/{id}', [ReportsController::class, 'printCustomer']);
        Route::get('reportes/pago/{id}', [ReportsController::class, 'printPayment']);
        Route::get('/reportes/vendedores/pdf', [ReportsController::class, 'printSellers']);
        Route::get('/reportes/productos/pdf',[ReportsController::class, 'printProducts']);
        Route::get('/reportes/clientes/pdf', [ReportsController::class, 'printCustomers']);
        Route::get('/reportes/pagos/pdf', [ReportsController::class, 'printPayments']);

        Route::get('/reportes/primas/pdf', [ReportsController::class, 'printRawMaterialWarehouses']);
        Route::get('/reportes/primas/{id}', [ReportsController::class, 'printRawMaterialWarehouse']);
        Route::get('/reportes/terminado/pdf', [ReportsController::class, 'printProductWarehouses']);
        Route::get('/reportes/terminado/{id}',[ReportsController::class, 'printProductWarehouse']);
    });

    //Password
    Route::view('cambiar-contrasena', 'principal.cambiar-contrasena');
    //Route::post('cambiar-contrasena', 'Auth\PasswordController@update');

    Route::get('/proyecciones', [PlanningProjectionController::class, 'index'])->name('proyecciones.index')->middleware('can:view.statistics');
});
