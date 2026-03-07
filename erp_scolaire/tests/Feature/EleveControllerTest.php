<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EleveControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_an_eleve(): void
    {
        $user = User::factory()->create();

        $classeId = DB::table('classes')->insertGetId([
            'nom_classe' => '6eme A',
            'niveau' => '6eme',
            'description' => 'Classe de test',
            'capacite' => 30,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($user)->postJson(route('eleves.store'), [
            'matricule' => 'ELV-0001',
            'nom' => 'Doe',
            'prenom' => 'John',
            'sexe' => 'M',
            'date_naissance' => '2014-01-01',
            'statut' => 'actif',
            'classe_id' => $classeId,
        ]);

        $response->assertCreated()
            ->assertJsonPath('matricule', 'ELV-0001')
            ->assertJsonPath('classe.id', $classeId);

        $this->assertDatabaseHas('eleves', [
            'matricule' => 'ELV-0001',
            'nom' => 'Doe',
            'prenom' => 'John',
        ]);
    }

    public function test_store_eleve_requires_minimum_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('eleves.store'), []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['matricule', 'nom', 'prenom', 'sexe', 'date_naissance']);
    }
}
