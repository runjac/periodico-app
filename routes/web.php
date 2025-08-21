<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ControlController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\HistorialStockController;
use App\Http\Controllers\PurchasedProductController;
use App\Http\Controllers\PurchasedOtherController;
use App\Http\Controllers\ElectronicSalesController;
use App\Http\Controllers\ManualSalesController;
use App\Http\Controllers\DiaryController;
use App\Http\Controllers\GeneralController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProcessController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('storage', function () {
   Artisan::call('storage:link');
});


Route::middleware(['auth'])->group(function(){

    Route::get('/',[DashboardController::class, 'index'])->name('admin.index');


    Route::post('/manual-sales/consultar-correlativo', [ManualSalesController::class, 'consultarCorrelativo'])->name('ManualSales.consultarCorrelativo');

    
    Route::get('/customers/export/pdf', [CustomerController::class, 'exportPdf'])->name('customers.pdf');
    Route::get('/customers/export/excel', [CustomerController::class, 'exportExcel'])->name('customers.excel');
    
    Route::get('/users/export/pdf', [UserController::class, 'exportPdf'])->name('users.pdf');
    Route::get('/users/export/excel', [UserController::class, 'exportExcel'])->name('users.excel');
    
    Route::get('/products/export/pdf', [ProductController::class, 'exportPdf'])->name('products.pdf');
    Route::get('/products/export/excel', [ProductController::class, 'exportExcel'])->name('products.excel');
    
    Route::get('/suppliers/export/pdf', [SupplierController::class, 'exportPdf'])->name('suppliers.pdf');
    Route::get('/suppliers/export/excel', [SupplierController::class, 'exportExcel'])->name('suppliers.excel');

    // Rutas de exportación para Historial/Procesos
    Route::get('/processes/export/pdf', [ProcessController::class, 'exportPdf'])->name('processes.pdf');
    Route::get('/processes/export/excel', [ProcessController::class, 'exportExcel'])->name('processes.excel');

    // Rutas de exportación para PurchasedProduct
    Route::get('/purchased-products/export/pdf', [PurchasedProductController::class, 'exportPdf'])->name('purchased-products.export.pdf');
    Route::get('/purchased-products/export/csv', [PurchasedProductController::class, 'exportCsv'])->name('purchased-products.export.csv');



    // Rutas de exportación para PurchasedOther
    Route::get('/purchased-others/export/pdf', [PurchasedOtherController::class, 'exportPdf'])->name('purchased-others.export.pdf');
    Route::get('/purchased-others/export/csv', [PurchasedOtherController::class, 'exportCsv'])->name('purchased-others.export.csv');

    // Rutas de exportación para ManualSales
    Route::get('/ManualSales/export/pdf', [ManualSalesController::class, 'exportPdf'])->name('ManualSales.export.pdf');
    Route::get('/ManualSales/export/excel', [ManualSalesController::class, 'exportExcel'])->name('ManualSales.export.excel');
    Route::get('/ManualSales/export/csv', [ManualSalesController::class, 'exportCsv'])->name('ManualSales.export.csv');
    Route::get('/ManualSales/receipt-pdf/{id}', [ManualSalesController::class, 'generateReceiptPdf'])->name('ManualSales.receipt.pdf');

    // Rutas de exportación para Diary
    Route::get('/diary/export/pdf', [DiaryController::class, 'exportPdf'])->name('diary.export.pdf');
    Route::get('/diary/export/excel', [DiaryController::class, 'exportExcel'])->name('diary.export.excel');

    // Rutas de exportación para General  
    Route::get('/general/export/pdf', [GeneralController::class, 'exportPdf'])->name('general.export.pdf');
    Route::get('/general/export/excel', [GeneralController::class, 'exportExcel'])->name('general.export.excel');

    Route::post('/electronic-sales/send', [ElectronicSalesController::class, 'sendInvoice'])->name('electronic-sales.send');
    Route::post('/ManualSales/anular', [ManualSalesController::class, 'anularRecibo'])->name('ManualSales.anular');
    Route::post('/cuotas/update-estado', [ManualSalesController::class, 'updateCuotaEstado'])->name('cuotas.update.estado');
    Route::post('/manual-sales/update-cuota-status', [ManualSalesController::class, 'updateCuotaStatus'])->name('ManualSales.updateCuotaStatus');
    Route::post('/guardar-pdf', [ElectronicSalesController::class, 'guardarPdf']);

    Route::get('permissions/by-role', [PermissionController::class, 'getByRole'])->name('Permissions.getByRole');
 
    Route::post('/processes/destroy-multiple', [ProcessController::class, 'destroyMultiple'])->name('Processes.destroyMultiple');

    Route::get('/ReportGeneral/content', [GeneralController::class, 'content'])->name('ReportGeneral.content');
    Route::get('/ReportDiary/content', [DiaryController::class, 'content'])->name('ReportDiary.content');
    Route::get('/ManualSales/content', [ManualSalesController::class, 'content'])->name('ManualSales.content');
    Route::get('/ManualSales/serie', [ManualSalesController::class, 'consultarSerie'])->name('ManualSales.serie');
    Route::get('/PurchasedProduct/content', [PurchasedProductController::class, 'content'])->name('PurchasedProduct.content');
    Route::get('/PurchasedOther/content', [PurchasedOtherController::class, 'content'])->name('PurchasedOther.content');
    Route::get('/controls/content', [ControlController::class, 'content'])->name('Controls.content');

    Route::get('Reports/diary', [DiaryController::class, 'ReportDiary'])->name('Reports.diary');
    Route::get('Reports/general', [GeneralController::class, 'ReportGeneral'])->name('Reports.general');
 
// Para mostrar un stock por ID
    Route::get('stock/{id}', [StockController::class, 'show'])->name('stock.show');
    
    // Rutas de exportación para Stock
    Route::get('stock/export/pdf', [StockController::class, 'exportPdf'])->name('stock.pdf');
    Route::get('stock/export/excel', [StockController::class, 'exportExcel'])->name('stock.excel');
    
    // Rutas de exportación para Historial de Stock
    Route::get('stock/historial/export/pdf', [StockController::class, 'exportHistorialPdf'])->name('stock.historial.pdf');
    Route::get('stock/historial/export/excel', [StockController::class, 'exportHistorialExcel'])->name('stock.historial.excel');
    
    // Rutas de exportación para Control de Insumos
    Route::get('controls/export/pdf', [ControlController::class, 'exportPdf'])->name('controls.pdf');
    Route::get('controls/export/excel', [ControlController::class, 'exportExcel'])->name('controls.excel');
    
    Route::patch('/control/{id}', [ControlController::class, 'update'])->name('Control.update');
    //Route::get('stock/{id}', [StockController::class, 'show'])->name('Stock.show');
    Route::get('/suppliers/ruc', [SupplierController::class, 'consultarRUC'])->name('consultar.ruc');
    Route::get('/customers/ruc', [CustomerController::class, 'consultarDNI'])->name('consultar.dni');
    Route::get('/customers/anexo', [CustomerController::class, 'consultarRucAnexo'])->name('consultar.anexo');
    Route::get('/customers/fiscal', [CustomerController::class, 'consultarDomicilioFiscalRuc'])->name('consultar.fiscal');
    Route::get('/customers/search-by-dni', [CustomerController::class, 'searchByDni'])->name('Customer.searchByDni');
    Route::get('/suppliers/search-by-ruc', [SupplierController::class, 'searchByRuc'])->name('Supplier.searchByRuc');
    Route::get('/control/id_product', [ControlController::class, 'getstock'])->name('consultar.stock');
    Route::get('/consultar/codeproducto', [ProductController::class, 'consultarCodeProducto'])->name('consultar.codeproducto');

    
    Route::get('stock/{id}/edit', [StockController::class, 'edit'])->name('Stock.edit');
    Route::post('stock/{id}', [StockController::class, 'update'])->name('Stock.update');

    Route::resource('Productos',ProductController::class);
    Route::resource('Usuarios',UserController::class);
    Route::resource('Proveedores',SupplierController::class);
    Route::resource('Stock',StockController::class);
    Route::resource('Controls',ControlController::class);
    Route::resource('PurchasedProduct',PurchasedProductController::class);
    Route::resource('PurchasedOther',PurchasedOtherController::class);
    Route::resource('ElectronicSales',ElectronicSalesController::class);    
    Route::resource('ManualSales',ManualSalesController::class);
    Route::resource('ReportDiary',DiaryController::class);
    Route::resource('ReportGeneral',GeneralController::class);
    Route::resource('Customer',CustomerController::class);
    Route::resource('Profile',ProfileController::class);
    Route::resource('Permissions',PermissionController::class);
    Route::resource('Processes',ProcessController::class);

  

    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');


});

Route::middleware(['guest'])->group(function(){

    Route::get('login',[AuthController::class,'login'])->name('auth.login');
    Route::post('login',[AuthController::class,'check'])->name('auth.check');
});
