<?php

namespace Database\Seeders;

use App\Models\Affectation;
use App\Models\Conge;
use App\Models\Equipement;
use App\Models\Personnel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('Pnh@2026!Admin');

        $comptes = [
            [
                'email' => 'admin@pnh.ht',
                'role' => 'Admin',
                'matricule' => 'PNH-ADM-001',
                'prenom' => 'Jean',
                'nom' => 'Baptiste',
                'grade' => 'Inspecteur Principal',
                'telephone' => '+509 3700-1001',
                'poste' => 'Administration & RH',
            ],
            [
                'email' => 'commissaire@pnh.ht',
                'role' => 'Commissaire',
                'matricule' => 'PNH-COM-001',
                'prenom' => 'Marie',
                'nom' => 'Toussaint',
                'sexe' => 'F',
                'grade' => 'Commissaire de Police',
                'telephone' => '+509 3700-1002',
                'poste' => 'Commandement',
            ],
            [
                'email' => 'policier@pnh.ht',
                'role' => 'Policier',
                'matricule' => 'PNH-POL-001',
                'prenom' => 'Pierre',
                'nom' => 'Dessalines',
                'grade' => 'Inspecteur de Police',
                'telephone' => '+509 3700-1003',
                'poste' => 'Police Judiciaire',
            ],
            [
                'email' => 'agent@pnh.ht',
                'role' => 'Agent',
                'matricule' => 'PNH-AGT-001',
                'prenom' => 'Claire',
                'nom' => 'Michel',
                'sexe' => 'F',
                'grade' => 'Agent II',
                'telephone' => '+509 3700-1004',
                'poste' => 'Accueil & Patrouille',
            ],
        ];

        $personnels = [];

        foreach ($comptes as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'password' => $password,
                    'role' => $data['role'],
                    'est_actif' => true,
                ]
            );

            $personnel = Personnel::firstOrCreate(
                ['matricule' => $data['matricule']],
                [
                    'user_id' => $user->id,
                    'prenom' => $data['prenom'],
                    'nom' => $data['nom'],
                    'sexe' => $data['sexe'] ?? 'M',
                    'date_naissance' => $data['date_naissance'] ?? '1988-05-15',
                    'grade' => $data['grade'],
                    'adresse' => $data['adresse'] ?? 'Cap-Haïtien, Nord, Haïti',
                    'telephone' => $data['telephone'],
                ]
            );

            Affectation::firstOrCreate(
                [
                    'personnel_id' => $personnel->id,
                    'unite_ou_service' => $data['unite_ou_service'] ?? $data['poste'],
                    'poste' => $data['poste'],
                ],
                [
                    'date_debut' => now()->subMonths(6)->toDateString(),
                    'date_fin' => null,
                    'est_actuelle' => true,
                ]
            );

            $personnels[$data['role']] = $personnel;
        }

        // Exemple de congé validé pour tester le filtrage des patrouilles
        if (isset($personnels['Agent'])) {
            Conge::firstOrCreate(
                [
                    'personnel_id' => $personnels['Agent']->id,
                    'date_debut' => now()->subDays(2)->toDateString(),
                    'date_fin' => now()->addDays(5)->toDateString(),
                ],
                [
                    'motif' => 'Congé annuel autorisé',
                    'statut' => 'VALIDE',
                ]
            );
        }

        // Équipements de test (véhicules, armes, radios)
        $equipements = [
            [
                'code_equipement' => 'EQ-VEH-001',
                'categorie' => 'VEHICULE',
                'numero_serie_ou_plaque' => 'SE-1042',
                'kilometrage_actuel' => 24500,
                'etat' => 'OPERATIONNEL',
                'statut' => 'DISPONIBLE',
            ],
            [
                'code_equipement' => 'EQ-ARM-001',
                'categorie' => 'ARME',
                'numero_serie_ou_plaque' => 'GLK19-88412',
                'kilometrage_actuel' => null,
                'etat' => 'OPERATIONNEL',
                'statut' => 'DISPONIBLE',
            ],
            [
                'code_equipement' => 'EQ-RAD-001',
                'categorie' => 'RADIO',
                'numero_serie_ou_plaque' => 'MOT-77390',
                'kilometrage_actuel' => null,
                'etat' => 'OPERATIONNEL',
                'statut' => 'DISPONIBLE',
            ],
        ];

        foreach ($equipements as $eq) {
            Equipement::firstOrCreate(
                ['code_equipement' => $eq['code_equipement']],
                $eq
            );
        }
    }
}
