# UI Test Checklist

Manual smoke checks (Playwright skipped — use this checklist instead).

## Public
- [ ] `/` — welcome hero, stats, features, alumni gallery, success stories, CTA
- [ ] `/login` — split layout with campus image on desktop (≥992px)
- [ ] `/register` — same split layout

## Authenticated — Alumni (alumni@htu.edu.gh / password)
- [ ] `/alumni/dashboard` — `ams-portal` body class, time greeting, stat cards, quick links (2-col on md+)
- [ ] `/alumni/profile` — section headers, avatar upload preview
- [ ] `/announcements` — `portal-page-header`, list cards, empty state with icon
- [ ] `/announcements/{id}` — filled heart when liked; comment avatars
- [ ] `/events` — calendar link; empty state CTA to calendar
- [ ] `/events/calendar` — month grid shows events
- [ ] `/jobs` — filter + empty state; post opportunity CTA (alumni)
- [ ] `/alumni/network` — browse + message alumni; empty state
- [ ] `/alumni/mentorship` — assigned requests table; empty state
- [ ] `/alumni/mentorship-groups` — group list; empty state
- [ ] `/conversations` — tabs, unread badge in nav when applicable
- [ ] `/notifications` — list loads
- [ ] Nav: Discover + Mentorship dropdowns; active section highlight; mobile menu scrolls without overflow

## Authenticated — Student (student@htu.edu.gh / password)
- [ ] `/student/dashboard` — `ams-portal` body class, greeting, stat cards, quick links
- [ ] `/student/profile` — section headers, form spacing
- [ ] `/student/mentorship` — request form + history
- [ ] `/student/mentorship-groups` — enrolled groups; empty state CTA
- [ ] `/announcements`, `/events`, `/jobs`, `/conversations` — same shared list UX as alumni where applicable
- [ ] Nav: no Network/Donate items; Mentorship dropdown active states

## Admin (admin@htu.edu.gh / password)
- [ ] `/admin/dashboard` — sidebar unchanged
- [ ] Topbar search → `/admin/search?q=Jane` — grouped results
- [ ] Notifications bell dropdown
