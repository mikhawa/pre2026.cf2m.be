# 229 — Effet de survol « isolation de groupe » sur les cartes missions

- **Modèle** : Opus (session) — tâche de niveau Sonnet (composant frontend)
- **Justification** : modification CSS/JSX d'un composant React, sans impact métier
- **Fichier modifié** : `frontend/src/components/formation/MetierSection.jsx`

## Résumé
- `motion.ul` des missions reçoit la classe `group`.
- Le `motion.li` ne porte plus que l'animation d'apparition `fadeInUp` (motion écrit
  `opacity`/`transform` en inline, ce qui écraserait les classes de survol).
- Nouveau `div` intérieur portant la carte + l'effet : au survol d'une carte, les autres
  passent à 50 % d'opacité et `scale-95`, la carte survolée garde 100 % et grandit
  (`scale-105`, au lieu du `-translate-y` de l'exemple d'origine) avec une ombre portée.
- `!` sur `hover:opacity-100` et `hover:scale-105` : même spécificité que `group-hover:*`.
- `motion-reduce:transition-none` pour l'accessibilité.

## Résultat
Build Vite OK (conteneur `frontend`). Vérification visuelle à faire par l'utilisateur.
