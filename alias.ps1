# Alias PowerShell du projet CF2m — chargés automatiquement par VS Code (.vscode/settings.json)
# Chargement manuel dans un autre terminal : . .\alias.ps1

# Suppression des alias intégrés en conflit (gc = Get-Content, gps = Get-Process, fl = Format-List)
foreach ($a in 'gc', 'gps', 'fl') { if (Test-Path "Alias:$a") { Remove-Item "Alias:$a" -Force } }

# Docker
function uphp { docker compose exec php sh }
function dphp { docker compose exec -it php bash }
function dup  { docker compose up -d --build @args }
function ddo  { docker compose down @args }

# Symfony (exécuté dans le conteneur php)
function pbc   { docker compose exec php php bin/console @args }
function pbcc  { pbc cache:clear @args }
function fl    { pbc doctrine:fixtures:load --group=app --no-interaction }
function asset { pbc cache:clear --env=dev; if ($?) { pbc importmap:install }; if ($?) { pbc asset-map:compile --env=dev } }
function lint  { pbc lint:twig templates/; if ($?) { pbc lint:yaml config/ }; if ($?) { pbc lint:container } }

# Git
function gs  { git status @args }
function ga  { git add . }
function gc  { git commit @args }
function gps { git push @args }
function gpu { git pull @args }
function gr  { git remote -v }
function gb  { git branch @args }
function gf  { git fetch --all }

Write-Host "Alias CF2m chargés : uphp dphp dup ddo | pbc pbcc fl asset lint | gs ga gc gps gpu gr gb gf" -ForegroundColor Cyan
