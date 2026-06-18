# Alumni portal overrides

Scope: `layouts/ams` with `body.ams-portal` (approved alumni only).

## Tokens (override neutral defaults inside `.ams-portal`)

| Token | Value | Usage |
|-------|-------|--------|
| `--portal-navy` | `#1a3a6b` | Headings, nav active, primary buttons, stat accent |
| `--portal-red` | `#c41e3a` | Hover accent, unread badges, alert stripe |
| `--portal-gold` | `#c9a227` | Accent stripe (with navy + red) |
| `--portal-radius-card` | `12px` | Cards, list items, quick links |
| `--portal-shadow-md` | soft navy tint | Card elevation |

Fonts: **Plus Jakarta Sans** (body), **Outfit** (headings, greetings).

## Navigation — glass topbar (`partials/portal/topbar`)

- **Glassmorphism:** sticky `portal-topbar` — `rgba(255,255,255,0.85)` + `backdrop-filter: blur(12px)`; frosted dropdown menus
- **Row 1:** HTU brand (compact) · portal search (`/portal/search`) · notifications · user menu
- **Row 2:** clay pill nav — Dashboard · Discover (dropdown) · Mentorship (dropdown) · Network · Donate
- Active route: `portal-topbar__pill--active` + inset navy bar
- Unread message badge on Mentorship pill
- Mobile: collapsible nav row via menu toggle

Admin Fluxan purple must not appear in alumni portal shell.

## Morphism (`.ams-portal` only)

| Style | Components |
|-------|------------|
| **Glass** | `portal-topbar`, dropdown menus, notification panel |
| **Clay** | `portal-topbar__pill`, `stat-card`, `portal-card` — dual shadow, soft raised surface |
| **Skeuo** | `portal-quick-link` (top highlight + pressed `:active`), search input inset shadow, primary buttons light bevel |

`prefers-reduced-motion` disables pill/quick-link/button transforms.

## Components

- `portal-dashboard-hero` — time greeting + avatar link (gradient + depth shadow)
- `partials/stat-card` — navy left border (`accent: navy|red`), clay elevation
- `portal-quick-link` — 2-column grid on `md+`, skeuo tile hover/press
- `partials/portal-empty-state` — Lucide icon + title + optional CTA
- `partials/portal-page-header` — page title + subtitle

## Search

`GET /portal/search?q=` — grouped results for published announcements, events, and active jobs.
