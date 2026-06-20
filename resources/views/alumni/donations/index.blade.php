@extends('layouts.ams')

@section('title', 'My Donations')

@section('content')
@include('partials.portal-page-header', [
    'title' => 'My Donations',
    'subtitle' => 'Track your giving history and download receipts.',
])

<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('alumni.donations.create') }}" class="btn btn-sm portal-btn-primary">Make a donation</a>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 portal-data-table">
            <thead>
                <tr>
                    <th>Receipt #</th>
                    <th>Amount</th>
                    <th>Purpose</th>
                    <th>Channel</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($donations as $donation)
                    <tr>
                        <td class="font-monospace small">{{ $donation->receipt_number }}</td>
                        <td>GHS {{ number_format($donation->amount, 2) }}</td>
                        <td>{{ $donation->purpose }}</td>
                        <td>{{ $donation->collectionChannelLabel() }}</td>
                        <td>
                            <span class="badge badge-status badge-status--{{ $donation->payment_status === 'completed' ? 'accepted' : ($donation->payment_status === 'pending' ? 'pending' : 'declined') }}">
                                {{ $donation->paymentStatusLabel() }}
                            </span>
                        </td>
                        <td>{{ $donation->donated_at->format('M d, Y') }}</td>
                        <td class="text-end">
                            @can('view', $donation)
                                @if($donation->payment_status === 'completed')
                                    <a href="{{ route('alumni.donations.receipt', $donation) }}" class="btn btn-sm portal-btn-outline" target="_blank">Receipt</a>
                                @else
                                    <span class="text-muted small">Awaiting confirmation</span>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="border-0">
                            @include('partials.portal-empty-state', [
                                'icon' => 'heart-handshake',
                                'title' => 'No donations yet',
                                'message' => 'Your donation history will appear here once you give.',
                                'actionHref' => route('alumni.donations.create'),
                                'actionLabel' => 'Make a donation',
                            ])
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
