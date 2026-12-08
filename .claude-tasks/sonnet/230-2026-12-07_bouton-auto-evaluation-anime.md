# 230 — Bouton « Faire l'auto-évaluation » animé (balise + particules)

- **Modèle** : Opus (session) — tâche de niveau Sonnet (composant frontend)
- **Justification** : composant React + keyframes Tailwind, sans impact métier
- **Fichiers modifiés** :
  - `frontend/src/components/formation/MetierSection.jsx`
  - `frontend/src/styles/index.css`

## Résumé
Adaptation de l'effet « animated CTA hero button » (codefronts.com) au bouton d'auto-évaluation :
- Nouveau composant interne `BoutonAutoEvaluation` : deux anneaux (`::before` / `::after`,
  décalés de 0,7 s) pulsent autour du bouton, dans la couleur d'accent de la formation (`--balise`).
- Au survol : léger soulèvement + halo blanc renforcé.
- Au clic : 12 particules (accent, ambre, blanc, bleu, rose) jaillissent du point de clic
  (centre du bouton au clavier). Gérées en état React, retirées à `animationend`.
- Keyframes `balise` et `eclat` ajoutées dans `@theme inline` (les keyframes d'origine
  n'étaient pas fournies, elles ont été reconstituées).
- `prefers-reduced-motion` : ni anneaux ni particules.

## Résultat
Build Vite OK (conteneur `frontend`). Vérification visuelle à faire par l'utilisateur.
