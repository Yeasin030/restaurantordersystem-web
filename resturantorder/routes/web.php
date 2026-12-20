<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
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
Route::get('/reservation', function () {
    return Inertia::render('Reservation');
});
Route::get('/chefs', function () {
    return Inertia::render('Chefs');
});
Route::get('/reviews', function () {
    return Inertia::render('Reviews');
});

Route::middleware('auth')->get('/dashboard', [ProfileController::class, 'edit'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
