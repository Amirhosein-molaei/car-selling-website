<?php

use App\Http\Controllers\Admin\CarController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\MotorcycleController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PostImageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SupportController as AdminSupportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPostController;
use App\Http\Controllers\SupportController;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ADMIN ROUTES
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin', 'admin.deletes'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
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

    // Support conversations: list, reply, finish and reopen.
    Route::get('support', [AdminSupportController::class, 'index'])->name('support.index');
    Route::get('support/{conversation}', [AdminSupportController::class, 'show'])->name('support.show');
    Route::post('support/{conversation}/reply', [AdminSupportController::class, 'reply'])->name('support.reply');
    Route::post('support/{conversation}/finish', [AdminSupportController::class, 'finish'])->name('support.finish');

    // Users and permissions: super admins manage admins, the owner manages super admins.
    Route::middleware('superadmin')->group(function () {
        Route::get('user', [UserController::class, 'index'])->name('user.index');
        Route::post('user/{user}/admin/give', [UserController::class, 'giveAdmin'])->name('user.give-admin');
        Route::post('user/{user}/admin/take', [UserController::class, 'removeAdmin'])->name('user.remove-admin');
    });
    Route::middleware('owner')->group(function () {
        Route::post('user/{user}/super-admin/give', [UserController::class, 'giveSuperAdmin'])->name('user.give-super-admin');
        Route::post('user/{user}/super-admin/take', [UserController::class, 'removeSuperAdmin'])->name('user.remove-super-admin');
    });
});

Route::get('/', function () {
    if (Auth::check() && Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    $featuredPosts = Post::query()
        ->where('status', Post::STATUS_APPROVED)
        ->where('vehicle_type', Post::TYPE_CAR)
        ->with(['images', 'car', 'company'])
        ->latest()
        ->take(8)
        ->get();

    $motorcyclePosts = Post::query()
        ->where('status', Post::STATUS_APPROVED)
        ->where('vehicle_type', Post::TYPE_MOTORCYCLE)
        ->with(['images', 'car', 'company'])
        ->latest()
        ->take(4)
        ->get();

    $favoriteIds = Auth::check()
        ? Auth::user()->favorites()->pluck('posts.id')->all()
        : [];

    return view('home.index', compact('featuredPosts', 'motorcyclePosts', 'favoriteIds'));
})->name('home');

// Public posts list and details.
Route::get('/cars', [PublicPostController::class, 'index'])->name('home.cars');
Route::get('/cars/{post}', [PublicPostController::class, 'show'])->name('home.car');
Route::get('/motorcycles', [PublicPostController::class, 'motorcycles'])->name('home.motorcycles');
Route::get('/motorcycles/{post}', [PublicPostController::class, 'show'])->name('home.motorcycle');

// Public favorite toggle. Guests are sent to the login page by the auth middleware.
Route::post('/favorites/{post}', [ProfileController::class, 'toggleFavorite'])
    ->middleware('auth')
    ->name('favorites.toggle');

// Support chat: messages for the support team. Logged in users only.
Route::middleware('auth')->prefix('support')->name('support.')->group(function () {
    Route::get('/', [SupportController::class, 'chat'])->name('chat');
    Route::get('messages', [SupportController::class, 'messages'])->name('messages');
    Route::post('messages', [SupportController::class, 'store'])->name('messages.store');
    Route::get('attachments/{message}', [SupportController::class, 'attachment'])->name('attachment');
});

Route::get('/c', function () {
    return view('company.create');
});

// User dashboard. Guests get a 404 page from the dashboard.auth middleware.
Route::middleware('dashboard.auth')->prefix('dashboard')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('dashboard');
    Route::patch('profile', [ProfileController::class, 'update'])->name('dashboard.profile.update');
    Route::get('cars', [ProfileController::class, 'cars'])->name('dashboard.cars');
    Route::get('cars/create', [ProfileController::class, 'carCreate'])->name('dashboard.car-create');
    Route::post('cars', [ProfileController::class, 'carStore'])->name('dashboard.car-store');
    Route::get('cars/{post}/edit', [ProfileController::class, 'carEdit'])->name('dashboard.car-edit');
    Route::patch('cars/{post}', [ProfileController::class, 'carUpdate'])->name('dashboard.car-update');
    Route::delete('cars/{post}', [ProfileController::class, 'carDestroy'])->name('dashboard.car-destroy');
    Route::get('cars/{post}', [ProfileController::class, 'car'])->name('dashboard.car');
    Route::get('favorites', [ProfileController::class, 'favorites'])->name('dashboard.favorites');
    Route::post('favorites/{post}', [ProfileController::class, 'toggleFavorite'])->name('dashboard.favorite.toggle');
    Route::get('messages', [ProfileController::class, 'messages'])->name('dashboard.messages');
    Route::delete('messages/{conversation}', [ProfileController::class, 'destroyConversation'])->name('dashboard.messages.destroy');
});

require __DIR__.'/auth.php';

// Render the custom 404 page inside the web middleware (so the header knows the user).
Route::fallback(function () {
    abort(404);
});
