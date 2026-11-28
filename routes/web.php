<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

//Redirection de la racine vers le login
Route::get('/', fn () => redirect()->route('login'));

//Routes accessibles aux visiteurs non connectés
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

//Routes protegees (Utilisateur connectes seulement)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    //Espace administrateur
    Route::middleware('role:Admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/test', fn () => 'Bienvenue dans l\'espace Admin')->name('test');
    });
});
