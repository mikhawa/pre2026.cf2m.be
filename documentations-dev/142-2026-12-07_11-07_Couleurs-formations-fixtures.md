# Couleurs des formations dans FormationsDetailFixturesData

- **Date** : 2026-12-07
- **Fichier modifié** : `src/DataFixtures/FormationsDetailFixturesData.php`

## Changements
- Couleurs principale et secondaire ajoutées pour aventure-digitale, animateur-multimedia, technicien-reseaux, digital-designer et developpeur-web (valeurs de la base de dev).
- `remplir()` applique ces couleurs lorsqu'elles sont renseignées.
- Horaire d'Animateur.rice Digital aligné sur la saisie EasyAdmin.

## Raison
Les couleurs n'existaient qu'en base de dev ; `ProdFixtures` utilisait #25365f pour toutes les formations.

## Déploiement
`php bin/console app:formations:remplir-detail <slug>` pose désormais aussi les couleurs.
