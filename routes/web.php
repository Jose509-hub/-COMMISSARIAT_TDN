<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuditlogController;
use App\Http\Controllers\CongeController;
use App\Http\Controllers\PersonnelController;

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

    //Gestion des congés
    Route::resource('conges', CongeController::class)->only(['index', 'create', 'store', 'update']);

    //Espace administrateur
    Route::middleware('role:Admin')->prefix('admin')->group(function () {
        Route::resource('personnels', PersonnelController::class);
        Route::get('/audit-logs', [AuditlogController::class, 'index'])->name('audit.index');
    });
});
