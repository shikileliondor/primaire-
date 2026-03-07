<?php

namespace Database\Seeders;

use App\Models\Parametre;
use Illuminate\Database\Seeder;

class ParametreSeeder extends Seeder
{
    public function run(): void
    {
        $parametres = [
            // 1) Informations générales
            [
                'cle' => 'nom_ecole',
                'section' => 'general',
                'valeur' => 'Primaire Démo',
                'input_type' => 'text',
                'description' => 'Nom officiel de l\'école.',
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
                'description' => 'Téléphone principal de contact.',
            ],
            [
                'cle' => 'email_ecole',
                'section' => 'general',
                'valeur' => 'contact@primaire-demo.ci',
                'input_type' => 'email',
                'description' => 'Email officiel de l\'école.',
            ],
            [
                'cle' => 'site_web_ecole',
                'section' => 'general',
                'valeur' => 'https://primaire-demo.ci',
                'input_type' => 'url',
                'description' => 'Site web officiel de l\'école.',
            ],
            [
                'cle' => 'logo_slogan_ecole',
                'section' => 'general',
                'valeur' => 'Excellence et discipline',
                'input_type' => 'textarea',
                'description' => 'Slogan affiché avec le logo.',
            ],

            // 2) Paramètres académiques
            [
                'cle' => 'annee_scolaire',
                'section' => 'academique',
                'valeur' => '2025-2026',
                'input_type' => 'text',
                'description' => 'Année scolaire active.',
            ],
            [
                'cle' => 'trimestres_semestres_dates',
                'section' => 'academique',
                'valeur' => 'T1: 15/09 - 15/12; T2: 06/01 - 31/03; T3: 14/04 - 30/06',
                'input_type' => 'textarea',
                'description' => 'Calendrier des périodes académiques.',
            ],
            [
                'cle' => 'niveaux_classes',
                'section' => 'academique',
                'valeur' => json_encode(['CP1', 'CP2', 'CE1', 'CE2', 'CM1', 'CM2'], JSON_UNESCAPED_UNICODE),
                'input_type' => 'multiselect',
                'options' => ['CP1', 'CP2', 'CE1', 'CE2', 'CM1', 'CM2'],
                'description' => 'Liste des niveaux/classes disponibles.',
            ],
            [
                'cle' => 'matieres_disciplines',
                'section' => 'academique',
                'valeur' => json_encode(['Français', 'Mathématiques', 'Anglais', 'Sciences', 'EPS', 'Arts'], JSON_UNESCAPED_UNICODE),
                'input_type' => 'multiselect',
                'options' => ['Français', 'Mathématiques', 'Anglais', 'Sciences', 'EPS', 'Arts'],
                'description' => 'Matières enseignées dans l\'établissement.',
            ],
            [
                'cle' => 'grille_notation',
                'section' => 'academique',
                'valeur' => '/20 - Mention Bien dès 14',
                'input_type' => 'text',
                'description' => 'Système de notation utilisé.',
            ],

            // 3) Inscriptions & élèves
            [
                'cle' => 'documents_requis_inscription',
                'section' => 'inscriptions_eleves',
                'valeur' => json_encode(['Extrait de naissance', 'Photo', 'Carnet de vaccination'], JSON_UNESCAPED_UNICODE),
                'input_type' => 'multiselect',
                'options' => ['Extrait de naissance', 'Photo', 'Carnet de vaccination', 'Certificat de scolarité', 'Pièce parent'],
                'description' => 'Documents nécessaires pour une inscription.',
            ],
            [
                'cle' => 'age_min_max_par_niveau',
                'section' => 'inscriptions_eleves',
                'valeur' => 'CP1: 5-7 ans; CP2: 6-8 ans; CE1: 7-9 ans',
                'input_type' => 'textarea',
                'description' => 'Règles d\'âge par classe.',
            ],
            [
                'cle' => 'max_eleves_par_classe',
                'section' => 'inscriptions_eleves',
                'valeur' => '45',
                'input_type' => 'number',
                'description' => 'Capacité maximale autorisée.',
            ],
            [
                'cle' => 'options_extrascolaires',
                'section' => 'inscriptions_eleves',
                'valeur' => json_encode(['Foot', 'Musique', 'Informatique'], JSON_UNESCAPED_UNICODE),
                'input_type' => 'multiselect',
                'options' => ['Foot', 'Basket', 'Musique', 'Danse', 'Informatique', 'Arts'],
                'description' => 'Activités proposées aux élèves.',
            ],

            // 4) Frais scolaires
            [
                'cle' => 'frais_par_classe',
                'section' => 'frais_scolaires',
                'valeur' => 'CP1: inscription 25 000, scolarité 90 000; CE2: inscription 30 000, scolarité 100 000',
                'input_type' => 'textarea',
                'description' => 'Montants par classe et type de frais.',
            ],
            [
                'cle' => 'types_frais',
                'section' => 'frais_scolaires',
                'valeur' => json_encode(['inscription', 'scolarite', 'uniforme', 'cantine'], JSON_UNESCAPED_UNICODE),
                'input_type' => 'multiselect',
                'options' => ['inscription', 'scolarite', 'uniforme', 'cantine', 'transport', 'activites'],
                'description' => 'Liste des types de frais appliqués.',
            ],
            [
                'cle' => 'devise_frais',
                'section' => 'frais_scolaires',
                'valeur' => 'FCFA',
                'input_type' => 'select',
                'options' => ['FCFA', 'EUR', 'USD'],
                'description' => 'Devise des frais scolaires.',
            ],
            [
                'cle' => 'frais_obligatoires',
                'section' => 'frais_scolaires',
                'valeur' => json_encode(['inscription', 'scolarite'], JSON_UNESCAPED_UNICODE),
                'input_type' => 'multiselect',
                'options' => ['inscription', 'scolarite', 'uniforme', 'cantine', 'transport', 'activites'],
                'description' => 'Types de frais obligatoires.',
            ],
            [
                'cle' => 'validite_tarifs',
                'section' => 'frais_scolaires',
                'valeur' => '2025-09-01 au 2026-07-31',
                'input_type' => 'text',
                'description' => 'Période de validité des tarifs (optionnel).',
            ],

            // 5) Personnel
            [
                'cle' => 'postes_personnel',
                'section' => 'personnel',
                'valeur' => json_encode(['enseignant', 'direction', 'surveillant', 'comptable'], JSON_UNESCAPED_UNICODE),
                'input_type' => 'multiselect',
                'options' => ['enseignant', 'direction', 'surveillant', 'comptable', 'secretaire'],
                'description' => 'Postes disponibles dans l\'école.',
            ],
            [
                'cle' => 'max_par_poste',
                'section' => 'personnel',
                'valeur' => 'enseignant: 20; direction: 4; surveillant: 6',
                'input_type' => 'textarea',
                'description' => 'Nombre maximum autorisé par poste.',
            ],
            [
                'cle' => 'horaires_regles_presence_personnel',
                'section' => 'personnel',
                'valeur' => 'Lun-Ven 07:30-16:30; retard > 15 min notifié',
                'input_type' => 'textarea',
                'description' => 'Règles d\'horaires et de présence.',
            ],

            // 6) Paramètres financiers & systèmes
            [
                'cle' => 'modes_paiement_acceptes',
                'section' => 'systeme_financier',
                'valeur' => json_encode(['espece', 'mobile_money', 'virement_bancaire'], JSON_UNESCAPED_UNICODE),
                'input_type' => 'multiselect',
                'options' => ['espece', 'mobile_money', 'virement_bancaire', 'cheque', 'carte'],
                'description' => 'Moyens de paiement acceptés.',
            ],
            [
                'cle' => 'penalites_retard',
                'section' => 'systeme_financier',
                'valeur' => '5% après 5 jours de retard',
                'input_type' => 'text',
                'description' => 'Règle de pénalités pour retard de paiement.',
            ],
            [
                'cle' => 'langue_interface',
                'section' => 'systeme_financier',
                'valeur' => 'fr',
                'input_type' => 'select',
                'options' => ['fr', 'en'],
                'description' => 'Langue principale de l\'interface.',
            ],
            [
                'cle' => 'format_date_heure',
                'section' => 'systeme_financier',
                'valeur' => 'dd/mm/yyyy HH:mm',
                'input_type' => 'text',
                'description' => 'Format par défaut de date et d\'heure.',
            ],
            [
                'cle' => 'couleurs_logo_interface',
                'section' => 'systeme_financier',
                'valeur' => 'Violet #4f46e5 + logo officiel',
                'input_type' => 'text',
                'description' => 'Thème visuel de l\'interface.',
            ],
            [
                'cle' => 'notifications_alertes',
                'section' => 'systeme_financier',
                'valeur' => json_encode(['retards_paiement', 'absences', 'notes_publiees'], JSON_UNESCAPED_UNICODE),
                'input_type' => 'multiselect',
                'options' => ['retards_paiement', 'absences', 'notes_publiees', 'rappels_inscription'],
                'description' => 'Notifications et alertes activées.',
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
