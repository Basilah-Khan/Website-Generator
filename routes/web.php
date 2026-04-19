<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\WebsiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Chat Dashboard (Main Screen)
    Route::get('/dashboard', [\App\Http\Controllers\Web\ChatController::class, 'index'])->name('dashboard');
    Route::post('/chat/send', [\App\Http\Controllers\Web\ChatController::class, 'sendMessage'])->name('chat.send');

    // Websites
    Route::post('/websites', [WebsiteController::class, 'store'])->name('websites.store');
    Route::get('/websites/{website}/preview', [WebsiteController::class, 'preview'])->name('websites.preview');
    Route::get('/websites/{website}/download', [WebsiteController::class, 'download'])->name('websites.download');
});
