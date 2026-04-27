<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminCarController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Models\Car;
use App\Models\ContactMessage;

Route::get('/', function () {
    $cars = Car::all();
    return view('welcome', compact('cars'));
});

Route::get('/showroom', function () {
    $cars = Car::all();
    return view('showroom', compact('cars'));
});

Route::get('/cars', fn() => view('cars'));
Route::get('/contact', fn() => view('contact'));
Route::get('/login', fn() => view('login'));
Route::get('/register', fn() => view('register'));
Route::get('/sedandetail', fn() => view('sedandetail'));

Route::get('/checkout', [CheckoutController::class, 'index']);
Route::post('/checkout', [CheckoutController::class, 'store']);


Route::get('/success', function () {
    return view('success');
});


Route::get('/details/{id}', [CarController::class, 'details']);


Route::get('/payment', function () {
    return view('payment');
});


Route::get('/build/{id}', [CarController::class, 'build']);
Route::post('/order', [CarController::class, 'order']);

Route::post('/contact', [ContactController::class, 'store']);


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/show', fn() => view('profile.show'))->name('profile.show');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::prefix('admin')->group(function () {
    // Admin Login Routes (public)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
        Route::post('/login', [AdminController::class, 'login'])->name('admin.login.store');
    });

    // Admin Dashboard and Management (protected with IsAdmin middleware)
    Route::middleware(['auth', 'is_admin'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

        // Cars Management
        Route::get('/cars', [AdminCarController::class, 'index']);
        Route::get('/cars/create', [AdminCarController::class, 'create']);
        Route::post('/cars/store', [AdminCarController::class, 'store']);

        // Messages Management
        Route::get('/messages', [AdminController::class, 'messages'])->name('admin.messages');
    });
});

Route::get('/showroom', [CarController::class, 'index']);
Route::get('/details/{id}', [CarController::class, 'details']);
Route::get('/build/{id}', [CarController::class, 'build']);

require __DIR__.'/auth.php';
