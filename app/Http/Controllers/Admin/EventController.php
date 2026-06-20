<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEventRequest;
use App\Http\Requests\Admin\UpdateEventRequest;
use App\Models\AuditLog;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Event::class);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'timing' => ['nullable', 'in:upcoming,past'],
            'ticket' => ['nullable', 'in:paid,free'],
        ]);

        $query = Event::with('creator')->withCount([
            'registrations as rsvp_count' => function ($q) {
                $q->where('status', 'registered')
                    ->where(function ($q) {
                        $q->whereNull('payment_status')
                            ->orWhere('payment_status', 'completed');
                    });
            },
        ]);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('venue', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (($filters['timing'] ?? '') === 'upcoming') {
            $query->where('event_date', '>=', now());
        } elseif (($filters['timing'] ?? '') === 'past') {
            $query->where('event_date', '<', now());
        }

        if (($filters['ticket'] ?? '') === 'paid') {
            $query->where('is_paid', true)
                ->whereNotNull('ticket_price')
                ->where('ticket_price', '>', 0);
        } elseif (($filters['ticket'] ?? '') === 'free') {
            $query->where(function ($q) {
                $q->where('is_paid', false)
                    ->orWhereNull('ticket_price')
                    ->orWhere('ticket_price', '<=', 0);
            });
        }

        $activeRegistrationQuery = EventRegistration::query()
            ->where('status', 'registered')
            ->where(function ($q) {
                $q->whereNull('payment_status')
                    ->orWhere('payment_status', 'completed');
            });

        return view('admin.events.index', [
            'events' => $query->orderBy('event_date')->paginate(15)->withQueryString(),
            'filters' => $filters,
            'totalEvents' => Event::count(),
            'upcomingCount' => Event::where('event_date', '>=', now())->count(),
            'totalRsvps' => (clone $activeRegistrationQuery)->count(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Event::class);

        return view('admin.events.create');
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $this->authorize('create', Event::class);

        $data = $request->validated();
        unset($data['flyer']);

        if ($request->hasFile('flyer')) {
            $data['flyer_path'] = $request->file('flyer')->store('events/flyers', 'public');
        }

        $data['is_paid'] = $request->boolean('is_paid');

        if (! $data['is_paid']) {
            $data['ticket_price'] = null;
        }

        $event = new Event;
        $event->forceFill([
            ...$data,
            'created_by' => auth()->id(),
        ])->save();

        AuditLog::record('event.created', $event);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event created successfully.');
    }

    public function show(Event $event): View
    {
        $this->authorize('view', $event);

        $event->load(['creator', 'activeRegistrations.user']);

        return view('admin.events.show', compact('event'));
    }

    public function edit(Event $event): View
    {
        $this->authorize('update', $event);

        return view('admin.events.edit', compact('event'));
    }

    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $this->authorize('update', $event);

        $data = $request->validated();
        unset($data['flyer']);

        if ($request->hasFile('flyer')) {
            if ($event->flyer_path) {
                Storage::disk('public')->delete($event->flyer_path);
            }

            $data['flyer_path'] = $request->file('flyer')->store('events/flyers', 'public');
        }

        $data['is_paid'] = $request->boolean('is_paid');

        if (! $data['is_paid']) {
            $data['ticket_price'] = null;
        }

        $event->update($data);

        AuditLog::record('event.updated', $event);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $this->authorize('delete', $event);

        AuditLog::record('event.deleted', $event);

        if ($event->flyer_path) {
            Storage::disk('public')->delete($event->flyer_path);
        }

        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'Event deleted successfully.');
    }
}
