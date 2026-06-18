# HTU AMS — UI flows (thesis demo)

## Demo accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@htu.edu.gh | password |
| Alumni | alumni@htu.edu.gh | password |
| Student | 0325060001@htu.edu.gh | password |

Additional demo alumni: kwame@htu.edu.gh, amara@htu.edu.gh, kofi@htu.edu.gh (password: `password`).

## Key URLs

- Welcome: http://127.0.0.1:8000/
- Login: http://127.0.0.1:8000/login
- Admin dashboard: http://127.0.0.1:8000/admin/dashboard
- Alumni dashboard: http://127.0.0.1:8000/alumni/dashboard

## Test flows

1. **Registration approval** — Log in as admin → Pending Users → approve `pending@htu.edu.gh` → user receives notification.
2. **Announcements** — Alumni submits announcement → admin approves in Submission Queue → alumni sees database notification.
3. **Mentorship** — Student requests mentor → alumni accepts → student notification.
4. **Welcome page** — Log out → view spotlight alumni and success stories from seeded data.

## Screenshots

Capture: welcome hero, admin dashboard KPIs, announcement detail with icons, event calendar, notification dropdown.

See `docs/UI-TEST-CHECKLIST.md` for full manual checklist.
