# 215 — Agent design-review étendu à la SPA React

**Modèle** : Haiku (exécuté par Opus 5.5)
**Justification** : mise à jour du prompt d'un agent de revue, sans code applicatif.

## Fichiers modifiés
- `.claude/agents/design-review.md` : description, contexte et grille de revue étendus à `frontend/`

## Résumé
L'agent ne connaissait que la stack Twig + Bootstrap + Stimulus/Turbo, alors que le front public migre vers la SPA React
(Vite, Tailwind 4, Radix, motion). Il distingue désormais les deux périmètres : structure de `frontend/src/`, tokens de
`index.css`, primitives `ui/` et `cn()`, variantes `animations.js`, accessibilité spécifique (modales Radix, icônes lucide,
`prefers-reduced-motion`), navigation `react-router`. `frontend/dist/` est exclu de la revue. La partie Twig est conservée
pour le back-office EasyAdmin.
