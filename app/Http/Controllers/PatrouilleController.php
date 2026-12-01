<?php

namespace App\Http\Controllers;

use App\Models\Equipement;
use App\Models\Patrouille;
use App\Models\Personnel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class PatrouilleController extends Controller
{
    public function index()
    {
        $patrouilles = Patrouille::with(['personnels', 'equipements', 'commissaire'])->latest('date_heure_debut')->get();
        return view('patrouilles.index', compact('patrouilles'));
    }

    public function create()
    {
        $personnels = Personnel::whereHas('user', fn ($q) => $q->where('est_actif', true))
            ->whereDoesntHave('conges', function ($query) {
                $query->where('statut', 'VALIDE')
                      ->whereDate('date_debut', '<=', today())
                      ->whereDate('date_fin', '>=', today());
            })
            ->orderBy('nom')
            ->get();

        $equipements = Equipement::where('etat', 'OPERATIONNEL')
            ->orderBy('categorie')
            ->orderBy('code_equipement')
            ->get();

        return view('patrouilles.create', compact('personnels', 'equipements'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero_mission' => ['required', 'string', 'max:50', 'unique:patrouilles,numero_mission'],
            'secteur' => ['required', 'string', 'max:120'],
            'date_heure_debut' => ['required', 'date'],
            'date_heure_fin' => ['required', 'date', 'after:date_heure_debut'],
            'equipements' => ['nullable', 'array'],
            'equipements.*' => ['exists:equipements,id'],
            'personnels' => ['required', 'array', 'min:2'],
            'personnels.*' => ['exists:personnels,id'],
            'rapport' => ['nullable', 'string', 'max:1000'],
        ]);

        $patrouille = Patrouille::create([
            'numero_mission' => $validated['numero_mission'],
            'commissaire_id' => Auth::user()->personnel->id,
            'secteur' => $validated['secteur'],
            'date_heure_debut' => $validated['date_heure_debut'],
            'date_heure_fin' => $validated['date_heure_fin'],
            'statut' => 'EN_COURS',
            'rapport' => $validated['rapport'] ?? null,
        ]);

        $patrouille->personnels()->sync($validated['personnels']);
        $patrouille->equipements()->sync($validated['equipements'] ?? []);

        return redirect()->route('patrouilles.index')
            ->with('success', 'Patrouille lancée avec succès.');
    }

    public function update(Request $request, Patrouille $patrouille)
    {
        $validated = $request->validate([
            'statut' => ['required', Rule::in(['PLANIFIEE', 'EN_COURS', 'TERMINEE'])],
            'rapport' => ['nullable', 'string', 'max:1000'],
        ]);

        $patrouille->update([
            'statut' => $validated['statut'],
            'date_heure_fin' => $validated['statut'] === 'TERMINEE' ? now() : $patrouille->date_heure_fin,
            'rapport' => $validated['rapport'] ?? $patrouille->rapport,
        ]);

        return back()->with('success', 'Patrouille mise à jour.');
    
    }
}
