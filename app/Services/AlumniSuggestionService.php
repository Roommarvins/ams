<?php

namespace App\Services;

use App\Models\AlumniProfile;
use App\Models\User;
use App\Models\VerifiedGraduate;
use Illuminate\Support\Collection;

class AlumniSuggestionService
{
    public function scoreAndRank(User $viewer): Collection
    {
        if (! $viewer->isAlumni() || ! $viewer->isApproved()) {
            return collect();
        }

        $profile = $viewer->alumniProfile;

        if (! $profile) {
            return collect();
        }

        return User::approvedAlumni()
            ->where('id', '!=', $viewer->id)
            ->with('alumniProfile')
            ->get()
            ->map(function (User $candidate) use ($profile) {
                $theirProfile = $candidate->alumniProfile;

                if (! $theirProfile) {
                    return null;
                }

                $score = 0;
                $reasons = [];

                if ($profile->graduation_year && $theirProfile->graduation_year === $profile->graduation_year) {
                    $score += 40;
                    $reasons[] = 'Class of '.$profile->graduation_year;
                }

                if ($profile->department && $theirProfile->department === $profile->department) {
                    $score += 35;
                    $reasons[] = 'Same department';
                }

                if ($profile->programme && $theirProfile->programme === $profile->programme) {
                    $score += 50;
                    $reasons[] = 'Same programme';
                }

                if ($profile->location && $theirProfile->location
                    && strcasecmp($profile->location, $theirProfile->location) === 0) {
                    $score += 10;
                    $reasons[] = 'Also based in '.$theirProfile->location;
                }

                if ($score === 0) {
                    return null;
                }

                return [
                    'user' => $candidate,
                    'score' => $score,
                    'reasons' => $reasons,
                ];
            })
            ->filter()
            ->sortByDesc('score')
            ->take(15)
            ->values();
    }

    public function topSuggestions(User $viewer, int $limit = 5): Collection
    {
        return $this->scoreAndRank($viewer)->take($limit);
    }
}
