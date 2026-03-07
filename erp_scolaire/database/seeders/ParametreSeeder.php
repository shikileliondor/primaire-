<?php

namespace Database\Seeders;

use App\Models\Parametre;
use Illuminate\Database\Seeder;

class ParametreSeeder extends Seeder
{
    public function run(): void
    {
        $parametres = [
            // Général
            [
                'cle' => 'nom_ecole',
                'section' => 'general',
                'valeur' => 'Primaire Démo',
                'input_type' => 'text',
                'description' => 'Nom officiel de l\'école affiché sur les documents.',
            ],
            [
                'cle' => 'adresse_ecole',
                'section' => 'general',
                'valeur' => 'Abidjan, Côte d\'Ivoire',
                'input_type' => 'textarea',
                'description' => 'Adresse physique de l\'école.',
            ],
            [
                'cle' => 'telephone_ecole',
                'section' => 'general',
                'valeur' => '+225 0700000000',
                'input_type' => 'tel',
                'description' => 'Numéro de contact principal de l\'école.',
            ],
            [
                'cle' => 'email_ecole',
                'section' => 'general',
                'valeur' => 'contact@primaire-demo.ci',
                'input_type' => 'email',
                'description' => 'Adresse email de contact.',
            ],
            [
                'cle' => 'site_web_ecole',
                'section' => 'general',
                'valeur' => 'https://primaire-demo.ci',
                'input_type' => 'url',
                'description' => 'Site web officiel.',
            ],
            [
                'cle' => 'annee_scolaire',
                'section' => 'general',
                'valeur' => '2025-2026',
                'input_type' => 'text',
                'description' => 'Année scolaire active.',
            ],
            [
                'cle' => 'mode_fonctionnement',
                'section' => 'general',
                'valeur' => 'annee_complete',
                'input_type' => 'select',
                'options' => ['semestre', 'annee_complete'],
                'description' => 'Mode de fonctionnement académique.',
            ],

            // Académique
            [
                'cle' => 'niveaux_disponibles',
                'section' => 'academique',
                'valeur' => json_encode(['CP1', 'CP2', 'CE1', 'CE2', 'CM1', 'CM2'], JSON_UNESCAPED_UNICODE),
                'input_type' => 'multiselect',
                'options' => ['CP1', 'CP2', 'CE1', 'CE2', 'CM1', 'CM2'],
                'description' => 'Liste des niveaux/classes disponibles.',
            ],
            [
                'cle' => 'matieres_enseignees',
                'section' => 'academique',
                'valeur' => json_encode(['Français', 'Mathématiques', 'Anglais', 'Sciences', 'EPS', 'Arts'], JSON_UNESCAPED_UNICODE),
                'input_type' => 'multiselect',
                'options' => ['Français', 'Mathématiques', 'Anglais', 'Sciences', 'EPS', 'Arts'],
                'description' => 'Matières enseignées dans l\'établissement.',
            ],
            [
                'cle' => 'nombre_compositions_par_matiere',
                'section' => 'academique',
                'valeur' => '2',
                'input_type' => 'number',
                'description' => 'Nombre de compositions avant l\'examen.',
            ],
            [
                'cle' => 'seuil_reussite_matiere',
                'section' => 'academique',
                'valeur' => '10',
                'input_type' => 'number',
                'description' => 'Note minimale pour valider une matière.',
            ],

            // Financier
            [
                'cle' => 'devise',
                'section' => 'financier',
                'valeur' => 'FCFA',
                'input_type' => 'select',
                'options' => ['FCFA', 'EUR', 'USD'],
                'description' => 'Devise de référence des opérations financières.',
            ],
            [
                'cle' => 'modes_paiement',
                'section' => 'financier',
                'valeur' => json_encode(['espece', 'mobile_money', 'virement_bancaire'], JSON_UNESCAPED_UNICODE),
                'input_type' => 'multiselect',
                'options' => ['espece', 'mobile_money', 'virement_bancaire'],
                'description' => 'Modes de paiement autorisés.',
            ],
            [
                'cle' => 'date_limite_paiement',
                'section' => 'financier',
                'valeur' => '10',
                'input_type' => 'number',
                'description' => 'Jour limite de paiement mensuel (1-31).',
            ],

            // Notifications
            [
                'cle' => 'canaux_notifications',
                'section' => 'notifications',
                'valeur' => json_encode(['whatsapp', 'telegram', 'email'], JSON_UNESCAPED_UNICODE),
                'input_type' => 'multiselect',
                'options' => ['whatsapp', 'telegram', 'email'],
                'description' => 'Canaux de communication actifs.',
            ],
            [
                'cle' => 'notifications_par_defaut',
                'section' => 'notifications',
                'valeur' => json_encode(['parents', 'enseignants'], JSON_UNESCAPED_UNICODE),
                'input_type' => 'multiselect',
                'options' => ['parents', 'enseignants', 'admin'],
                'description' => 'Cibles des notifications automatiques.',
            ],
            [
                'cle' => 'template_absence',
                'section' => 'notifications',
                'valeur' => 'Bonjour {{parent_nom}}, {{eleve_nom}} est absent(e) le {{date}}.',
                'input_type' => 'textarea',
                'description' => 'Template notification absence.',
            ],
            [
                'cle' => 'template_paiement_manquant',
                'section' => 'notifications',
                'valeur' => 'Rappel: le paiement de {{eleve_nom}} est attendu avant le {{date_limite}}.',
                'input_type' => 'textarea',
                'description' => 'Template notification paiement manquant.',
            ],
            [
                'cle' => 'template_note_disponible',
                'section' => 'notifications',
                'valeur' => 'Les notes de {{eleve_nom}} sont disponibles pour {{periode}}.',
                'input_type' => 'textarea',
                'description' => 'Template notification notes disponibles.',
            ],

            // Présence & discipline
            [
                'cle' => 'statuts_presence',
                'section' => 'presence_discipline',
                'valeur' => json_encode(['present', 'absent', 'justifie', 'retard'], JSON_UNESCAPED_UNICODE),
                'input_type' => 'multiselect',
                'options' => ['present', 'absent', 'justifie', 'retard'],
                'description' => 'Liste des statuts disponibles pour la présence.',
            ],
            [
                'cle' => 'seuil_absences_alerte',
                'section' => 'presence_discipline',
                'valeur' => '3',
                'input_type' => 'number',
                'description' => 'Nombre d\'absences déclenchant une alerte.',
            ],

            // Administration
            [
                'cle' => 'duree_session_minutes',
                'section' => 'admin_securite',
                'valeur' => '60',
                'input_type' => 'number',
                'description' => 'Durée de session avant expiration.',
                'is_system' => true,
            ],
            [
                'cle' => 'politique_mot_de_passe',
                'section' => 'admin_securite',
                'valeur' => 'minimum_8_caracteres',
                'input_type' => 'select',
                'options' => ['minimum_8_caracteres', 'minimum_12_caracteres', 'fort'],
                'description' => 'Politique de complexité des mots de passe.',
                'is_system' => true,
            ],
        ];

        foreach ($parametres as $parametre) {
            Parametre::query()->updateOrCreate(
                ['cle' => $parametre['cle']],
                [
                    'section' => $parametre['section'] ?? 'general',
                    'valeur' => $parametre['valeur'] ?? null,
                    'input_type' => $parametre['input_type'] ?? 'text',
                    'options' => $parametre['options'] ?? null,
                    'description' => $parametre['description'] ?? 'Paramètre initial généré automatiquement.',
                    'is_system' => $parametre['is_system'] ?? false,
                ]
            );
        }
    }
}
