<?php

namespace App\Http\Controllers;

use App\Models\Transfert;
use App\Models\GardeAVue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;

class TransfertController extends Controller
{
    /**
     * Afficher la liste des transferts.
     */
    public function index(Request $request)
    {
        $query = Transfert::with([
            'gardeAVue.suspect',
            'vehicule'
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('numero_ordre', 'like', "%{$search}%")
                    ->orWhere('destination', 'like', "%{$search}%");
            });
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $transferts = $query->latest()->paginate(10)
            ->withQueryString();

        return view('transferts.index', compact('transferts'));
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create()
    {
        // Gardes à vue actives ou en détention provisoire
        $gardesAVue = GardeAVue::with('suspect')
            ->whereIn('statut', [
                'EN_GAV',
                'DETENTION_PROVISOIRE'
            ])
            ->get();

        // Véhicules disponibles et opérationnels
        $vehicules = DB::table('equipements')
            ->where('categorie', 'VEHICULE')
            ->where('etat', 'OPERATIONNEL')
            ->where('statut', 'DISPONIBLE')
            ->get();

        // Liste du personnel
        $personnels = DB::table('personnels')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('transferts.create', compact(
            'gardesAVue',
            'vehicules',
            'personnels'
        ));
    }

    /**
     * Enregistrer un nouveau transfert.
     */
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'garde_a_vue_id' => [
                'required',
                'exists:garde_a_vues,id'
            ],
            'vehicule_id' => [
                'required',
                'exists:equipements,id'
            ],
            'destination' => [
                'required',
                'string',
                'max:255'
            ],
            'date_heure_prevue' => [
                'required',
                'date',
                'after_or_equal:now'
            ],
            'personnel_ids' => [
                'required',
                'array',
                'min:2'
            ],
            'personnel_ids.*' => [
                'required',
                'distinct',
                'exists:personnels,id'
            ],
        ], [
            'garde_a_vue_id.required' => 'Veuillez sélectionner une personne à transférer.',
            'vehicule_id.required' => 'Veuillez sélectionner un véhicule.',
            'destination.required' => 'La destination est obligatoire.',
            'date_heure_prevue.required' => 'La date et l’heure du transfert sont obligatoires.',
            'date_heure_prevue.after_or_equal' => 'La date prévue ne peut pas être dans le passé.',
            'personnel_ids.required' => 'Veuillez sélectionner au moins deux policiers.',
            'personnel_ids.min' => 'Deux policiers au minimum sont nécessaires.',
            'personnel_ids.*.distinct' => 'Un même policier ne peut pas être sélectionné plusieurs fois.',
        ]);

        DB::transaction(function () use ($validated) {

            // Verrouiller la garde à vue pendant la vérification
            $gardeAVue = GardeAVue::whereKey($validated['garde_a_vue_id'])
                ->lockForUpdate()
                ->first();

            if (!$gardeAVue || !in_array($gardeAVue->statut, [
                'EN_GAV',
                'DETENTION_PROVISOIRE'
            ])) {
                throw ValidationException::withMessages([
                    'garde_a_vue_id' => 'Cette personne ne peut pas être transférée avec son statut actuel.'
                ]);
            }

            // Empêcher plusieurs transferts actifs pour la même garde à vue
            $transfertExistant = Transfert::where('garde_a_vue_id', $gardeAVue->id)
                ->whereIn('statut', ['PLANIFIE', 'EN_COURS'])
                ->exists();

            if ($transfertExistant) {
                throw ValidationException::withMessages([
                    'garde_a_vue_id' => 'Un transfert actif existe déjà pour cette personne.'
                ]);
            }

            // Verrouiller le véhicule et vérifier sa disponibilité
            $vehicule = DB::table('equipements')
                ->where('id', $validated['vehicule_id'])
                ->where('categorie', 'VEHICULE')
                ->where('etat', 'OPERATIONNEL')
                ->where('statut', 'DISPONIBLE')
                ->lockForUpdate()
                ->first();

            if (!$vehicule) {
                throw ValidationException::withMessages([
                    'vehicule_id' => 'Ce véhicule n’est pas disponible ou opérationnel.'
                ]);
            }

            // Vérifier la disponibilité des policiers à la date prévue
            $debut = \Carbon\Carbon::parse($validated['date_heure_prevue']);
            $dateTransfert = $debut->toDateString();

            foreach ($validated['personnel_ids'] as $personnelId) {

                // Vérifier si le policier possède un congé validé
                // couvrant la date prévue du transfert
                $enConge = DB::table('conges')
                    ->where('personnel_id', $personnelId)
                    ->where('statut', 'VALIDE')
                    ->whereDate('date_debut', '<=', $dateTransfert)
                    ->whereDate('date_fin', '>=', $dateTransfert)
                    ->exists();

                if ($enConge) {
                    throw ValidationException::withMessages([
                        'personnel_ids' => 'Un des policiers sélectionnés est en congé à la date prévue du transfert.'
                    ]);
                }

                // Vérifier si le policier participe déjà à un autre transfert actif
                $dejaAffecte = DB::table('personnel_transfert')
                    ->join(
                        'transferts',
                        'personnel_transfert.transfert_id',
                        '=',
                        'transferts.id'
                    )
                    ->where('personnel_transfert.personnel_id', $personnelId)
                    ->whereIn('transferts.statut', ['PLANIFIE', 'EN_COURS'])
                    ->exists();

                if ($dejaAffecte) {
                    throw ValidationException::withMessages([
                        'personnel_ids' => 'Un des policiers sélectionnés participe déjà à un autre transfert non terminé.'
                    ]);
                }
            }
            // Vérifier que le véhicule n'est pas déjà réservé sur ce créneau
            $debut = \Carbon\Carbon::parse($validated['date_heure_prevue']);
            $fin = $debut->copy()->addHours(2);

            $vehiculeDejaReserve = DB::table('transferts')
                ->where('vehicule_id', $vehicule->id)
                ->whereIn('statut', ['PLANIFIE', 'EN_COURS'])
                ->whereBetween('date_heure_prevue', [
                    $debut->copy()->subHours(2),
                    $fin
                ])
                ->exists();

            if ($vehiculeDejaReserve) {
                throw ValidationException::withMessages([
                    'vehicule_id' => 'Ce véhicule est déjà réservé pour un autre transfert sur ce créneau.'
                ]);
            }

            // Créer le transfert
            $transfert = Transfert::create([
                'numero_ordre' => 'TEMP-' . Str::uuid(),
                'garde_a_vue_id' => $gardeAVue->id,
                'vehicule_id' => $vehicule->id,
                'destination' => $validated['destination'],
                'date_heure_prevue' => $validated['date_heure_prevue'],
                'statut' => 'PLANIFIE',
            ]);

            // Générer le numéro définitif
            $transfert->update([
                'numero_ordre' => 'TRF-' . now()->format('Y') . '-' .
                    str_pad($transfert->id, 6, '0', STR_PAD_LEFT)
            ]);

            // Associer les policiers d'escorte
            $transfert->personnels()->attach($validated['personnel_ids']);

            // Réserver le véhicule
            DB::table('equipements')
                ->where('id', $vehicule->id)
                ->update([
                    'statut' => 'ATTRIBUE',
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('transferts.index')
            ->with('success', 'Le transfert a été enregistré avec succès.');
    }


    /**
     * Afficher les détails d'un transfert.
     */
    public function show(Transfert $transfert)
    {
        $transfert->load([
            'gardeAVue.suspect',
            'gardeAVue.affaire',
            'vehicule'
        ]);

        $personnels = DB::table('personnel_transfert')
            ->join(
                'personnels',
                'personnel_transfert.personnel_id',
                '=',
                'personnels.id'
            )
            ->where('personnel_transfert.transfert_id', $transfert->id)
            ->select(
                'personnels.id',
                'personnels.matricule',
                'personnels.nom',
                'personnels.prenom',
                'personnels.grade'
            )
            ->get();

        return view('transferts.show', compact(
            'transfert',
            'personnels'
        ));
    }

    /**
     * Modifier le statut d'un transfert.
     */
    public function changerStatut(Request $request, Transfert $transfert)
    {
        $validated = $request->validate([
            'statut' => [
                'required',
                'in:EN_COURS,TERMINE'
            ],
        ], [
            'statut.required' => 'Veuillez sélectionner un statut.',
            'statut.in' => 'Le statut sélectionné est invalide.',
        ]);

        DB::transaction(function () use ($transfert, $validated) {

            // Verrouiller le transfert
            $transfert = Transfert::whereKey($transfert->id)
                ->lockForUpdate()
                ->firstOrFail();

            $nouveauStatut = $validated['statut'];

            // Vérifier l'ordre des changements
            if (
                $transfert->statut === 'PLANIFIE'
                && $nouveauStatut !== 'EN_COURS'
            ) {
                throw ValidationException::withMessages([
                    'statut' => 'Un transfert planifié doit d’abord passer à EN COURS.'
                ]);
            }

            if (
                $transfert->statut === 'EN_COURS'
                && $nouveauStatut !== 'TERMINE'
            ) {
                throw ValidationException::withMessages([
                    'statut' => 'Ce transfert est déjà en cours.'
                ]);
            }

            if ($transfert->statut === 'TERMINE') {
                throw ValidationException::withMessages([
                    'statut' => 'Ce transfert est déjà terminé.'
                ]);
            }

            $transfert->update([
                'statut' => $nouveauStatut
            ]);

            // Libérer le véhicule uniquement s'il n'est utilisé par aucun autre transfert actif
            if ($nouveauStatut === 'TERMINE') {

                $autreTransfertActif = Transfert::where('vehicule_id', $transfert->vehicule_id)
                    ->where('id', '!=', $transfert->id)
                    ->whereIn('statut', ['PLANIFIE', 'EN_COURS'])
                    ->exists();

                if (!$autreTransfertActif) {
                    DB::table('equipements')
                        ->where('id', $transfert->vehicule_id)
                        ->where('statut', 'ATTRIBUE')
                        ->update([
                            'statut' => 'DISPONIBLE',
                            'updated_at' => now(),
                        ]);
                }
            }
        });

        return redirect()
            ->route('transferts.show', $transfert)
            ->with('success', 'Le statut du transfert a été modifié avec succès.');
    }

    /**
     * Générer le document officiel d'ordre de transfert en PDF.
     */
    public function ordrePdf(Transfert $transfert)
    {
        $transfert->load([
            'gardeAVue.suspect',
            'gardeAVue.affaire',
            'vehicule',
            'personnels',
        ]);

        $pdf = Pdf::loadView('transferts.ordre-pdf', compact('transfert'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream(
            'ordre-transfert-' . $transfert->numero_ordre . '.pdf'
        );
    }
}

