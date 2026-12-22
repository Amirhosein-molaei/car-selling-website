<?php

use App\Http\Controllers\Admin\CarController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\MotorcycleController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PostImageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// ADMIN ROUTES
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', fn () => view('admin.index'))->name('dashboard');
    Route::resource('company', CompanyController::class);
    Route::resource('country', CountryController::class);
    Route::resource('car', CarController::class);
    Route::resource('motorcycle', MotorcycleController::class);
    Route::resource('post', PostController::class)->except(['create', 'store', 'edit', 'update']);
    Route::post('post/{post}/approve', [PostController::class, 'approve'])->name('post.approve');
    Route::post('post/{post}/disapprove', [PostController::class, 'disapprove'])->name('post.disapprove');
    Route::get('post/{post}/images', [PostImageController::class, 'index'])->name('post.images');
    Route::delete('post-image/{postImage}', [PostImageController::class, 'destroy'])->name('post-image.destroy');
    Route::resource('menu', MenuController::class);
    Route::resource('setting', SettingController::class);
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
