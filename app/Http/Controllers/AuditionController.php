<?php

namespace App\Http\Controllers;

use App\Models\Affaire;
use App\Models\Personne;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuditionController extends Controller
{
    /**
     * Afficher le formulaire de création d'une audition.
     */
    public function create(Affaire $affaire)
    {
        if ($affaire->statut !== 'EN_COURS_INSTRUCTION') {
            return redirect()
                ->route('affaires.show', $affaire)
                ->with('error', 'Les auditions ne peuvent être ajoutées qu’à une affaire en cours d’instruction.');
        }

        $personnes = Personne::orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $personnels = DB::table('personnels')
            ->select('id', 'nom', 'prenom', 'matricule', 'grade')
            ->orderBy('nom')
            ->get();

        return view('auditions.create', compact(
            'affaire',
            'personnes',
            'personnels'
        ));
    }

    /**
     * Enregistrer une nouvelle audition.
     */
    public function store(Request $request, Affaire $affaire)
    {
        if ($affaire->statut !== 'EN_COURS_INSTRUCTION') {
            return redirect()
                ->route('affaires.show', $affaire)
                ->with('error', 'Impossible d’ajouter une audition : cette affaire n’est pas en cours d’instruction.');
        }

        $validated = $request->validate([
            'personne_id' => ['required', 'integer', 'exists:personnes,id'],
            'policier_id' => ['required', 'integer', 'exists:personnels,id'],
            'date_audition' => ['required', 'date'],
            'qualite_personne' => ['required', 'in:VICTIME,TEMOIN,SUSPECT'],
            'compte_rendu' => ['required', 'string', 'min:10'],
        ], [
            'personne_id.required' => 'Veuillez sélectionner la personne à auditionner.',
            'personne_id.exists' => 'La personne sélectionnée est introuvable.',
            'policier_id.required' => 'Veuillez sélectionner le policier responsable.',
            'policier_id.exists' => 'Le policier sélectionné est introuvable.',
            'date_audition.required' => 'La date de l’audition est obligatoire.',
            'qualite.required' => 'Veuillez préciser la qualité de la personne.',
            'qualite.in' => 'La qualité doit être victime, témoin ou suspect.',
            'compte_rendu.required' => 'Le compte rendu de l’audition est obligatoire.',
            'compte_rendu.min' => 'Le compte rendu doit contenir au moins 10 caractères.',
        ]);

        $affaire->auditions()->create($validated);

        return redirect()
            ->route('affaires.show', $affaire)
            ->with('success', 'L’audition a été enregistrée avec succès.');
    }
}
