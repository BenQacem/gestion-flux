<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', function () {
    return redirect('/');
})->name('login');

Route::get('/register', function () {
    return redirect('/');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
     Route::resource('services', \App\Http\Controllers\ServiceController::class);
});
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('dossiers', \App\Http\Controllers\DossierController::class);

    Route::get('/admin', function () {
        return view('admin.dashboard');
    });
});
Route::middleware(['auth'])->group(function () {
//   
});
Route::middleware(['auth','admin'])->prefix('admin')->group(function () {
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
});
Route::resource('users', UserController::class)->only(['index','store','update','destroy']);

require __DIR__.'/auth.php';
