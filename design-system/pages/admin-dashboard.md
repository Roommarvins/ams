# Admin dashboard overrides

Scope: `layouts/admin` — structure unchanged.

- Primary accent: `#6A67CE` (Fluxan purple)
- KPI cards: existing `partials/admin-kpi` — keep markup
- Charts: Chart.js palette aligned to `--admin-primary`
- Topbar search → `GET /admin/search?q=`
- Notifications bell → database notification dropdown

Public HTU navy/red must not appear in admin shell.
