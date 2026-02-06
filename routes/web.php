<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\RepairController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Response;

// GRUPO 1: RUTAS PÚBLICAS (Solo para invitados)
// El middleware 'guest' (también nativo) impide que alguien logueado vea el login de nuevo.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// GRUPO 2: RUTAS PROTEGIDAS (Requieren Login)
// Usamos 'auth' (nativo) para verificar login.
Route::middleware('auth')->group(function () {

    // Dashboard, Logout, etc...
    Route::get('/dashboard', function () { return view('dashboard'); })->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // --- ZONA ADMINISTRATIVA ---
    // 2. Aquí agregamos el recurso de empleados
    Route::middleware('role:administrador')->group(function () {
        
        // Esto crea automáticamente las rutas: index, create, store, edit, update, destroy
        Route::resource('employees', EmployeeController::class);
        
        
    });
    Route::middleware('role:administrador,vendedor,tecnico')->group(function () {
        Route::resource('customers', CustomerController::class);
        Route::resource('suppliers', SupplierController::class);

        Route::resource('purchases', PurchaseController::class);
        Route::resource('sales', SaleController::class);
        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::get('/inventory/{id}', [InventoryController::class, 'show'])->name('inventory.show');
        Route::resource('devices', DeviceController::class);
        Route::get('/api/customers/search-details', [DeviceController::class, 'searchCustomers'])->name('api.customers.search_details');
        Route::resource('repairs', RepairController::class);
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/api/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('api.dashboard.chart');
    
    // --- AGREGA ESTA LÍNEA ---
        Route::patch('/repairs/{id}/status', [RepairController::class, 'updateStatus'])->name('repairs.update-status');

        // Ruta AJAX: Obtener modelos según el fabricante
        Route::get('/manufacturers/{id}/models', [DeviceController::class, 'getModelsByManufacturer']);

        // Ruta especial para crear producto "al vuelo" (AJAX)
        Route::post('/products/quick-store', [ProductController::class, 'storeQuick'])->name('products.quick_store');
        Route::get('/api/services/search', [RepairController::class, 'searchServices'])->name('api.services.search');

        // RUTAS AJAX PARA SELECT2
        Route::get('/api/customers/search', [SaleController::class, 'searchCustomers'])->name('api.customers.search');
        Route::get('/api/products/search', [SaleController::class, 'searchProducts'])->name('api.products.search');
        Route::get('/api/product-brands/search', [ProductController::class, 'searchBrands'])->name('api.product_brands.search');
        Route::get('/api/product-types/search', [ProductController::class, 'searchTypes'])->name('api.product_types.search');
        // Rutas AJAX para sugerencias en Dispositivos
        Route::get('/api/manufacturers/search', [DeviceController::class, 'searchManufacturers'])->name('api.manufacturers.search');
        Route::get('/api/models/search', [DeviceController::class, 'searchModels'])->name('api.models.search');
        Route::get('/api/devices/search', [App\Http\Controllers\DeviceController::class, 'searchDevices'])->name('api.devices.search');
    });

    // ... Otras zonas (Ventas, Taller) ...

});

// Redirección por defecto: Si entran a la raíz, mándalos al login
Route::get('/', function () {
    return redirect()->route('login');
});