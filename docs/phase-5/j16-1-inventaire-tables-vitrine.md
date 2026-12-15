# J16.1 — Inventaire tables vitrine (US-10)

**Date :** 15 déc. 2026 · base locale `setraco` · branche `web-setraco-dev`  
**Périmètre :** Accueil, Activités (`/blog`), Contact, Admin contenu — sans MLM / paiements.

## Tables présentes en local (14)

| Table | Lignes | Rôle vitrine SETRACO | Migration repo |
|-------|--------|----------------------|----------------|
| `general_settings` | 1 | Config site (`gs()`), template, couleurs | `2026_12_13_000000_create_site_content_tables` |
| `languages` | 2 | Sélecteur FR/EN | idem |
| `pages` | 1 | Page Home | idem |
| `frontends` | 9 | CMS Banner / Blog / Contact / Footer / Cookie / Breadcrumb | idem + migrations contenu |
| `admins` | 1 | Login admin | `2026_12_14_220000_create_admins_table` |
| `admin_password_resets` | 0 | Reset mdp admin | idem |
| `contact_messages` | 1 | Formulaire Contact | `2026_12_14_211000_create_contact_messages_table` |
| `extensions` | 2 | Plugins admin (Tawk, GA — status 0) | **Aucune migration dans le repo** |
| `users` | 0 | Composée admin (compteurs safe) ; pas utilisée public | Laravel stock `2014_10_12_000000` |
| `password_resets` | 0 | Framework | stock |
| `failed_jobs` | 0 | Framework | stock |
| `personal_access_tokens` | 0 | Framework | stock |
| `forms` | 0 | Reliquat thème ; non utilisée vitrine | stock `create_forms_table` |
| `migrations` | 13 | Meta Laravel | — |

## Contenu `frontends` actuel (clés)

| data_keys | Usage |
|-----------|--------|
| `banner.content` | Hero Accueil |
| `blog.content` / `blog.element` ×3 | Section / page Activités |
| `contact_us.content` | Page Contact |
| `footer.content` | Pied de page |
| `breadcrumb.content` | Bandeau pages internes |
| `cookie.data` | Bandeau cookies |

## Obligatoires pour `migrate --seed` vitrine

À garantir sur base vide :

1. `general_settings`
2. `languages`
3. `pages`
4. `frontends` (+ seeds Accueil / Contact / Activités / Footer / Breadcrumb / Cookie)
5. `admins` (+ `admin_password_resets`)
6. `contact_messages`

## Optionnelles / gaps

| Table | Statut | Note J16.2 |
|-------|--------|------------|
| `extensions` | Présente localement, **sans migration repo** | Créer migration + seed minimal (status off) si on garde le menu Extensions |
| `subscribers` | **Absente** ; `SiteController@subscribe` l’utilise | Soit migration `subscribers`, soit neutraliser la route subscribe |
| `users` | Présente mais vide | Laisser (composers admin safe) ou documenter comme non critique |
| `forms` | Présente, inutilisée vitrine | Peut rester inert |
| Tables MLM (`deposits`, `withdrawals`, `support_tickets`, `admin_notifications`, …) | **Absentes** | Composers admin déjà en mode safe (0) — **hors scope seed vitrine** |

## Non requis pour la vitrine publique

Tout le cœur MatrixLab encore modélisé en PHP mais sans table locale : `Deposit`, `Withdrawal`, `Plan`, `Pin`, `Commission`, `Gateway*`, `SupportTicket*`, `Transaction`, `UserLogin`, etc. Ne pas les seed pour J16.

## Critère de sortie J16.1

- Liste des tables **nécessaires** vs **optionnelles** vs **hors scope** établie (ce document).
- Gaps connus pour J16.2 : migration `extensions`, table/route `subscribers`.

## Suivi J16.2 (15 déc. 2026)

| Gap | Action |
|-----|--------|
| `extensions` | Migration `2026_12_15_100000_create_extensions_table` (+ seed Tawk/GA status 0) |
| `subscribers` | Migration `2026_12_15_100100_create_subscribers_table` |
