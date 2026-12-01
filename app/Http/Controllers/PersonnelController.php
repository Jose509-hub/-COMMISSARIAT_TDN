<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Affectation;
use App\Models\Personnel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;


class PersonnelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personnels = Personnel::with(['user', 'affectations'])->latest()->get();
        return view('personnels.index', compact('personnels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('personnels.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // Champs User
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', Password::min(12)->mixedCase()->numbers()->symbols()],
            'role' => ['required', Rule::in(['Admin', 'Commissaire', 'Policier', 'Agent'])],

            // Champs Personnel
            'matricule' => ['required', 'string', 'regex:/^PNH-[A-Z0-9]{3,4}-\d{3,4}$/', 'unique:personnels,matricule'],
            'nom' => ['required', 'string', 'min:2', 'max:50'],
            'prenom' => ['required', 'string', 'min:2', 'max:50'],
            'sexe' => ['required', Rule::in(['M', 'F'])],
            'date_naissance' => ['required', 'date', 'before:today'],
            'grade' => ['required', 'string', 'max:50'],
            'adresse' => ['required', 'string', 'max:150'],
            'telephone' => ['required', 'regex:/^(?:\+509\s?)?[2349]\d{3}[\s-]?\d{4}$/'],
            'solde_conges' => ['required', 'integer', 'min:0'],

            // Champs première Affectation
            'unite_ou_service' => ['required', 'string', 'max:100'],
            'poste' => ['required', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'est_actif' => true,
            ]);

            $personnel = Personnel::create([
                'user_id' => $user->id,
                'matricule' => $validated['matricule'],
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'sexe' => $validated['sexe'],
                'date_naissance' => $validated['date_naissance'],
                'grade' => $validated['grade'],
                'adresse' => $validated['adresse'],
                'telephone' => $validated['telephone'],
                'solde_conges' => $validated['solde_conges'],
            ]);

            Affectation::create([
                'personnel_id' => $personnel->id,
                'unite_ou_service' => $validated['unite_ou_service'],
                'poste' => $validated['poste'],
                'date_debut' => now(),
                'est_actuelle' => true,
            ]);
        });
    
        return redirect()->route('personnels.index')
            ->with('success', 'Membre du personnel et compte utilisateur créés avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Personnel $personnel)
    {
        $personnel->load([
            'user',
            'affectations' => fn ($q) => $q->latest('date_debut'),
            'conges' => fn ($q) => $q->latest(),
        ]);

        return view('personnels.show', compact('personnel'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Personnel $personnel)
    {
        $personnel->load(['user', 'affectations']);
        return view('personnels.edit', compact('personnel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Personnel $personnel)
    {
            $validated = $request->validate([
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($personnel->user_id)],
            'password' => ['nullable', Password::min(12)->mixedCase()->numbers()->symbols()],
            'role' => ['required', Rule::in(['Admin', 'Commissaire', 'Policier', 'Agent'])],

            'matricule' => ['required', 'string', 'regex:/^PNH-[A-Z0-9]{3,4}-\d{3,4}$/', Rule::unique('personnels', 'matricule')->ignore($personnel->id)],
            'nom' => ['required', 'string', 'min:2', 'max:50'],
            'prenom' => ['required', 'string', 'min:2', 'max:50'],
            'sexe' => ['required', Rule::in(['M', 'F'])],
            'date_naissance' => ['required', 'date', 'before:today'],
            'grade' => ['required', 'string', 'max:50'],
            'adresse' => ['required', 'string', 'max:150'],
            'telephone' => ['required', 'regex:/^(?:\+509\s?)?[2349]\d{3}[\s-]?\d{4}$/'],
            'solde_conges' => ['required', 'integer', 'min:0'],

            'unite_ou_service' => ['required', 'string', 'max:100'],
            'poste' => ['required', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($validated, $personnel, $request) {
            //Mise a jour du compte User
            $userData = [
                'email' => $validated['email'],
                'role' => $validated['role'],
            ];
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($validated['password']);
            }
            $personnel->user->update($userData);

            //Mise a jour de la fiche Personnel
            $personnel->update([
                'matricule' => $validated['matricule'],
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'sexe' => $validated['sexe'],
                'date_naissance' => $validated['date_naissance'],
                'grade' => $validated['grade'],
                'adresse' => $validated['adresse'],
                'telephone' => $validated['telephone'],
                'solde_conges' => $validated['solde_conges'],
            ]);

            //Historique d'affectation : si le service ou le poste change, on archive l'ancien
            $actuelle = $personnel->affectations()->where('est_actuelle', true)->first();
            if (! $actuelle || $actuelle->unite_ou_service !== $validated['unite_ou_service'] || $actuelle->poste !== $validated['poste']) {
                if ($actuelle) {
                    $actuelle->update(['date_fin' => now(), 'est_actuelle' => false]);
                }
                Affectation::create([
                    'personnel_id' => $personnel->id,
                    'unite_ou_service' => $validated['unite_ou_service'],
                    'poste' => $validated['poste'],
                    'date_debut' => now(),
                    'est_actuelle' => true,
                ]);
            }
        });

        return redirect()->route('personnels.index')
            ->with('success', 'Membre du personnel modifié avec succès.');

        $personnel = Personnel::findOrFail($id);
        $personnel->update($request->all());

        return redirect()->route('personnels.index')
            ->with('success', 'Personnel modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $personnel = Personnel::findOrFail($id);

        //Desactivation(ou reactivation) du compte sans supprimer l'historique
        $personnel->user->update([
            'est_actif' => ! $personnel->user->est_actif,
        ]);

        return redirect()->route('personnels.index')
            ->with('success', 'Statut du compte mis à jour avec succès.');
    }
}
