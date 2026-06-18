# HTU AMS — Project Status

**Last updated:** 2026-06-16 (Mentorship groups, announcements engagement, alumni submissions)

## Mentorship Groups + Group Chat + Announcements Roadmap (2026-06-16)

Full implementation of Phases 1–7: admin-managed cohort mentorship with group chat (parallel to legacy 1:1 mentorship), announcement likes/comments, moderated alumni announcement submissions, dashboard widgets, and docs.

| Feature | Implementation |
|---------|----------------|
| Group model | `mentorship_groups`, `mentorship_group_members` — admin CRUD at `/admin/mentorship-groups` |
| Group chat | `conversations.type = mentorship_group` + `conversation_participants`; reuses messages + `ams-chat.js` |
| Closed enrollment | Admin-only bulk add students (multi-select, optional department filter) — no student self-join |
| Alumni mentor flow | `/alumni/mentorship-groups` — accept/decline → active + conversation |
| Student groups | `/student/mentorship-groups` — list + link to group chat |
| Inbox tabs | All \| Groups \| Mentorship \| Alumni (alumni); All \| Groups \| Mentorship (student) |
| Announcement engagement | `/announcements/{id}` — likes, comments (10/min throttle), delete own/admin |
| Alumni submissions | `/alumni/announcement-submissions` — admin queue approve/reject at `/admin/announcement-submissions` |
| Dashboard widgets | Admin: pending submissions + groups pending mentor; Alumni: active groups + unread; Student: my groups |
| Demo seed | `DemoMentorshipGroupSeeder` — Jane mentor, student@ + 2 more, sample group messages |

**Migrations:** `2026_06_16_000001`–`000006` (groups, members, conversation extend, likes, comments, submissions)

**Test flow — group mentorship:**

1. `C:\xampp\php\php.exe artisan migrate`
2. `C:\xampp\php\php.exe artisan db:seed --class=DemoContentSeeder`
3. Login `admin@htu.edu.gh` → **Groups** → create group → add students → assign Jane → status pending mentor
4. Login `alumni@htu.edu.gh` → **Groups** → Accept → opens group chat
5. Login `0325060001@htu.edu.gh` → **Messages** → **Groups** tab → demo cohort thread

**Test flow — announcements:**

1. Login any approved user → `/announcements` → **Read more** → like + comment
2. Login `alumni@htu.edu.gh` → submit announcement → login admin → **Submission Queue** → approve
3. Approved item appears on public feed with admin-set `published_at`

**Student assignment (Phase 3):** Only administrators add students via group detail page multi-select. Students cannot self-join groups in this MVP.

See **`ARCHITECTURE.md`** for the three communication layers diagram.

---

**Last updated (prior):** 2026-06-15 (Alumni peer messaging + network)

## Alumni Peer Messaging & Network (2026-06-15)

Open alumni-to-alumni chat separate from student↔alumni mentorship. Any two **approved alumni** can message instantly (no friend request or admin approval).

| Feature | Implementation |
|---------|----------------|
| Conversation types | `conversations.type`: `mentorship` \| `alumni_peer`; `mentorship_request_id` nullable for peer |
| Peer pairing | `peer_user_low_id` / `peer_user_high_id` (min/max user ids) + `conversation_participants` |
| Network page | `GET /alumni/network` — browse, filter, suggested connections |
| Start chat | `POST /alumni/network/{user}/message` → findOrCreate peer conversation → redirect to thread |
| Suggestions | `AlumniSuggestionService` — scores by graduation year (+40), department (+35), programme (+50), location (+10) |
| Programme field | `alumni_profiles.programme` nullable; auto-fill from `verified_graduates` when HTU index set and programme empty |
| Inbox tabs | Alumni `/conversations?filter=all\|mentorship\|alumni_peer` — All \| Mentorship \| Alumni |
| Policies | Extended `ConversationPolicy`; `UserPolicy::messageAsAlumniPeer` |
| Audit | `conversation.alumni_peer.created`, `peer.message.sent` |
| Demo seed | `amara@htu.edu.gh`, `kofi@htu.edu.gh` (CS 2018 matches Jane); `DemoAlumniPeerChatSeeder` (Jane ↔ Kwame) |

**Migrations:** `2026_06_15_000001_add_programme_to_alumni_profiles_table`, `2026_06_15_000002_extend_conversations_for_alumni_peer`, `2026_06_15_000003_create_conversation_participants_table`

**Test flow:**

1. `C:\xampp\php\php.exe artisan migrate`
2. `C:\xampp\php\php.exe artisan db:seed --class=DatabaseSeeder` (or `DemoContentSeeder` for chat demo only)
3. Login as `alumni@htu.edu.gh` / `password` → **Network** → see **People you may know** (Amara, Kofi) → **Message**
4. Login as `kwame@htu.edu.gh` → **Messages** → **Alumni** tab → demo thread with Jane
5. Mentorship chat with `0325060001@htu.edu.gh` unchanged on **Mentorship** tab

---

**Last updated (prior):** 2026-06-15 (Demo content seeders + job detail page)

## Demo Content & Job Details (2026-06-15)

| Feature | Implementation |
|---------|----------------|
| HTU Week events | `HtuWeekEventsSeeder` — 9 Halls/Faculties week events (2–4 weeks out), idempotent `firstOrCreate` by title |
| Job detail page | `GET /jobs/{jobPost}` (`jobs.show`) — full description, requirements, How to Apply section |
| Job application fields | Migration adds `requirements`, `application_email`, `application_url`, `application_instructions`, `contact_name`, `contact_phone` |
| Detailed job seed | `DetailedJobPostsSeeder` — 6 HTU/Ghana-themed jobs & internships with full application info |
| Demo mentorship chat | `DemoMentorshipChatSeeder` — accepted student↔alumni pair + 6 sample messages |
| Combined seeder | `DemoContentSeeder` calls all three; also invoked at end of `DatabaseSeeder` |
| Events UX | Alumni/student see **View & RSVP** on `/events` list (clickable title retained) |

**Seed commands:**

```powershell
C:\xampp\php\php.exe artisan migrate
C:\xampp\php\php.exe artisan db:seed --class=DemoContentSeeder
# or individually: HtuWeekEventsSeeder, DetailedJobPostsSeeder, DemoMentorshipChatSeeder
```

**Test:** Login as `0325060001@htu.edu.gh` or `alumni@htu.edu.gh` → `/events` (View & RSVP) → `/jobs` (View details) → `/conversations` (demo thread).

Migration: `2026_06_15_000001_add_application_details_to_job_posts_table`

---

**Last updated (prior):** 2026-06-14 (Event RSVP flow + Jobs rename)

## Event RSVP & Jobs Labeling (2026-06-14)

| Feature | Implementation |
|---------|----------------|
| Two-step RSVP | Show page → `GET /events/{event}/rsvp/confirm` → **Yes, I'll attend** → `POST /events/{event}/rsvp` |
| Cancel RSVP | Removed (no cancel button, route, or controller method) |
| Confirmation email | `EventRsvpConfirmed` notification (sync mail, like `WelcomeRegistration`) |
| Jobs labeling | User-facing **Jobs & Internship Opportunities**; nav/quick links use **Opportunities** where space is tight |

**Test RSVP:** Login as alumni/student → `/events` → open event → **RSVP for this Event** → confirm page → **Yes, I'll attend**. Set `MAIL_MAILER=log` and check `storage/logs/laravel.log` for confirmation email.

---

**Last updated (prior):** 2026-06-13 (Alumni auto-approval + auth UX)

## Alumni Auto-Approval & Auth UX (2026-06-13)

| Feature | Implementation |
|---------|----------------|
| Auto-approval rule | Index in `verified_graduates` + registered full name token set equals official `full_name` |
| Name mismatch feedback | Flash `warning` on register when index found but full name does not match official record |
| Auto-approved feedback | Flash `success` on register when verified — "Please verify your email." |
| Re-approve pending | `php artisan htu:reapprove-pending-alumni` (optional `--email=`) |
| Password reset → login | Log out after reset; friendly status message on login page |
| Welcome email | `WelcomeRegistration` sends immediately (no queue worker) |
| Password toggle | Eye icon on login, register, reset-password auth forms |
| Alumni dashboard | "Getting Started" section + Messages quick link |

**Example:** Register as Alumni with name `Emmanuel Kwame Segbe` or `SEGBE, EMMANUEL KWAME`, index `0323080316` → auto-approved (record: `SEGBE, EMMANUEL KWAME`). Partial name (`Emmanuel Segbe`, `Segbe`) or wrong name (`John Doe`) with valid index → pending.

**Test:** `C:\xampp\php\php.exe vendor\bin\phpunit tests/Unit/GraduateVerificationServiceTest.php`

---

## Gmail SMTP & Paystack (2026-06-13)

| Feature | Implementation |
|---------|----------------|
| Gmail SMTP | `MAIL_MAILER=smtp` with Gmail App Password in `.env` (not committed) |
| Welcome email | `WelcomeRegistration` notification on register (immediate, sync mail) |
| Paystack donations | `PaystackService` (direct API), alumni page at `/alumni/donations/create` |
| Payment flow | Initialize → Paystack checkout → callback verify → `DonationSubmitted` email |
| Webhook | `POST /paystack/webhook` — `charge.success`, signature verified |
| Offline donations | Admin-only via `/admin/donations` (cash, bank, mobile money) |
| Migration | `payment_status`, `paystack_reference`, `paystack` payment method |

**Test:** Paystack test card `4084084084084081`; webhook needs public URL (e.g. ngrok) for local dev. Welcome email sends without `queue:work`.

---

## Mentorship Chat — Phase A MVP (2026-06-12)

One-to-one chat tied to **accepted** mentorship pairs. Students and assigned alumni can message each other; completed mentorships are read-only.

| Feature | Implementation |
|---------|----------------|
| Data model | `conversations` (1:1 with `mentorship_requests`), `messages` (body, `read_at`) |
| Access | Student + assigned alumni only; accepted = send/receive; completed = view only |
| Inbox | `/conversations` — list with unread badges |
| Thread | `/conversations/{id}` — message history + compose form |
| Polling | `public/js/ams-chat.js` — fetches new messages every 4s on thread page |
| Hooks | Conversation created on alumni accept + admin status → accepted |
| Backfill | `php artisan mentorship:backfill-conversations` |
| Audit | `conversation.created`, `message.sent` |

### URLs (student & alumni)

| URL | Purpose |
|-----|---------|
| `/conversations` | Message inbox |
| `/conversations/{id}` | Chat thread |
| `POST /conversations/{id}/messages` | Send message (throttle 30/min) |
| `GET /conversations/{id}/messages?after_id=` | JSON poll for new messages |

### Test flow

1. Run `php artisan migrate --force` and `php artisan mentorship:backfill-conversations` if needed.
2. As admin, assign alumni to a pending mentorship request (or alumni accepts).
3. Student and alumni see **Open Chat** on mentorship index when status = accepted.
4. Send messages from either side; other user sees them via poll or refresh.
5. Admin sets status to **completed** → thread becomes read-only.

Migration: `2026_06_12_000003_create_conversations_and_messages_tables`

---

## HTU Graduation Verification (2026-06-12)

Alumni registration can be **auto-approved** when the submitted HTU Index Number and full name match imported graduation records. Students and non-matching alumni remain **pending** for admin review.

| Feature | Implementation |
|---------|----------------|
| Graduation data | `verified_graduates` table — 1,871 Class of 2025 records imported from [HTU website](https://htu.edu.gh/graduation-list-class-of-2025/) |
| Alumni registration | HTU Index Number field (required for alumni) on `/register` |
| Auto-approval | `GraduateVerificationService` — index in DB + full name token set match → `status = approved` + audit log |
| Admin import | `/admin/verified-graduates` — search, paginate, CSV upload for future years |
| Pending users | HTU Index column on `/admin/users/pending` |
| Dashboard stat | Verified Graduates count on admin dashboard |

### Qualification level (derived from programme)

| Programme prefix/keyword | Level |
|--------------------------|-------|
| HND | HND |
| BTECH / BACHELOR | BTech |
| MTECH / MASTER | MTech |
| DIPLOMA | Diploma |
| else | Other |

### Import commands

```powershell
cd c:\Users\Luc-Marvin\Downloads\AMS
C:\xampp\php\php.exe artisan migrate --force
C:\xampp\php\php.exe scripts/import-htu-graduates-2025.php
# or: C:\xampp\php\php.exe artisan htu:import-graduates --year=2025
# CSV fallback: scripts/import-htu-graduates-2025.php --csv-only
```

Seed data CSV: `database/seeders/data/htu-graduates-2025.csv` (exported from import).

### Test auto-approve

1. Ensure graduates are imported (`Verified Graduates` stat > 0 on admin dashboard).
2. Register at `/register` as **Alumni** with:
   - Name: `Ebenezer Agbovi-Amedi`
   - HTU Index: `0322200017`
3. Verify email, then log in — should reach alumni dashboard (not `/awaiting-approval`).
4. Wrong name with correct index → stays pending; visible on `/admin/users/pending` with index shown.

### Admin URLs

| URL | Purpose |
|-----|---------|
| `/admin/verified-graduates` | Browse/search graduates, CSV import |
| `/admin/users/pending` | Review pending registrations (shows HTU index) |

Migrations:
- `2026_06_12_000001_create_verified_graduates_table`
- `2026_06_12_000002_add_htu_index_number_to_users_table`

Audit action: `user.auto_approved_graduate`

---

**Last updated (prior):** 2026-06-12 (Exhaustive logout audit)

## Logout Navigation (2026-06-12)

Logout is visible and accessible on **every** page an authenticated user can reach. Desktop: explicit **Log Out** button in the top-right navbar (not hidden in a dropdown). Mobile: full-width `ams-btn-logout` (44px min-height) in collapsed nav. Secondary footer link on AMS pages.

### Shared partials

| Partial | Purpose |
|---------|---------|
| `partials/logout-form.blade.php` | Standard POST `route('logout')` + `@csrf` button |
| `partials/user-nav-auth.blade.php` | Auth nav: user name + visible Log Out (desktop); name/email + full-width Log Out (mobile) |

### Pages audited (all authenticated views)

| Page / layout | Logout placement | Status |
|---------------|------------------|--------|
| **AMS layout** (`layouts/ams.blade.php`) — 44 interior views | Navbar `user-nav-auth` + footer link | OK |
| Admin dashboard, users, alumni, announcements, events, jobs, mentorship, donations, reports, audit-logs | Via AMS layout | OK |
| Alumni dashboard, profile, jobs, mentorship, donations | Via AMS layout | OK |
| Student dashboard, profile, mentorship | Via AMS layout | OK |
| Public (auth): announcements, events, jobs | Via AMS layout | OK |
| `profile/edit` (`/profile`) | Migrated from Breeze `x-app-layout` → AMS layout | **Fixed** |
| `dashboard.blade.php` | Migrated to AMS layout | **Fixed** |
| `awaiting-approval` | Navbar + in-page + footer | OK |
| `account-rejected` | Navbar + in-page + footer | OK |
| `verify-email` | Auth navbar + in-card + footer | **Fixed** (navbar added) |
| `confirm-password` | Auth navbar + in-card + footer | **Fixed** (was missing) |
| `admin/donations/receipt` (print view) | Action bar Log Out | **Fixed** |
| `welcome.blade.php` (edge case if auth) | Nav + footer | OK |
| `layouts/navigation.blade.php` (Breeze fallback) | Visible desktop button + mobile full-width | **Fixed** |

### Guest-only (no logout required)

`login`, `register`, `forgot-password`, `reset-password` — guest middleware only.

### Files changed (this pass)

| File | Change |
|------|--------|
| `partials/logout-form.blade.php` | **New** — reusable logout form |
| `partials/user-nav-auth.blade.php` | Visible desktop Log Out (removed dropdown-only) |
| `layouts/ams.blade.php` | Footer logout for `@auth` |
| `layouts/auth-neomorph.blade.php` | Full navbar + footer logout when `@auth` |
| `layouts/navigation.blade.php` | Visible desktop Log Out + mobile button |
| `layouts/app.blade.php` | Load `ams-design.css` for Breeze fallback |
| `profile/edit.blade.php` | AMS layout (navbar + footer logout) |
| `dashboard.blade.php` | AMS layout |
| `auth/confirm-password.blade.php` | In-card Log Out |
| `auth/verify-email.blade.php` | Uses shared `logout-form` partial |
| `auth/awaiting-approval.blade.php` | Uses shared `logout-form` partial |
| `auth/account-rejected.blade.php` | Uses shared `logout-form` partial |
| `admin/donations/receipt.blade.php` | Log Out in action bar |
| `welcome.blade.php` | Footer logout for `@auth` |
| `public/css/ams-design.css` | `.ams-footer-logout` link style |

Verified: `route:list` → `POST logout`; `artisan view:cache` OK.

---

**Last updated (prior):** 2026-06-10 (Email notifications + verification)  
**Laravel:** 12.62.0  
**Status:** Runnable — use XAMPP PHP + MySQL; 87 routes, DB seeded  
**Security review:** Re-audited after Phase 4–5 UI — see `SECURITY_REVIEW.md`  
**Deployment:** See `DEPLOYMENT.md`

---

## Email Notifications & Verification (2026-06-10)

| Feature | Implementation |
|---------|----------------|
| Mail config | `.env.example` comments for `log`, Mailtrap SMTP, production SMTP |
| Email verification | `User` implements `MustVerifyEmail`; Breeze routes at `/verify-email` |
| Registration flow | Register → verify email → awaiting admin approval → dashboard |
| Admin approve/reject | `UserRegistrationApproved` / `UserRegistrationRejected` notifications (sync mail) |
| Password reset | Existing Breeze forgot-password flow; uses `MAIL_*` settings |
| Donation receipt email | `DonationSubmitted` notification (queued via `database` queue) |

**Configure mail locally:** set `MAIL_MAILER=log` (default) and read `storage/logs/laravel.log`, or use Mailtrap SMTP credentials in `.env`.

**Queued donation emails:** run `C:\xampp\php\php.exe artisan queue:work` when testing donation confirmation mail.

**Deferred:** SMS, Flutter app (unchanged).

---

## Logo Removal — Text-Only Branding (2026-06-09)

All HTU logo images removed from the UI; text branding retained (`HTU AMS`, `HTU Alumni Management System`, `Ho Technical University`). Image files remain in `public/images/` but are unreferenced.

| Area | Text replacement |
|------|------------------|
| Navbar (`htu-brand.blade.php`) | "HTU AMS" + "Alumni Management System" |
| Landing hero | "Ho Technical University · Alumni Network" tagline |
| Landing / main footer | "HTU Alumni Management System" |
| Auth form header | "HTU AMS" + "Alumni Management System" |
| Auth visual panel | Heading text only (logo removed) |
| Dashboard headers | "Ho Technical University" tagline + dashboard title |

Verified: `artisan view:cache` OK.

---

## Responsive Audit (2026-06-09)

Full responsiveness pass across mobile (320–414px), tablet (768–834px), desktop (1024–1440px+), and landscape mobile. Aesthetic unchanged; layout and touch targets fixed.

### Breakpoints used (`ams-design.css`)

| Query | Range |
|-------|--------|
| `max-width: 575.98px` | Mobile phones |
| `max-width: 767.98px` | Mobile landscape / small tablet |
| `max-width: 991.98px` | Tablet |
| `max-width: 1199.98px` | Small desktop |
| `max-height: 500px` + landscape | Short landscape viewports |

### Issues found & fixes

| Breakpoint | Issue | Fix |
|------------|-------|-----|
| **≤575px** | Landing nav brand + buttons overflow on 320px | `.landing-nav-inner` stacks; auth buttons go 50/50 width |
| **≤575px** | Hero CTA buttons side-by-side too narrow | Full-width stacked `.clay-btn` |
| **≤575px** | Alumni hero badge `left: -0.5rem` caused horizontal scroll | Repositioned inside collage bounds |
| **≤575px** | Featured alumni photo fixed 280×340px | `min()` + `aspect-ratio` scaling |
| **≤575px** | `.clay-btn-sm` below 44px touch target | `min-height: 44px` on mobile |
| **≤575px** | Pagination links 40×40px | Bumped to 44×44px, wrap centered |
| **≤575px** | Status cards inline `max-width: 560px` | Removed; CSS `.ams-status-card` handles width |
| **≤767px** | Page headers with action buttons cramped | Stack column; full-width buttons |
| **≤767px** | Events/jobs list cards badge column squashed | Flex column via `.ams-list-card` CSS |
| **≤767px** | Filter forms filter/clear buttons inline | Stack full-width on mobile |
| **≤767px** | Footer two-column layout cramped | Centered stacked brand + copyright |
| **≤767px** | Landing hero `min-height: 85vh` too tall in landscape | `min-height: auto`, reduced padding |
| **≤767px** | Auth split `min-height: calc(100vh - 60px)` overflow | `min-height: auto`, tighter panel padding |
| **≤991px** | Mobile nav collapse links not full-width | Nav links + logout span full width in collapse |
| **≤991px** | Auth visual panel already hidden | Confirmed `display: none` below 992px |
| **≤1199px** | Wordmark/logo could exceed navbar | `max-width: min(...)` clamp on wordmark |
| **All** | Potential body `overflow-x` from wide content | `html/body { overflow-x: clip }`, images `max-width: 100%` |
| **Tables** | Some admin tables wide on phone | `.table-responsive` confirmed on all admin tables; CSS `min-width: 520px` + touch scroll |

### Pages reviewed

| Area | Files | Status |
|------|-------|--------|
| Landing | `welcome.blade.php` | Nav, hero, spotlight, features, footer — fixed |
| Auth | `auth-neomorph.blade.php`, `auth-card.blade.php`, login/register/forgot | Split hides visual ≤991px; form full-width |
| App layout | `layouts/ams.blade.php`, `partials/htu-brand.blade.php` | Toggler 44px; collapse menu; wordmark scales |
| Dashboards | `admin/alumni/student.blade.php`, `stat-card`, `alumni-community-strip` | `col-12 col-sm-6 col-md-*` grid; strip stacks |
| List pages | `admin/users/events/reports`, `events/jobs/announcements` | Headers stack; tables scroll; list cards stack |
| Status | `awaiting-approval`, `account-rejected` | Responsive padding; no inline width |

### Files changed

| File | Change |
|------|--------|
| `public/css/ams-design.css` | ~350 lines responsive rules (foundation, 4 breakpoints, landscape) |
| `resources/views/welcome.blade.php` | Landing nav structure (`.landing-nav-inner`) |
| `resources/views/layouts/ams.blade.php` | Nav toggler touch class |
| `resources/views/partials/stat-card.blade.php` | `col-12 col-sm-6 col-md-*` |
| `resources/views/admin/reports/index.blade.php` | `col-sm-6` on stat grid columns |
| `resources/views/auth/awaiting-approval.blade.php` | Removed inline max-width |
| `resources/views/auth/account-rejected.blade.php` | Removed inline max-width |

Verified: `C:\xampp\php\php.exe artisan view:cache` OK.

---

Major alumni-focused visual overhaul per **UI/UX Pro Max** (Glassmorphism + Claymorphism + Social Proof). HTU navy `#1a3a6b` and red `#c41e3a` retained; real alumni photography integrated throughout.

### Design approach

| Aspect | v3 choice |
|--------|-----------|
| Style | Glassmorphism (frosted panels, blur 16–24px) + tasteful Claymorphism (dual shadows, 22px radius) |
| Pattern | Hero-centric + social proof — alumni photos as trust anchors |
| Typography | **Plus Jakarta Sans** (headings) + **Inter** (body) |
| Motion | Staggered fade-in (Intersection Observer), float on hero photos, glass nav on scroll; `prefers-reduced-motion` respected |
| Touch targets | 44px minimum maintained |

### Alumni image assets (`public/images/`)

| File | Source | Use |
|------|--------|-----|
| `htu-alumni-man.png` | Professional alumnus in navy suit | Hero featured photo, Meet Our Alumni spotlight, auth panels, dashboard strip |
| `htu-campus-1.png` | Campus photo | Register auth background |
| `htu-campus-2.png` | Campus photo | Login auth background, hero mesh overlay |

> **Note (2026-06-09):** `htu-alumni-woman.png` removed from all UI references; file may remain on disk but is unused.

### Alumni photo placement

| Page / area | Alumni imagery |
|-------------|----------------|
| `/` landing hero | Split layout — glass panel left, single featured alumnus photo with float animation |
| `/` Meet Our Alumni | One centered glass spotlight card (man alumni photo) |
| `/login` | Auth visual panel — single alumni photo frame + "10,000+ graduates" pill |
| `/register` | Auth visual panel — single alumni photo frame + "Graduates Leading Industry" pill |
| Admin / Alumni / Student dashboards | Community strip with man alumni avatar |

### New / updated CSS classes (`ams-design.css`)

- `.glass-panel`, `.glass-panel-dark`, `.glass-nav-scrolled`
- `.clay-btn` (dual shadows, pressed states), `.clay-icon-circle` (circular clay)
- `.alumni-hero-grid`, `.alumni-hero-collage`, `.alumni-spotlight`, `.alumni-community-strip`
- Navy mesh hero gradient, glass CTA section

### Files changed

| File | Change |
|------|--------|
| `public/css/ams-design.css` | v3 glass/clay design system + alumni components |
| `public/js/ams-ui.js` | Glass nav scroll, parallax hero, fade-in observer |
| `resources/views/welcome.blade.php` | Complete hero redesign + Meet Our Alumni section |
| `resources/views/layouts/auth-neomorph.blade.php` | Alumni visual panel (login) |
| `resources/views/layouts/auth-card.blade.php` | Alumni visual panel (register) |
| `resources/views/layouts/ams.blade.php` | Glass nav (`glass-nav`, `#amsNavbar`) |
| `resources/views/partials/alumni-community-strip.blade.php` | **New** — dashboard motivational strip |
| `resources/views/partials/stat-card.blade.php` | Glass stat cards (via CSS) |
| `resources/views/dashboards/admin.blade.php` | Alumni community strip |
| `resources/views/dashboards/alumni.blade.php` | Alumni community strip |
| `resources/views/dashboards/student.blade.php` | Alumni community strip |

### Preview URLs

| URL | What to see |
|-----|-------------|
| `/` | Split hero with alumni collage, Meet Our Alumni, glass CTA |
| `/login` | Split-screen with alumni photo frames |
| `/admin/dashboard` | Alumni community strip + glass stat cards (requires admin login) |

Verified: `artisan view:cache` OK.

---

## Official HTU Logo Integration (2026-06-09)

Official Ho Technical University logos integrated; color palette aligned to logo (navy + red).

### Logo assets (`public/images/`)

| File | Source | Use |
|------|--------|-----|
| `htu-logo.png` | Circular emblem, white background | Auth form header, dashboard headers (light backgrounds) |
| `htu-logo-wordmark.png` | Horizontal "HO TECHNICAL UNIVERSITY" wordmark | Navbar (≥1200px), landing footer |
| `htu-logo-dark.png` | Circular emblem, black background | Navbar emblem, landing hero, auth visual panel, main footer |

Replaces generated placeholder from `scripts/generate-htu-logo.ps1` / `generate-htu-logo.php` (scripts retained for reference only).

### Logo placement

| Area | Logo | Size |
|------|------|------|
| Navbar (&lt;1200px) | `htu-logo-dark.png` + "HTU AMS" text | 40px |
| Navbar (≥1200px) | `htu-logo-wordmark.png` | 40px height |
| Auth form | `htu-logo.png` centered above title | 80px |
| Auth visual panel | `htu-logo-dark.png` | 80px |
| Landing hero | `htu-logo-dark.png` | 120px |
| Landing footer | `htu-logo-wordmark.png` | 36px |
| Main footer | `htu-logo-dark.png` | 40px |
| Dashboard headers | `htu-logo.png` | 56px |

### Updated color palette (official branding)

| Token | Hex | Use |
|-------|-----|-----|
| `--htu-primary` | `#1a3a6b` | Primary actions, links, nav (navy from logo) |
| `--htu-primary-dark` | `#132d54` | Hover states |
| `--htu-accent` | `#c41e3a` | CTAs, nav/footer accent stripe (torch red) |
| `--htu-navy` | `#1a3a6b` | Navbar, footer, hero overlay |
| `--surface-muted` | `#f5f7fa` | Page background |
| `--text-primary` | `#1a2a3f` | Body text |

Verified: `artisan view:cache` OK; `/images/htu-logo.png`, `/images/htu-logo-wordmark.png`, `/images/htu-logo-dark.png` accessible.

---

## UI Redesign v2 — Institutional Portal (2026-06-09)

Full visual redo replacing the glass/clay/skeuo theme with a **clean, accessible university portal** aesthetic per UI/UX Pro Max (Accessible & Ethical + Soft UI Evolution). All Laravel routes, forms, CSRF, and validation remain unchanged.

### Design approach

| Aspect | v2 choice |
|--------|-----------|
| Style | Minimal institutional portal — no glassmorphism, clay, or neomorphism |
| Pattern | Hero-centric landing + trust/authority for education portal |
| Typography | **Plus Jakarta Sans** (headings) + **Inter** (body) |
| Layout | Navy top nav with gold accent bar; light content area; split-screen auth |
| Motion | Subtle fade-in only; blob parallax removed; `prefers-reduced-motion` respected |
| Touch targets | 44px minimum on buttons, nav links, form inputs |

### Color palette

> **Superseded** by official HTU navy + red palette — see **Official HTU Logo Integration** above.

### Design system files

| File | Purpose |
|------|---------|
| `public/css/ams-design.css` | **New** — CSS variables, components, utilities, legacy class aliases |
| `public/css/ams-theme.css` | Thin import of `ams-design.css` (backward compat) |
| `public/js/ams-ui.js` | Simplified — Intersection Observer fade-ins only |
| `public/images/htu-logo.png` | Official circular emblem (white bg) |
| `public/images/htu-logo-wordmark.png` | Official horizontal wordmark |
| `public/images/htu-logo-dark.png` | Official circular emblem (dark bg) |
| `scripts/generate-htu-logo.ps1` | Legacy placeholder generator (superseded by official assets) |

Legacy class names (`glass-card`, `clay-btn`, `skeuo-quick-link`, etc.) still work — they map to the new clean styles so all 40+ interior Blade views inherit the redesign automatically.

### HTU logo placement

See **Official HTU Logo Integration** section for per-context logo files and sizes.

### Pages updated

| Area | Key files | Preview |
|------|-----------|---------|
| Landing | `welcome.blade.php` | **http://127.0.0.1:8888/** |
| Auth | `auth-neomorph.blade.php`, `auth-card.blade.php`, all `auth/*.blade.php` | **http://127.0.0.1:8888/login**, **/register** |
| Main layout | `layouts/ams.blade.php`, `partials/htu-brand.blade.php` | All authenticated pages |
| Dashboards | `dashboards/admin.blade.php`, `alumni.blade.php`, `student.blade.php` | **http://127.0.0.1:8888/admin/dashboard** |
| Shared | `partials/flash.blade.php`, `partials/stat-card.blade.php` | Flash toasts, stat cards |
| Interior | All admin/alumni/student/public list & form views | Via legacy class mapping |

### Before → After

| Before (v1) | After (v2) |
|-------------|------------|
| Purple gradient mesh + floating blobs | Light gray-green page background |
| Glass/clay/skeuo cards & buttons | Flat white cards, soft shadows, institutional green buttons |
| Dark glass navbar (no logo) | Navy navbar with HTU logo + gold accent stripe |
| Split auth with heavy glass blur | Clean split-screen: campus photo + white form card |
| Poppins + purple `#6a67ce` | Plus Jakarta Sans + navy `#1a3a6b` + red `#c41e3a` |

Verified: `artisan view:cache` OK; `/`, `/login`, `/register` → 200.

---

## UI Redesign v1 — Glass + Clay + Skeuo (superseded 2026-06-09)

<details>
<summary>Previous v1 design notes (archived)</summary>

Major visual overhaul combining **glassmorphism**, **claymorphism**, and subtle **skeuomorphism** for a premium ed-tech alumni portal aesthetic.

### Design system — `public/css/ams-theme.css` (v1)

| Token / Class | Purpose |
|---------------|---------|
| `--htu-primary` (#6a67ce) | Brand purple + complementary sky/mint/rose palette |
| `.glass-card`, `.glass-nav`, `.glass-input` | Frosted panels |
| `.clay-btn`, `.clay-card`, `.clay-icon-circle` | Soft 3D buttons/icons |
| `.skeuo-quick-card`, `.skeuo-quick-link` | Tactile dashboard quick links |

</details>

---

## Phase 4 — Completed Features

| Feature | Routes / Files | Notes |
|---------|----------------|-------|
| Interior UI polish | `layouts/ams.blade.php`, `public/css/ams-theme.css` | Glass navbar, clay nav pills, gradient mesh + blobs, glass footer |
| Landing page | `/` (unauthenticated) | Glass hero panel, clay CTAs, staggered feature card animations |
| Dashboard stat cards | Admin, alumni, student dashboards | Glass stat cards + clay icon circles via `partials/stat-card` |
| Flash messages | `partials/flash.blade.php` | Glass toast style with clay icon circles |
| Admin audit log | `/admin/audit-logs` | Paginated log of approve/reject, donation create/edit, mentorship assign |
| Scoped route binding | `AppServiceProvider` | Alumni mentorship routes scoped to `alumni_id` (404 on IDOR) |
| Production docs | `.env.example`, `DEPLOYMENT.md` | SESSION_ENCRYPT, APP_DEBUG comments; XAMPP → production checklist |

Migrations:
- `2026_06_09_000011_create_audit_logs_table`

Audit actions logged: user approve/reject; donation create/update/delete/submit; mentorship update/accept/decline; event create/update/delete; announcement create/update/delete/publish; job create/update/delete

---

## Quick Start

### Prerequisites
- **PHP 8.2+** with extensions: `fileinfo`, `zip`, `pdo_mysql`, `mysqli`, `mbstring`, `openssl`, `curl`
- **Composer 2.x**
- **Node.js 18+** and npm
- **MySQL** with database `ams_db` (XAMPP MySQL works)

### Recommended: XAMPP PHP
Use XAMPP PHP — it has all required extensions enabled:

```powershell
cd c:\Users\Luc-Marvin\Downloads\AMS
C:\xampp\php\php.exe artisan migrate --force
C:\xampp\php\php.exe -S 127.0.0.1:8888 -t public
```

Open: **http://127.0.0.1:8888**

> `php artisan serve` may fail on this machine (`Failed to listen`). Use `php -S` or XAMPP Apache instead.

### Alternative: Standalone PHP
A project-local config enables extensions when system `php.ini` cannot be edited:

```powershell
$env:PHPRC = "c:\Users\Luc-Marvin\Downloads\AMS\php-local.ini"
php artisan ...
```

---

## Login Credentials (after seed)

| Role    | Email               | Password  |
|---------|---------------------|-----------|
| Admin   | admin@htu.edu.gh    | password  |
| Alumni  | alumni@htu.edu.gh   | password  |
| Student | 0325060001@htu.edu.gh  | password  |
| Pending | pending@htu.edu.gh  | password  |

Pending users are redirected to `/awaiting-approval` until an admin approves them.

---

## Phase 3 — Completed Features

| Feature | Routes | Notes |
|---------|--------|-------|
| Mentorship (student) | `/student/mentorship` | Submit request; view own requests |
| Mentorship (admin) | `/admin/mentorship` | Assign alumni, accept/decline, notes |
| Mentorship (alumni) | `/alumni/mentorship` | Accept/decline assigned requests |
| Donations (alumni) | `/alumni/donations/create` | Paystack online payment only |
| Donations (admin) | `/admin/donations` | CRUD, filters, totals, printable receipt |
| Reports (admin) | `/admin/reports` | Stats cards, bar charts, CSV export |
| Dashboards | All role dashboards | Mentorship & donation stats + quick links |

Policies: `MentorshipRequestPolicy`, `DonationPolicy`

Migrations:
- `2026_06_09_000008_create_mentorship_requests_table`
- `2026_06_09_000009_create_donations_table`

---

## Phase 2 — Completed Features

| Feature | Routes | Notes |
|---------|--------|-------|
| User approval | `/admin/users/pending`, `/admin/users` | Approve/reject pending; filter by role/status |
| Alumni profile | `/alumni/profile` | Auto-creates profile on first visit |
| Student profile | `/student/profile` | Auto-creates profile on first visit |
| Alumni directory | `/admin/alumni` | Search + filter by department/graduation year |
| Announcements (admin) | `/admin/announcements` | CRUD + publish |
| Announcements (public) | `/announcements` | Published feed for approved users |
| Events (admin) | `/admin/events` | CRUD + attendee list per event |
| Events (public) | `/events`, `/events/{event}` | Two-step RSVP with confirmation email |
| Jobs (alumni) | `/alumni/jobs` | Create, edit, delete own posts |
| Jobs (public) | `/jobs` | Browse active posts; filter by type |
| Jobs (admin) | `/admin/jobs` | Edit/delete any post |

Dashboards show real stat counts, quick links, and latest announcements.

---

## Routes (Phase 3 additions)

| Method | URI | Name |
|--------|-----|------|
| GET | `/student/mentorship` | student.mentorship.index |
| POST | `/student/mentorship` | student.mentorship.store |
| GET | `/admin/mentorship` | admin.mentorship.index |
| PATCH | `/admin/mentorship/{mentorshipRequest}` | admin.mentorship.update |
| GET | `/alumni/mentorship` | alumni.mentorship.index |
| PATCH | `/alumni/mentorship/{mentorshipRequest}/accept` | alumni.mentorship.accept |
| PATCH | `/alumni/mentorship/{mentorshipRequest}/decline` | alumni.mentorship.decline |
| GET | `/alumni/donations/create` | alumni.donations.create |
| POST | `/alumni/donations/paystack/initialize` | alumni.donations.paystack.initialize |
| GET | `/alumni/donations/paystack/callback` | alumni.donations.paystack.callback |
| GET/POST/PUT/DELETE | `/admin/donations` | admin.donations.* |
| GET | `/admin/donations/{donation}/receipt` | admin.donations.receipt |
| GET | `/admin/donations/export` | admin.donations.export |
| GET | `/admin/reports` | admin.reports.index |
| GET | `/admin/reports/export/alumni` | admin.reports.export.alumni |
| GET | `/admin/reports/export/donations` | admin.reports.export.donations |

Run `php artisan route:list` for the full list (86 routes).

### Phase 4 route

| Method | URI | Name |
|--------|-----|------|
| GET | `/admin/audit-logs` | admin.audit-logs.index |

---

## Testing Phase 3

### 1. Mentorship flow
1. Login as `0325060001@htu.edu.gh` / `password`
2. Go to `/student/mentorship` — submit field of interest + message
3. Login as `admin@htu.edu.gh` — `/admin/mentorship`
4. Click **Manage** — assign `alumni@htu.edu.gh`, set status or leave pending
5. Login as `alumni@htu.edu.gh` — `/alumni/mentorship` — **Accept** or **Decline**

### 2. Donations
- **Alumni:** `/alumni/donations/create` — enter amount and purpose, pay via Paystack
- **Admin:** `/admin/donations` — view list, filter by date/method, record on behalf of alumni
- **Receipt:** click **Receipt** on any donation — printable view

### 3. Reports
- **Admin:** `/admin/reports` — users by role, mentorship by status, events/RSVPs, jobs, donations
- Export alumni or donations CSV from report page or donations index

### 4. Dashboards
- Admin dashboard shows mentorship pending count, donations total, links to reports
- Alumni dashboard shows assigned mentorship pending + donation total
- Student dashboard shows mentorship request count + quick link

---

## Testing Phase 2

### 1. User approval (admin)
1. Login as `admin@htu.edu.gh` / `password`
2. Dashboard → **Pending Users** (or `/admin/users/pending`)
3. Approve `pending@htu.edu.gh`; verify they can access dashboard after re-login
4. Visit `/admin/users` — filter by role/status

### 2. Profiles
- **Alumni:** `/alumni/profile` — edit department, graduation year, etc.
- **Student:** `/student/profile` — edit program, level, etc.
- **Admin:** `/admin/alumni` — search/filter alumni directory

### 3. Announcements
- **Admin:** `/admin/announcements` — create, edit, publish, delete
- **Alumni/Student:** dashboard or `/announcements` — see published items

### 4. Events + RSVP
- **Admin:** `/admin/events` — create event; click **Attendees** to see RSVPs
- **Alumni/Student:** `/events` → view event → **RSVP for this Event** → confirm → **Yes, I'll attend** (confirmation email with `MAIL_MAILER=log`)

### 5. Jobs & internship opportunities
- **Alumni:** `/alumni/jobs/create` — post a job; manage at `/alumni/jobs`
- **All approved users:** `/jobs` — browse; filter by job/internship/volunteer
- **Admin:** `/admin/jobs` — edit/delete any post

---

## Authorization

- Middleware: `admin`, `alumni`, `student`, `approved`
- Policies: `UserPolicy`, `AuditLogPolicy`, `AnnouncementPolicy`, `EventPolicy`, `JobPostPolicy`, `MentorshipRequestPolicy`, `DonationPolicy`
- Form requests: 20 validation classes under `app/Http/Requests/`
- Rate limits: login, register, forgot-password, reset-password throttled to 6 attempts/minute
- Scoped route binding: `mentorshipRequest` (alumni), `jobPost` (alumni)

---

## Security Re-Audit (2026-06-09, post UI Phase 4–5)

Follow-up audit after glass/clay UI redesign — routes, forms, and validation unchanged; backend gaps closed.

**Key fixes applied (re-audit):**
- Mass assignment hardened on `JobPost`, `Donation`, `Event`, `Announcement` models
- Scoped `jobPost` route binding for alumni IDOR prevention (alongside existing mentorship binding)
- `AuditLogPolicy` + `authorize()` on audit logs, alumni directory, reports
- Policy calls on all public list/show controllers (events, announcements, jobs)
- `MentorshipListRequest`, `AlumniDirectoryListRequest` FormRequests
- DB transactions + row locks on mentorship accept/decline and admin mentorship update
- Expanded audit log coverage (events, announcements, jobs, donation delete/submit, mentorship accept/decline)
- Route-level throttle on login, forgot-password, reset-password

Full details: **`SECURITY_REVIEW.md`**

---

## Testing Phase 4

### 1. Landing page
1. Log out (or use incognito)
2. Visit **http://127.0.0.1:8888/** — hero, features, Login/Register CTAs

### 2. Interior UI
1. Login as any role — purple navbar, footer, improved flash on actions
2. Check mobile nav (collapse toggler, dropdown menus on admin)

### 3. Audit logs
1. Login as `admin@htu.edu.gh`
2. Approve a user or edit a donation
3. Visit `/admin/audit-logs` — entry appears with admin name, action, IP

### 4. Scoped mentorship binding
1. Login as `alumni@htu.edu.gh`
2. Try PATCH to another alumni's mentorship ID — should 404

---

## Future Work (not in Phase 4)

- Real-time chat
- SMS integration
- Flutter mobile app
- Paystack / online payments

---

## Setup Completion (2026-06-09)

| Step | Status | Notes |
|------|--------|-------|
| 1. `composer install` | Done | Use `$env:PHPRC = "php-local.ini"` if system PHP lacks extensions |
| 2. `php artisan key:generate` | Done | `APP_KEY` set in `.env` |
| 3. `composer require laravel/breeze --dev` | Done | Breeze 2.4 |
| 4. `php artisan breeze:install blade` | Done | Includes `npm install` + `npm run build` |
| 5. AMS routes in `web.php` | Done | 87 routes; `web_ams.php` removed (merged) |
| 6. Registration role + pending | Done | `RegisterUserRequest`, `RegisteredUserController` |
| 7. Login redirect by role/status | Done | `User::homeRoute()`, rejected users blocked |
| 8. Middleware aliases | Done | `admin`, `alumni`, `student`, `approved` in `bootstrap/app.php` |
| 9. `migrate:fresh --seed` | Done | All 14 migrations + seeder |
| 10. `route:list` | Done | 87 routes registered |
| 11. App HTTP test | Done | Homepage + `/login` return 200 |
| 12. `PROJECT_STATUS.md` | Done | This file |

### Run the app

```powershell
cd c:\Users\Luc-Marvin\Downloads\AMS
.\start-server.ps1
# or: C:\xampp\php\php.exe -S 127.0.0.1:8888 -t public
```

Open **http://127.0.0.1:8888** — login at **http://127.0.0.1:8888/login**

> **Important:** Use **XAMPP PHP** (`C:\xampp\php\php.exe`), not system `php`. System PHP lacks `pdo_mysql` and causes **500 errors** (session/cache use the database). Also ensure **XAMPP MySQL** is running before starting the app.

> `php artisan serve` fails on this machine (`Failed to listen on 127.0.0.1:8000`). Use `start-server.ps1` or `php -S` above.

## Completed Tasks (Phases 2–4)

| # | Task | Status |
|---|------|--------|
| 1 | Phase 2 MVP features | Done |
| 2 | Phase 3 features | Done |
| 3 | Phase 4 UI polish & audit logs | Done |
| 4 | Security & code review | Done — `SECURITY_REVIEW.md` |
| 5 | Security re-audit (post UI) | Done — fixes applied, docs updated |

---

## Blockers & Workarounds

### 0. Issue-fix pass (2026-06-09)

| Issue | Fix |
|-------|-----|
| **500 on all routes** when using system `php` / `php artisan serve` | Root cause: `could not find driver` (no `pdo_mysql`). Use `C:\xampp\php\php.exe` via `start-server.ps1` |
| **MySQL not running** | Start XAMPP MySQL before `artisan migrate` or any page load (`SESSION_DRIVER=database`) |
| **Missing `public/images/htu-campus-*.png`** | Placeholder campus images restored; replace with real aerial photos when available. Regenerate: `C:\xampp\php\php.exe scripts\generate-campus-images.php` (requires GD) |
| **Cancel RSVP returned 405** | `events/show.blade.php` sent spoofed DELETE; route is POST — removed `@method('DELETE')` |
| **Phase 5 UI gaps** | Clay buttons on admin events/jobs/announcements index; `glass-input` on shared form partials |
| **`php-local.ini` wrong ext path** | Updated `extension_dir` to `C:\xampp\php\ext` |

Verified after fixes: `artisan view:cache` OK, migrations current (14/14), `/` `/login` `/register` → 200, admin login → `/admin/dashboard` → 200.

### 1. Composer / vendor folder locks
Initial `composer install` failed due to:
- Missing PHP extensions in system `php.ini` (`fileinfo`, `zip`, `pdo_mysql`)
- Windows file locks on `vendor/` (antivirus / Search Indexer)
- Corrupted 0-byte zip temp files in Downloads folder
- Network timeouts downloading `laravel/pint` (dev dependency)

**Workaround applied:**
- `composer.json` uses `"vendor-dir": "vendor2"` *(legacy note — app now loads `vendor/` per `public/index.php`)*
- Use **XAMPP PHP** for Composer and Artisan
- `laravel/pint` (dev) may fail to install — not required to run the app

### 2. Locked `vendor/` folder
The original `vendor/` directory has locked temp files and cannot be deleted without closing locking processes (PHP, antivirus). Safe to ignore; app uses `vendor2/`.

### 3. `php artisan serve` bind failure / wrong PHP
`artisan serve` (and system `php -S`) use system PHP without `pdo_mysql` → **500 errors**. Use:

```powershell
.\start-server.ps1
# or
C:\xampp\php\php.exe -S 127.0.0.1:8888 -t public
```

Or point XAMPP Apache `DocumentRoot` to `public/`.

### 4. Fresh migration
Phase 3 migrations applied incrementally. To reset everything:

```powershell
C:\xampp\php\php.exe artisan migrate:fresh --seed --force
```

---

## npm

```powershell
npm install
npm run build
```

Assets built to `public/build/`.
