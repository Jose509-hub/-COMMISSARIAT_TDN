<?php

namespace App\Http\Controllers;

use App\Models\Affaire;
use App\Models\GardeAVue;
use App\Models\Personne;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class GardeAVueController extends Controller
{
    /**
     * Afficher la liste des gardes à vue.
     */
    public function index(Request $request)
    {
        $query = GardeAVue::with([
            'affaire',
            'suspect',
            'policier'
        ])->latest();

        if ($request->filled('recherche')) {
            $recherche = $request->recherche;

            $query->where(function ($q) use ($recherche) {
                $q->where('numero_ecrou', 'like', "%{$recherche}%")
                    ->orWhere('numero_cellule', 'like', "%{$recherche}%")
                    ->orWhereHas('suspect', function ($personne) use ($recherche) {
                        $personne->where('nom', 'like', "%{$recherche}%")
                            ->orWhere('prenom', 'like', "%{$recherche}%");
                    });
            });
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $gardesAVue = $query->paginate(10)->withQueryString();

        foreach ($gardesAVue as $gardeAVue) {
            $gardeAVue->alerte = $this->determinerAlerte($gardeAVue);
        }

        return view('garde-a-vues.index', compact('gardesAVue'));
    }

    /**
     * Afficher le formulaire d'enregistrement.
     */
    public function create()
    {
        $affaires = Affaire::where('statut', 'EN_COURS_INSTRUCTION')
            ->orderBy('numero_affaire')
            ->get();

        $personnes = Personne::whereNotExists(function ($query) {
            $query->select(DB::raw(1))
                ->from('garde_a_vues')
                ->whereColumn('garde_a_vues.suspect_id', 'personnes.id')
                ->where('garde_a_vues.statut', 'EN_GAV');
        })
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $policiers = DB::table('personnels')
            ->select('id', 'nom', 'prenom', 'matricule', 'grade')
            ->orderBy('nom')
            ->get();

        return view('garde-a-vues.create', compact(
            'affaires',
            'personnes',
            'policiers'
        ));
    }

    /**
     * Enregistrer une nouvelle garde à vue.
     */
    public function store(Request $request)
    {
       $validated = $request->validate([
            'affaire_id' => ['required', 'exists:affaires,id'],
            'suspect_id' => [
                'required',
                'integer',
                'exists:personnes,id',
                function ($attribute, $value, $fail) {
                    $dejaEnGAV = DB::table('garde_a_vues')
                        ->where('suspect_id', $value)
                        ->where('statut', 'EN_GAV')
                        ->exists();

                    if ($dejaEnGAV) {
                        $fail('Cette personne possède déjà une garde à vue en cours.');
                    }
                },
            ],
            'policier_id' => ['required', 'exists:personnels,id'],
            'date_heure_debut' => [
                'required',
                'date',
                'before_or_equal:now'
            ],
            'motif' => ['required', 'string', 'max:255'],
            'inventaire_fouille' => ['nullable', 'string'],
            'numero_cellule' => ['required', 'string', 'max:255'],
            'droits_notifies' => ['required', 'accepted'],

        ], [
            'droits_notifies.required' => 'Vous devez confirmer la notification des droits légaux du suspect.',
            'droits_notifies.accepted' => 'La notification des droits légaux est obligatoire avant de valider la garde à vue.',
        ]);

        $affaire = Affaire::findOrFail($validated['affaire_id']);

        if ($affaire->statut !== 'EN_COURS_INSTRUCTION') {
            throw ValidationException::withMessages([
                'affaire_id' => 'La garde à vue doit être liée à une affaire en cours d’instruction.',
            ]);
        }

        $debut = Carbon::parse($validated['date_heure_debut']);

        $finLegale = $debut->copy()->addHours(48);

        $gardeAVue = DB::transaction(function () use (
            $validated,
            $debut,
            $finLegale
        ) {
            $gardeAVue = GardeAVue::create([
                'numero_ecrou' => 'TEMP-' . Str::uuid(),
                'affaire_id' => $validated['affaire_id'],
                'suspect_id' => $validated['suspect_id'],
                'policier_id' => $validated['policier_id'],
                'date_heure_debut' => $debut,
                'date_heure_fin_legale' => $finLegale,
                'motif' => $validated['motif'],
                'droits_notifies' => true,
                'inventaire_fouille' => $validated['inventaire_fouille'] ?? null,
                'numero_cellule' => $validated['numero_cellule'],
                'statut' => 'EN_GAV',
            ]);

            $numeroEcrou = sprintf(
                'GAV-%d-%06d',
                $debut->year,
                $gardeAVue->id
            );

            $gardeAVue->update([
                'numero_ecrou' => $numeroEcrou,
            ]);

            return $gardeAVue;
        });

        return redirect()
            ->route('garde-a-vues.show', $gardeAVue)
            ->with('success', 'La garde à vue a été enregistrée avec succès.');
    }

    /**
     * Afficher les détails d'une garde à vue.
     */
    public function show(GardeAVue $gardeAVue)
    {
        $gardeAVue->load([
            'affaire',
            'suspect',
            'policier'
        ]);

        $gardeAVue->alerte = $this->determinerAlerte($gardeAVue);

        return view('garde-a-vues.show', compact('gardeAVue'));
    }

    /**
     * Modifier le statut d'une garde à vue.
     */
    public function changerStatut(Request $request, GardeAVue $gardeAVue)
    {
        $validated = $request->validate([
            'statut' => [
                'required',
                'in:LIBERE,DEFERE_PARQUET,DETENTION_PROVISOIRE'
            ],
        ]);

        if ($gardeAVue->statut !== 'EN_GAV') {
            return redirect()
                ->route('garde-a-vues.show', $gardeAVue)
                ->with('error', 'Cette garde à vue n’est plus active.');
        }

        $gardeAVue->update([
            'statut' => $validated['statut'],
        ]);

        return redirect()
            ->route('garde-a-vues.show', $gardeAVue)
            ->with('success', 'Le statut de la garde à vue a été mis à jour.');
    }

    /**
    * Déterminer le niveau d'alerte d'une garde à vue.
    */
    private function determinerAlerte(GardeAVue $gardeAVue)
    {
        if ($gardeAVue->statut !== 'EN_GAV') {
            return null;
        }

        $debut = Carbon::parse($gardeAVue->date_heure_debut);

        $maintenant = now();

        if ($maintenant->greaterThanOrEqualTo($debut->copy()->addHours(48))) {
            return [
                'niveau' => 'DEPASSE',
                'message' => 'Délai légal de 48 heures atteint ou dépassé.',
                'couleur' => 'danger',
            ];
        }

        if ($maintenant->greaterThanOrEqualTo($debut->copy()->addHours(44))) {
            return [
                'niveau' => 'CRITIQUE',
                'message' => 'Attention : délai légal presque atteint (44 heures).',
                'couleur' => 'danger',
            ];
        }

        if ($maintenant->greaterThanOrEqualTo($debut->copy()->addHours(36))) {
            return [
                'niveau' => 'ATTENTION',
                'message' => 'Attention : échéance légale proche (36 heures).',
                'couleur' => 'warning',
            ];
        }

        return null;
    }
}
