<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'settings_sections' => [
                    'general',
                    'academique',
                    'financier',
                    'notifications',
                    'presence_discipline',
                    'admin_securite',
                ],
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'enseignant@example.com'],
            [
                'name' => 'Enseignant Démo',
                'password' => bcrypt('password'),
                'role' => 'enseignant',
                'settings_sections' => ['academique', 'notifications', 'presence_discipline'],
            ]
        );

        $this->call([
            ClasseSeeder::class,
            MatiereSeeder::class,
            DepartementSeeder::class,
            PosteSeeder::class,
            ParametreSeeder::class,
            SchoolDemoSeeder::class,
        ]);
    }
}
