@php $item = $event ?? null; @endphp

<div class="admin-form-section">
    <h2 class="admin-form-section__title">Event details</h2>
    <div class="row g-3">
        <div class="col-12">
            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $item?->title) }}" required>
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="What attendees should know about this event">{{ old('description', $item?->description) }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="admin-form-section">
    <h2 class="admin-form-section__title">Schedule &amp; venue</h2>
    <div class="row g-3">
        <div class="col-md-6">
            <label for="venue" class="form-label">Venue</label>
            <input type="text" name="venue" id="venue" class="form-control @error('venue') is-invalid @enderror" value="{{ old('venue', $item?->venue) }}" placeholder="e.g. HTU Main Auditorium">
            @error('venue')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="event_date" class="form-label">Event date <span class="text-danger">*</span></label>
            <input type="datetime-local" name="event_date" id="event_date" class="form-control @error('event_date') is-invalid @enderror"
                value="{{ old('event_date', $item?->event_date?->format('Y-m-d\TH:i')) }}" required>
            @error('event_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="capacity" class="form-label">Capacity</label>
            <input type="number" name="capacity" id="capacity" class="form-control @error('capacity') is-invalid @enderror" min="1" value="{{ old('capacity', $item?->capacity) }}" placeholder="Leave blank for unlimited">
            <div class="form-text">Set a limit to stop RSVPs once full.</div>
            @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="admin-form-section">
    <h2 class="admin-form-section__title">Ticketing</h2>
    <div class="row g-3">
        <div class="col-12">
            <div class="form-check">
                <input type="checkbox" name="is_paid" value="1" class="form-check-input" id="is_paid"
                    @checked(old('is_paid', $item?->is_paid))>
                <label class="form-check-label" for="is_paid">Paid event (ticket required via Paystack)</label>
            </div>
        </div>
        <div class="col-md-4" id="ticketPriceField">
            <label for="ticket_price" class="form-label">Ticket price (GHS)</label>
            <input type="number" name="ticket_price" id="ticket_price" class="form-control @error('ticket_price') is-invalid @enderror" min="0.01" step="0.01"
                value="{{ old('ticket_price', $item?->ticket_price) }}" placeholder="Required for paid events">
            @error('ticket_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4" id="ticketCurrencyField">
            <label for="currency" class="form-label">Currency</label>
            <input type="text" name="currency" id="currency" class="form-control @error('currency') is-invalid @enderror" maxlength="3"
                value="{{ old('currency', $item?->currency ?? 'GHS') }}">
            @error('currency')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="admin-form-section mb-0">
    <h2 class="admin-form-section__title">Event photo</h2>
    <div class="row g-3">
        <div class="col-md-8">
            <label for="flyer" class="form-label">Event photo / flyer (recommended)</label>
            <input type="file" name="flyer" id="flyer" class="form-control @error('flyer') is-invalid @enderror" accept="image/*">
            <div class="form-text">Shown on the public events page and event detail view.</div>
            @error('flyer')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        @if($item?->flyerUrl())
            <div class="col-md-4">
                <label class="form-label d-block">Current flyer</label>
                <img src="{{ $item->flyerUrl() }}" alt="" class="portal-event-card__flyer-preview">
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var paidToggle = document.getElementById('is_paid');
        var priceField = document.getElementById('ticketPriceField');
        var currencyField = document.getElementById('ticketCurrencyField');

        function syncTicketFields() {
            if (!paidToggle || !priceField || !currencyField) {
                return;
            }

            var show = paidToggle.checked;
            priceField.style.display = show ? '' : 'none';
            currencyField.style.display = show ? '' : 'none';
        }

        paidToggle?.addEventListener('change', syncTicketFields);
        syncTicketFields();
    });
</script>
@endpush
