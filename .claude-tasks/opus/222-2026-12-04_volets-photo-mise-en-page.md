# 222 — Volets du programme : nouvelle mise en page et photo par volet

- **Date** : 2026-12-04
- **Modèle** : Opus
- **Justification** : changement de schéma (nouvelle colonne et upload VichUploader sur une entité imbriquée dans une collection EasyAdmin) et refonte de mise en page.

## Demande
Refaire le panneau d'un volet selon la maquette fournie : les matières (plus de 6) et les logiciels (plus de 5) ne tiennent plus dans la colonne de droite. Photo téléversée par volet (choix de l'utilisateur), sans pastille sur la photo.

## Fichiers modifiés
- `config/packages/vich_uploader.yaml` — mapping `formation_volet_image` (`/uploads/formation-volets`)
- `src/Entity/FormationVolet.php` — `#[Vich\Uploadable]`, `imageFile` (Assert\Image 5 Mo, jpeg/png/webp), `image`, `updatedAt`
- `migrations/Version20261204100000.php` — `ADD image VARCHAR(255)`, `ADD updated_at DATETIME` (exécutée en dev)
- `src/Form/FormationVoletType.php` — champ `imageFile` (VichImageType, suppression possible)
- `src/State/FormationProvider.php` — `imageUrl` dans chaque volet (closure non statique pour `$this->packages`)
- `src/ApiResource/FormationResource.php` — PHPDoc de `$volets`
- `tests/State/FormationProviderTest.php` — `imageUrl` rempli et nul
- `frontend/src/components/formation/ProgramSection.jsx` — haut : texte et éléments 2×2 numérotés « 01… » à gauche, photo (ou rayures) à droite ; bas, pleine largeur : matières en pastilles, logiciels en grille jusqu'à 5 colonnes
- `docs/architecture/database-schema.md` — colonnes `image` et `updated_at` de `formation_volet`

## Résultat
- Migration OK, aucun écart de schéma sur `formation_volet` ; `lint:container` OK
- 193 tests OK ; formulaire du volet rendu avec le champ photo (test temporaire supprimé)
- API : `imageUrl` à `null` pour les 6 volets de `developpeur-web` ; build SPA OK
- Rendu non vérifié dans un navigateur
- Préprod/prod : exécuter la migration avant de déployer le front

## Ajustement (2e maquette)
- « Cours généraux et matières » déplacé dans la colonne droite, sous la photo (la photo s'étire pour remplir la hauteur restante).
- « Logiciels et outils » seul en pleine largeur, grille de 4 cartes par ligne sur grand écran (2 sur tablette).
- Pastille sur la photo toujours absente (choix de l'utilisateur).

## Ajustement (bouton du hero)
- `frontend/src/components/formation/FormationHero.jsx` : bouton « Participer à une séance d’information » (formation ouverte ; libellé « complet » inchangé, bloc CTA du bas inchangé car `getCtaLabel()` est partagé) ; lien « Voir les N volets de la formation ↓ » vers `#programme`, en couleur d'accent soulignée, affiché seulement s'il y a des volets. Couleurs existantes conservées.
