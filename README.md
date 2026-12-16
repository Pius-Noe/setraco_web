# SETRACO — site vitrine

Site public SETRACO (Accueil, Activités, Contact) + admin contenu.  
Stack : **Laravel 9** (dossier `core/`) · PHP 8.2 · MySQL.

## Prérequis

- PHP **8.2** (8.0.2 à 8.2). Le PHP 8.5 livré avec XAMPP sur macOS est trop récent pour ce `composer.lock`.
- MySQL (ex. XAMPP), démarré à part
- Composer (dépendances dans `core/vendor`, absentes du dépôt)
- `core/.env` configuré (`DB_*`, `APP_KEY`, `APP_URL=http://127.0.0.1:8000`)

Sur macOS, suivre [Ouvrir le projet sur macOS](#ouvrir-le-projet-sur-macos).

## Installation rapide (Windows)

```powershell
cd core
copy .env.example .env   # si besoin, puis éditer DB_*
composer install
php artisan key:generate
php artisan migrate --seed
```

Admin local (`APP_ENV=local`) après seed : utilisateur `admin`  
(mot de passe : `SETRACO_LOCAL_ADMIN_PASSWORD` dans `.env`, défaut `admin123`).

## Ouvrir le projet sur macOS

Procédure pour un Mac Apple Silicon (arm64). Sur un Mac Intel, installer PHP 8.2 par un autre moyen, puis reprendre à l’étape [Projet](#projet).

Dans Cursor : **Terminal → Run Task → Démarrer SETRACO**. Sur macOS, la tâche lance `.vscode/start-setraco.sh` avec un PHP 8.2 (`SETRACO_PHP`, le `php` du PATH, ou `~/.local/bin/php`). Le PHP 8.5 d’XAMPP n’est pas utilisé.

### MySQL

Dans le panneau XAMPP, démarrer **MySQL**. Compte par défaut : utilisateur `root`, mot de passe vide, port `3306`.  
Le client est `/Applications/XAMPP/xamppfiles/bin/mysql`. Le PHP inclus dans XAMPP ne sert pas à lancer ce projet.

### PHP 8.2 et Composer

Si `php -v` affiche déjà 8.2, passer à [Projet](#projet). Sinon, installer ce binaire dans `~/.local/bin` :

```bash
mkdir -p ~/.local/bin
curl -fL -o /tmp/php-8.2.36-cli-macos-aarch64.tar.gz \
  https://dl.static-php.dev/v3/php-bin/common/php-8.2.36-cli-macos-aarch64.tar.gz
echo "38e987e0daca8f4723ebe0a19f2d8b73933597d73e0cc74186cc40faa0c9393f  /tmp/php-8.2.36-cli-macos-aarch64.tar.gz" | shasum -a 256 -c -
tar -xzf /tmp/php-8.2.36-cli-macos-aarch64.tar.gz -C /tmp
mv /tmp/php ~/.local/bin/php
chmod +x ~/.local/bin/php
xattr -d com.apple.quarantine ~/.local/bin/php 2>/dev/null || true
```

Ajouter le dossier au PATH, puis installer Composer dans le même terminal :

```bash
echo 'export PATH="$HOME/.local/bin:$PATH"' >> ~/.zshrc
export PATH="$HOME/.local/bin:$PATH"
curl -fsSL https://getcomposer.org/installer | php -- --install-dir="$HOME/.local/bin" --filename=composer
php -v
composer -V
```

`php -v` doit afficher **8.2.36**.

### Projet

À la racine du dépôt :

```bash
cd core
cp .env.example .env
```

Dans `core/.env`, régler au minimum :

```
APP_URL=http://127.0.0.1:8000
DB_DATABASE=setraco
DB_USERNAME=root
DB_PASSWORD=
```

Si `root` a un mot de passe, le mettre dans `DB_PASSWORD`. Puis :

```bash
composer install --no-interaction --prefer-dist --ignore-platform-req=php
php artisan key:generate
/Applications/XAMPP/xamppfiles/bin/mysql -h 127.0.0.1 -P 3306 -u root \
  -e "CREATE DATABASE IF NOT EXISTS setraco CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate --seed
```

`--ignore-platform-req=php` est requis avec PHP 8.2 : le paquet `nette/schema` 1.2.2 déclare encore une version de PHP inférieure à 8.2. L’admin local est celui indiqué dans l’installation Windows.

### Démarrer

Revenir à la racine du dépôt (pas dans `core/`) :

```bash
php -S 127.0.0.1:8000 -t . .vscode/router.php
```

Le site répond sur [http://127.0.0.1:8000/](http://127.0.0.1:8000/). Arrêt : Ctrl+C. MySQL doit rester démarré dans XAMPP. Cette commande ne lance ni `migrate` ni `seed`.

## Démarrer le serveur

**Option recommandée (VS Code / Cursor)**  
→ détail dans [`.vscode/README.md`](.vscode/README.md)  
**Terminal → Run Task → Démarrer SETRACO** → [http://127.0.0.1:8000/](http://127.0.0.1:8000/)

Sur macOS la tâche exécute `.vscode/start-setraco.sh`. Sur Windows elle exécute `.vscode/start-setraco.ps1`.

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
