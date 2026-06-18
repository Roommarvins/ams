@extends('layouts.ams')

@section('title', 'Event Calendar')

@section('content')
<div class="mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <h1 class="h3 mb-1">Event Calendar</h1>
        <p class="mb-0 ams-page-subtitle">{{ $start->format('F Y') }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('events.index') }}" class="btn btn-outline-secondary btn-sm">List view</a>
        @php
            $prev = $start->copy()->subMonth();
            $next = $start->copy()->addMonth();
        @endphp
        <a href="{{ route('events.calendar', ['month' => $prev->month, 'year' => $prev->year]) }}" class="btn btn-outline-secondary btn-sm">&larr;</a>
        <a href="{{ route('events.calendar', ['month' => $next->month, 'year' => $next->year]) }}" class="btn btn-outline-secondary btn-sm">&rarr;</a>
    </div>
</div>

<div class="event-calendar card">
    <div class="event-calendar__grid">
        @foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)
            <div class="event-calendar__dow">{{ $day }}</div>
        @endforeach

        @php
            $cursor = $start->copy()->startOfWeek(Carbon\Carbon::MONDAY);
            $endGrid = $start->copy()->endOfMonth()->endOfWeek(Carbon\Carbon::SUNDAY);
        @endphp

        @while($cursor <= $endGrid)
            @php $key = $cursor->format('Y-m-d'); @endphp
            <div class="event-calendar__day {{ $cursor->month !== $start->month ? 'event-calendar__day--muted' : '' }}">
                <span class="event-calendar__date">{{ $cursor->day }}</span>
                @foreach(($eventsByDate[$key] ?? collect()) as $event)
                    <a href="{{ route('events.show', $event) }}" class="event-calendar__event">{{ Str::limit($event->title, 18) }}</a>
                @endforeach
            </div>
            @php $cursor->addDay(); @endphp
        @endwhile
    </div>
</div>
@endsection
