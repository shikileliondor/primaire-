<?php

namespace Database\Seeders;

use App\Models\Matiere;
use Illuminate\Database\Seeder;

class MatiereSeeder extends Seeder
{
    public function run(): void
    {
        $matieres = [
            ['nom_matiere' => 'Mathématiques', 'coefficient_defaut' => 2],
            ['nom_matiere' => 'Français', 'coefficient_defaut' => 2],
            ['nom_matiere' => 'Sciences', 'coefficient_defaut' => 1.5],
            ['nom_matiere' => 'Histoire-Géographie', 'coefficient_defaut' => 1.5],
            ['nom_matiere' => 'Anglais', 'coefficient_defaut' => 1],
            ['nom_matiere' => 'Éducation Physique', 'coefficient_defaut' => 1],
        ];

        foreach ($matieres as $matiere) {
            Matiere::query()->updateOrCreate(
                ['nom_matiere' => $matiere['nom_matiere']],
                $matiere + ['description' => 'Matière créée par le seeder de base.']
            );
        }
    }
}
