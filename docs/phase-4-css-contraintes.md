# Phase 4 — Validation contraintes techniques CSS

**Références :** cahier §8.1–8.2, notes J11, thème `assets/templates/basic/css/`  
**Date :** 14 déc. 2026 · branche `web-setraco-dev`  
**État runtime :** `base_color=0b3a5b` (CTA primaire), accent `#1E90FF` via `custom.css`, template `basic`

## Grille de validation

| Contrainte | Cible | Constat | Verdict |
|------------|-------|---------|---------|
| Pas Inter / Roboto / Arial par défaut | Typo expressive | `main.css` charge **Monda** 400/700 (+ `sans-serif`) | **OK** |
| Palette en variables CSS | Tokens marque | Pas de `:root` SETRACO ; couleurs via `color.php?color=` + hex en dur dans `main.css` | **ÉCART** → tokens ajoutés dans `custom.css` |
| Éviter violet générique IA | Marque | Dominant bleu / teal / orange thème ; pas de violet IA | **OK** |
| Primaire institutionnel | `#0B3A5B` | `base_color` + CTA / overlay ; tokens `--setraco-primary` | **OK** (appliqué) |
| Accent | `#1E90FF` / bleu logo | Conservé sur `.text-theme` (hero) | **OK** |
| Contraste texte courant ≥ 4,5:1 | WCAG 1.4.3 | `#1E90FF` / `#3399CC` sur blanc ≈ **3,2:1** — insuffisant pour petit texte | **ÉCART** |
| Lien lisible sur fond clair | `#176B91` | Contraste ≈ **5,9:1** | **OK** (à appliquer) |
| Texte principal | `#203746` | Contraste ≈ **12,4:1** ; corps actuel plutôt `#282828` / `#555` | **Partiel** |
| Vert logo pour petit texte | `#467A35` pas `#69B754` | `#69B754` ≈ **2,5:1** — ne pas utiliser pour texte | **À respecter** |
| Hiérarchie H1/H2/H3 | J11 | H1 48→70 px, H2 36→48, H3 28 — un peu au-dessus des fourchettes J11, lisible | **OK** (proche) |
| Corps 16–18 px, interligne 1,55–1,7 | Lecture | Corps thème ~15–16 px ; à affiner | **Partiel** |
| Motion 2–3 intentionnelles | Hero / CTA | `updown`, `light`, `fadeIn`, animate.css (plusieurs) | **OK** (présentes ; à recentrer en Phase 4 design) |
| Custom CSS admin | Canal override | Route `admin.setting.custom.css` + fichier `custom.css` | **OK** |
| Image réelle hero | Pas seul placeholder | Bannière encore `1200×798` placeholder | **ÉCART** (contenu, hors CSS pur) |
| Google Fonts offline | Monda | Import CDN dans `main.css` — indisponible hors ligne | **ÉCART** (hébergement local plus tard) |

## Contrastes mesurés (sur `#FFFFFF`)

| Couleur | Ratio | Usage conseillé |
|---------|-------|-----------------|
| `#0B3A5B` | 11,86:1 | Titres, nav, CTA (texte blanc dessus) |
| `#176B91` | 5,92:1 | Liens / actions texte |
| `#1E90FF` | 3,24:1 | Accent grand texte / fond ; **pas** petit texte seul |
| `#3399CC` | 3,20:1 | Idem accent logo |
| `#69B754` | 2,47:1 | Pictos seulement |
| `#467A35` | 5,13:1 | Texte vert éventuel |

## Décisions techniques retenues

1. `base_color=0b3a5b` pour les CTA thème (`color.php`) ; accent `#1E90FF` forcé sur `.text-theme`.
2. Variables CSS SETRACO dans `custom.css`.
3. Ne pas utiliser l’accent `#1E90FF` / bleu logo pour du petit texte sur blanc (liens → `#176B91`).
4. Image hero réelle + hébergement local de Monda = tâches Phase 4 restantes.

## Suite Phase 4

- Remplacer le placeholder banner 1200×798.
- Option : Monda en fichiers locaux (hors Google Fonts).
