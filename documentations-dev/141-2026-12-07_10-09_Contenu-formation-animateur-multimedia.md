# Contenu de la formation Animateur multimédia

- **Date** : 2026-12-07
- **Fichier modifié** : `src/DataFixtures/FormationsDetailFixturesData.php`

## Changements
Ajout de l'entrée `animateur-multimedia` (page détail de la SPA) d'après la maquette `animateur-digital-modifie (1).html` : hero, 8 compétences, bloc qualités (6 débouchés), 5 volets avec matières et logiciels, auto-évaluation, admission (5 étapes, 4 conditions), 3 cartes d'informations.

## Raison
Remplir la page `/formations/animateur-multimedia` sur la même structure que les autres formations.

## Déploiement
Après déploiement : `php bin/console app:formations:remplir-detail animateur-multimedia`.
