<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MedicamentController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\FournisseurController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/', function () {
    return redirect()->route('medicaments.index');
});

Route::middleware('auth')->group(function () {
    Route::resource('medicaments', MedicamentController::class);
    Route::resource('categories', CategorieController::class)->only(['index', 'store', 'destroy']);
    Route::resource('fournisseurs', FournisseurController::class)->only(['index', 'store', 'destroy']);
});

require __DIR__.'/auth.php';

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('medicaments', MedicamentController::class);
    Route::resource('categories', CategorieController::class)->only(['index', 'store', 'destroy']);
    Route::resource('fournisseurs', FournisseurController::class)->only(['index', 'store', 'destroy']);
});