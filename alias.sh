# Alias bash du projet CF2m — équivalent de alias.ps1 pour le terminal Ubuntu (WSL)
# Chargés automatiquement via ~/.bashrc ; chargement manuel : source ./alias.sh

# Docker
uphp() { docker compose exec php sh; }
dphp() { docker compose exec -it php bash; }
dup()  { docker compose up -d --build "$@"; }
ddo()  { docker compose down "$@"; }

# Symfony (exécuté dans le conteneur php)
pbc()   { docker compose exec php php bin/console "$@"; }
pbcc()  { pbc cache:clear "$@"; }
fl()    { pbc doctrine:fixtures:load --group=app --no-interaction; }
asset() { pbc cache:clear --env=dev && pbc importmap:install && pbc asset-map:compile --env=dev; }
lint()  { pbc lint:twig templates/ && pbc lint:yaml config/ && pbc lint:container; }

# Git
gs()  { git status "$@"; }
ga()  { git add .; }
gc()  { git commit "$@"; }
gps() { git push "$@"; }
gpu() { git pull "$@"; }
gr()  { git remote -v; }
gb()  { git branch "$@"; }
gf()  { git fetch --all; }

echo -e "\e[36mAlias CF2m chargés : uphp dphp dup ddo | pbc pbcc fl asset lint | gs ga gc gps gpu gr gb gf\e[0m"
