# HTU AMS Design System

## Brand palettes

### Public / landing (`body.landing-body`, auth split panel)
| Token | Value | Usage |
|-------|-------|--------|
| `--htu-navy` | `#1a3a6b` | Headings, nav, primary buttons |
| `--htu-navy-light` | `#2a5089` | Hover states |
| `--htu-red` | `#c41e3a` | Accents, CTAs, stats highlights |
| `--htu-red-light` | `#e8354f` | Accent hover |
| Surface | `#ffffff` / `#f4f6f9` | Cards, page background |

Fonts: **Plus Jakarta Sans** (body), **Outfit** (display headings).

### Admin (`layouts/admin`, `.admin-shell`)
| Token | Value | Usage |
|-------|-------|--------|
| `--admin-primary` | `#6A67CE` | Sidebar active, charts, badges |
| Neutral grays | Bootstrap defaults | Tables, borders |

Admin Fluxan sidebar structure is fixed — only colors/spacing tokens apply inside existing markup.

### Alumni & Student portals (`layouts/ams`, `body.ams-portal`)
| Token | Value | Usage |
|-------|-------|--------|
| `--portal-navy` | `#1a3a6b` | Nav, headings, primary buttons |
| `--portal-red` | `#c41e3a` | Accents, hover, unread badges |
| `--portal-gold` | `#c9a227` | Header accent stripe |

Fonts: **Plus Jakarta Sans** (body), **Outfit** (display). Scoped in `public/css/ams-design.css` under `.ams-portal`.

## Page overrides
- `design-system/pages/welcome.md` — landing hero, gallery, success stories
- `design-system/pages/admin-dashboard.md` — KPI cards, chart palette
- `design-system/pages/alumni-portal.md` — alumni nav, dashboard, list cards
- `design-system/pages/student-portal.md` — student nav, dashboard

## Assets
- `public/images/htu/` — official campus hero, logo (or CSS emblem fallback)
- `public/images/alumni/` — demo placeholder avatars (no celebrity photos)

## Future work
- **Verified enrolled students roster** — clone `verified_graduates` import for current students (`verified_enrolled_students` table). Not implemented in this pass.
