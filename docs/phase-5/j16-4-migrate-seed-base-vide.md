# J16.4 — Test `php artisan migrate --seed` sur base MySQL vide

**Date :** 15 déc. 2026  
**Base de test :** `setraco_j16_empty` (créée vide, distincte de `setraco`)  
**Commande :** `DB_DATABASE=setraco_j16_empty php artisan migrate --seed --force`

## Résultat : PASS

| Table | Lignes après seed |
|-------|-------------------|
| `general_settings` | 1 (SETRACO, `base_color=0b3a5b`, template `basic`) |
| `languages` | 2 |
| `pages` | 1 |
| `frontends` | 9 (banner, blog×3, contact, footer, breadcrumb, cookie) |
| `admins` | 1 (`admin` / `admin@setraco.local`) |
| `extensions` | 2 (Tawk, GA — status 0) |
| `subscribers` | 0 (table OK) |
| `contact_messages` | 0 (table OK) |

## Blocage rencontré puis corrigé

Au premier essai, `AppServiceProvider` / `gs()` interrogeaient `languages` / `general_settings` **avant** les migrations → échec.

Correctifs (nécessaires pour J16.4) :
- `helpers.php` → `gs()` tolérant si table absente
- `AppServiceProvider` → `language` / `pages` / SEO protégés

## Note

La base de travail quotidienne reste `setraco`. `setraco_j16_empty` sert uniquement de preuve de reproductibilité.
