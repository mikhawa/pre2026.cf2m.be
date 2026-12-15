# 214 — Alias PowerShell du projet

**Modèle** : Haiku (exécuté par Opus 5.5)
**Justification** : script de confort et configuration d'éditeur, sans logique métier.

## Fichiers modifiés
- `alias.ps1` (nouveau) : équivalents PowerShell des alias bash de `RACCOURCIS.md` (Docker, Symfony, Git)
- `.vscode/settings.json` (nouveau) : profil de terminal « PowerShell CF2m » qui charge `alias.ps1`
- `RACCOURCIS.md` : section PowerShell réécrite (l'ancienne fonction `serve` était cassée : `;` manquant)

## Résumé
Les alias de `RACCOURCIS.md` sont en syntaxe bash et ne fonctionnent pas dans le terminal PowerShell de VS Code.
Sans toucher au profil PowerShell global, `alias.ps1` définit des fonctions (seule façon de passer des arguments),
chargées automatiquement par VS Code dans ce projet. Les alias intégrés `gc`, `gps` et `fl` sont supprimés de la session
avant redéfinition. Les commandes Symfony passent par `docker compose exec php`, puisque PHP tourne dans Docker.
