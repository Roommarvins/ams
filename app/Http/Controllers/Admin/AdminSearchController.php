<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\JobPost;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminSearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $q = trim((string) $request->query('q', ''));

        $users = collect();
        $alumniProfiles = collect();
        $events = collect();
        $jobs = collect();

        if ($q !== '') {
            $users = User::query()
                ->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('htu_index_number', 'like', "%{$q}%");
                })
                ->orderBy('name')
                ->limit(15)
                ->get();

            $alumniProfiles = User::approvedAlumni()
                ->with('alumniProfile')
                ->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhereHas('alumniProfile', function ($profile) use ($q) {
                            $profile->where('company', 'like', "%{$q}%")
                                ->orWhere('department', 'like', "%{$q}%")
                                ->orWhere('job_title', 'like', "%{$q}%");
                        });
                })
                ->orderBy('name')
                ->limit(15)
                ->get();

            $events = Event::query()
                ->where('title', 'like', "%{$q}%")
                ->orWhere('venue', 'like', "%{$q}%")
                ->orderByDesc('event_date')
                ->limit(10)
                ->get();

            $jobs = JobPost::query()
                ->where('title', 'like', "%{$q}%")
                ->orWhere('company', 'like', "%{$q}%")
                ->orderByDesc('created_at')
                ->limit(10)
                ->get();
        }

        return view('admin.search.index', [
            'q' => $q,
            'users' => $users,
            'alumniProfiles' => $alumniProfiles,
            'events' => $events,
            'jobs' => $jobs,
        ]);
    }
}
