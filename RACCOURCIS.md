# Créer des alias sur Mingw64 sous Windows

- [accueil](README.md)

### Console ubuntu wsl

    nano ~/.bashrc

```bash
alias uphp='docker compose exec php sh'
alias dphp='docker compose exec -it php bash'
alias dup='docker compose up -d --build'
alias ddo='docker compose down'
```


### ----------------------
### Symfony Commands
### ----------------------
```bash
alias pbc='php bin/console'
alias pbcc='php bin/console cache:clear'
alias fl='php bin/console doctrine:fixtures:load --group=app --no-interaction'
alias asset='php bin/console cache:clear --env=dev && php bin/console importmap:install && php bin/console asset-map:compile --env=dev'
alias lint='php bin/console lint:twig templates/ && php bin/console lint:yaml config/ && php bin/console lint:container'
```

### ----------------------
### Git Commands
### ----------------------
```bash
alias gs='git status'
alias ga='git add .'
alias gc='git commit'
alias gps='git push'
alias gpu='git pull'
alias gr='git remote -v'
alias gb='git branch'
alias gf='git fetch --all'
```

### ----------------------
### Claude Code Agents
### ----------------------

#### design-review
Invoque l'agent de revue UI/UX pour vérifier la cohérence visuelle, l'accessibilité et le responsive d'une page ou d'un formulaire récemment modifié.


URL de WSL maison
\\wsl.localhost\Ubuntu\home\

URL de WSL bureau CF2m
\\wsl.localhost\Ubuntu2\home\mikhawa


### ----------------------
### Claude Code Skills (slash commands)
### ----------------------

| Commande | Arguments | Description |
|----------|-----------|-------------|
| `/validate` | aucun | Validation complète du projet : composer validate, lint twig/yaml/container, phpstan, cs-fixer (dry-run), audit. S'arrête à la première erreur. |
| `/test` | `[fichier\|--filter nom]` | Lance les tests PHPUnit dans Docker. Sans argument = tous les tests. |
| `/csfix` | aucun | Corrige automatiquement le style de code avec PHP CS Fixer. |
| `/pre-commit` | aucun | Vérification pré-commit complète (validation + analyse + tests + audit). Verdict OK/KO. |
| `/new-test` | `<chemin/source.php>` | Crée le test unitaire ou fonctionnel correspondant à un fichier source. |

Exemples :
```
/validate
/test tests/Unit/Entity/UserTest.php
/test --filter testLogin
/csfix
/pre-commit
/new-test src/Controller/HomeController.php
```

Les commandes sont définies dans `.claude/commands/*.md`.

---

Commandes courantes :

// création de DB

    php bin/console d:d:c


// make:migrations

    php bin/console ma:mi

// doctrine:migrations:migrate

    php bin/console d:m:m





### ----------------------
### Alias sur PowerShell (Windows, terminal VS Code)
### ----------------------

Les blocs `alias ...` ci-dessus sont en syntaxe **bash** (Git Bash / WSL) : ils ne fonctionnent pas dans PowerShell.

Pour PowerShell, les mêmes raccourcis sont définis dans [alias.ps1](alias.ps1) (sous forme de `function`, car `Set-Alias` n'accepte pas d'arguments).

- **Automatique** : `.vscode/settings.json` définit le profil de terminal « PowerShell CF2m », qui charge `alias.ps1` à chaque nouveau terminal ouvert dans ce projet. Le profil PowerShell global (`$PROFILE`) n'est pas modifié.
- **Manuel** (autre terminal PowerShell, à la racine du projet) :

```powershell
. .\alias.ps1
```

Différences avec la version bash :
- les commandes Symfony (`pbc`, `pbcc`, `fl`, `asset`, `lint`) passent par `docker compose exec php php bin/console`, donc elles se lancent depuis l'hôte ;
- `gc`, `gps` et `fl` remplacent les alias intégrés de PowerShell (`Get-Content`, `Get-Process`, `Format-List`) dans ces terminaux ;
- les arguments sont transmis : `gc -m "message"`, `pbc make:entity`, `dup php`.
