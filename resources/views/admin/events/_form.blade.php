@php $item = $event ?? null; @endphp
<div class="row g-3">
    <div class="col-12">
        <label class="form-label">Title <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $item?->title) }}" required>
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description', $item?->description) }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Venue</label>
        <input type="text" name="venue" class="form-control" value="{{ old('venue', $item?->venue) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Event Date <span class="text-danger">*</span></label>
        <input type="datetime-local" name="event_date" class="form-control"
            value="{{ old('event_date', $item?->event_date?->format('Y-m-d\TH:i')) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Capacity</label>
        <input type="number" name="capacity" class="form-control" min="1" value="{{ old('capacity', $item?->capacity) }}" placeholder="Leave blank for unlimited">
    </div>
</div>
