<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\InventoryController as AdminInventoryController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\OrderLineController as AdminOrderLineController;
use App\Http\Controllers\Admin\TableController as AdminTableController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Kitchen\DashboardController as KitchenDashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderStatusController;
use App\Http\Controllers\ProfileController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


Route::get('/', function () {
    return Inertia::render('Home');
});
Route::get('/menu', function () {
    return Inertia::render('Menu');
});
Route::get('/checkout', function () {
    return Inertia::render('Checkout');
});
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/reservation', function () {
    return Inertia::render('Reservation');
});
Route::get('/chefs', function () {
    return Inertia::render('Chefs');
});
Route::get('/reviews', function () {
    return Inertia::render('Reviews');
});

Route::middleware('auth')->get('/dashboard', function (Request $request) {
    return match ($request->user()->role) {
        User::ROLE_OWNER, User::ROLE_MANAGER => redirect()->route('admin.dashboard'),
        User::ROLE_KITCHEN => redirect()->route('kitchen.dashboard'),
        User::ROLE_WAITER, User::ROLE_CASHIER => redirect('/'),
        default => redirect('/'),
    };
})->name('dashboard');

Route::middleware('auth:web,customers')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth:web', 'role:owner,manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/tables', [AdminTableController::class, 'index'])->name('tables.index');
    Route::post('/tables', [AdminTableController::class, 'store'])->name('tables.store');
    Route::patch('/tables/{table}', [AdminTableController::class, 'update'])->name('tables.update');
    Route::delete('/tables/{table}', [AdminTableController::class, 'destroy'])->name('tables.destroy');
    Route::get('/orders', [AdminOrderLineController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [OrderStatusController::class, 'update'])->name('orders.status');
    Route::get('/menu', [AdminMenuController::class, 'index'])->name('menu.index');
    Route::post('/menu', [AdminMenuController::class, 'store'])->name('menu.store');
    Route::get('/menu/create', [AdminMenuController::class, 'create'])
    ->name('menu.create');
    Route::patch('/menu/{item}', [AdminMenuController::class, 'update'])->name('menu.update');
    Route::delete('/menu/{item}', [AdminMenuController::class, 'destroy'])->name('menu.destroy');
    Route::get('/inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory', [AdminInventoryController::class, 'store'])->name('inventory.store');
    Route::patch('/inventory/{ingredient}/stock', [AdminInventoryController::class, 'adjust'])->name('inventory.adjust');
    Route::patch('/inventory/{ingredient}/threshold', [AdminInventoryController::class, 'updateThreshold'])->name('inventory.threshold');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
});

Route::middleware(['auth:web', 'role:kitchen'])->prefix('kitchen')->name('kitchen.')->group(function () {
    Route::get('/dashboard', [KitchenDashboardController::class, 'index'])->name('dashboard');
    Route::patch('/orders/{order}/status', [OrderStatusController::class, 'update'])->name('orders.status');
});

require __DIR__.'/auth.php';
