<?php

namespace App\Http\Controllers;

use App\Models\Affaire;
use App\Models\Plainte;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AffaireController extends Controller
{
    /**
     * Afficher la liste des affaires.
     */
    public function index(Request $request)
    {
        $query = Affaire::with(['enqueteur', 'commissaire'])
            ->latest();

        if ($request->filled('recherche')) {
            $recherche = $request->recherche;

            $query->where(function ($q) use ($recherche) {
                $q->where('numero_affaire', 'like', "%{$recherche}%")
                    ->orWhere('titre', 'like', "%{$recherche}%")
                    ->orWhere('qualification_penale', 'like', "%{$recherche}%");
            });
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $affaires = $query->paginate(10)->withQueryString();

        return view('affaires.index', compact('affaires'));
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create()
    {
        $personnels = DB::table('personnels')
            ->select('id', 'nom', 'prenom', 'matricule', 'grade')
            ->orderBy('nom')
            ->get();

        $commissaires = DB::table('personnels')
            ->join('users', 'personnels.user_id', '=', 'users.id')
            ->where('users.role', 'Commissaire')
            ->select(
                'personnels.id',
                'personnels.nom',
                'personnels.prenom',
                'personnels.matricule',
                'personnels.grade'
            )
            ->orderBy('personnels.nom')
            ->get();

        $plaintes = Plainte::with('victime')
            ->whereIn('statut', ['ENREGISTREE', 'EN_COURS_INSTRUCTION'])
            ->whereNotNull('numero_pv')
            ->latest()
            ->get();

        return view('affaires.create', compact('personnels', 'commissaires', 'plaintes'));
    }

    /**
     * Enregistrer une nouvelle affaire.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'enqueteur_id' => ['required', 'exists:personnels,id'],
            'commissaire_id' => [
                'required',
                'integer',
                function ($attribute, $value, $fail) {
                    $estCommissaire = DB::table('personnels')
                        ->join('users', 'personnels.user_id', '=', 'users.id')
                        ->where('personnels.id', $value)
                        ->where('users.role', 'Commissaire')
                        ->exists();

                    if (!$estCommissaire) {
                        $fail('Le personnel sélectionné doit avoir le rôle Commissaire.');
                    }
                },
            ],
            'titre' => ['required', 'string', 'max:255'],
            'qualification_penale' => ['required', 'string', 'max:255'],
            'plaintes' => ['required', 'array', 'min:1'],
            'plaintes.*' => ['integer', 'distinct', 'exists:plaintes,id'],
        ],[
            'plaintes.required' => 'Vous devez sélectionner au moins une plainte pour créer une affaire.',
            'plaintes.array' => 'La sélection des plaintes est invalide.',
            'plaintes.min' => 'Une affaire doit être associée à au moins une plainte.',
            'commissaire_id.required' => 'Vous devez sélectionner un commissaire responsable.',
            'commissaire_id.exists' => 'Le commissaire sélectionné est invalide.',
        ]);

        $plaintesIds = $validated['plaintes'] ?? [];

        $this->verifierPlaintesEnregistrables($plaintesIds);

        $affaire = DB::transaction(function () use ($validated, $plaintesIds) {

            $affaire = Affaire::create([
                'numero_affaire' => 'TEMP-' . Str::uuid(),
                'enqueteur_id' => $validated['enqueteur_id'],
                'commissaire_id' => $validated['commissaire_id'] ?? null,
                'titre' => $validated['titre'],
                'qualification_penale' => $validated['qualification_penale'],
                'date_ouverture' => now(),
                'statut' => 'OUVERTE',
            ]);

            $numero = sprintf(
                'AFF-%d-%06d',
                now()->year,
                $affaire->id
            );

            $affaire->update([
                'numero_affaire' => $numero,
            ]);

            if (!empty($plaintesIds)) {

                // Associer les plaintes à l'affaire.
                $affaire->plaintes()->sync($plaintesIds);

                // Faire passer les plaintes enregistrées en instruction.
                Plainte::whereIn('id', $plaintesIds)
                    ->where('statut', 'ENREGISTREE')
                    ->update([
                        'statut' => 'EN_COURS_INSTRUCTION',
                    ]);
            }

            return $affaire;
        });

        return redirect()
            ->route('affaires.show', $affaire)
            ->with('success', 'L’affaire a été créée avec succès.');
    }

    /**
     * Afficher les détails d'une affaire.
     */
    public function show(string $id)
    {
        $affaire = Affaire::with([
            'enqueteur',
            'commissaire',

            // Plaintes associées
            'plaintes.victime',

            // Auditions
            'auditions.personne',
            'auditions.policier',

            // Pièces à conviction
            'piecesConviction.agentSaisie',

            // Gardes à vue
            'gardesAVue.suspect',
            'gardesAVue.policier',

        ])->findOrFail($id);

        return view('affaires.show', compact('affaire'));
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(string $id)
    {
        $affaire = Affaire::with('plaintes')->findOrFail($id);

        if ($affaire->statut !== 'OUVERTE') {
            return redirect()
                ->route('affaires.show', $affaire)
                ->with('error', 'Cette affaire ne peut plus être modifiée.');
        }

        $commissaires = DB::table('personnels')
            ->join('users', 'personnels.user_id', '=', 'users.id')
            ->where('users.role', 'Commissaire')
            ->select(
                'personnels.id',
                'personnels.nom',
                'personnels.prenom',
                'personnels.matricule',
                'personnels.grade'
            )
            ->orderBy('personnels.nom')
            ->get();

        $plaintes = Plainte::with('victime')
            ->whereIn('statut', ['ENREGISTREE', 'EN_COURS_INSTRUCTION'])
            ->whereNotNull('numero_pv')
            ->latest()
            ->get();

        $personnels = DB::table('personnels')
            ->select('id', 'nom', 'prenom', 'matricule', 'grade')
            ->orderBy('nom')
            ->get();

        return view('affaires.edit', compact('affaire', 'commissaires', 'plaintes', 'personnels'));
    }

    /**
     * Mettre à jour une affaire.
     */
    public function update(Request $request, string $id)
    {
        $affaire = Affaire::findOrFail($id);

        if ($affaire->statut !== 'OUVERTE') {
            return redirect()
                ->route('affaires.show', $affaire)
                ->with('error', 'Cette affaire ne peut plus être modifiée.');
        }

        $validated = $request->validate([
            'enqueteur_id' => ['required', 'exists:personnels,id'],
            'commissaire_id' => [
                'required',
                'integer',
                function ($attribute, $value, $fail) {
                    $estCommissaire = DB::table('personnels')
                        ->join('users', 'personnels.user_id', '=', 'users.id')
                        ->where('personnels.id', $value)
                        ->where('users.role', 'Commissaire')
                        ->exists();

                    if (!$estCommissaire) {
                        $fail('Le personnel sélectionné doit avoir le rôle Commissaire.');
                    }
                },
            ],
            'titre' => ['required', 'string', 'max:255'],
            'qualification_penale' => ['required', 'string', 'max:255'],
            'plaintes' => ['required', 'array', 'min:1'],
            'plaintes.*' => ['integer', 'distinct', 'exists:plaintes,id'],
        ],[
            'commissaire_id.required' => 'Vous devez sélectionner un commissaire responsable.',
            'commissaire_id.exists' => 'Le commissaire sélectionné est invalide.',
        ]);

        $plaintesIds = $validated['plaintes'] ?? [];

        $this->verifierPlaintesEnregistrables($plaintesIds);

        DB::transaction(function () use ($affaire, $validated, $plaintesIds) {
            $affaire->update([
                'enqueteur_id' => $validated['enqueteur_id'],
                'commissaire_id' => $validated['commissaire_id'],
                'titre' => $validated['titre'],
                'qualification_penale' => $validated['qualification_penale'],
            ]);

            // Mettre à jour les plaintes associées.
            $affaire->plaintes()->sync($plaintesIds);

            // Mettre en instruction les nouvelles plaintes encore enregistrées.
            Plainte::whereIn('id', $plaintesIds)
                ->where('statut', 'ENREGISTREE')
                ->update([
                    'statut' => 'EN_COURS_INSTRUCTION',
                ]);
        });

        return redirect()
            ->route('affaires.show', $affaire)
            ->with('success', 'L’affaire a été modifiée avec succès.');
    }

    /**
     * Supprimer une affaire encore ouverte.
     */
    public function destroy(string $id)
    {
        $affaire = Affaire::findOrFail($id);

        if ($affaire->statut !== 'OUVERTE') {
            return redirect()
                ->route('affaires.show', $affaire)
                ->with('error', 'Seules les affaires ouvertes peuvent être supprimées.');
        }

        $aDesAuditions = $affaire->auditions()->exists();
        $aDesPieces = $affaire->piecesConviction()->exists();

        if ($aDesAuditions || $aDesPieces) {
            return redirect()
                ->route('affaires.show', $affaire)
                ->with(
                    'error',
                    'Cette affaire ne peut pas être supprimée, car elle contient des auditions ou des pièces à conviction.'
                );
        }

        $affaire->delete();

        return redirect()
            ->route('affaires.index')
            ->with('success', 'L’affaire a été supprimée avec succès.');
    }

    /**
     * Mettre une affaire en cours d'instruction.
     */
    public function mettreEnInstruction(Affaire $affaire)
    {
        if ($affaire->statut !== 'OUVERTE') {
            return redirect()
                ->route('affaires.show', $affaire)
                ->with('error', 'Cette affaire ne peut pas passer en instruction.');
        }

        $affaire->update([
            'statut' => 'EN_COURS_INSTRUCTION',
        ]);

        return redirect()
            ->route('affaires.show', $affaire)
            ->with('success', 'L’affaire est maintenant en cours d’instruction.');
    }

    /**
     * Transmettre une affaire au parquet ou la clôturer.
     */
    public function finaliser(Request $request, Affaire $affaire)
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:TRANSMISE_PARQUET,CLOTUREE'],
            'note_cloture' => ['required', 'string', 'min:10'],
        ]);

        if ($affaire->statut !== 'EN_COURS_INSTRUCTION') {
            return redirect()
                ->route('affaires.show', $affaire)
                ->with('error', 'Seules les affaires en cours d’instruction peuvent être finalisées.');
        }

        if (!$affaire->commissaire_id) {
            return redirect()
                ->route('affaires.show', $affaire)
                ->with('error', 'Un commissaire doit être associé à cette affaire.');
        }

        // Une garde à vue active empêche la clôture.
        if ($validated['decision'] === 'CLOTUREE') {
            $gardeActive = DB::table('garde_a_vues')
                ->where('affaire_id', $affaire->id)
                ->where('statut', 'EN_GAV')
                ->exists();

            if ($gardeActive) {
                return redirect()
                    ->route('affaires.show', $affaire)
                    ->with('error', 'Impossible de clôturer cette affaire : une garde à vue est encore active.');
            }
        }

        $affaire->update([
            'statut' => $validated['decision'],
            'note_cloture' => $validated['note_cloture'],
        ]);

        return redirect()
            ->route('affaires.show', $affaire)
            ->with('success', $validated['decision'] === 'CLOTUREE'
                ? 'L’affaire a été clôturée.'
                : 'L’affaire a été transmise au parquet.');
    }

    /**
     * Vérifier que les plaintes sélectionnées sont officiellement enregistrées.
     */
    private function verifierPlaintesEnregistrables(array $plaintesIds): void
    {
        if (empty($plaintesIds)) {
            return;
        }

        $nombreValide = Plainte::whereIn('id', $plaintesIds)
            ->whereIn('statut', ['ENREGISTREE', 'EN_COURS_INSTRUCTION'])
            ->whereNotNull('numero_pv')
            ->count();

        if ($nombreValide !== count($plaintesIds)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'plaintes' => 'Une ou plusieurs plaintes sélectionnées ne sont pas officiellement enregistrées.',
            ]);
        }
    }
}
