<?php

namespace App\Http\Controllers;

use App\Exports\AffairesExport;
use App\Exports\PlaintesExport;
use App\Models\Affaire;
use App\Models\Conge;
use App\Models\Equipement;
use App\Models\GardeAVue;
use App\Models\Patrouille;
use App\Models\Personnel;
use App\Models\Plainte;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Plaintes du mois en cours & total
        $plaintesMois = Plainte::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $totalPlaintes = Plainte::count();

        // 2. Gardes à vue actives (statut = EN_GAV)
        $gavActives = GardeAVue::where('statut', 'EN_GAV')->count();

        // 3. Taux d'élucidation des affaires (Transmises au Parquet + Clôturées / Total)
        $totalAffaires = Affaire::count();
        $affairesResolues = Affaire::whereIn('statut', ['TRANSMISE_PARQUET', 'CLOTUREE'])->count();
        $tauxElucidation = $totalAffaires > 0
            ? round(($affairesResolues / $totalAffaires) * 100, 1)
            : 0;

        // 4. Disponibilité des véhicules & équipements
        $vehiculesDisponibles = Equipement::where('categorie', 'VEHICULE')
            ->where('statut', 'DISPONIBLE')
            ->where('etat', 'OPERATIONNEL')
            ->count();
        $totalVehicules = Equipement::where('categorie', 'VEHICULE')->count();

        // 5. Autres indicateurs opérationnels
        $patrouillesEnCours = Patrouille::where('statut', 'EN_COURS')->count();
        $congesEnAttente = Conge::where('statut', 'EN_ATTENTE')->count();
        $effectifTotal = Personnel::count();

        // 6. Données pour les graphiques Chart.js
        $statsAffaires = [
            'OUVERTE' => Affaire::where('statut', 'OUVERTE')->count(),
            'EN_COURS_INSTRUCTION' => Affaire::where('statut', 'EN_COURS_INSTRUCTION')->count(),
            'TRANSMISE_PARQUET' => Affaire::where('statut', 'TRANSMISE_PARQUET')->count(),
            'CLOTUREE' => Affaire::where('statut', 'CLOTUREE')->count(),
        ];

        $statsPlaintes = [
            'BROUILLON' => Plainte::where('statut', 'BROUILLON')->count(),
            'ENREGISTREE' => Plainte::where('statut', 'ENREGISTREE')->count(),
            'EN_COURS_INSTRUCTION' => Plainte::where('statut', 'EN_COURS_INSTRUCTION')->count(),
        ];

        // 7. Dernières activités récentes
        $dernieresPlaintes = Plainte::latest()->take(5)->get();
        $gavEnCoursListe = GardeAVue::with('suspect')
            ->where('statut', 'EN_GAV')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'plaintesMois',
            'totalPlaintes',
            'gavActives',
            'totalAffaires',
            'affairesResolues',
            'tauxElucidation',
            'vehiculesDisponibles',
            'totalVehicules',
            'patrouillesEnCours',
            'congesEnAttente',
            'effectifTotal',
            'statsAffaires',
            'statsPlaintes',
            'dernieresPlaintes',
            'gavEnCoursListe'
        ));
    }

    public function exportPlaintes()
    {
        return Excel::download(new PlaintesExport, 'plaintes_commissariat_' . now()->format('Y-m-d') . '.xlsx');
    }

    public function exportAffaires()
    {
        return Excel::download(new AffairesExport, 'affaires_commissariat_' . now()->format('Y-m-d') . '.xlsx');
    }
}