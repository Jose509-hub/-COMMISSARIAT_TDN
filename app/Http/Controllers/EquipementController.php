<?php

namespace App\Http\Controllers;

use App\Models\AttributionEquipement;
use App\Models\Equipement;
use App\Models\Personnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EquipementController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipement::query();

        if ($request->filled('categorie')) {
            $query->where('categorie', $request->categorie);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $equipements = $query->latest()->get();

        return view('equipements.index', compact('equipements'));
    }

    public function create()
    {
        return view('equipements.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code_equipement' => ['required', 'string', 'max:50', 'unique:equipements,code_equipement'],
            'categorie' => ['required', Rule::in(['ARME', 'VEHICULE', 'RADIO', 'AUTRE'])],
            'numero_serie_ou_plaque' => ['required', 'string', 'max:80', 'unique:equipements,numero_serie_ou_plaque'],
            'kilometrage_actuel' => ['nullable', 'integer', 'min:0'],
            'etat' => ['required', Rule::in(['OPERATIONNEL', 'EN_MAINTENANCE', 'HORS_SERVICE'])],
        ]);

        Equipement::create([
            'code_equipement' => $validated['code_equipement'],
            'categorie' => $validated['categorie'],
            'numero_serie_ou_plaque' => $validated['numero_serie_ou_plaque'],
            'kilometrage_actuel' => $validated['kilometrage_actuel'] ?? 0,
            'etat' => $validated['etat'],
            'statut' => 'DISPONIBLE',
        ]);

        return redirect()->route('equipements.index')
            ->with('success', 'Équipement ajouté à l\'inventaire.');
    }

    public function show(Equipement $equipement)
    {
        $equipement->load(['attributions.personnel']);
        $personnels = Personnel::orderBy('nom')->get();

        return view('equipements.show', compact('equipement', 'personnels'));
    }

    public function edit(Equipement $equipement)
    {
        return view('equipements.edit', compact('equipement'));
    }

    public function update(Request $request, Equipement $equipement)
    {
       $validated = $request->validate([
            'code_equipement' => ['required', 'string', 'max:50', Rule::unique('equipements', 'code_equipement')->ignore($equipement->id)],
            'categorie' => ['required', Rule::in(['VEHICULE', 'ARME', 'RADIO', 'AUTRE'])],
            'numero_serie_ou_plaque' => ['required', 'string', 'max:80', Rule::unique('equipements', 'numero_serie_ou_plaque')->ignore($equipement->id)],
            'kilometrage_actuel' => ['nullable', 'integer', 'min:0'],
            'etat' => ['required', Rule::in(['OPERATIONNEL', 'EN_MAINTENANCE', 'HORS_SERVICE'])],
        ]);

        $equipement->update([
            'code_equipement' => $validated['code_equipement'],
            'categorie' => $validated['categorie'],
            'numero_serie_ou_plaque' => $validated['numero_serie_ou_plaque'],
            'kilometrage_actuel' => $validated['categorie'] === 'VEHICULE'
                ? ($validated['kilometrage_actuel'] ?? $equipement->kilometrage_actuel ?? 0)
                : null,
            'etat' => $validated['etat'],
        ]);

        return redirect()->route('equipements.index')
            ->with('success', 'Équipement mis à jour.');
    }

    public function attribuer(Request $request, Equipement $equipement)
    {
        abort_if($equipement->statut !== 'DISPONIBLE' || $equipement->etat !== 'OPERATIONNEL', 422, 'Équipement indisponible ou non opérationnel.');

        $validated = $request->validate([
            'personnel_id' => ['required', 'exists:personnels,id'],
            'observation_retour' => ['nullable', 'string', 'max:300'],
        ]);

        DB::transaction(function () use ($validated, $equipement) {
            AttributionEquipement::create([
                'equipement_id' => $equipement->id,
                'personnel_id' => $validated['personnel_id'],
                'date_sortie' => now(),
                'kilometrage_depart' => $equipement->kilometrage_actuel,
                'observation_retour' => $validated['observation_retour'] ?? null,
            ]);

            $equipement->update(['statut' => 'ATTRIBUE']);
        });

        return back()->with('success', 'Équipement attribué avec succès.');
    }

    public function retourner(Request $request, AttributionEquipement $attribution)
    {
        if (! is_null($attribution->date_retour)) {
            return back()->with('error', 'Cette attribution est déjà clôturée.');
        }

        $equipement = $attribution->equipement;
        $kmMin = $attribution->kilometrage_depart ?? 0;

        $rules = [
            'etat_retour' => ['required', Rule::in(['OPERATIONNEL', 'EN_MAINTENANCE', 'HORS_SERVICE'])],
            'observation_retour' => ['nullable', 'string', 'max:255'],
            'kilometrage_retour' => $equipement->categorie === 'VEHICULE'
                ? ['required', 'integer', 'gte:' . $kmMin]
                : ['nullable', 'integer'],
        ];

        $validated = $request->validate($rules);

        DB::transaction(function () use ($attribution, $equipement, $validated) {
            $attribution->update([
                'date_retour' => now(),
                'kilometrage_retour' => $equipement->categorie === 'VEHICULE' ? $validated['kilometrage_retour'] : null,
                'observation_retour' => $validated['observation_retour'] ?? $attribution->observation_retour,
            ]);

            $equipement->update([
                'statut' => 'DISPONIBLE',
                'etat' => $validated['etat_retour'],
                'kilometrage_actuel' => $equipement->categorie === 'VEHICULE'
                    ? $validated['kilometrage_retour']
                    : $equipement->kilometrage_actuel,
            ]);
        });

        return back()->with('success', 'Retour de l\'équipement enregistré.');
    }
}
