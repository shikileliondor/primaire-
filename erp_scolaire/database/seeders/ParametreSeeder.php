<?php

namespace Database\Seeders;

use App\Models\Parametre;
use Illuminate\Database\Seeder;

class ParametreSeeder extends Seeder
{
    public function run(): void
    {
        $parametres = [
            'annee_scolaire' => '2025-2026',
            'devise' => 'FCFA',
            'nom_ecole' => 'Primaire Démo',
            'contact_ecole' => '+225 0700000000',
        ];

        foreach ($parametres as $cle => $valeur) {
            Parametre::query()->updateOrCreate(
                ['cle' => $cle],
                ['valeur' => $valeur, 'description' => 'Paramètre initial généré automatiquement.']
            );
        }
    }
}
