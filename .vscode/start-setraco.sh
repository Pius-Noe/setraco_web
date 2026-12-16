#!/usr/bin/env bash
# Démarre le site SETRACO sur macOS et Linux.
# PHP accepté : 8.0.2 à 8.2.x (le lock Composer refuse 8.3+).
set -euo pipefail

root="$(cd "$(dirname "$0")/.." && pwd)"
port=8000

version_ok() {
    "$1" -r 'exit((PHP_VERSION_ID >= 80002 && PHP_VERSION_ID < 80300) ? 0 : 1);'
}

php_version() {
    "$1" -r 'echo PHP_VERSION;'
}

php_path="${SETRACO_PHP:-}"

if [[ -n "$php_path" ]]; then
    if [[ ! -x "$php_path" ]]; then
        echo "SETRACO_PHP pointe vers un fichier PHP absent : $php_path" >&2
        exit 1
    fi
    if ! version_ok "$php_path"; then
        echo "SETRACO_PHP ($(php_version "$php_path")) doit être entre 8.0.2 et 8.2." >&2
        exit 1
    fi
else
    candidates=()
    if command -v php >/dev/null 2>&1; then
        candidates+=("$(command -v php)")
    fi
    candidates+=(
        "$HOME/.local/bin/php"
        "/opt/homebrew/bin/php"
        "/usr/local/bin/php"
        "/Applications/XAMPP/xamppfiles/bin/php"
    )

    php_path=""
    seen=" "
    for candidate in "${candidates[@]}"; do
        [[ -x "$candidate" ]] || continue
        case "$seen" in
            *" $candidate "*) continue ;;
        esac
        seen+="$candidate "
        if version_ok "$candidate"; then
            php_path="$candidate"
            break
        fi
    done

    if [[ -z "$php_path" ]]; then
        echo "PHP 8.0.2 à 8.2 est introuvable. Voir le README (PHP dans ~/.local/bin) ou définir SETRACO_PHP." >&2
        echo "Le PHP 8.5 de XAMPP sur macOS est trop récent pour ce projet." >&2
        exit 1
    fi
fi

required=(
    "$root/index.php"
    "$root/.vscode/router.php"
    "$root/core/vendor/autoload.php"
    "$root/core/.env"
)

for required_path in "${required[@]}"; do
    if [[ ! -f "$required_path" ]]; then
        echo "Prérequis local absent : $required_path" >&2
        exit 1
    fi
done

if "$php_path" -r 'exit(@fsockopen("127.0.0.1", (int) $argv[1]) ? 0 : 1);' "$port"; then
    echo "Le port $port est déjà utilisé. Arrête le serveur existant ou vérifie http://127.0.0.1:$port/ avant de relancer la tâche." >&2
    exit 1
fi

echo "SETRACO : PHP $php_path - démarrage sur http://127.0.0.1:$port/"
exec "$php_path" -S "127.0.0.1:$port" -t "$root" "$root/.vscode/router.php"
