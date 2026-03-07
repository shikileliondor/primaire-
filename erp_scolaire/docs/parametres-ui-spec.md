# Spécification des champs de configuration (discussion + implémentation MVP)

Ce document décrit la fusion **métier + UX** implémentée pour l'écran **Configuration App**.

## Navigation

- Écran principal: `Configuration App`
- 6 onglets:
  1. Général
  2. Académique
  3. Financier
  4. Notifications
  5. Présence & discipline
  6. Sécurité & Administration

## Général

| Clé | Libellé | Type UI recommandé | Exemple |
|---|---|---|---|
| `nom_ecole` | Nom de l'école | Texte | Primaire Démo |
| `adresse_ecole` | Adresse | Zone de texte | Abidjan, Côte d'Ivoire |
| `telephone_ecole` | Téléphone | Téléphone | +225 0700000000 |
| `email_ecole` | Email | Email | contact@primaire-demo.ci |
| `site_web_ecole` | Site web | URL | https://primaire-demo.ci |
| `annee_scolaire` | Année scolaire | Texte (`YYYY-YYYY`) | 2025-2026 |
| `mode_fonctionnement` | Mode de fonctionnement | Menu déroulant | semestre / annee_complete |

## Académique

| Clé | Libellé | Type UI recommandé | Exemple |
|---|---|---|---|
| `niveaux_disponibles` | Niveaux/classes | Multi-sélection | CP1, CP2, CE1, CE2, CM1, CM2 |
| `matieres_enseignees` | Matières | Multi-sélection | Français, Mathématiques... |
| `nombre_compositions_par_matiere` | Nb compositions | Numérique | 2 |
| `seuil_reussite_matiere` | Seuil matière | Numérique | 10 |

## Financier

| Clé | Libellé | Type UI recommandé | Exemple |
|---|---|---|---|
| `devise` | Devise | Menu déroulant | FCFA |
| `modes_paiement` | Modes de paiement | Multi-sélection | espèce, mobile money, virement |
| `date_limite_paiement` | Date limite | Numérique (jour du mois) | 10 |

## Notifications

| Clé | Libellé | Type UI recommandé | Exemple |
|---|---|---|---|
| `canaux_notifications` | Canaux | Multi-sélection | WhatsApp, Telegram, email |
| `notifications_par_defaut` | Destinataires | Multi-sélection | parents, enseignants |
| `template_absence` | Template absence | Zone de texte | Bonjour {{parent_nom}}... |
| `template_paiement_manquant` | Template paiement | Zone de texte | Rappel: le paiement... |
| `template_note_disponible` | Template note | Zone de texte | Les notes de ... |

## Présence & discipline

| Clé | Libellé | Type UI recommandé | Exemple |
|---|---|---|---|
| `statuts_presence` | Statuts de présence | Multi-sélection | présent, absent, justifié, retard |
| `seuil_absences_alerte` | Seuil alerte absences | Numérique | 3 |

## Administration & sécurité

| Clé | Libellé | Type UI recommandé | Exemple |
|---|---|---|---|
| `duree_session_minutes` | Durée de session | Numérique | 60 |
| `politique_mot_de_passe` | Politique mot de passe | Menu déroulant | minimum_8_caracteres |

## Permissions fines par rôle

- Le modèle `users` porte:
  - `role` (ex: admin, enseignant, secrétaire)
  - `settings_sections` (JSON des sections modifiables)
- Règle:
  - `admin` => accès complet
  - autre rôle => accès limité aux sections présentes dans `settings_sections`

## Évolution BD retenue

Conserver le format clé/valeur et ajouter des métadonnées de rendu dans `parametres`:

- `section`
- `input_type`
- `options`
- `is_system`

Cela permet de piloter dynamiquement les champs (texte, email, select, multiselect...) sans coder un formulaire spécifique pour chaque clé.
