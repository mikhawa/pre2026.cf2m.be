# Contenu détaillé de la formation Web Developer Full Stack

**Modèle utilisé** : Opus

**Justification** : évolution du schéma BDD (piliers) et du contrat de l'API, en plus de la saisie du contenu.

**Branche** : `feature/35-formation-champs-detail`

## Résumé

Saisie en base du contenu de la maquette `web-developer-proposition.html` (1re formation sur 3 fournies par l'utilisateur) pour la formation `developpeur-web` : hero, 8 gestes professionnels, qualités, conditions Actiris, 5 affirmations, programme en 6 volets.
Chaque volet de la maquette contient deux encadrés, « Cours généraux et matières » et « Logiciels et outils ». Sur décision de l'utilisateur, ils ont leurs propres champs JSON sur `formation_pilier`, éditables dans EasyAdmin, exposés par l'API et affichés dans la SPA.

## Fichiers modifiés

- `src/Entity/FormationPilier.php` : champs JSON `matieres` et `logiciels`, constante `STATUTS_LOGICIEL`
- `migrations/Version20261203100000.php` : colonnes `matieres` et `logiciels` sur `formation_pilier` (migration exécutée en dev)
- `src/Form/FormationPilierType.php`, `src/Form/FormationPilierLogicielType.php` (nouveau) : collections dans EasyAdmin
- `src/State/FormationProvider.php`, `src/ApiResource/FormationResource.php` : exposition dans `GET /api/formations/{slug}`
- `src/DataFixtures/FormationsDetailFixturesData.php` : contenu `developpeur-web`, prise en charge des nouveaux champs
- `src/Command/RemplirDetailFormationsCommand.php` (nouveau) : `app:formations:remplir-detail [slug]`
- `frontend/src/components/formation/ProgramSection.jsx` : encadrés matières et logiciels
- `tests/State/FormationProviderTest.php`, `docs/architecture/database-schema.md`

## Contenu non repris (pas d'emplacement dans la SPA)

Bandeau IA du hero, les 3 pastilles « qualités », la note « à confirmer avant publication ». Les étapes de recrutement restent statiques (`RecrutementSection`).

## Vérifications

- Migration exécutée : `doctrine:schema:update --dump-sql` ne montre aucun écart sur `formation_pilier`.
- `app:formations:remplir-detail developpeur-web` : l'API renvoie les 6 volets avec matières et logiciels ; `digital-designer` est inchangé.
- Formulaire de pilier testé par soumission (test temporaire, supprimé ensuite) : matières vides filtrées, logiciels enregistrés, prototypes présents.
- PHPUnit : 193 tests OK. `npm run build` réussi.
- Non testé dans un navigateur : rendu des encadrés dans la SPA et JavaScript des collections EasyAdmin.

## Révision (même jour, demande de l'utilisateur)

- Section programme réorganisée (`ProgramSection.jsx`) : à gauche le pilier (titre, description, éléments), à droite « Cours généraux et matières » puis « Logiciels et outils ». Une seule colonne quand le pilier n'a ni matières ni logiciels (Digital Designer) et sur mobile.
- Statut des logiciels (`socle`, `propose`…) supprimé : constante de l'entité, champ du formulaire, données, PHPDoc de l'API, test, doc du schéma, badge de la SPA. Les logiciels sont désormais `{nom, description}`.
- Base de dev nettoyée en relançant `app:formations:remplir-detail developpeur-web` : plus aucun statut dans `formation_pilier.logiciels`. 193 tests OK, build OK.

## Révision 2 : « pilier » renommé en « volet » (textes, code et base)

- Entité `FormationPilier` → `FormationVolet`, formulaires `FormationVoletType`, `FormationVoletElementType`, `FormationVoletLogicielType`, collection `Formation::$volets` (`getVolets`, `addVolet`, `removeVolet`).
- Table `formation_pilier` → `formation_volet` : `migrations/Version20261203120000.php` (RENAME TABLE, données conservées, index et clé étrangère renommés). Les migrations antérieures restent inchangées.
- API : le champ `piliers` devient `volets`. SPA (`ProgramSection.jsx`) : « Le programme en N volets », « Volet 1 : … ». EasyAdmin : champ « Volets ».
- Fixtures (`'volets' =>`), commande `app:formations:remplir-detail`, test du provider et `docs/architecture/database-schema.md` mis à jour.
- Vérifié : migration exécutée sans écart de schéma (11 volets conservés), API OK, 193 tests OK, build OK.
- Préprod/prod : exécuter les migrations avant de déployer le front, qui lit désormais `volets`.

## Révision 3 : textes de la maquette encore absents de la SPA

Constat de l'utilisateur : la section métier affichait « Qu'allez-vous Web Developer Full Stack ? » au lieu de « Qu'allez-vous apprendre à développer ? ». D'autres textes de la maquette n'avaient pas non plus de place en base.

- 12 colonnes nullables sur `formation` (`migrations/Version20261203140000.php`) : `bandeau_titre`, `bandeau_texte` (hero), `metier_titre`, `metier_titre_accent`, `qualites_titre`, `qualites_points`, `programme_description`, `auto_evaluation_description`, `admission_description`, `admission_etapes`, `admission_note`, `informations`.
- EasyAdmin (`FormationCrudController`) : champs dans les onglets Hero, Le métier, Programme et Admission ; nouveaux formulaires `FormationEtapeAdmissionType` et `FormationInformationType`.
- API (`FormationResource`, `FormationProvider`) : champs exposés dans le détail.
- SPA : bandeau du hero (`FormationHero`), titre et points des qualités (`MetierSection`), intros (`ProgramSection`, `AutoEvaluationSection`), étapes, intro et note d'admission (`RecrutementSection`, qui reçoit maintenant `formation`), cartes d'informations (`OrganisationSection`), icônes CalendarDays, Clock et MapPin ajoutées dans `lib/icones.jsx`. Quand un champ est vide, l'ancien texte s'affiche : Digital Designer est inchangé.
- Contenu `developpeur-web` saisi d'après la maquette, puis base de dev mise à jour avec `app:formations:remplir-detail developpeur-web`.
- Vérifié : migration exécutée sans écart de schéma ; API OK ; 193 tests OK (test du provider étendu) ; build SPA OK ; formulaire d'édition EasyAdmin rendu sans erreur (test temporaire sur une base SQLite jetable, supprimée ensuite).
- Non repris : les photos et bandeaux d'images de la maquette (pas de champ image).

## Révision 4 : bloc qualités

Bloc qualités de `MetierSection.jsx` repensé (trop d'espace vide à droite) : avec des points, deux colonnes. À gauche, le titre, le texte et le bouton « Faire l'auto-évaluation » ; à droite, les points en cartes numérotées 01, 02, 03. Sans points (Digital Designer), la disposition d'origine est conservée. Build OK.

## Révision 5 : « Full Stack » en couleur dans le titre du hero

- Nouvelle colonne `formation.titre_mots_accent` (`migrations/Version20261203160000.php`) : nombre de derniers mots du titre affichés en couleur d'accent (vide : 1). Champ « Mots du titre en couleur » dans l'onglet Hero d'EasyAdmin, exposé par l'API (`titreMotsAccent`).
- `frontend/src/lib/formation.js` : `decouperTitre(titre, nbMotsAccent)`, utilisée par `FormationHero.jsx`.
- `developpeur-web` réglé à 2 : « Web Developer » puis « Full Stack » en couleur. Les autres formations sont inchangées.
- Vérifié : migration sans écart de schéma, API OK, 193 tests OK, build OK.

## Incident : nouveaux champs vidés par un formulaire EasyAdmin périmé

- Constat : la SPA n'affichait plus ni « Full Stack » en couleur, ni le bloc qualités, ni les autres nouveaux textes. Le code était bon, mais l'API ne renvoyait plus ces champs.
- Cause (`var/log/dev.log`) : la page d'édition EasyAdmin de `developpeur-web`, ouverte à 13:50 UTC avant l'ajout des nouveaux champs, a été enregistrée à 14:48 UTC (puis à 14:49). Symfony vide à l'enregistrement les champs absents de la requête : `titre_mots_accent`, `bandeau_*`, `metier_titre*`, `qualites_*`, intros, admission et informations ont été remis à vide.
- Correction : base de dev remise en état avec `app:formations:remplir-detail developpeur-web`. La seule modification volontaire faite dans EasyAdmin (modalité « Bruxelles ») a été reportée dans `FormationsDetailFixturesData` puis conservée.
- À retenir : après un déploiement qui ajoute des champs à un formulaire EasyAdmin, recharger la page d'édition avant d'enregistrer.

## Révision 6 (2026-12-04) : « Informations & modalités » redessinée

- Cartes d'informations : nouvelle clé optionnelle `details` (lignes `{libelle, badge, texte}`), éditable dans EasyAdmin (`FormationInformationDetailType`, collection imbriquée `__detail__`). `Formation::setInformations()` remet les lignes en liste.
- `developpeur-web` : carte Session détaillée (Préformation · 210 h, Formation qualifiante · 1 225 h, avec les dates), carte Horaires, carte Stage et attestation. La carte Lieu est retirée : l'adresse est dans le panneau du CF2M.
- `OrganisationSection.jsx` : cartes avec lignes et badges ; panneau CF2M avec photo du centre (`/images/centre-cf2m.jpg`, masquée tant que le fichier n'existe pas), coordonnées sur deux colonnes (adresse, transports, téléphone, e-mail) et bouton « Nous contacter » vers `/contact`.
- Avant le remplissage, logs vérifiés : aucun enregistrement EasyAdmin de la formation depuis l'incident, donc rien d'écrasé. 193 tests OK, build OK, formulaire de carte testé (test temporaire, supprimé ensuite).
- Photo du panneau CF2M fournie par l'utilisateur (PNG 826×547) : convertie en `public/images/centre-cf2m.jpg` (JPEG qualité 85, 57 Ko, via GD). Texte alternatif adapté au contenu réel : « Mains tapant du code sur un ordinateur portable ».
