<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Event;
use App\Models\JobPost;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalSearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $announcements = collect();
        $events = collect();
        $jobs = collect();

        if ($q !== '') {
            $announcements = Announcement::published()
                ->where('title', 'like', "%{$q}%")
                ->latest('published_at')
                ->limit(10)
                ->get();

            $events = Event::query()
                ->where(function ($query) use ($q) {
                    $query->where('title', 'like', "%{$q}%")
                        ->orWhere('venue', 'like', "%{$q}%");
                })
                ->orderByDesc('event_date')
                ->limit(10)
                ->get();

            $jobs = JobPost::query()
                ->where('status', 'active')
                ->where(function ($query) use ($q) {
                    $query->where('title', 'like', "%{$q}%")
                        ->orWhere('company', 'like', "%{$q}%");
                })
                ->latest()
                ->limit(10)
                ->get();
        }

        return view('portal.search.index', [
            'q' => $q,
            'announcements' => $announcements,
            'events' => $events,
            'jobs' => $jobs,
        ]);
    }
}
