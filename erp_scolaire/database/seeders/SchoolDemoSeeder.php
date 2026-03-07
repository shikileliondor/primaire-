<?php

namespace Database\Seeders;

use App\Models\AffectationPersonnel;
use App\Models\Bulletin;
use App\Models\Classe;
use App\Models\Composition;
use App\Models\Eleve;
use App\Models\EleveContact;
use App\Models\EleveIdentification;
use App\Models\EleveUrgence;
use App\Models\Enseignant;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Paiement;
use App\Models\ParentContact;
use App\Models\Paie;
use App\Models\Personnel;
use App\Models\Poste;
use App\Models\Departement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SchoolDemoSeeder extends Seeder
{
    public function run(): void
    {
        $classe = Classe::query()->first();
        $matiere = Matiere::query()->first();

        if (! $classe || ! $matiere) {
            return;
        }

        $composition = Composition::query()->firstOrCreate(
            ['nom' => 'Composition Trimestre 1'],
            [
                'description' => 'Évaluation du premier trimestre',
                'date_debut' => now()->subWeeks(3)->toDateString(),
                'date_fin' => now()->subWeeks(2)->toDateString(),
                'statut' => 'terminee',
            ]
        );

        $enseignant = Enseignant::query()->firstOrCreate(
            ['email' => 'enseignant.demo@primaire.local'],
            [
                'nom' => 'Koné',
                'prenom' => 'Aminata',
                'telephone' => '+2250700000001',
                'specialite' => 'Mathématiques',
            ]
        );

        $enseignant->classes()->syncWithoutDetaching([$classe->id]);
        $enseignant->matieres()->syncWithoutDetaching([$matiere->id]);

        $eleve = Eleve::query()->firstOrCreate(
            ['matricule' => 'ELV-0001'],
            [
                'nom' => 'Diallo',
                'prenom' => 'Mariam',
                'sexe' => 'F',
                'date_naissance' => now()->subYears(9)->toDateString(),
                'statut' => 'actif',
                'classe_id' => $classe->id,
            ]
        );

        EleveIdentification::query()->updateOrCreate(
            ['eleve_id' => $eleve->id],
            [
                'lieu_naissance' => 'Abidjan',
                'nationalite' => 'Ivoirienne',
                'date_inscription' => now()->subMonths(6)->toDateString(),
            ]
        );

        EleveContact::query()->updateOrCreate(
            ['eleve_id' => $eleve->id],
            [
                'telephone' => '+2250700000099',
                'email' => 'famille.diallo@example.com',
                'adresse' => 'Cocody, Abidjan',
            ]
        );

        EleveUrgence::query()->firstOrCreate(
            ['eleve_id' => $eleve->id, 'contact_telephone' => '+2250700000088'],
            [
                'contact_nom' => 'Diallo Ibrahim',
                'lien_avec_eleve' => 'Oncle',
            ]
        );

        $parent = ParentContact::query()->firstOrCreate(
            ['email' => 'parent.demo@primaire.local'],
            [
                'nom' => 'Diallo',
                'prenom' => 'Fatou',
                'telephone' => '+2250700000022',
                'profession' => 'Commerçante',
            ]
        );

        $eleve->parents()->syncWithoutDetaching([
            $parent->id => [
                'lien_parente' => 'Mère',
                'est_responsable_legal' => true,
                'est_contact_urgence' => true,
                'recoit_facture' => true,
            ],
        ]);

        Note::query()->updateOrCreate(
            [
                'eleve_id' => $eleve->id,
                'matiere_id' => $matiere->id,
                'enseignant_id' => $enseignant->id,
                'composition_id' => $composition->id,
            ],
            [
                'note' => 16.50,
                'coefficient' => $matiere->coefficient_defaut,
                'observation' => 'Très bon travail.',
            ]
        );

        Bulletin::query()->updateOrCreate(
            ['eleve_id' => $eleve->id, 'composition_id' => $composition->id],
            [
                'moyenne_generale' => 15.75,
                'classement' => 1,
                'appreciation' => 'Excellent trimestre.',
            ]
        );

        Paiement::query()->firstOrCreate(
            ['reference' => 'PAY-'.Str::upper(Str::random(8))],
            [
                'eleve_id' => $eleve->id,
                'type_paiement' => 'Scolarité',
                'montant' => 75000,
                'date_paiement' => now()->toDateString(),
                'methode_paiement' => 'Mobile Money',
                'statut' => 'valide',
            ]
        );

        $personnel = Personnel::query()->firstOrCreate(
            ['matricule' => 'PRS-0001'],
            [
                'nom' => 'Yao',
                'prenom' => 'Nadine',
                'date_embauche' => now()->subYears(2)->toDateString(),
                'statut' => 'actif',
            ]
        );

        $poste = Poste::query()->first();
        $departement = Departement::query()->first();

        if ($poste && $departement) {
            AffectationPersonnel::query()->firstOrCreate(
                [
                    'personnel_id' => $personnel->id,
                    'poste_id' => $poste->id,
                    'departement_id' => $departement->id,
                    'date_debut' => now()->subYear()->toDateString(),
                ],
                [
                    'type_contrat' => 'CDI',
                    'salaire_base' => 180000,
                    'statut' => 'en_cours',
                ]
            );
        }

        Paie::query()->updateOrCreate(
            ['personnel_id' => $personnel->id, 'periode' => now()->format('Y-m')],
            [
                'salaire_base' => 180000,
                'primes' => 15000,
                'retenues' => 5000,
                'net_a_payer' => 190000,
                'date_paiement' => now()->toDateString(),
                'statut' => 'paye',
            ]
        );
    }
}
