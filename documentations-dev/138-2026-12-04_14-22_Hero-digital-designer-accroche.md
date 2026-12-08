# 138 — Hero de Digital Designer : accroche, bandeau IA, points forts

- **Date** : 2026-12-04
- **Raison** : reproduire le hero de la capture fournie pour Digital Designer.

## Changements
- Nouveau champ « Accroche » (EasyAdmin, onglet Hero) : phrase en gras sous le titre. Avec une accroche, la description courte s'affiche en texte courant juste en dessous.
- Bandeau IA : fond légèrement teinté de la couleur d'accent (toutes les formations).
- Digital Designer : accroche « La créativité, avec la technique comme alliée. », nouvelle description, bandeau « L’IA est aussi intégrée à la formation. », 2 points forts (Vous imaginez / Vous apprenez ensemble).

## Fichiers
`src/Entity/Formation.php`, `migrations/Version20261204120000.php`, `src/Controller/Admin/FormationCrudController.php`, `src/ApiResource/FormationResource.php`, `src/State/FormationProvider.php`, `src/DataFixtures/FormationsDetailFixturesData.php`, `tests/State/FormationProviderTest.php`, `frontend/src/components/formation/FormationHero.jsx`, `docs/architecture/database-schema.md`.

## Déploiement
Migration à exécuter ; en préprod/prod, saisir les textes dans EasyAdmin ou lancer `app:formations:remplir-detail digital-designer` (remplace aussi les volets).
- Bouton du bloc « Prêt·e à vous lancer ? » : « Participer à une séance d’information », comme dans le hero (`frontend/src/lib/formation.js`).
- Le bouton affiche « Participer à une séance d’information » même quand la formation n'est pas en recrutement.
- Digital Designer : 8 nouvelles missions (« Créer une identité reconnaissable »… « Travailler et présenter vos idées »).
- Digital Designer : bloc qualités « Votre regard fait la différence » avec 3 points numérotés.
- Digital Designer : description du programme et noms des 5 onglets de volets.
- Digital Designer : contenu du volet « Imaginer & créer ».
- Digital Designer : contenu du volet « Stratégie créative ».
- Digital Designer : contenu du volet « Contenus & vidéos » (plus de mise en avant orange ni de badge).
- Digital Designer : volet « Contenus & vidéos » sans couleur ambre ni icône dans l’onglet (icône conservée devant « Volet 3 »).
- Digital Designer : contenu du volet « Projets & échanges ».
- Digital Designer : contenu du volet « Stage & emploi » (5 volets complets).
- Digital Designer : texte et 5 affirmations de l'auto-évaluation.
- Auto-évaluation : titre « Est-ce que cette formation pourrait vous plaire ? » (toutes les formations).
- Digital Designer : 4 cartes « Informations & modalités ».
- Digital Designer : carte « Lieu de formation » retirée (3 cartes).
