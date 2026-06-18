@php $donation = $donation ?? null; @endphp

@if(!empty($showUser) && $showUser)
    <div class="mb-3">
        <label for="user_id" class="form-label">Alumni Donor</label>
        <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
            <option value="">Select alumni...</option>
            @foreach($alumni as $alumnus)
                <option value="{{ $alumnus->id }}" @selected(old('user_id', $donation->user_id ?? '') == $alumnus->id)>{{ $alumnus->name }} ({{ $alumnus->email }})</option>
            @endforeach
        </select>
        @error('user_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
@endif

<div class="mb-3">
    <label for="amount" class="form-label">Amount (GHS)</label>
    <input type="number" name="amount" id="amount" step="0.01" min="0.01"
           class="form-control @error('amount') is-invalid @enderror"
           value="{{ old('amount', $donation->amount ?? '') }}" required>
    @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="purpose" class="form-label">Purpose</label>
    <input type="text" name="purpose" id="purpose"
           class="form-control @error('purpose') is-invalid @enderror"
           value="{{ old('purpose', $donation->purpose ?? '') }}" required>
    @error('purpose')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="payment_method" class="form-label">Payment Method</label>
    <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
        @foreach(['cash' => 'Cash', 'bank' => 'Bank Transfer', 'mobile_money' => 'Mobile Money'] as $value => $label)
            <option value="{{ $value }}" @selected(old('payment_method', $donation->payment_method ?? '') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="reference" class="form-label">Reference (optional)</label>
    <input type="text" name="reference" id="reference"
           class="form-control @error('reference') is-invalid @enderror"
           value="{{ old('reference', $donation->reference ?? '') }}">
    @error('reference')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="donated_at" class="form-label">Donation Date</label>
    <input type="date" name="donated_at" id="donated_at"
           class="form-control @error('donated_at') is-invalid @enderror"
           value="{{ old('donated_at', isset($donation) ? $donation->donated_at->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
    @error('donated_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
