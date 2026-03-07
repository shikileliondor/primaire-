<?php

namespace Database\Seeders;

use App\Models\Departement;
use Illuminate\Database\Seeder;

class DepartementSeeder extends Seeder
{
    public function run(): void
    {
        $departements = [
            'Direction',
            'Pédagogie',
            'Administration',
            'Vie scolaire',
            'Comptabilité',
        ];

        foreach ($departements as $nom) {
            Departement::query()->updateOrCreate(
                ['nom' => $nom],
                ['description' => 'Département généré automatiquement.']
            );
        }
    }
}
