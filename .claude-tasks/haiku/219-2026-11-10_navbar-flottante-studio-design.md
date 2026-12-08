# 219 — Navbar flottante façon studio.design

**Modèle** : Haiku
**Justification** : changement de classes Tailwind sur un seul élément, sans logique.

## Fichiers modifiés
- `frontend/src/components/layout/Navbar.jsx`

## Résumé
Le `<header>` reprend le style relevé dans le CSS de studio.design (classe `_c1`) : barre fixe décollée des bords (20px en haut et sur les côtés, 10px sur mobile), fond totalement transparent, `backdrop-filter: blur(50px)`, coins arrondis 4px, hauteur 72px. Plus de changement de fond, d'ombre ni de bordure au scroll ; la couleur des liens (blanc sur l'accueil avant scroll) est conservée. Position et contenu des éléments inchangés.
