<?php

namespace Database\Seeders;

use App\Models\Poste;
use Illuminate\Database\Seeder;

class PosteSeeder extends Seeder
{
    public function run(): void
    {
        $postes = [
            'Directeur',
            'Surveillant Général',
            'Comptable',
            'Secrétaire',
            'Agent administratif',
        ];

        foreach ($postes as $nomPoste) {
            Poste::query()->updateOrCreate(
                ['nom_poste' => $nomPoste],
                ['description' => 'Poste généré automatiquement.']
            );
        }
    }
}
