# Image assets

## HTU (`htu/`)
| File | Source |
|------|--------|
| `campus-hero.jpg` | https://htu.edu.gh/wp-content/uploads/2022/06/HEAD-PHOTOS-06-2048x978.jpg |
| `logo.png` | Official HTU circular crest (transparent PNG, removebg) |
| `logo-emblem.png` | Same crest asset (alias for emblem-only references) |
| `favicon.ico` | Synced from `logo.png` (browser tab icon; layouts use `partials/htu-favicon`) |

## Alumni demo (`alumni/`)
Placeholder SVG avatars for seeded spotlight users. Replace any file with a real photo (same filename) when available.

| File | Seeded user | Source |
|------|-------------|--------|
| `francis-gagnaglo.jpg` | Francis Gagnaglo | — |
| `kwadwo-sheldon.jpg` | Kwadwo Sheldon | https://www.famousbirthdays.com/thumbnails/sheldon-kwadwo-large.jpg (public profile photo; previous KSS channel logo kept as `kwadwo-sheldon-kss.jpg`) |
| `emmanuel-segbe.svg` | Emmanuel Kwame Segbe | — |
| `kekeli-afangbedji.svg` | Kekeli Afangbedji | — |
| `vanessa-assasey.svg` | Vanessa Peace Assasey | — |
| `jane-alumni.svg` | Jane Alumni | — |
| `kwame-mensah.svg` | Kwame Mensah | — |
| `amara-osei.svg` | Amara Osei | — |
| `kofi-asante.svg` | Kofi Asante | — |

Spotlight alumni photos (`francis-gagnaglo.jpg`, `kwadwo-sheldon.jpg`) are real images with attribution above; other alumni files remain local illustrated placeholders.

Uploaded user avatars are stored under `storage/app/public/avatars/` (requires `php artisan storage:link`).
