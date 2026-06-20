@php
    $donation = $donation ?? null;
    $readOnlyFinancials = $readOnlyFinancials ?? false;
@endphp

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
@elseif($donation)
    <div class="mb-3">
        <label class="form-label">Alumni Donor</label>
        <p class="form-control-plaintext mb-0">{{ $donation->user->name }} ({{ $donation->user->email }})</p>
    </div>
@endif

@if($readOnlyFinancials && $donation)
    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label">Amount (GHS)</label>
            <p class="form-control-plaintext mb-0">GHS {{ number_format($donation->amount, 2) }}</p>
        </div>
        <div class="col-md-6">
            <label class="form-label">Collection channel</label>
            <p class="form-control-plaintext mb-0">{{ $donation->collectionChannelLabel() }}</p>
        </div>
        <div class="col-md-6">
            <label class="form-label">Payment Method</label>
            <p class="form-control-plaintext mb-0">{{ $donation->paymentMethodLabel() }}</p>
        </div>
        @if($donation->paymentGatewayLabel())
            <div class="col-md-6">
                <label class="form-label">Gateway</label>
                <p class="form-control-plaintext mb-0">{{ $donation->paymentGatewayLabel() }}</p>
            </div>
        @endif
        @if($donation->paystack_reference)
            <div class="col-12">
                <label class="form-label">Paystack Reference</label>
                <p class="form-control-plaintext mb-0 font-monospace small">{{ $donation->paystack_reference }}</p>
            </div>
        @endif
    </div>
@else
    <div class="mb-3">
        <label for="amount" class="form-label">Amount (GHS)</label>
        <input type="number" name="amount" id="amount" step="0.01" min="0.01"
               class="form-control @error('amount') is-invalid @enderror"
               value="{{ old('amount', $donation->amount ?? '') }}" required>
        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="payment_method" class="form-label">Payment Method</label>
        <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
            @foreach(['cash' => 'Cash', 'bank' => 'Bank Transfer', 'mobile_money' => 'Mobile Money', 'card' => 'Card'] as $value => $label)
                <option value="{{ $value }}" @selected(old('payment_method', $donation->payment_method ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
@endif

<div class="mb-3">
    <label for="purpose" class="form-label">Purpose</label>
    <input type="text" name="purpose" id="purpose"
           class="form-control @error('purpose') is-invalid @enderror"
           value="{{ old('purpose', $donation->purpose ?? '') }}" required>
    @error('purpose')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
