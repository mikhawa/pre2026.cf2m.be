# 213 — Ports Docker paramétrables

**Modèle** : Haiku (exécuté par Opus 5.5)
**Justification** : modification de configuration simple, sans logique métier.

## Fichiers modifiés
- `docker-compose.yml` : ports hôte en `${VAR:-défaut}` (`NGINX_PORT`, `VITE_PORT`, `DB_PORT`, `PMA_PORT`, `MAILPIT_UI_PORT`, `MAILPIT_SMTP_PORT`)
- `.env` : bloc commenté listant les variables et leurs valeurs par défaut
- `docs/devops/docker-setup.md` : colonne « Variable », section « Changer un port », retrait de la ligne obsolète du service `node`
- `README.md` : renvoi vers la doc Docker pour les variables de port

## Résumé
Suite à une discussion avec un collègue, les ports publiés sur l'hôte deviennent surchargeables par poste
sans modifier de fichier versionné. Par défaut, rien ne change. Seul le port côté hôte varie : le port
interne (5173 pour Vite) reste fixe, donc `frontend/vite.config.js` n'est pas modifié.
Docker Compose ne lisant pas `.env.local`, la surcharge se fait via le shell ou `--env-file .env --env-file .env.local`.

Vérifié avec `docker compose config` (ports par défaut) et `VITE_PORT=5174 docker compose config` (published 5174, target 5173).
