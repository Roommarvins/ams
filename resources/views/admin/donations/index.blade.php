@extends('layouts.admin')

@section('title', 'Donations')

@section('content')
@include('partials.admin.page-header', [
    'title' => 'Donations',
    'subtitle' => 'Track alumni donations, receipts, and exports.',
])
<div class="d-flex justify-content-end gap-2 flex-wrap mb-3">
    <a href="{{ route('admin.donations.export', request()->query()) }}" class="btn btn-secondary btn-sm">
        Export CSV
    </a>
    <a href="{{ route('admin.donations.create') }}" class="btn btn-primary btn-sm">
        Record Donation
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="admin-card ams-stat-mini p-3">
            <div class="stat-label">Total (all time)</div>
            <div class="stat-value">GHS {{ number_format($totalAll, 2) }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="admin-card ams-stat-mini p-3">
            <div class="stat-label">Filtered Total</div>
            <div class="stat-value">GHS {{ number_format($totalFiltered, 2) }}</div>
        </div>
    </div>
</div>

<div class="admin-card mb-4">
    <div class="card-body p-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="from" class="form-label">From</label>
                <input type="date" name="from" id="from" class="form-control" value="{{ $filters['from'] ?? '' }}">
            </div>
            <div class="col-md-3">
                <label for="to" class="form-label">To</label>
                <input type="date" name="to" id="to" class="form-control" value="{{ $filters['to'] ?? '' }}">
            </div>
            <div class="col-md-3">
                <label for="payment_method" class="form-label">Payment Method</label>
                <select name="payment_method" id="payment_method" class="form-select">
                    <option value="">All</option>
                    @foreach(['cash', 'bank', 'mobile_money', 'paystack'] as $method)
                        <option value="{{ $method }}" @selected(($filters['payment_method'] ?? '') === $method)>{{ str_replace('_', ' ', ucfirst($method)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('admin.donations.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="admin-card glass-table-wrap">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Receipt #</th>
                    <th>Donor</th>
                    <th>Amount</th>
                    <th>Purpose</th>
                    <th>Method</th>
                    <th>Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($donations as $donation)
                    <tr>
                        <td>{{ $donation->receipt_number }}</td>
                        <td>
                            <div class="admin-user-cell">
                                @include('partials.avatar-initials', ['user' => $donation->user, 'size' => 'sm'])
                                <div>
                                    <div class="admin-user-cell__name">{{ $donation->user->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td>GHS {{ number_format($donation->amount, 2) }}</td>
                        <td>{{ $donation->purpose }}</td>
                        <td>{{ str_replace('_', ' ', ucfirst($donation->payment_method)) }}</td>
                        <td>{{ $donation->donated_at->format('M d, Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.donations.receipt', $donation) }}" class="btn btn-secondary btn-sm" target="_blank">Receipt</a>
                            <a href="{{ route('admin.donations.edit', $donation) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.donations.destroy', $donation) }}" class="d-inline" onsubmit="return confirm('Delete this donation?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="ams-empty-state">
                                No donations recorded yet.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($donations->hasPages())
        <div class="card-footer ams-pagination">{{ $donations->links() }}</div>
    @endif
</div>
@endsection
