<?php

use App\Http\Controllers\AffaireController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuditionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CongeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipementController;
use App\Http\Controllers\GardeAVueController;
use App\Http\Controllers\PatrouilleController;
use App\Http\Controllers\PersonneController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\PieceConvictionController;
use App\Http\Controllers\PlainteController;
use App\Http\Controllers\RecipisseController;
use App\Http\Controllers\TransfertController;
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

    // =========================================================
    // 1. PROFIL, AUTHENTIFICATION & TABLEAU DE BORD (Tous rôles)
    // =========================================================
    Route::get('/profil/mot-de-passe', [AuthController::class, 'showChangePassword'])->name('password.edit');
    Route::put('/profil/mot-de-passe', [AuthController::class, 'updatePassword'])->name('password.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // =========================================================
    // 2. ESPACE ADMINISTRATEUR STRICT (Admin uniquement)
    // =========================================================
    Route::middleware('role:Admin')->prefix('admin')->group(function () {
        Route::resource('personnels', PersonnelController::class);
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
    });

    // =========================================================
    // 3. RESSOURCES HUMAINES & LOGISTIQUE TERRAIN
    // =========================================================
    // Congés (demande par tout agent ; validation contrôlée dans CongeController)
    Route::resource('conges', CongeController::class)->only(['index', 'create', 'store', 'update']);

    // Création, édition, attribution d'équipements et lancement de patrouilles (Responsables)
    Route::middleware('role:Admin,Commissaire,Policier')->group(function () {
        Route::get('equipements/create', [EquipementController::class, 'create'])->name('equipements.create');
        Route::post('equipements', [EquipementController::class, 'store'])->name('equipements.store');
        Route::get('equipements/{equipement}/edit', [EquipementController::class, 'edit'])->name('equipements.edit');
        Route::put('equipements/{equipement}', [EquipementController::class, 'update'])->name('equipements.update');
        Route::post('equipements/{equipement}/attribuer', [EquipementController::class, 'attribuer'])->name('equipements.attribuer');
        Route::post('attributions/{attribution}/retourner', [EquipementController::class, 'retourner'])->name('attributions.retourner');

        Route::get('patrouilles/create', [PatrouilleController::class, 'create'])->name('patrouilles.create');
        Route::post('patrouilles', [PatrouilleController::class, 'store'])->name('patrouilles.store');
    });

    // Consultation équipements & patrouilles + rapport de clôture (Tous rôles)
    Route::get('equipements', [EquipementController::class, 'index'])->name('equipements.index');
    Route::get('equipements/{equipement}', [EquipementController::class, 'show'])->name('equipements.show');
    Route::get('patrouilles', [PatrouilleController::class, 'index'])->name('patrouilles.index');
    Route::put('patrouilles/{patrouille}', [PatrouilleController::class, 'update'])->name('patrouilles.update');

    // =========================================================
    // 4. ACCUEIL JUDICIAIRE : CITOYENS & PLAINTES (Tous rôles)
    // =========================================================
    Route::resource('personnes', PersonneController::class);
    Route::resource('plaintes', PlainteController::class);

    // Témoins, Avenants & Récépissé PDF
    Route::post('/plaintes/{plainte}/temoins', [PlainteController::class, 'ajouterTemoin'])->name('plaintes.temoins.ajouter');
    Route::delete('/plaintes/{plainte}/temoins/{personne}', [PlainteController::class, 'supprimerTemoin'])->name('plaintes.temoins.supprimer');
    Route::put('/plaintes/{plainte}/temoins/{personne}', [PlainteController::class, 'modifierDeposition'])->name('plaintes.temoins.modifier');
    Route::post('/plaintes/{plainte}/avenants', [PlainteController::class, 'ajouterAvenant'])->name('plaintes.avenants.ajouter');
    Route::delete('/plaintes/{plainte}/avenants/{avenant}', [PlainteController::class, 'supprimerAvenant'])->name('plaintes.avenants.supprimer');
    Route::get('/plaintes/{plainte}/recipisse', [RecipisseController::class, 'generer'])->name('plaintes.recipisse');

    // =========================================================
    // 5. INSTRUCTION JUDICIAIRE, GAV, TRANSFERTS & EXPORTS
    //    (Réservés aux OPJ Policier, Commissaire et Admin)
    // =========================================================
    Route::middleware('role:Admin,Commissaire,Policier')->group(function () {
        // Exports Excel
        Route::get('/exports/plaintes', [DashboardController::class, 'exportPlaintes'])->name('exports.plaintes');
        Route::get('/exports/affaires', [DashboardController::class, 'exportAffaires'])->name('exports.affaires');

        // Validation et mise en instruction des plaintes
        Route::patch('/plaintes/{plainte}/valider', [PlainteController::class, 'valider'])->name('plaintes.valider');
        Route::patch('/plaintes/{plainte}/instruction', [PlainteController::class, 'mettreEnInstruction'])->name('plaintes.instruction');

        // Affaires, Auditions & Pièces à conviction
        Route::resource('affaires', AffaireController::class);
        Route::patch('/affaires/{affaire}/instruction', [AffaireController::class, 'mettreEnInstruction'])->name('affaires.instruction');
        Route::patch('/affaires/{affaire}/finaliser', [AffaireController::class, 'finaliser'])->name('affaires.finaliser');
        Route::get('/affaires/{affaire}/auditions/create', [AuditionController::class, 'create'])->name('affaires.auditions.create');
        Route::post('/affaires/{affaire}/auditions', [AuditionController::class, 'store'])->name('affaires.auditions.store');
        Route::get('/affaires/{affaire}/pieces-conviction/create', [PieceConvictionController::class, 'create'])->name('affaires.pieces.create');
        Route::post('/affaires/{affaire}/pieces-conviction', [PieceConvictionController::class, 'store'])->name('affaires.pieces.store');

        // Gardes à vue
        Route::get('/garde-a-vues', [GardeAVueController::class, 'index'])->name('garde-a-vues.index');
        Route::get('/garde-a-vues/create', [GardeAVueController::class, 'create'])->name('garde-a-vues.create');
        Route::post('/garde-a-vues', [GardeAVueController::class, 'store'])->name('garde-a-vues.store');
        Route::get('/garde-a-vues/{gardeAVue}', [GardeAVueController::class, 'show'])->name('garde-a-vues.show');
        Route::patch('/garde-a-vues/{gardeAVue}/statut', [GardeAVueController::class, 'changerStatut'])->name('garde-a-vues.statut');

        // Transferts
        Route::get('/transferts', [TransfertController::class, 'index'])->name('transferts.index');
        Route::get('/transferts/create', [TransfertController::class, 'create'])->name('transferts.create');
        Route::post('/transferts', [TransfertController::class, 'store'])->name('transferts.store');
        Route::get('/transferts/{transfert}', [TransfertController::class, 'show'])->name('transferts.show');
        Route::patch('/transferts/{transfert}/statut', [TransfertController::class, 'changerStatut'])->name('transferts.statut');
        Route::get('/transferts/{transfert}/ordre-pdf', [TransfertController::class, 'ordrePdf'])->name('transferts.ordre-pdf');
    });
});
