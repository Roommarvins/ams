<?php

namespace App\Http\Controllers;

use App\Models\AlumniProfile;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class WelcomeController extends Controller
{
    /**
     * @return list<string>
     */
    private function featuredSpotlightEmails(): array
    {
        return [
            'francis.gagnaglo@htu.edu.gh',
            'kwadwo.sheldon@htu.edu.gh',
        ];
    }

    /**
     * @return array<string, array{name: string, profile: array<string, string|null>}>
     */
    private function featuredSpotlightFallbackData(): array
    {
        return [
            'francis.gagnaglo@htu.edu.gh' => [
                'name' => 'Francis Gagnaglo',
                'profile' => [
                    'department' => 'Information Technology',
                    'programme' => 'BTech Information Technology',
                    'graduation_year' => '2024',
                    'company' => 'Gagnaglo Digital',
                    'job_title' => 'Content Creator & Educator',
                    'bio' => 'HTU alumnus building digital communities and sharing tech education across Ghana.',
                ],
            ],
            'kwadwo.sheldon@htu.edu.gh' => [
                'name' => 'Kwadwo Sheldon',
                'profile' => [
                    'department' => 'Information Technology',
                    'programme' => 'BTech Information Technology',
                    'graduation_year' => '2023',
                    'company' => 'Sheldon Media',
                    'job_title' => 'Digital Media Entrepreneur',
                    'bio' => 'Alumnus known for creative media, storytelling, and engaging the next generation online.',
                ],
            ],
        ];
    }

    /**
     * @return Collection<int, User>
     */
    private function spotlightAlumni(): Collection
    {
        $featuredEmails = $this->featuredSpotlightEmails();

        $dbAlumni = User::approvedAlumni()
            ->with('alumniProfile')
            ->whereIn('email', $featuredEmails)
            ->get()
            ->keyBy('email');

        return collect($featuredEmails)
            ->map(function (string $email) use ($dbAlumni): User {
                if ($dbAlumni->has($email)) {
                    return $dbAlumni->get($email);
                }

                $fallback = $this->featuredSpotlightFallbackData()[$email];

                $user = new User([
                    'name' => $fallback['name'],
                    'email' => $email,
                    'role' => 'alumni',
                    'status' => 'approved',
                ]);

                $user->setRelation('alumniProfile', new AlumniProfile($fallback['profile']));

                return $user;
            })
            ->values();
    }

    public function __invoke(): View
    {
        $spotlightAlumni = $this->spotlightAlumni();

        $successStories = User::approvedAlumni()
            ->whereHas('alumniProfile', function ($query) {
                $query->whereNotNull('company')
                    ->where('company', '!=', '')
                    ->whereNotNull('bio')
                    ->where('bio', '!=', '');
            })
            ->with('alumniProfile')
            ->orderBy('name')
            ->take(3)
            ->get();

        $graduateCount = User::approvedAlumni()->count();
        $eventCount = Event::where('event_date', '>=', now())->count();

        return view('welcome', [
            'spotlightAlumni' => $spotlightAlumni,
            'successStories' => $successStories,
            'graduateCount' => max($graduateCount, 1871),
            'eventCount' => $eventCount,
            'galleryImages' => $this->galleryImages(),
            'gradStripImages' => $this->gradStripImages(),
        ]);
    }

    /**
     * @return list<array{path: string, alt: string, caption: string}>
     */
    private function galleryImages(): array
    {
        $images = [
            ['path' => 'images/htu/campus-hero.jpg', 'alt' => 'HTU main campus', 'caption' => 'Main Campus'],
            ['path' => 'images/htu-campus-1.png', 'alt' => 'HTU campus grounds', 'caption' => 'Campus life'],
            ['path' => 'images/htu-campus-2.png', 'alt' => 'HTU academic facilities', 'caption' => 'Modern facilities'],
            ['path' => 'images/htu-alumni-woman.png', 'alt' => 'HTU graduate celebrating', 'caption' => 'Graduation day'],
            ['path' => 'images/htu-alumni-man.png', 'alt' => 'HTU alumnus in cap and gown', 'caption' => 'Proud graduate'],
        ];

        return array_values(array_filter(
            $images,
            fn (array $image) => file_exists(public_path($image['path']))
        ));
    }

    /**
     * @return list<string>
     */
    private function gradStripImages(): array
    {
        $paths = [
            'images/htu/campus-hero.jpg',
            'images/htu-alumni-man.png',
            'images/htu-alumni-woman.png',
            'images/htu-campus-1.png',
            'images/htu-campus-2.png',
        ];

        return array_values(array_filter(
            $paths,
            fn (string $path) => file_exists(public_path($path))
        ));
    }
}
