<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GoogleController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/lamaran', [HomeController::class, 'lamaranSaya'])->name('lamaran');
Route::get('/lamaranDetail', [HomeController::class, 'lamaranDetail'])->name('lamaranDetail');
Route::get('/applyNow', [HomeController::class, 'applyLamaran'])->name('applyNow');

// AUTH
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/superadmin/dashboard', fn () => view('superadmin.dashboard'))
        ->name('superadmin.dashboard');
});

Route::middleware(['auth', 'role:admin_usaha'])->group(function () {
    Route::get('/admin-usaha/dashboard', fn () => view('admin_usaha.dashboard'))
        ->name('admin_usaha.dashboard');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->name('google.login');

Route::get('/auth/google/callback', [GoogleController::class, 'callback']);    
Route::get('/dashboard', [HomeController::class, 'loginComplete'])
    ->middleware('auth')
    ->name('dashboard');