# 220 — Alias bash pour le terminal Ubuntu (WSL)

**Modèle utilisé** : Opus

**Justification** : tâche simple (portage d'alias), réalisée dans la continuité d'une session Opus consacrée au déplacement du projet dans WSL2 (lenteur des pages due au montage du disque Windows).

## Fichiers modifiés
- `alias.sh` (nouveau) — équivalent bash de `alias.ps1`
- `~/.bashrc` (hors dépôt) — chargement automatique de `alias.sh`

## Résumé
Le projet est désormais utilisé depuis `~/projects/pre2026.cf2m.be` (Ubuntu-24.04, WSL2). `alias.ps1` ne fonctionnant qu'en PowerShell,
`alias.sh` reprend les mêmes raccourcis (Docker, Symfony, Git) sous forme de fonctions bash, chargées par `~/.bashrc`.
Comme `alias.ps1`, le fichier n'est pas versionné pour l'instant.
