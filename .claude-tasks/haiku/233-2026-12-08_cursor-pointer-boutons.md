# 233 — Curseur main sur tous les boutons de la SPA

- **Modèle** : Opus (session) — tâche de niveau Haiku (règle CSS simple)
- **Justification** : une règle de base CSS
- **Fichier modifié** : `frontend/src/styles/index.css`

## Résumé
Tailwind 4 ne met plus `cursor: pointer` sur les `<button>`. Règle ajoutée dans `@layer base` :
`button:not(:disabled), [role="button"]:not(:disabled) { cursor: pointer; }`.
Les utilitaires `cursor-*` restent prioritaires ; les boutons désactivés gardent le curseur normal.
Effet sur toute la SPA (choix de l'utilisateur : règle globale plutôt que bouton par bouton).

## Résultat
Build Vite OK, règle présente dans le CSS généré.
