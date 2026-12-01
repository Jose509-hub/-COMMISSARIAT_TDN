<?php

namespace App\Http\Controllers;

use App\Models\Affaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PieceConvictionController extends Controller
{
    /**
     * Afficher le formulaire d'enregistrement d'une pièce.
     */
    public function create(Affaire $affaire)
    {
        if ($affaire->statut !== 'EN_COURS_INSTRUCTION') {
            return redirect()
                ->route('affaires.show', $affaire)
                ->with('error', 'Les pièces à conviction ne peuvent être ajoutées qu’à une affaire en cours d’instruction.');
        }

        $personnels = DB::table('personnels')
            ->select('id', 'nom', 'prenom', 'matricule', 'grade')
            ->orderBy('nom')
            ->get();

        return view('pieces-conviction.create', compact(
            'affaire',
            'personnels'
        ));
    }

    /**
     * Enregistrer une nouvelle pièce à conviction.
     */
    public function store(Request $request, Affaire $affaire)
    {
        if ($affaire->statut !== 'EN_COURS_INSTRUCTION') {
            return redirect()
                ->route('affaires.show', $affaire)
                ->with('error', 'Impossible d’ajouter une pièce : cette affaire n’est pas en cours d’instruction.');
        }

        $validated = $request->validate([
            'agent_saisie_id' => ['required', 'integer', 'exists:personnels,id'],
            'description' => ['required', 'string', 'min:5'],
            'emplacement' => ['required', 'string', 'max:255'],
            'date_saisie' => ['required', 'date', 'before_or_equal:now'],
        ], [
            'agent_saisie_id.required' => 'Veuillez sélectionner l’agent responsable de la saisie.',
            'agent_saisie_id.exists' => 'L’agent sélectionné est introuvable.',
            'description.required' => 'La description de la pièce est obligatoire.',
            'description.min' => 'La description doit contenir au moins 5 caractères.',
            'emplacement.required' => 'Veuillez préciser l’emplacement de conservation.',
            'date_saisie.required' => 'La date de saisie est obligatoire.',
            'date_saisie.before_or_equal' => 'La date de saisie ne peut pas être dans le futur.',
        ]);

        $piece = $affaire->piecesConviction()->create([
            'agent_saisie_id' => $validated['agent_saisie_id'],
            'code_scelle' => 'TEMP-' . Str::uuid(),
            'description' => $validated['description'],
            'emplacement' => $validated['emplacement'],
            'date_saisie' => $validated['date_saisie'],
        ]);

        $piece->update([
            'code_scelle' => sprintf(
                'SC-%d-%06d',
                now()->year,
                $piece->id
            ),
        ]);

        return redirect()
            ->route('affaires.show', $affaire)
            ->with('success', 'La pièce à conviction a été enregistrée avec succès.');
    }
}
