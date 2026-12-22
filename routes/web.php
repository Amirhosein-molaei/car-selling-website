<?php

use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// ADMIN ROUTES
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', fn () => view('admin.index'))->name('dashboard');
    Route::resource('company', CompanyController::class);
});


Route::get('/', function () {
    return redirect()->route('admin.company.index');
});

Route::get('/c', function () {
    return view('company.create');
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
