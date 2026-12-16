# Démarrage local SETRACO

## Lancer le site

Dans VS Code / Cursor : **Terminal → Run Task → Démarrer SETRACO**.

- URL : [http://127.0.0.1:8000/](http://127.0.0.1:8000/)
- Arrêt : bouton **Stop** du terminal de la tâche
- Si le port **8000** est déjà pris, la tâche s’arrête avec un message (pas de second serveur)

## Prérequis

| Élément | Détail |
|---------|--------|
| PHP | 8.0.2 à 8.2. Windows : `SETRACO_PHP`, sinon `C:\xampp\php\php.exe`, sinon `PATH`. macOS : `SETRACO_PHP`, sinon `php` du PATH, `~/.local/bin/php`, Homebrew, puis le PHP XAMPP seulement s’il est en 8.2 |
| Fichiers | `index.php`, `.vscode/router.php`, `core/vendor/autoload.php`, `core/.env` |
| MySQL | Démarré **séparément** (ex. XAMPP) — la tâche ne lance pas MySQL |

La tâche **ne** lance **ni** `migrate` **ni** `seed`.

## Première installation (base)

Depuis `core/` :

```powershell
php artisan migrate --seed
```

Admin local (après seed, env `local`) : utilisateur `admin` — mot de passe défini dans `core/.env` (`SETRACO_LOCAL_ADMIN_PASSWORD`, défaut `admin123`).

## Pages à vérifier

| Page | URL |
|------|-----|
| Accueil | http://127.0.0.1:8000/ |
| Activités | http://127.0.0.1:8000/blog |
| Contact | http://127.0.0.1:8000/contact |
| Admin | http://127.0.0.1:8000/admin |
