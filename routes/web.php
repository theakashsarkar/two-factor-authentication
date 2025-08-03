<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Middleware\TwoFactorMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', TwoFactorMiddleware::class])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//Route::middleware(['auth', TwoFactorMiddleware::class])->group(function () {
//    Route::get('verify/resend',[TwoFactorController::class, 'resend'])->name('verify.resend');
//    Route::resource('verify', TwoFactorController::class)->only(['index', 'store']);
//});

Route::get('verify', [TwoFactorController::class, 'verify'])->name('verify');

require __DIR__.'/auth.php';
