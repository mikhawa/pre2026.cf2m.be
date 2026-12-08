# 137 — Volets du programme : nouvelle mise en page et photo par volet

- **Date** : 2026-12-04
- **Raison** : avec plus de 6 matières et plus de 5 logiciels, la colonne de droite du volet devenait trop longue ; maquette fournie par l'utilisateur.

## Changements
- Chaque volet peut recevoir une photo dans EasyAdmin (Formations → Programme → volet → « Photo du volet »). Sans photo, un bloc à rayures grises l'annonce.
- Page formation (SPA) : en haut à gauche, texte et éléments numérotés « 01 », « 02 »… ; en haut à droite, la photo puis « Cours généraux et matières » ; en dessous, sur toute la largeur, « Logiciels et outils » (jusqu’à 4 cartes par ligne).
- API : nouveau champ `imageUrl` dans chaque volet.

## Fichiers
`config/packages/vich_uploader.yaml`, `src/Entity/FormationVolet.php`, `migrations/Version20261204100000.php`, `src/Form/FormationVoletType.php`, `src/State/FormationProvider.php`, `src/ApiResource/FormationResource.php`, `tests/State/FormationProviderTest.php`, `frontend/src/components/formation/ProgramSection.jsx`, `docs/architecture/database-schema.md`.

## Déploiement
Exécuter `doctrine:migrations:migrate` avant de déployer le front.
- Hero : bouton « Participer à une séance d’information » et lien « Voir les N volets de la formation ↓ » vers le programme (`FormationHero.jsx`).
