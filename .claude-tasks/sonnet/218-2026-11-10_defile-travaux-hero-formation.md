# 218 — Défilé vertical des travaux dans le Hero formation

**Modèle** : Sonnet
**Justification** : composant UI avec animation CSS, intégration dans une mise en page existante — complexité moyenne.

## Fichiers modifiés
- `frontend/src/components/formation/DefileTravaux.jsx` (nouveau)
- `frontend/src/components/formation/FormationHero.jsx`
- `frontend/src/styles/index.css`

## Résumé
Inspiré de studio.design : un ruban d'images monte en boucle du bas vers le haut du Hero formation, dans la colonne droite, à la largeur de `EncadreConditions` (posé par-dessus, inchangé pour pouvoir être réutilisé ailleurs).
- Boucle sans saut : liste rendue deux fois, translation de 0 à -50 % (animation Tailwind `animate-defile-vertical`, 40 s).
- Fondu haut/bas via `mask-image`, pause au survol, arrêt si `prefers-reduced-motion`.
- Décoratif (`aria-hidden`), masqué sous `lg`.
- Images Unsplash provisoires (`TRAVAUX_PROVISOIRES`), à remplacer par les travaux des stagiaires via la prop `images`.
- Hero en pleine hauteur d'écran sur desktop (`lg:min-h-svh`), contenu centré verticalement : le ruban couvre toute la hauteur du hero.
