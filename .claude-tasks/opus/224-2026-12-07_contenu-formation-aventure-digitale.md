# 224 — Contenu de la formation Aventure Digitale (3e formation)

- **Date** : 2026-12-07
- **Modèle** : Opus
- **Justification** : saisie de contenu structuré dans les fixtures et chargement en base, suite des tâches 221 et 223.

## Demande
Remplir la page détail d'« Aventure Digitale » d'après la maquette `aventure-digitale (1).html`, même structure que Web Developer et Digital Designer.

## Fichiers modifiés
- `src/DataFixtures/FormationsDetailFixturesData.php` — entrée `aventure-digitale` : accroche, description, bandeau « Recrutements en cours. », 2 points forts (Target, Rocket), 8 missions, bloc qualités (titre + 3 points), 5 volets (éléments, matières, logiciels sans statut), 5 affirmations, 4 étapes d'admission + note, 3 cartes d'informations (sans « Lieu de formation », déjà dans le panneau CF2M).

## Données
`app:formations:remplir-detail aventure-digitale` exécuté en dev. Contrôle préalable du log : un enregistrement EasyAdmin du 2026-12-07 08:31 (utilisateur 51) ne contenait que des listes vides et la description longue (non touchée) → rien de perdu.

## Non repris (hors périmètre ou commun à toutes les formations)
Photos du hero et des volets, mentions « maquette / à valider », contacts spécifiques du panneau CF2M, bloc final « Change d’orientation, change de vie. », couleur rouge de la maquette (couleur de la formation en base : #00a099), titre en base « Aventure digitale » (d minuscule).

## Résultat
API OK (5 volets, 8 missions, 3 cartes). Rendu non vérifié dans un navigateur.
