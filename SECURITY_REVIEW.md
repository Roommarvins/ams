# HTU AMS — Security & Code Review

**Date:** 2026-06-09 (re-audit after Phase 4–5 UI; issue-fix pass same day)  
**Scope:** 87 routes, Laravel 12 + Breeze + MySQL  
**Reviewer:** Automated comprehensive re-audit with fixes applied

---

## Executive Summary

A follow-up audit after the Phase 4–5 UI redesign found no new XSS, SQL injection, or CSRF gaps. Several authorization, mass-assignment, IDOR-scoping, audit-log, and validation gaps introduced or left open by UI-phase work were fixed. All high and medium issues identified in this pass were remediated in code.

---

## Issues Found & Fixes Applied (Re-Audit 2026-06-09)

### High

| Issue | Risk | Fix |
|-------|------|-----|
| `JobPost::$fillable` included `user_id` | Donor/job ownership tampering if any endpoint passed request data to `update()` | Removed `user_id` from `$fillable`; relationship `create()` / `forceFill()` used in controllers |
| `Donation::$fillable` included `user_id`, `receipt_number` | Donor/receipt tampering via crafted requests | Removed from `$fillable`; all creates/updates use `forceFill()` in authorized controllers |
| `Event` / `Announcement` `$fillable` included `created_by` | Creator attribution tampering | Removed from `$fillable`; `forceFill()` in admin store actions |
| Alumni job routes lacked scoped model binding | IDOR — alumni could probe other users' job IDs (403 vs 404) | Added `jobPost` route binding scoped to `user_id` on `alumni.jobs.*` routes |
| Mentorship accept/decline race | Double-response / status overwrite under concurrency | Wrapped in `DB::transaction()` with `lockForUpdate()` and pending re-check |
| Admin mentorship update without transaction | Concurrent admin edits could interleave | Wrapped update in `DB::transaction()` with row lock |

### Medium

| Issue | Risk | Fix |
|-------|------|-----|
| `AuditLogController`, `AlumniDirectoryController`, `ReportController` lacked `$this->authorize()` | Policy layer bypassed despite admin middleware | Added `AuditLogPolicy`, `UserPolicy::viewDirectory/viewReports`; controllers call `authorize()` |
| Public `EventController::show/index`, `AnnouncementController::index`, `JobPostController::index` lacked policy calls | Inconsistent authorization on list/show pages | Added `authorize('viewAny')` / `authorize('view')` |
| Admin mentorship index used inline `$request->validate()` | Inconsistent validation | Added `MentorshipListRequest` FormRequest |
| Alumni directory used unvalidated filter params | Unexpected query behaviour | Added `AlumniDirectoryListRequest` with validated department/year/search |
| Incomplete audit log coverage | Admin actions on events, announcements, jobs, donations not fully tracked | Added audit records for create/update/delete/publish across modules + alumni job/donation submit + mentorship accept/decline |
| Auth password-reset routes lacked route-level throttle | Account enumeration / spam | Added `throttle:6,1` on login POST, forgot-password, reset-password (register already throttled) |

### Low / Efficiency

| Issue | Fix |
|-------|-----|
| Admin donation/mentorship forms loaded full `User` models for alumni dropdown | Limited to `get(['id', 'name', 'email'])` columns |
| `EventController::show` did not eager-load `creator` | Added `$event->load('creator')` |
| Prior review items (indexes, pagination, dashboard `count()`) | Re-verified — still correct; no regressions from UI phase |

### Issue-fix pass (2026-06-09)

| Issue | Risk | Fix |
|-------|------|-----|
| Event cancel-RSVP form used `@method('DELETE')` but route is `POST` | RSVP cancel silently failed (405 Method Not Allowed) | Removed DELETE spoof from `resources/views/events/show.blade.php` |

---

## Areas Re-Verified — No Issues Found

| Area | Result |
|------|--------|
| **SQL injection** | Eloquent/query builder throughout; `selectRaw` only for static aggregates in reports |
| **XSS** | All app Blade output uses `{{ }}`; no `{!! !!}` with user data in `resources/views/` |
| **CSRF** | All POST/PATCH/DELETE forms include `@csrf` |
| **Registration role escalation** | `RegisterUserRequest` restricts role to `alumni,student`; status forced to `pending` via `forceFill()` |
| **Rejected/pending users** | Blocked at login, `EnsureUserIsApproved` middleware, dedicated rejected flow |
| **File uploads** | None implemented |
| **Foreign keys** | Present on mentorship, donations, job_posts, event_registrations, audit_logs |
| **Dashboard stats** | Uses `count()` / `sum()` — does not load full collections |
| **List pagination** | All index pages paginated; bounded `take(3)` only on dashboard announcement previews |

---

## Policies & Middleware (Post Re-Audit)

| Policy | Covers |
|--------|--------|
| `UserPolicy` | User list, approve, reject, alumni directory, reports |
| `AuditLogPolicy` | **NEW** — admin audit log viewer |
| `AnnouncementPolicy` | CRUD + publish + public feed |
| `EventPolicy` | CRUD + RSVP + public list/show |
| `JobPostPolicy` | Alumni create; owner/admin edit/delete; public browse |
| `MentorshipRequestPolicy` | Student create; alumni respond; admin update |
| `DonationPolicy` | Alumni create; admin CRUD/receipt |

| Scoped route binding | Scope |
|---------------------|-------|
| `mentorshipRequest` | `alumni_id` on `alumni.mentorship.*` |
| `jobPost` | **NEW** — `user_id` on `alumni.jobs.*` |

| Middleware | Purpose |
|------------|---------|
| `auth` | Authentication required |
| `approved` | Blocks pending/rejected from protected resources |
| `admin` / `alumni` / `student` | Role-based route access |
| `throttle:6,1` | Login, register, forgot/reset password |

---

## Audit Log Actions (Complete Coverage)

| Action | Trigger |
|--------|---------|
| `user.approved` / `user.rejected` | Admin user approval |
| `donation.created` / `donation.updated` / `donation.deleted` | Admin donation CRUD |
| `donation.submitted` | Alumni self-service donation |
| `mentorship.updated` | Admin mentorship management |
| `mentorship.accepted` / `mentorship.declined` | Alumni response |
| `event.created` / `event.updated` / `event.deleted` | Admin event CRUD |
| `announcement.created` / `announcement.updated` / `announcement.deleted` / `announcement.published` | Admin announcement CRUD |
| `job.created` / `job.updated` / `job.deleted` | Alumni + admin job changes |

---

## Files Changed (Re-Audit)

### Models
- `app/Models/JobPost.php` — removed `user_id` from fillable
- `app/Models/Donation.php` — removed `user_id`, `receipt_number` from fillable
- `app/Models/Event.php` — removed `created_by` from fillable
- `app/Models/Announcement.php` — removed `created_by` from fillable

### Policies
- `app/Policies/AuditLogPolicy.php` — **new**
- `app/Policies/UserPolicy.php` — added `viewDirectory`, `viewReports`

### Providers
- `app/Providers/AppServiceProvider.php` — scoped `jobPost` binding

### Form Requests (2 new)
- `app/Http/Requests/Admin/MentorshipListRequest.php`
- `app/Http/Requests/Admin/AlumniDirectoryListRequest.php`

### Controllers
- `app/Http/Controllers/Admin/*` — authorize gaps, audit logs, transactions, safe mass assignment
- `app/Http/Controllers/Alumni/*` — scoped binding support, audit logs, transactions
- `app/Http/Controllers/EventController.php` — policy + eager load
- `app/Http/Controllers/AnnouncementController.php` — policy
- `app/Http/Controllers/JobPostController.php` — policy

### Routes
- `routes/auth.php` — throttle on login, forgot-password, reset-password

---

## Verification

```powershell
C:\xampp\php\php.exe artisan route:list    # 87 routes, no errors
C:\xampp\php\php.exe artisan migrate:status # 14 migrations, all Ran (requires MySQL)
C:\xampp\php\php.exe artisan view:cache    # Blade templates cached successfully
C:\xampp\php\php.exe artisan view:clear    # Cleared after verify (dev workflow)
.\start-server.ps1                           # XAMPP PHP on http://127.0.0.1:8888
# curl /login POST → 302; /admin/dashboard (authenticated) → 200
```

---

## Recommendations for Future Work

1. **Production session hardening** — `SESSION_ENCRYPT=true`, `SESSION_SECURE_COOKIE=true` behind HTTPS (documented in `DEPLOYMENT.md`).
2. **Production caching** — Run `php artisan config:cache` and `php artisan route:cache` on deploy only; do not cache in local dev.
3. **Email verification** — Require verified email before approval workflow.
4. **API rate limits** — If mobile/Flutter app is added, apply per-route API throttling.
5. **Content Security Policy** — Add CSP headers via middleware for defense-in-depth.
6. **Automated tests** — Feature tests for scoped binding 404s, policy denials, RSVP capacity, mentorship race conditions.
7. **Queue receipt emails** — When email is added, generate receipts asynchronously.

---

## Severity Summary (Re-Audit)

| Severity | Found | Fixed |
|----------|-------|-------|
| High | 6 | 6 |
| Medium | 6 | 6 |
| Low | 3 | 3 |
| Informational | 7 | — (documented as recommendations) |
