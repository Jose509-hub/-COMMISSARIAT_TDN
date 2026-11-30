<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonneController;
use App\Http\Controllers\PlainteController;
use App\Http\Controllers\RecipisseController;
use App\Http\Controllers\AffaireController;
use App\Http\Controllers\GardeAVueController;
use App\Http\Controllers\TransfertController;
use App\Http\Controllers\AuditionController;
use App\Http\Controllers\PieceConvictionController;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('personnes', PersonneController::class);
Route::resource('plaintes', PlainteController::class);


/*temion*/
Route::post('/plaintes/{plainte}/temoins', [PlainteController::class, 'ajouterTemoin'])
    ->name('plaintes.temoins.ajouter');
Route::delete('/plaintes/{plainte}/temoins/{personne}', [PlainteController::class, 'supprimerTemoin'])
    ->name('plaintes.temoins.supprimer');
Route::put('/plaintes/{plainte}/temoins/{personne}', [PlainteController::class, 'modifierDeposition'])
    ->name('plaintes.temoins.modifier');

/* avenant*/
Route::post('/plaintes/{plainte}/avenants', [PlainteController::class, 'ajouterAvenant'])
    ->name('plaintes.avenants.ajouter');
Route::delete('/plaintes/{plainte}/avenants/{avenant}', [PlainteController::class, 'supprimerAvenant'])
    ->name('plaintes.avenants.supprimer');

/* valider plainte*/
Route::patch('/plaintes/{plainte}/valider', [PlainteController::class, 'valider'])
    ->name('plaintes.valider');

/* en cours d'instruction*/
Route::patch('/plaintes/{plainte}/instruction', [PlainteController::class, 'mettreEnInstruction'])
    ->name('plaintes.instruction');

Route::get(
    '/plaintes/{plainte}/recipisse',
    [RecipisseController::class, 'generer']
)->name('plaintes.recipisse');

Route::resource('affaires', AffaireController::class);

// Passage d'une affaire en instruction
Route::patch(
    '/affaires/{affaire}/instruction',
    [AffaireController::class, 'mettreEnInstruction']
)->name('affaires.instruction');

// Transmission ou clôture d'une affaire
Route::patch(
    '/affaires/{affaire}/finaliser',
    [AffaireController::class, 'finaliser']
)->name('affaires.finaliser');

// Gestion des gardes à vue
Route::get('/garde-a-vues', [GardeAVueController::class, 'index'])
    ->name('garde-a-vues.index');
Route::get('/garde-a-vues/create', [GardeAVueController::class, 'create'])
    ->name('garde-a-vues.create');
Route::post('/garde-a-vues', [GardeAVueController::class, 'store'])
    ->name('garde-a-vues.store');
Route::get('/garde-a-vues/{gardeAVue}', [GardeAVueController::class, 'show'])
    ->name('garde-a-vues.show');
Route::patch('/garde-a-vues/{gardeAVue}/statut', [GardeAVueController::class, 'changerStatut'])
    ->name('garde-a-vues.statut');

// Gestion des transferts
Route::get('/transferts', [TransfertController::class, 'index'])
    ->name('transferts.index');
Route::get('/transferts/create', [TransfertController::class, 'create'])
    ->name('transferts.create');
Route::post('/transferts', [TransfertController::class, 'store'])
    ->name('transferts.store');
Route::get('/transferts/{transfert}', [TransfertController::class, 'show'])
    ->name('transferts.show');
Route::patch(
    '/transferts/{transfert}/statut',
    [TransfertController::class, 'changerStatut']
)->name('transferts.statut');
Route::get('/transferts/{transfert}/ordre-pdf', [TransfertController::class, 'ordrePdf'])
    ->name('transferts.ordre-pdf');
    
// Gestion des auditions
Route::get(
    '/affaires/{affaire}/auditions/create',
    [AuditionController::class, 'create']
)->name('affaires.auditions.create');
Route::post(
    '/affaires/{affaire}/auditions',
    [AuditionController::class, 'store']
)->name('affaires.auditions.store');

// Gestion des pièces à conviction
Route::get(
    '/affaires/{affaire}/pieces-conviction/create',
    [PieceConvictionController::class, 'create']
)->name('affaires.pieces.create');
Route::post(
    '/affaires/{affaire}/pieces-conviction',
    [PieceConvictionController::class, 'store']
)->name('affaires.pieces.store');