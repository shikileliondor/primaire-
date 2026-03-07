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
            'section' => 'financier',
            'valeur' => 'FCFA',
            'input_type' => 'select',
            'options' => ['FCFA', 'EUR'],
        ]);

        $response = $this->actingAs($user)->put(route('configuration-app.update', 'financier'), [
            'param_devise' => 'EUR',
        ]);

        $response->assertForbidden();
    }

    public function test_authorized_user_can_update_multiselect_and_text_settings(): void
    {
        $user = User::factory()->create([
            'role' => 'secretaire',
            'settings_sections' => ['notifications'],
        ]);

        Parametre::query()->create([
            'cle' => 'canaux_notifications',
            'section' => 'notifications',
            'valeur' => json_encode(['email']),
            'input_type' => 'multiselect',
            'options' => ['email', 'whatsapp'],
        ]);

        Parametre::query()->create([
            'cle' => 'template_absence',
            'section' => 'notifications',
            'valeur' => 'Old',
            'input_type' => 'textarea',
        ]);

        $response = $this->actingAs($user)->put(route('configuration-app.update', 'notifications'), [
            'param_canaux_notifications' => ['email', 'whatsapp'],
            'param_template_absence' => 'Nouveau template',
        ]);

        $response->assertRedirect(route('configuration-app.index', ['tab' => 'notifications']));

        $this->assertDatabaseHas('parametres', [
            'cle' => 'template_absence',
            'valeur' => 'Nouveau template',
        ]);

        $this->assertSame(
            ['email', 'whatsapp'],
            json_decode((string) Parametre::query()->where('cle', 'canaux_notifications')->value('valeur'), true)
        );
    }
}
