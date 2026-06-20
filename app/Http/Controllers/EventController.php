<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Notifications\EventRsvpConfirmed;
use App\Services\EventPaymentService;
use App\Services\PaystackService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        $registration = EventRegistration::query()
            ->where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->where('status', 'registered')
            ->where(function ($query) {
                $query->whereNull('payment_status')
                    ->orWhere('payment_status', 'completed');
            })
            ->first();

        return view('events.show', compact('event', 'registration'));
    }

    public function confirmRsvp(Event $event): View|RedirectResponse
    {
        $this->authorize('rsvp', $event);

        $user = auth()->user();
        $event->load('creator');

        if ($event->userIsRegistered($user)) {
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

        if ($event->isPaid()) {
            return redirect()
                ->route('events.rsvp.confirm', $event)
                ->with('error', 'This event requires ticket payment. Please proceed to checkout.');
        }

        return $this->completeFreeRegistration($event);
    }

    public function initializePaystack(Event $event, PaystackService $paystack): RedirectResponse
    {
        $this->authorize('rsvp', $event);

        if (! $event->isPaid()) {
            return redirect()->route('events.rsvp.confirm', $event);
        }

        $user = auth()->user();

        if ($event->userIsRegistered($user)) {
            return redirect()
                ->route('events.show', $event)
                ->with('success', 'You are registered for this event.');
        }

        if ($event->isFull()) {
            return redirect()
                ->route('events.show', $event)
                ->with('error', 'This event is at full capacity.');
        }

        $reference = $paystack->generateReference();

        $registration = EventRegistration::updateOrCreate(
            [
                'event_id' => $event->id,
                'user_id' => $user->id,
            ],
            [
                'status' => 'registered',
                'payment_status' => 'pending',
                'payment_reference' => $reference,
            ]
        );

        try {
            $transaction = $paystack->initializeTransaction(
                $user->email,
                (float) $event->ticket_price,
                $reference,
                [
                    'event_registration_id' => $registration->id,
                    'event_id' => $event->id,
                ],
                route('events.paystack.callback', $event),
            );
        } catch (\Throwable $exception) {
            $registration->forceFill([
                'payment_status' => 'failed',
                'status' => 'cancelled',
            ])->save();

            return redirect()
                ->route('events.rsvp.confirm', $event)
                ->withErrors(['paystack' => $exception->getMessage()]);
        }

        $authorizationUrl = $transaction['authorization_url'] ?? null;

        if (! $authorizationUrl) {
            $registration->forceFill([
                'payment_status' => 'failed',
                'status' => 'cancelled',
            ])->save();

            return redirect()
                ->route('events.rsvp.confirm', $event)
                ->withErrors(['paystack' => 'Paystack did not return a checkout URL. Please try again.']);
        }

        return redirect()->away($authorizationUrl);
    }

    public function paystackCallback(
        Event $event,
        Request $request,
        PaystackService $paystack,
        EventPaymentService $eventPayment,
    ): RedirectResponse {
        $reference = $request->query('reference');

        if (! $reference) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['paystack' => 'Payment reference was not provided by Paystack.']);
        }

        $registration = EventRegistration::query()
            ->where('event_id', $event->id)
            ->where('user_id', auth()->id())
            ->where('payment_reference', $reference)
            ->first();

        if (! $registration) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['paystack' => 'We could not find a matching registration for this payment.']);
        }

        if ($registration->payment_status === 'completed') {
            return redirect()
                ->route('events.show', $event)
                ->with('success', 'Payment already confirmed. You are registered for this event.');
        }

        try {
            $verification = $paystack->verifyTransaction($reference);
        } catch (\Throwable $exception) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['paystack' => $exception->getMessage()]);
        }

        if (($verification['status'] ?? '') !== 'success') {
            $eventPayment->failPaystackRegistration($registration);

            return redirect()
                ->route('events.show', $event)
                ->withErrors(['paystack' => 'Payment was not successful. Please try again.']);
        }

        try {
            $registration->load('event');
            $eventPayment->completePaystackRegistration($registration, $verification);
        } catch (\Throwable $exception) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['paystack' => $exception->getMessage()]);
        }

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Payment successful! You are registered for this event.');
    }

    private function completeFreeRegistration(Event $event): RedirectResponse
    {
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
                [
                    'status' => 'registered',
                    'payment_status' => null,
                    'payment_reference' => null,
                ]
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
