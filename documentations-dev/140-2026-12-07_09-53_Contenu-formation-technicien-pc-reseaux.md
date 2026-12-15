# Contenu de la formation Technicien PC & Réseaux

- **Date** : 2026-12-07 09:53
- **Fichier modifié** : `src/DataFixtures/FormationsDetailFixturesData.php`

## Changements
Ajout de l'entrée `technicien-reseaux` (contenu de la page détail de la SPA) d'après la maquette `technicien-pc-reseaux-actualise.html` : hero, 8 compétences, bloc qualités, 5 volets avec matières et logiciels, auto-évaluation, admission (4 étapes, 4 conditions), 3 cartes d'informations.

## Raison
Remplir la page `/formations/technicien-reseaux` sur la même structure que Web Developer, Digital Designer et Aventure Digitale.

## Déploiement
Après déploiement : `php bin/console app:formations:remplir-detail technicien-reseaux`.
