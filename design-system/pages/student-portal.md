# Student portal overrides

Scope: `layouts/ams` with `body.ams-portal` (approved students only).

## Tokens

Same as alumni portal — see `design-system/pages/alumni-portal.md`:

- `--portal-navy` `#1a3a6b`
- `--portal-red` `#c41e3a`
- `--portal-gold` `#c9a227` (accent stripe)
- Card radius `12px`, navy-tinted shadows

Fonts: **Plus Jakarta Sans** + **Outfit**.

## Navigation — glass topbar (`partials/portal/topbar`)

Shared shell with alumni — see `alumni-portal.md` for morphism notes.

- Grouped clay pills: Dashboard · Discover (dropdown) · Mentorship (dropdown)
- No Network or Donate items (alumni-only routes)
- Portal search in topbar (`/portal/search`)
- Active route: `portal-topbar__pill--active`

## Morphism

Same glass/clay/skeuo treatment as alumni — scoped to `body.ams-portal` only. No admin purple.

## Components

Shared with alumni: `portal-greeting`, `stat-card`, `portal-quick-link`, `portal-empty-state`, `portal-page-header`.

Student-specific routes: `/student/dashboard`, `/student/profile`, `/student/mentorship`, `/student/mentorship-groups`.
