<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Notifications\EventRsvpConfirmed;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Event::class);

        return view('events.index', [
            'events' => Event::with('creator')
                ->where('event_date', '>=', now())
                ->orderBy('event_date')
                ->paginate(10),
        ]);
    }

    public function calendar(): View
    {
        $this->authorize('viewAny', Event::class);

        $month = request()->integer('month', now()->month);
        $year = request()->integer('year', now()->year);
        $start = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $events = Event::query()
            ->whereBetween('event_date', [$start, $end])
            ->orderBy('event_date')
            ->get()
            ->groupBy(fn (Event $event) => $event->event_date->format('Y-m-d'));

        return view('events.calendar', [
            'month' => $month,
            'year' => $year,
            'start' => $start,
            'eventsByDate' => $events,
        ]);
    }

    public function show(Event $event): View
    {
        $this->authorize('view', $event);

        $event->load('creator');

        $user = auth()->user();
        $registration = EventRegistration::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->where('status', 'registered')
            ->first();

        return view('events.show', compact('event', 'registration'));
    }

    public function confirmRsvp(Event $event): View|RedirectResponse
    {
        $this->authorize('rsvp', $event);

        $user = auth()->user();
        $event->load('creator');

        $registration = EventRegistration::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->where('status', 'registered')
            ->first();

        if ($registration) {
            return redirect()
                ->route('events.show', $event)
                ->with('success', 'You are registered for this event.');
        }

        if ($event->isFull()) {
            return redirect()
                ->route('events.show', $event)
                ->with('error', 'This event is at full capacity.');
        }

        $phone = match (true) {
            $user->isAlumni() => $user->alumniProfile?->phone,
            $user->isStudent() => $user->studentProfile?->phone,
            default => null,
        };

        return view('events.rsvp-confirm', compact('event', 'user', 'phone'));
    }

    public function rsvp(Event $event): RedirectResponse
    {
        $this->authorize('rsvp', $event);

        $user = auth()->user();

        $registered = DB::transaction(function () use ($event, $user) {
            $lockedEvent = Event::lockForUpdate()->find($event->id);

            if ($lockedEvent->userIsRegistered($user)) {
                return 'already';
            }

            if ($lockedEvent->isFull()) {
                return false;
            }

            EventRegistration::updateOrCreate(
                ['event_id' => $lockedEvent->id, 'user_id' => $user->id],
                ['status' => 'registered']
            );

            return true;
        });

        if ($registered === 'already') {
            return redirect()
                ->route('events.show', $event)
                ->with('success', 'You are registered for this event.');
        }

        if (! $registered) {
            return redirect()
                ->route('events.show', $event)
                ->with('error', 'This event is at full capacity.');
        }

        $user->notify(new EventRsvpConfirmed($event));

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'You have RSVP\'d for this event. A confirmation email has been sent.');
    }
}
