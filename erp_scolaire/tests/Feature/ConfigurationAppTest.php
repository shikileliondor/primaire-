<?php

namespace Tests\Feature;

use App\Models\Parametre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConfigurationAppTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_configuration_page(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
            'settings_sections' => null,
        ]);

        Parametre::query()->create([
            'cle' => 'nom_ecole',
            'section' => 'general',
            'valeur' => 'Primaire Démo',
            'input_type' => 'text',
        ]);

        $response = $this->actingAs($user)->get(route('configuration-app.index'));

        $response->assertOk();
        $response->assertSee('Configuration App');
    }

    public function test_user_without_access_cannot_open_locked_tab(): void
    {
        $user = User::factory()->create([
            'role' => 'enseignant',
            'settings_sections' => ['academique'],
        ]);

        Parametre::query()->create([
            'cle' => 'devise',
            'section' => 'systeme_financier',
            'valeur' => 'FCFA',
            'input_type' => 'select',
            'options' => ['FCFA', 'EUR'],
        ]);

        $response = $this->actingAs($user)->put(route('configuration-app.update', 'systeme_financier'), [
            'param_devise' => 'EUR',
        ]);

        $response->assertForbidden();
    }

    public function test_authorized_user_can_update_multiselect_and_text_settings(): void
    {
        $user = User::factory()->create([
            'role' => 'secretaire',
            'settings_sections' => ['systeme_financier'],
        ]);

        Parametre::query()->create([
            'cle' => 'modes_paiement_acceptes',
            'section' => 'systeme_financier',
            'valeur' => json_encode(['espece']),
            'input_type' => 'multiselect',
            'options' => ['espece', 'mobile_money'],
        ]);

        Parametre::query()->create([
            'cle' => 'penalites_retard',
            'section' => 'systeme_financier',
            'valeur' => 'Old',
            'input_type' => 'text',
        ]);

        $response = $this->actingAs($user)
            ->withHeader('Accept', 'application/json')
            ->put(route('configuration-app.update', 'systeme_financier'), [
                'param_modes_paiement_acceptes' => ['espece', 'mobile_money'],
                'param_penalites_retard' => 'Nouveau barème',
            ]);

        $response->assertOk();
        $response->assertJsonPath('status', 'Section "Système & finance" mise à jour avec succès.');

        $this->assertDatabaseHas('parametres', [
            'cle' => 'penalites_retard',
            'valeur' => 'Nouveau barème',
        ]);

        $this->assertSame(
            ['espece', 'mobile_money'],
            json_decode((string) Parametre::query()->where('cle', 'modes_paiement_acceptes')->value('valeur'), true)
        );
    }
}
