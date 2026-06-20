<?php

namespace App\Http\Controllers;

use App\Models\AlumniProfile;
use App\Models\Event;
use App\Models\User;
use App\Models\VerifiedGraduate;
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

        $verifiedGraduates = VerifiedGraduate::count();
        $graduateCount = $verifiedGraduates > 0
            ? $verifiedGraduates
            : User::approvedAlumni()->count();
        $eventCount = Event::where('event_date', '>=', now())->count();

        return view('welcome', [
            'spotlightAlumni' => $spotlightAlumni,
            'successStories' => $successStories,
            'graduateCount' => $graduateCount,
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
            ['path' => 'images/gallery/community-group.jpg', 'alt' => 'HTU community group photo', 'caption' => 'Our community'],
            ['path' => 'images/gallery/community-meeting.jpg', 'alt' => 'HTU community meeting', 'caption' => 'Together at HTU'],
            ['path' => 'images/gallery/alumni-chapter-launch.jpg', 'alt' => 'HTU Alumni Ho City Chapter launch', 'caption' => 'Ho City Chapter'],
            ['path' => 'images/gallery/alumni-chapter-speaker.jpg', 'alt' => 'Speaker at HTU Alumni chapter launch', 'caption' => 'Alumni voices'],
            ['path' => 'images/gallery/campus-seminar.jpg', 'alt' => 'Seminar at HTU campus', 'caption' => 'Campus events'],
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
            'images/gallery/community-group.jpg',
            'images/gallery/alumni-chapter-launch.jpg',
            'images/gallery/community-meeting.jpg',
            'images/gallery/campus-seminar.jpg',
            'images/gallery/alumni-portrait.jpg',
        ];

        return array_values(array_filter(
            $paths,
            fn (string $path) => file_exists(public_path($path))
        ));
    }
}
