# Phase 3 J8 — Cartographie menus admin

**Source :** `core/resources/views/admin/partials/sidenav.blade.php` + `sections.json`  
**Objectif :** distinguer outils de contenu vitrine vs fonctions MLM / membre.

**J9 (appliqué) :** accès admin local prêt ; menus MLM de la section B + clés C masqués dans le sidenav ; édition Banner / Footer / Contact / Blog vérifiée.  
**J10 (vérifié + finalisé) :** persistance contenu OK ; titre Contact lié au CMS ; Dashboard vitrine (messages / activités / pages) ; liste admin `contact_messages` ; rappel changement mot de passe avant prod.

## A. Contenu vitrine — garder (priorité édition)

| Menu | Route / clé | Usage SETRACO |
|------|-------------|----------------|
| Dashboard | `admin.dashboard` | Accès admin (indicateurs MLM à simplifier plus tard) |
| General Setting | `admin.setting.index` | Nom site, URL, etc. |
| Logo & Favicon | `admin.setting.logo.icon` | Marque |
| Language | `admin.language.manage` | FR |
| SEO Manager | `admin.seo` | SEO |
| GDPR Cookie | `admin.setting.cookie` | Cookie |
| Custom CSS | `admin.setting.custom.css` | Styles |
| Maintenance Mode | `admin.maintenance.mode` | Maintenance |
| Manage Pages | `admin.frontend.manage.pages` | Pages CMS menu |
| Manage Section → Banner | `banner` | Hero Accueil |
| Manage Section → Blog | `blog` | Nos Activités |
| Manage Section → Contact Us | `contact_us` | Nous Contacter |
| Manage Section → Footer | `footer` | Pied de page |
| Manage Section → Social Icons | `social_icon` | Réseaux |
| Manage Section → Policy Pages | `policy_pages` | Légal |
| Manage Section → About / Breadcrumb | `about`, `breadcrumb` | Contenu pages |
| Notification → Email Setting | `admin.setting.notification.email` | Mail sortant |
| System → Cache | `admin.system.optimize` | Tech |

## B. MLM / membre — masquer

| Menu | Note |
|------|------|
| Manage Users | Comptes MLM |
| Manage Pins | E-pin |
| Support Ticket | Tickets MLM (Contact vitrine → `contact_messages`) |
| Subscribers | Newsletter MLM |
| KYC Setting | KYC MLM |
| Report & Request | ViserLab |
| Plan | Déjà commenté |
| Payment Gateways | Déjà commenté |
| Deposits | Déjà commenté |
| Withdrawals | Déjà commenté |
| Report (transactions, commissions…) | Déjà commenté |
| Manage Templates | Déjà commenté |

## C. Manage Section — clés MLM à exclure

`plan`, `subscribe`, `deposit_withdraw`, `kyc_info`, `auth`, `call`, `how_to_work`

## D. À trancher (hors masquage strict)

| Menu | Proposition |
|------|-------------|
| Extensions | Garder (tech) |
| System Configuration | Garder (tech) |
| Notification SMS / templates | Secondaire |
| Widgets MLM du Dashboard | Simplifier / remplacer plus tard |
