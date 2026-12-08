# 223 — Hero de Digital Designer : accroche, bandeau IA, points forts

- **Date** : 2026-12-04
- **Modèle** : Opus
- **Justification** : nouvelle colonne en base et mise à jour ciblée des données en dev.

## Demande
Reproduire le hero de la capture fournie pour « Digital Designer » : accroche en gras sous le titre, description, bandeau IA, 2 points forts.

## Fichiers modifiés
- `src/Entity/Formation.php` — champ `accroche` (varchar 255, nullable)
- `migrations/Version20261204120000.php` — `ADD accroche` (exécutée en dev)
- `src/Controller/Admin/FormationCrudController.php` — champ « Accroche » (onglet Hero)
- `src/ApiResource/FormationResource.php`, `src/State/FormationProvider.php` — `accroche` exposée (détail)
- `src/DataFixtures/FormationsDetailFixturesData.php` — `remplir()` gère `accroche` ; entrée `digital-designer` : accroche, descriptionCourte, bandeau, 2 points forts (Palette, Users)
- `tests/State/FormationProviderTest.php` — vérification de `accroche`
- `frontend/src/components/formation/FormationHero.jsx` — accroche affichée sous le titre (description en texte courant dans ce cas) ; fond du bandeau teinté de la couleur d'accent (aussi pour Web Developer)
- `docs/architecture/database-schema.md` — colonne `accroche`

## Données
Base de dev mise à jour par un `UPDATE` ciblé sur `digital-designer` (accroche, description_courte, bandeau_titre, bandeau_texte, points_forts) — pas de `remplir-detail`, pour ne pas écraser les volets. Les points forts saisis dans EasyAdmin (« VOUS IMAGINEZ / Vos idées prennent forme », etc.) ont été remplacés par ceux de la capture.

## Résultat
Migration OK, 193 tests OK, API OK, build OK. Rendu non vérifié dans un navigateur.

## Ajustement (bouton du bas)
- `frontend/src/lib/formation.js` : `getCtaLabel()` renvoie « Participer à une séance d’information » (formation ouverte) → même libellé dans le hero et dans le bloc « Prêt·e à vous lancer ? ». Libellé spécifique retiré de `FormationHero.jsx`.
- Libellé identique que la formation soit en recrutement ou non (« Je souhaite participer… » supprimé) — `getCtaLabel()`.

## Ajustement (missions de Digital Designer)
- 8 missions remplacées par le contenu de la capture (fixtures + UPDATE ciblé de `missions` en dev). Icônes saisies dans EasyAdmin conservées, sauf `Share-2` (absente du registre) → `Hash` et `Brain` → `Sparkles` ; plus de mission mise en avant (ambre).
- Bloc qualités de Digital Designer : titre « Votre regard fait la différence », nouvelle description, 3 points (fixtures + UPDATE ciblé en dev).
- Programme de Digital Designer : description du programme + libellés des 5 onglets (Imaginer & créer, Stratégie créative, Contenus & vidéos, Projets & échanges, Stage & emploi) — fixtures + UPDATE ciblé (libelle_onglet par position, programme_description). Titres et contenus des volets inchangés en attendant le contenu.
- Volet 1 de Digital Designer (« Imaginer & créer ») : titre, description, 4 éléments, 5 matières, 4 logiciels (sans statut Socle/Transversal, retiré en base) — fixtures + UPDATE ciblé du volet en position 1.
- Volet 2 de Digital Designer (« Stratégie créative ») : titre, description, 4 éléments, 4 matières, 5 logiciels (sans statut) — fixtures + UPDATE ciblé du volet en position 2.
- Volet 3 de Digital Designer (« Contenus & vidéos ») : titre, description, 4 éléments, 2 matières, 7 logiciels ; mise en avant ambre et badge « Module Exclusif CF2M » retirés (ancien module IA) — fixtures + UPDATE ciblé.
- Volet « Contenus & vidéos » : icône retirée (icone NULL), pas de mise en avant ambre.
- Correction : icône du volet « Contenus & vidéos » remise (WandSparkles) — l'utilisateur la garde devant « Volet 3 » ; seuls la couleur jaune et l'icône de l'onglet (liées à la mise en avant) étaient à retirer.
- Volet 4 de Digital Designer (« Projets & échanges ») : titre, description, 4 éléments, 2 matières, 4 logiciels — fixtures + UPDATE ciblé.
- Volet 5 de Digital Designer (« Stage & emploi ») : titre, description, 4 éléments, 1 matière, 2 logiciels — fixtures + UPDATE ciblé. Les 5 volets de Digital Designer sont complets.
- Auto-évaluation de Digital Designer : texte d'introduction + 5 affirmations — fixtures + UPDATE ciblé (auto_evaluation_description, affirmations_profil). Titre « Ce profil vous ressemble-t-il ? » (statique) non modifié.
- Titre de l'auto-évaluation : « Est-ce que cette formation pourrait vous plaire ? » (`AutoEvaluationSection.jsx`, toutes les formations).
- « Informations & modalités » de Digital Designer : 4 cartes (session, horaires, lieu, stage) — fixtures + UPDATE ciblé de `informations` ; panneau CF2M (commun) inchangé.
- Carte « Lieu de formation » retirée (déjà dans le panneau CF2M) : 3 cartes.
