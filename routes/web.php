<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\productsController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\SuppliersController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\InvoicesController;
use App\Http\Controllers\CompaniesController;
use App\Http\Controllers\CajaController;
use App\Http\Controllers\MovimientoCajaController;
use App\Http\Controllers\CajaAperturaCierreController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\FingerprintController;
use App\Http\Controllers\WebAuthnController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PermissionsController;
use Illuminate\Support\Facades\Route;
use App\Models\products;
use App\Models\categories;
use App\Models\customers;
use App\Models\invoices;
use App\Models\suppliers;
use App\Models\companies;
use App\Models\reports;
use App\Models\User;

// ─── Root: redirect to dashboard (auth required) or login ────────────
Route::get('/', function () {
    return redirect()->route('login');
});

// ─── Factura virtual pública (QR) ─────────────────────────────────────
Route::get('/facturas/publico/{factura}', [FacturaController::class, 'publico'])->name('facturas.publico');

// ─── Dashboard ───────────────────────────────────────────────────────
Route::get('/dashboard', function () {
    $user = auth()->user();

    // Cajero va directo a la caja
    if ($user->isCajero()) {
        return redirect()->route('caja.index');
    }
    
    // Counts
    $counts = [
        'products' => products::when(!$user->isAdmin() && $user->company_id, fn($q) => $q->where('company_id', $user->company_id))->count(),
        'categories' => categories::count(),
        'customers' => customers::count(),
        'invoices' => invoices::count(),
        'suppliers' => suppliers::count(),
        'companies' => companies::when(!$user->isAdmin() && $user->company_id, fn($q) => $q->where('id', $user->company_id))->count(),
        'reports' => reports::count(),
        'users' => User::count(),
    ];

    // Recent items
    $recentProducts = products::when(!$user->isAdmin() && $user->company_id, fn($q) => $q->where('company_id', $user->company_id))->latest()->take(5)->get();
    $recentInvoices = invoices::latest()->take(5)->get();
    $recentCustomers = customers::latest()->take(5)->get();

    if ($user->role === 'admin') {
        return view('admin.dashboard', compact('counts', 'recentProducts', 'recentInvoices', 'recentCustomers'));
    } elseif ($user->role === 'empresa') {
        return view('empresa.dashboard', compact('counts', 'recentProducts', 'recentInvoices'));
    } else {
        return view('usuario.dashboard', compact('counts', 'recentProducts'));
    }
})->middleware(['auth', 'verified'])->name('dashboard');

// ─── Authenticated Routes ────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ─── Módulo Caja (admin y cajero) ────────────────────────────────────────
    Route::middleware('role:admin,cajero')->group(function () {
        Route::get('/caja', [CajaController::class, 'index'])->name('caja.index');
        Route::post('/caja', [CajaController::class, 'store'])->name('caja.store');
    });

    // ─── Módulo de Movimientos de Caja (admin y cajero) ──────────────────────
    Route::middleware('role:admin,cajero')->group(function () {
        Route::get('/movimientos-caja', [MovimientoCajaController::class, 'index'])->name('movimientos-caja.index');
        Route::post('/movimientos-caja', [MovimientoCajaController::class, 'store'])->name('movimientos-caja.store');
        Route::put('/movimientos-caja/{movimiento}/anular', [MovimientoCajaController::class, 'anular'])->name('movimientos-caja.anular');
    });

    // ─── Módulo de Apertura y Cierre de Caja (admin y cajero) ────────────────
    Route::middleware('role:admin,cajero')->group(function () {
        Route::get('/apertura-cierre-caja', [CajaAperturaCierreController::class, 'index'])->name('apertura-cierre-caja.index');
        Route::post('/apertura-cierre-caja/abrir', [CajaAperturaCierreController::class, 'abrir'])->name('apertura-cierre-caja.abrir');
        Route::post('/apertura-cierre-caja/cerrar/{caja}', [CajaAperturaCierreController::class, 'cerrar'])->name('apertura-cierre-caja.cerrar');

        Route::get('/huella/status', [FingerprintController::class, 'status'])->name('huella.status');
        Route::post('/huella/register', [FingerprintController::class, 'register'])->name('huella.register');
        Route::post('/huella/verify', [FingerprintController::class, 'verify'])->name('huella.verify');

        // ─── WebAuthn (Windows Hello / ASUS VIVOBOOK) ───────────────────
        Route::prefix('webauthn')->name('webauthn.')->group(function () {
            Route::get('/status', [WebAuthnController::class, 'status'])->name('status');
            Route::get('/attestation/options', [WebAuthnController::class, 'attestationOptions'])->name('attestation.options');
            Route::post('/attestation/result', [WebAuthnController::class, 'attestationResult'])->name('attestation.result');
            Route::get('/assertion/options', [WebAuthnController::class, 'assertionOptions'])->name('assertion.options');
            Route::post('/assertion/result', [WebAuthnController::class, 'assertionResult'])->name('assertion.result');
            Route::delete('/credentials', [WebAuthnController::class, 'deleteCredentials'])->name('credentials.delete');
        });
    });

    // ─── Módulo de Facturas (admin y cajero) ──────────────────────────────────
    Route::middleware('role:admin,cajero')->group(function () {
        Route::get('/facturas', [FacturaController::class, 'index'])->name('facturas.index');
        Route::get('/facturas/{factura}', [FacturaController::class, 'show'])->name('facturas.show');
        Route::post('/facturas/generar/{venta}', [FacturaController::class, 'generarDesdeVenta'])->name('facturas.generar');
        Route::put('/facturas/{factura}/anular', [FacturaController::class, 'anular'])->name('facturas.anular');
        Route::get('/facturas/buscar/{codigo}', [FacturaController::class, 'buscarPorCodigo'])->name('facturas.buscar');
        Route::get('/facturas/api/{codigo}', [FacturaController::class, 'apiBuscar'])->name('facturas.api');
        Route::get('/notas-credito', [FacturaController::class, 'notasCredito'])->name('notas-credito.index');
    });

    // ─── CRUD Resources ──────────────────────────────────────────────────────
    // Products: admin puede todo | empresa solo crear | usuario solo leer
    Route::middleware(['admin.readonly', 'company.createonly'])->group(function () {
        Route::get('/products/labels', [productsController::class, 'labels'])->name('products.labels');
        Route::resource('products', productsController::class);
    });

    // Resto de recursos: admin puede todo | usuario solo leer
    Route::middleware('admin.readonly')->group(function () {
        Route::resource('persons',    PersonController::class);
        Route::resource('suppliers',  SuppliersController::class);
        Route::resource('customers',  CustomersController::class);
        Route::resource('reports',    ReportsController::class);
        Route::resource('categories', CategoriesController::class);
        Route::resource('invoices',   InvoicesController::class);
    });

    // Empresas: admin todo | empresa puede editar SOLO la suya
    Route::middleware('company.owner')->group(function () {
        Route::resource('companies', CompaniesController::class);
    });
});

// ─── Admin Only Routes ──────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Users management (solo admin puede ver lista, editar y asignar roles)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // ─── Permisos / Trabajadores ────────────────────────────────────────────
    Route::prefix('permissions')->name('permissions.')->group(function () {
        Route::get('/', [PermissionsController::class, 'index'])->name('index');
        Route::get('/create', [PermissionsController::class, 'create'])->name('create');
        Route::post('/', [PermissionsController::class, 'store'])->name('store');
        Route::get('/{permission}/edit', [PermissionsController::class, 'edit'])->name('edit');
        Route::put('/{permission}', [PermissionsController::class, 'update'])->name('update');
        Route::delete('/{permission}', [PermissionsController::class, 'destroy'])->name('destroy');

        // Matriz de permisos (Trabajadores)
        Route::get('/matrix', [PermissionsController::class, 'matrix'])->name('matrix');
        Route::post('/bulk-update', [PermissionsController::class, 'bulkUpdate'])->name('bulkUpdate');
    });
    
    // Future admin-only routes go here
});

require __DIR__.'/auth.php';
