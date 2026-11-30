<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\Conge;
use Carbon\Carbon;


class CongeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        if (in_array($user->role, ['Commissaire', 'Admin'], true)) {
            $conges = Conge::with(['personnel', 'valideur'])->latest()->get();
        } else {
            $conges = Conge::with(['personnel', 'valideur'])->latest()->get();
        }

        return view('conges.index', compact('conges'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $soldeActuel = Auth::user()->personnel->solde_conges;
        return view('conges.create', compact('soldeActuel'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_debut' => ['required', 'date', 'after_or_equal:today'],
            'date_fin' => ['required', 'date', 'after_or_equal:date_debut'],
            'motif' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $personnel = Auth::user()->personnel;

        $debut = Carbon::parse($validated['date_debut']);
        $fin = Carbon::parse($validated['date_fin']);
        $nombreJours = $debut->diffInDays($fin) + 1;

        if ($personnel->solde_conges < $nombreJours) {
            return back()
                ->withErrors(['date_fin' => "Solde insuffisant ({$personnel->solde_conges} jours disponibles pour {$nombreJours} jours demandés)."])
                ->withInput();
        }

        Conge::create([
            'personnel_id' => $personnel->id,
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
            'motif' => $validated['motif'],
            'statut' => 'EN_ATTENTE',
        ]);

        return redirect()->route('conges.index')
            ->with('success', "Demande de congé ({$nombreJours} jours) soumise avec succès.");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Conge $conge)
    {
        abort_if(Auth::user()->role !== 'Commissaire', 403, 'Seul le Commissaire peut traiter les congés.');
        abort_if($conge->statut !== 'EN_ATTENTE', 400, 'Cette demande a déjà été traitée.');

        $validated = $request->validate([
            'statut' => ['required', Rule::in(['VALIDE', 'REFUSE'])],
            'motif_refus' => ['required_if:statut,REFUSE', 'nullable', 'string', 'max:500'],
        ]);

        $commissaire = Auth::user()->personnel;

        DB::transaction(function () use ($validated, $conge, $commissaire) {
            if ($validated['statut'] === 'VALIDE') {
                $jours = $conge->date_debut->diffInDays($conge->date_fin) + 1;

                if ($conge->personnel->solde_conges < $jours) {
                    abort(422, 'Le solde de congés de cet agent est désormais insuffisant.');
                }

                $conge->personnel->decrement('solde_conges', $jours);
            }

            $conge->update([
                'statut' => $validated['statut'],
                'valide_par' => $commissaire->id,
                'motif_refus' => $validated['statut'] === 'REFUSE' ? $validated['motif_refus'] : null,
            ]);
        });

        return redirect()->route('conges.index')
            ->with('success', 'La décision sur le congé a bien été enregistrée.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
