<?php

namespace Database\Seeders;

use App\Models\Classe;
use Illuminate\Database\Seeder;

class ClasseSeeder extends Seeder
{
    public function run(): void
    {
        $classes = [
            ['nom_classe' => 'CP1-A', 'niveau' => 'CP1', 'capacite' => 40],
            ['nom_classe' => 'CP2-A', 'niveau' => 'CP2', 'capacite' => 40],
            ['nom_classe' => 'CE1-A', 'niveau' => 'CE1', 'capacite' => 38],
            ['nom_classe' => 'CE2-A', 'niveau' => 'CE2', 'capacite' => 38],
            ['nom_classe' => 'CM1-A', 'niveau' => 'CM1', 'capacite' => 35],
            ['nom_classe' => 'CM2-A', 'niveau' => 'CM2', 'capacite' => 35],
        ];

        foreach ($classes as $classe) {
            Classe::query()->updateOrCreate(
                ['nom_classe' => $classe['nom_classe']],
                $classe + ['description' => 'Classe créée par le seeder de base.']
            );
        }
    }
}
