<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Affectation;
use App\Models\Personnel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $comptes = [
            [
                'email' => 'admin@pnh.ht',
                'role' => 'Admin',
                'matricule' => 'PNH-ADM-001',
                'nom' => 'Pierre',
                'prenom' => 'Jean',
                'sexe' => 'M',
                'date_naissance' => '1985-03-15',
                'grade' => 'Administrateur Système',
                'adresse' => 'Rue 12 A, Cap-Haïtien',
                'telephone' => '+509 3700-0001',
                'unite' => 'Cellule Informatique',
                'poste' => 'Administrateur SIGCP',
            ],
            [
                'email' => 'commissaire@pnh.ht',
                'role' => 'Commissaire',
                'matricule' => 'PNH-COM-010',
                'nom' => 'Duval',
                'prenom' => 'Antoine',
                'sexe' => 'M',
                'date_naissance' => '1978-07-22',
                'grade' => 'Commissaire Principal',
                'adresse' => 'Vertières, Cap-Haïtien',
                'telephone' => '+509 3700-0002',
                'unite' => 'Direction du Commissariat',
                'poste' => 'Responsable de Juridiction',
            ],
            [
                'email' => 'policier@pnh.ht',
                'role' => 'Policier',
                'matricule' => 'PNH-OPJ-045',
                'nom' => 'Jean-Baptiste',
                'prenom' => 'Marc',
                'sexe' => 'M',
                'date_naissance' => '1989-11-04',
                'grade' => 'Inspecteur Principal',
                'adresse' => 'Haut-du-Cap, Cap-Haïtien',
                'telephone' => '+509 3700-0003',
                'unite' => 'Brigade Criminelle / OPJ',
                'poste' => 'Enquêteur Judiciaire',
            ],
            [
                'email' => 'agent@pnh.ht',
                'role' => 'Agent',
                'matricule' => 'PNH-AGT-112',
                'nom' => 'Etienne',
                'prenom' => 'Paul',
                'sexe' => 'M',
                'date_naissance' => '1995-05-19',
                'grade' => 'Agent III',
                'adresse' => 'Petite-Anse, Cap-Haïtien',
                'telephone' => '+509 3700-0004',
                'unite' => 'Brigade d\'Intervention',
                'poste' => 'Agent de Patrouille',
            ],
        ];

        foreach ($comptes as $data) {
            $user = User::create([
                'email' => $data['email'],
                'password' => Hash::make('password123'),
                'role' => $data['role'],
                'est_actif' => true,
            ]);

            $personnel = Personnel::create([
                'user_id' => $user->id,
                'matricule' => $data['matricule'],
                'nom' => $data['nom'],
                'prenom' => $data['prenom'],
                'sexe' => $data['sexe'],
                'date_naissance' => $data['date_naissance'],
                'grade' => $data['grade'],
                'adresse' => $data['adresse'],
                'telephone' => $data['telephone'],
                'solde_conges' => 20,
            ]);

            Affectation::create([
                'personnel_id' => $personnel->id,
                'unite_ou_service' => $data['unite'],
                'poste' => $data['poste'],
                'date_debut' => now()->subYear(),
                'est_actuelle' => true,
            ]);
        }
    }
}

