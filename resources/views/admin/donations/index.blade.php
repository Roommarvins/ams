@extends('layouts.admin')

@section('title', 'Donations')

@section('content')
@include('partials.admin.page-header', [
    'title' => 'Donations',
    'subtitle' => 'Track alumni donations, receipts, and exports.',
])

@if(($pendingCount ?? 0) > 0)
    <div class="alert alert-warning d-flex align-items-center gap-2">
        @include('partials.lucide-icon', ['name' => 'clock', 'size' => 18])
        <span><strong>{{ $pendingCount }}</strong> donation(s) awaiting confirmation.</span>
        <a href="{{ route('admin.donations.index', ['payment_status' => 'pending']) }}" class="ms-auto btn btn-sm btn-warning">Review pending</a>
    </div>
@endif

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
            <div class="col-md-2">
                <label for="from" class="form-label">From</label>
                <input type="date" name="from" id="from" class="form-control" value="{{ $filters['from'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <label for="to" class="form-label">To</label>
                <input type="date" name="to" id="to" class="form-control" value="{{ $filters['to'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <label for="payment_status" class="form-label">Status</label>
                <select name="payment_status" id="payment_status" class="form-select">
                    <option value="completed" @selected(($filters['payment_status'] ?? 'completed') === 'completed')>Completed</option>
                    <option value="pending" @selected(($filters['payment_status'] ?? '') === 'pending')>Pending</option>
                    <option value="failed" @selected(($filters['payment_status'] ?? '') === 'failed')>Failed</option>
                    <option value="all" @selected(($filters['payment_status'] ?? '') === 'all')>All</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="payment_method" class="form-label">Payment Method</label>
                <select name="payment_method" id="payment_method" class="form-select">
                    <option value="">All</option>
                    @foreach(\App\Models\Donation::PAYMENT_METHODS as $method)
                        <option value="{{ $method }}" @selected(($filters['payment_method'] ?? '') === $method)>{{ str_replace('_', ' ', ucfirst($method)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="collection_channel" class="form-label">Channel</label>
                <select name="collection_channel" id="collection_channel" class="form-select">
                    <option value="">All</option>
                    @foreach(\App\Models\Donation::COLLECTION_CHANNELS as $channel)
                        <option value="{{ $channel }}" @selected(($filters['collection_channel'] ?? '') === $channel)>{{ str_replace('_', ' ', ucfirst($channel)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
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
                    <th>Channel</th>
                    <th>Method</th>
                    <th>Status</th>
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
                        <td>{{ $donation->collectionChannelLabel() }}</td>
                        <td>{{ $donation->paymentMethodLabel() }}</td>
                        <td>
                            @if($donation->payment_status === 'pending')
                                <span class="badge bg-warning text-dark">{{ $donation->paymentStatusLabel() }}</span>
                            @else
                                <span class="badge bg-success">{{ $donation->paymentStatusLabel() }}</span>
                            @endif
                        </td>
                        <td>{{ $donation->donated_at->format('M d, Y') }}</td>
                        <td class="text-end">
                            @can('confirm', $donation)
                                <form method="POST" action="{{ route('admin.donations.confirm', $donation) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">Confirm</button>
                                </form>
                            @endcan
                            <a href="{{ route('admin.donations.receipt', $donation) }}" class="btn btn-secondary btn-sm" target="_blank">Receipt</a>
                            <a href="{{ route('admin.donations.edit', $donation) }}" class="btn btn-primary btn-sm">Edit</a>
                            @can('void', $donation)
                                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#voidModal{{ $donation->id }}">Void</button>
                            @endcan
                            @can('delete', $donation)
                                <form method="POST" action="{{ route('admin.donations.destroy', $donation) }}" class="d-inline" onsubmit="return confirm('Delete this donation?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            @endcan
                        </td>
                    </tr>

                    @can('void', $donation)
                        <div class="modal fade" id="voidModal{{ $donation->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('admin.donations.void', $donation) }}">
                                        @csrf
                                        @method('PATCH')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Void Donation — {{ $donation->receipt_number }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="small text-muted">Voiding keeps the record for audit but removes it from totals. This cannot be undone.</p>
                                            <label for="void_reason_{{ $donation->id }}" class="form-label">Reason</label>
                                            <textarea name="void_reason" id="void_reason_{{ $donation->id }}" rows="3" class="form-control" required maxlength="1000"></textarea>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-warning">Void Donation</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endcan
                @empty
                    <tr>
                        <td colspan="9">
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
