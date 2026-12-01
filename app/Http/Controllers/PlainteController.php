<?php

namespace App\Http\Controllers;

use App\Models\Plainte;
use App\Models\Personne;
use App\Models\Personnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlainteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $recherche = $request->input('recherche');
        $statut = $request->input('statut');

        $query = Plainte::with(['victime', 'policier']);

        // Recherche par numéro PV, victime ou nature d'infraction.
        if ($recherche) {
            $query->where(function ($q) use ($recherche) {

                $q->where('numero_pv', 'LIKE', "%{$recherche}%")
                    ->orWhere('nature_infraction', 'LIKE', "%{$recherche}%")
                    ->orWhereHas('victime', function ($v) use ($recherche) {
                        $v->where('nom', 'LIKE', "%{$recherche}%")
                        ->orWhere('prenom', 'LIKE', "%{$recherche}%");
                    });

            });
        }

        // Filtrage par statut.
        if ($statut) {
            $query->where('statut', $statut);
        }

        $plaintes = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('plaintes.index', compact('plaintes', 'recherche', 'statut'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $personnes = Personne::orderBy('nom')->orderBy('prenom')->get();

        $policiers = DB::table('personnels')
            ->select('id', 'matricule', 'nom', 'prenom', 'grade')
            ->orderBy('nom')
            ->get();

        return view('plaintes.create', compact('personnes', 'policiers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $donnees = $request->validate([
            'policier_id' => [
                'required',
                'integer',
                'exists:personnels,id',
            ],

            'victime_id' => [
                'required',
                'integer',
                'exists:personnes,id',
            ],

            'date_depot' => [
                'required',
                'date',
            ],

            'date_faits' => [
                'required',
                'date',
                'before_or_equal:date_depot',
            ],

            'lieu_faits' => [
                'required',
                'string',
                'max:255',
            ],

            'nature_infraction' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
            ],
        ]);

        $donnees['numero_pv'] = null;
        $donnees['statut'] = 'BROUILLON';

        Plainte::create($donnees);

        return redirect()
            ->route('plaintes.index')
            ->with('success', 'La plainte a été enregistrée comme brouillon.');
    
    }

    /**
     * Display the specified resource.
     */
    public function show(Plainte $plainte)
    {
       $plainte->load(['victime', 'policier', 'avenants', 'temoins']);

        $personnes = Personne::orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $policiers = DB::table('personnels')
            ->select('id', 'matricule', 'nom', 'prenom', 'grade')
            ->orderBy('nom')
            ->get();

        return view('plaintes.show', compact('plainte', 'personnes', 'policiers'));
    }

    /**
     * Show the form for editing the specified resource.
     */

    public function edit(Plainte $plainte)
    {
        // Une plainte officiellement enregistrée ne peut plus être modifiée.
        if ($plainte->statut !== 'BROUILLON') {
            return redirect()
                ->route('plaintes.show', $plainte)
                ->with(
                    'error',
                    'Cette plainte est verrouillée et ne peut plus être modifiée.'
                );
        }

        $personnes = Personne::orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $policiers = DB::table('personnels')
            ->select('id', 'matricule', 'nom', 'prenom', 'grade')
            ->orderBy('nom')
            ->get();

        return view('plaintes.edit', compact(
            'plainte',
            'personnes',
            'policiers'
        ));
    }


    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, Plainte $plainte)
    {
        // Vérifier que la plainte est encore un brouillon.
        if ($plainte->statut !== 'BROUILLON') {
            return redirect()
                ->route('plaintes.show', $plainte)
                ->with(
                    'error',
                    'Impossible de modifier cette plainte : elle est déjà enregistrée officiellement.'
                );
        }

        $donnees = $request->validate([
            'policier_id' => [
                'required',
                'integer',
                'exists:personnels,id',
            ],

            'victime_id' => [
                'required',
                'integer',
                'exists:personnes,id',
            ],

            'date_depot' => [
                'required',
                'date',
            ],

            'date_faits' => [
                'required',
                'date',
                'before_or_equal:date_depot',
            ],

            'lieu_faits' => [
                'required',
                'string',
                'max:255',
            ],

            'nature_infraction' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
            ],
        ]);

        $plainte->update($donnees);

        return redirect()
            ->route('plaintes.show', $plainte)
            ->with('success', 'La plainte a été modifiée avec succès.');
    }

    public function valider(Plainte $plainte)
    {
        if ($plainte->statut !== 'BROUILLON') {
            return back()->with(
                'error',
                'Cette plainte a déjà été enregistrée officiellement.'
            );
        }

        $resultat = DB::transaction(function () use ($plainte) {

            $plainteVerrouillee = Plainte::whereKey($plainte->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($plainteVerrouillee->statut !== 'BROUILLON') {
                return null;
            }

            $annee = now()->year;
            $prefixe = 'PV-' . $annee . '-';

            $dernierPV = Plainte::whereNotNull('numero_pv')
                ->where('numero_pv', 'LIKE', $prefixe . '%')
                ->orderByDesc('numero_pv')
                ->value('numero_pv');

            $dernierNumero = 0;

            if ($dernierPV && preg_match('/^PV-\d{4}-(\d{5})$/', $dernierPV, $match)) {
                $dernierNumero = (int) $match[1];
            }

            $prochainNumero = $dernierNumero + 1;
            $numeroPV = sprintf('PV-%d-%05d', $annee, $prochainNumero);

            while (Plainte::where('numero_pv', $numeroPV)->exists()) {
                $prochainNumero++;
                $numeroPV = sprintf('PV-%d-%05d', $annee, $prochainNumero);
            }

            $plainteVerrouillee->update([
                'numero_pv' => $numeroPV,
                'statut' => 'ENREGISTREE',
            ]);

            return $numeroPV;
        });

        if ($resultat === null) {
            return back()->with(
                'error',
                'Cette plainte a déjà été enregistrée officiellement.'
            );
        }

        return redirect()
            ->route('plaintes.show', $plainte)
            ->with('success', 'La plainte a été validée. Numéro PV : ' . $resultat);
    }


    public function mettreEnInstruction(Plainte $plainte)
    {
        if ($plainte->statut !== 'ENREGISTREE') {
            return back()->with(
                'error',
                'Seule une plainte enregistrée peut être mise en instruction.'
            );
        }

        $plainte->update([
            'statut' => 'EN_COURS_INSTRUCTION',
        ]);

        return redirect()
            ->route('plaintes.show', $plainte)
            ->with('success', 'La plainte est maintenant en cours d’instruction.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Plainte $plainte)
    {
        // Une plainte officiellement enregistrée ne peut pas être supprimée.
        if ($plainte->statut !== 'BROUILLON') {
            return redirect()
                ->route('plaintes.index')
                ->with('error', 'Impossible de supprimer une plainte déjà enregistrée.');
        }

        $plainte->delete();

        return redirect()
            ->route('plaintes.index')
            ->with('success', 'Plainte supprimée avec succès.');
    }

   public function ajouterTemoin(Request $request, Plainte $plainte)
    {
        // Vérifier que la plainte est encore un brouillon.
        if ($plainte->statut !== 'BROUILLON') {
            return back()->with(
                'error',
                'Impossible d’ajouter un témoin : cette plainte est déjà enregistrée. Utilisez un avenant.'
            );
        }

        $donnees = $request->validate([
            'personne_id' => ['required', 'integer', 'exists:personnes,id'],
            'deposition' => ['nullable', 'string'],
        ]);

        // Vérifier si cette personne est déjà associée à la plainte.
        if ($plainte->temoins()->where('personnes.id', $donnees['personne_id'])->exists()) {
            return back()->with('error', 'Cette personne est déjà associée à cette plainte comme témoin.');
        }

        $plainte->temoins()->attach($donnees['personne_id'], [
            'deposition' => $donnees['deposition'] ?? null,
        ]);

        return redirect()
            ->route('plaintes.show', $plainte)
            ->with('success', 'Le témoin a été ajouté avec succès.');
    }

    public function supprimerTemoin(Plainte $plainte, Personne $personne)
    {
        // Vérifier que la plainte est encore un brouillon.
        if ($plainte->statut !== 'BROUILLON') {
            return back()->with(
                'error',
                'Impossible de retirer ce témoin : cette plainte est déjà enregistrée.'
            );
        }

        // Vérifier que la personne est bien témoin de cette plainte.
        if (!$plainte->temoins()->where('personnes.id', $personne->id)->exists()) {
            return back()->with('error', 'Ce témoin n’est pas associé à cette plainte.');
        }

        $plainte->temoins()->detach($personne->id);

        return redirect()
            ->route('plaintes.show', $plainte)
            ->with('success', 'Le témoin a été retiré de cette plainte.');
    }

    public function modifierDeposition(Request $request, Plainte $plainte, Personne $personne)
    {
        if ($plainte->statut !== 'BROUILLON') {
            return back()->with(
                'error',
                'Cette plainte est déjà enregistrée. Toute nouvelle déclaration doit être ajoutée sous forme d’avenant.'
            );
        }
        $donnees = $request->validate([
            'deposition' => ['nullable', 'string'],
        ]);

        // Vérifier que la personne est bien témoin de cette plainte
        if (!$plainte->temoins()->where('personnes.id', $personne->id)->exists()) {
            return back()->with('error', 'Ce témoin n’est pas associé à cette plainte.');
        }

        $plainte->temoins()->updateExistingPivot($personne->id, [
            'deposition' => $donnees['deposition'] ?? null,
        ]);

        return redirect()
            ->route('plaintes.show', $plainte)
            ->with('success', 'La déposition a été modifiée avec succès.');
    }


    public function ajouterAvenant(Request $request, Plainte $plainte)
    {
        // Un avenant concerne uniquement une plainte officiellement enregistrée.
        if (!in_array($plainte->statut, ['ENREGISTREE', 'EN_COURS_INSTRUCTION'])) {
            return back()->with(
                'error',
                'Impossible d’ajouter un avenant à cette plainte.'
            );
        }

        $donnees = $request->validate([
            'policier_id' => ['required', 'integer', 'exists:personnels,id'],
            'contenu' => ['required', 'string'],
        ]);

        // Générer un numéro d'avenant.
        $annee = now()->year;

        $nombre = \App\Models\AvenantPlainte::whereYear('created_at', $annee)
            ->count() + 1;

        $numero = sprintf('AV-%d-%06d', $annee, $nombre);

        $plainte->avenants()->create([
            'policier_id' => $donnees['policier_id'],
            'numero_avenant' => $numero,
            'date_ajout' => now(),
            'contenu' => $donnees['contenu'],
        ]);

        return redirect()
            ->route('plaintes.show', $plainte)
            ->with('success', 'L’avenant a été ajouté avec succès.');
    }

    public function supprimerAvenant(Plainte $plainte, \App\Models\AvenantPlainte $avenant)
    {
        // Vérifier que l'avenant appartient bien à cette plainte.
        if ($avenant->plainte_id !== $plainte->id) {
            abort(404);
        }

        // Interdire la suppression d'un avenant.
        return back()->with(
            'error',
            'La suppression d’un avenant est interdite afin de préserver l’historique de la plainte.'
        );
    }
}
