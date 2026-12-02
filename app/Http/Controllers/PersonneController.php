<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personne;
use Illuminate\Validation\Rule;

class PersonneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personnes = Personne::latest()->paginate(10);

        return view('personnes.index', compact('personnes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('personnes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    
    public function store(Request $request)
    {
        // Normaliser les espaces dans le nom et le prénom.
        $request->merge([
            'nom' => preg_replace('/\s+/u', ' ', trim((string) $request->input('nom', ''))),
            'prenom' => preg_replace('/\s+/u', ' ', trim((string) $request->input('prenom', ''))),
        ]);

        // Définir le format du numéro selon le type de pièce.
        $reglesNumero = ['nullable', 'string', 'max:255'];

        if ($request->input('type_piece') === 'CIN') {
            $reglesNumero[] = 'regex:/^[0-9]{10}$/';
        } elseif ($request->input('type_piece') === 'NIF') {
            $reglesNumero[] = 'regex:/^[0-9]{3}-[0-9]{3}-[0-9]{3}-[0-9]$/';
        }

        $donnees = $request->validate([
            'nom' => ['required', 'string', 'min:2', 'max:255', 'regex:/\p{L}/u'],
            'prenom' => ['required', 'string', 'min:2', 'max:255', 'regex:/\p{L}/u'],
            'sexe' => ['required', Rule::in(['M', 'F'])],
            'date_naissance' => ['required', 'date', 'before_or_equal:today'],
            'a_piece_identite' => ['required', 'boolean'],
            'type_piece' => ['nullable', Rule::in(['CIN', 'NIF', 'PROVISOIRE'])],
            'numero_piece' => $reglesNumero,
            'commune' => ['required', 'string', 'max:255'],
            'adresse_complete' => ['required', 'string', 'max:255'],
            'telephone' => ['nullable', 'regex:/^\+509 [0-9]{4}-[0-9]{4}$/'],
        ], [
            'nom.regex' => 'Le nom doit contenir au moins une lettre.',
            'prenom.regex' => 'Le prénom doit contenir au moins une lettre.',
            'telephone.regex' => 'Le téléphone doit respecter le format +509 0000-0000.',
            'numero_piece.regex' => 'Le CIN doit contenir 10 chiffres ou le NIF respecter le format XXX-XXX-XXX-X.',
        ]);

        if ($request->boolean('a_piece_identite')) {

            if (
                empty($donnees['type_piece']) ||
                !in_array($donnees['type_piece'], ['CIN', 'NIF'])
            ) {
                return back()
                    ->withErrors(['type_piece' => 'Sélectionnez CIN ou NIF.'])
                    ->withInput();
            }

            if (empty($donnees['numero_piece'])) {
                return back()
                    ->withErrors(['numero_piece' => 'Le numéro de la pièce est obligatoire.'])
                    ->withInput();
            }

            $numero = strtoupper(trim($donnees['numero_piece']));

            // Vérifier que le numéro n'existe pas déjà.
            $existe = Personne::whereRaw(
                'UPPER(TRIM(numero_piece)) = ?',
                [$numero]
            )->exists();

            if ($existe) {
                return back()
                    ->withErrors(['numero_piece' => 'Ce numéro de pièce est déjà utilisé.'])
                    ->withInput();
            }

            $donnees['numero_piece'] = $numero;
            $donnees['a_piece_identite'] = true;

        } else {

            $donnees['type_piece'] = 'PROVISOIRE';
            $donnees['numero_piece'] = Personne::genererIdProvisoire();
            $donnees['a_piece_identite'] = false;
        }

        $personne = Personne::create($donnees);

        if ($request->filled('redirect_to')) {
            $separator = str_contains($request->input('redirect_to'), '?') ? '&' : '?';

            return redirect($request->input('redirect_to') . $separator . 'victime_id=' . $personne->id)
                ->with('success', 'Citoyen enregistré et sélectionné automatiquement.');
        }

        return redirect()
            ->route('personnes.index')
            ->with('success', 'Personne enregistrée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Personne $personne)
    {
        return view('personnes.show', compact('personne'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Personne $personne)
    {
        return view('personnes.edit', compact('personne'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, Personne $personne)
    {
        // Normaliser les espaces dans le nom et le prénom.
        $request->merge([
            'nom' => preg_replace('/\s+/u', ' ', trim((string) $request->input('nom', ''))),
            'prenom' => preg_replace('/\s+/u', ' ', trim((string) $request->input('prenom', ''))),
        ]);

        // Définir le format du numéro selon le type de pièce.
        $reglesNumero = ['nullable', 'string', 'max:255'];

        if ($request->input('type_piece') === 'CIN') {
            $reglesNumero[] = 'regex:/^[0-9]{10}$/';
        } elseif ($request->input('type_piece') === 'NIF') {
            $reglesNumero[] = 'regex:/^[0-9]{3}-[0-9]{3}-[0-9]{3}-[0-9]$/';
        }

        $donnees = $request->validate([
            'nom' => ['required', 'string', 'min:2', 'max:255', 'regex:/\p{L}/u'],
            'prenom' => ['required', 'string', 'min:2', 'max:255', 'regex:/\p{L}/u'],
            'sexe' => ['required', Rule::in(['M', 'F'])],
            'date_naissance' => ['required', 'date', 'before_or_equal:today'],
            'a_piece_identite' => ['required', 'boolean'],
            'type_piece' => ['nullable', Rule::in(['CIN', 'NIF', 'PROVISOIRE'])],
            'numero_piece' => $reglesNumero,
            'commune' => ['required', 'string', 'max:255'],
            'adresse_complete' => ['required', 'string', 'max:255'],
            'telephone' => ['nullable', 'regex:/^\+509 [0-9]{4}-[0-9]{4}$/'],
        ], [
            'nom.regex' => 'Le nom doit contenir au moins une lettre.',
            'prenom.regex' => 'Le prénom doit contenir au moins une lettre.',
            'telephone.regex' => 'Le téléphone doit respecter le format +509 0000-0000.',
            'numero_piece.regex' => 'Le CIN doit contenir 10 chiffres ou le NIF respecter le format XXX-XXX-XXX-X.',
        ]);

        if ($request->boolean('a_piece_identite')) {

            if (
                empty($donnees['type_piece']) ||
                !in_array($donnees['type_piece'], ['CIN', 'NIF'])
            ) {
                return back()
                    ->withErrors(['type_piece' => 'Sélectionnez CIN ou NIF.'])
                    ->withInput();
            }

            if (empty($donnees['numero_piece'])) {
                return back()
                    ->withErrors(['numero_piece' => 'Le numéro de la pièce est obligatoire.'])
                    ->withInput();
            }

            $numero = strtoupper(trim($donnees['numero_piece']));

            // Exclure la personne actuelle de la recherche des doublons.
            $existe = Personne::whereRaw(
                'UPPER(TRIM(numero_piece)) = ?',
                [$numero]
            )
                ->where('id', '!=', $personne->id)
                ->exists();

            if ($existe) {
                return back()
                    ->withErrors(['numero_piece' => 'Ce numéro de pièce est déjà utilisé.'])
                    ->withInput();
            }

            $donnees['numero_piece'] = $numero;
            $donnees['a_piece_identite'] = true;

        } else {

            $donnees['type_piece'] = 'PROVISOIRE';

            // Conserver le numéro provisoire existant.
            $donnees['numero_piece'] =
                $personne->type_piece === 'PROVISOIRE'
                    ? $personne->numero_piece
                    : Personne::genererIdProvisoire();

            $donnees['a_piece_identite'] = false;
        }

        $personne->update($donnees);

        return redirect()
            ->route('personnes.index')
            ->with('success', 'Informations modifiées avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Personne $personne)
    {
        // Vérifier si la personne est victime d'une plainte.
        $estVictime = $personne->plaintesCommeVictime()->exists();

        // Vérifier si la personne est témoin d'une plainte.
        $estTemoin = $personne->plaintesCommeTemoin()->exists();

        if ($estVictime || $estTemoin) {
            return redirect()
                ->route('personnes.index')
                ->with('error', 'Impossible de supprimer cette personne : elle est déjà associée à une plainte.');
        }

        $personne->delete();

        return redirect()
            ->route('personnes.index')
            ->with('success', 'Personne supprimée avec succès.');
    }
}
