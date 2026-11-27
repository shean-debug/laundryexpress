
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Route Login dan Register
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

// Route Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Route khusus Admin
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // CRUD Layanan
        Route::resource('/services', ServiceController::class);
    });

// Route Admin dan Kasir
Route::middleware(['auth', 'kasir'])->group(function () {

    // Pemesanan Laundry
    Route::get('/pemesanan', [OrderController::class, 'create'])
        ->name('orders.create');

    Route::post('/pemesanan', [OrderController::class, 'store'])
        ->name('orders.store');

    // Rekap Transaksi
    Route::get('/transaksi', [OrderController::class, 'index'])
        ->name('orders.index');

    // Detail Transaksi
    Route::get('/transaksi/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

    // Update Status Transaksi
    Route::patch('/transaksi/{order}/status', [OrderController::class, 'updateStatus'])
        ->name('orders.updateStatus');
});
