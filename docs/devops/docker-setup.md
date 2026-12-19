# Environnement Docker — Développement

## Services (docker-compose.yml)
| Service | Image             | Port local (défaut) | Variable | Rôle |
|---------|-------------------|---------------------|----------|------|
| php | custom/php8.5-fpm | — | — | App Symfony |
| nginx | nginx:alpine      | 8085 | `NGINX_PORT` | Reverse proxy |
| db | mariadb:11.4      | 3307 | `DB_PORT` | Base de données |
| phpmyadmin | phpmyadmin:latest | 8181 | `PMA_PORT` | Interface de gestion BDD |
| mailer | mailpit           | 8025 / 1025 | `MAILPIT_UI_PORT` / `MAILPIT_SMTP_PORT` | SMTP de test (interface web / SMTP) |
| frontend | node:24-alpine | 5173 | `VITE_PORT` | Serveur de dev Vite de la SPA React (`frontend/`), relaie `/api`, `/admin`… vers nginx |

### Changer un port (conflit sur le poste)
Seul le port côté hôte change, le port interne au conteneur reste le même. Docker Compose lit `.env` mais **pas** `.env.local` :
```bash
VITE_PORT=5174 docker compose up -d                          # ponctuel, via le shell
docker compose --env-file .env --env-file .env.local up -d   # durable : variables placées dans .env.local (non commité)
```

## Commandes quotidiennes
```bash
docker compose up -d
docker compose exec php bin/console [commande]
docker compose exec php composer install
docker compose exec php bin/console doctrine:migrations:migrate
docker compose logs -f frontend      # suivre le serveur de dev Vite (SPA)
docker compose exec frontend npm install <paquet>   # ajouter une dépendance à la SPA
docker compose exec frontend npm run build     # compiler la SPA dans frontend/dist (non versionné)
```

## Variables d'environnement dev
Fichier `.env.local` (non commité) — voir `.env` pour le template

## Accès
- App (Twig, actuelle) : http://localhost:8085
- SPA React (en construction) : http://localhost:5173
- Mailpit : http://localhost:8025
- phpMyAdmin : http://localhost:8181 (user/pass dans .env.local)
- BDD : localhost:3307 (user/pass dans .env.local)

## Intégration MCP (PHPStorm)
Serveur MCP `phpstorm` déclaré dans `.mcp.json` (racine du projet, commité) et activé dans `.claude/settings.local.json` (`enabledMcpjsonServers`, non commité — spécifique au poste).
- Type : HTTP, exposé localement par le plugin PHPStorm (`http://127.0.0.1:64442/stream`)
- Permet à Claude Code d'interroger l'IDE (navigation, diagnostics) depuis le terminal
- Nécessite PHPStorm ouvert sur le projet avec le plugin MCP actif