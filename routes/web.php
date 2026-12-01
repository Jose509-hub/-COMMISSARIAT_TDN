<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CongeController;
use App\Http\Controllers\EquipementController;
use App\Http\Controllers\PatrouilleController;
use App\Http\Controllers\PersonnelController;
use Illuminate\Support\Facades\Route;

// Redirection de la racine vers le login
Route::get('/', fn () => redirect()->route('login'));

// Routes accessibles aux visiteurs non connectés
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Routes protégées (Utilisateurs connectés seulement)
Route::middleware('auth')->group(function () {
    Route::get('/profil/mot-de-passe', [AuthController::class, 'showChangePassword'])->name('password.edit');
    Route::put('/profil/mot-de-passe', [AuthController::class, 'updatePassword'])->name('password.update');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Gestion des congés
    Route::resource('conges', CongeController::class)->only(['index', 'create', 'store', 'update']);

    // Espace Administrateur
    Route::middleware('role:Admin')->prefix('admin')->group(function () {
        Route::resource('personnels', PersonnelController::class);
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
    });

    // Logistique : Ajout, modification, attribution et retour (réservés aux responsables)
    Route::middleware('role:Admin,Commissaire,Policier')->group(function () {
        Route::get('equipements/create', [EquipementController::class, 'create'])->name('equipements.create');
        Route::post('equipements', [EquipementController::class, 'store'])->name('equipements.store');
        Route::get('equipements/{equipement}/edit', [EquipementController::class, 'edit'])->name('equipements.edit');
        Route::put('equipements/{equipement}', [EquipementController::class, 'update'])->name('equipements.update');
        Route::post('equipements/{equipement}/attribuer', [EquipementController::class, 'attribuer'])->name('equipements.attribuer');
        Route::post('attributions/{attribution}/retourner', [EquipementController::class, 'retourner'])->name('attributions.retourner');
    });

    // Consultation de l'inventaire (tous les rôles connectés)
    Route::get('equipements', [EquipementController::class, 'index'])->name('equipements.index');
    Route::get('equipements/{equipement}', [EquipementController::class, 'show'])->name('equipements.show');

    // Consultation et clôture/rapport de patrouille (tous les rôles connectés)
    Route::get('patrouilles', [PatrouilleController::class, 'index'])->name('patrouilles.index');
    Route::put('patrouilles/{patrouille}', [PatrouilleController::class, 'update'])->name('patrouilles.update');

    // Création et planification d'une patrouille (réservées aux responsables)
    Route::middleware('role:Admin,Commissaire,Policier')->group(function () {
    Route::get('patrouilles/create', [PatrouilleController::class, 'create'])->name('patrouilles.create');
    Route::post('patrouilles', [PatrouilleController::class, 'store'])->name('patrouilles.store');
    });

});
