# SETRACO — site vitrine

Site public SETRACO (Accueil, Activités, Contact) + admin contenu.  
Stack : **Laravel 9** (dossier `core/`) · PHP 8+ · MySQL.

## Prérequis

- PHP **8.0.2+**
- MySQL (ex. XAMPP)
- Composer (dépendances dans `core/vendor`)
- `core/.env` configuré (`DB_*`, `APP_KEY`, `APP_URL=http://127.0.0.1:8000`)

## Installation rapide

```powershell
cd core
copy .env.example .env   # si besoin, puis éditer DB_* et générer la clé
php artisan key:generate
composer install
php artisan migrate --seed
```

Admin local (`APP_ENV=local`) après seed : utilisateur `admin`  
(mot de passe : `SETRACO_LOCAL_ADMIN_PASSWORD` dans `.env`, défaut `admin123`).

## Démarrer le serveur

**Option recommandée (VS Code / Cursor)**  
→ détail dans [`.vscode/README.md`](.vscode/README.md)  
**Terminal → Run Task → Démarrer SETRACO** → [http://127.0.0.1:8000/](http://127.0.0.1:8000/)

**Option manuelle** (racine du dépôt) :

```powershell
php -S 127.0.0.1:8000 -t . .vscode/router.php
```

MySQL doit être démarré à part. Les tâches de démarrage n’exécutent ni migrate ni seed.

## Pages

| Page | URL |
|------|-----|
| Accueil | http://127.0.0.1:8000/ |
| Activités | http://127.0.0.1:8000/blog |
| Contact | http://127.0.0.1:8000/contact |
| Admin | http://127.0.0.1:8000/admin |

## Structure utile

```
setraco_web/
├── index.php          # entrée HTTP
├── core/              # application Laravel
├── assets/            # images / CSS / JS publics
└── .vscode/           # tâche « Démarrer SETRACO »
```

## Branche de travail

Développement courant : `web-setraco-dev`.
