<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ConfirmDonationRequest;
use App\Http\Requests\Admin\DonationListRequest;
use App\Http\Requests\Admin\StoreDonationRequest;
use App\Http\Requests\Admin\UpdateDonationRequest;
use App\Http\Requests\Admin\VoidDonationRequest;
use App\Models\AuditLog;
use App\Models\Donation;
use App\Models\User;
use App\Notifications\DonationSubmitted;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DonationController extends Controller
{
    public function index(DonationListRequest $request): View
    {
        $this->authorize('viewAny', Donation::class);

        $validated = $request->validated();

        $query = Donation::with('user')
            ->whereNull('voided_at')
            ->latest('donated_at');

        $statusFilter = $validated['payment_status'] ?? 'completed';

        if ($statusFilter !== 'all') {
            $query->where('payment_status', $statusFilter);
        }

        if (! empty($validated['from'])) {
            $query->whereDate('donated_at', '>=', $validated['from']);
        }

        if (! empty($validated['to'])) {
            $query->whereDate('donated_at', '<=', $validated['to']);
        }

        if (! empty($validated['payment_method'])) {
            $query->where('payment_method', $validated['payment_method']);
        }

        if (! empty($validated['collection_channel'])) {
            $query->where('collection_channel', $validated['collection_channel']);
        }

        $totalFiltered = (clone $query)->where('payment_status', 'completed')->sum('amount');

        return view('admin.donations.index', [
            'donations' => $query->paginate(15)->withQueryString(),
            'totalFiltered' => $totalFiltered,
            'totalAll' => Donation::where('payment_status', 'completed')->whereNull('voided_at')->sum('amount'),
            'pendingCount' => Donation::where('payment_status', 'pending')->whereNull('voided_at')->count(),
            'filters' => $validated,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Donation::class);

        return view('admin.donations.create', [
            'alumni' => User::approvedAlumni()->orderBy('name')->get(['id', 'name', 'email']),
        ]);
    }

    public function store(StoreDonationRequest $request): RedirectResponse
    {
        $this->authorize('create', Donation::class);

        $validated = $request->validated();

        if (! User::approvedAlumni()->where('id', $validated['user_id'])->exists()) {
            return back()->withErrors(['user_id' => 'Donations must be recorded for approved alumni users.'])->withInput();
        }

        $donation = new Donation;
        $donation->forceFill([
            ...$validated,
            'collection_channel' => 'in_person',
            'payment_status' => 'completed',
            'receipt_number' => Donation::generateReceiptNumber(),
        ])->save();

        AuditLog::record('donation.created', $donation);

        return redirect()->route('admin.donations.index')
            ->with('success', 'Donation recorded successfully.');
    }

    public function edit(Donation $donation): View
    {
        $this->authorize('update', $donation);

        return view('admin.donations.edit', [
            'donation' => $donation,
            'alumni' => User::approvedAlumni()->orderBy('name')->get(['id', 'name', 'email']),
            'readOnlyFinancials' => $donation->isOnline(),
        ]);
    }

    public function update(UpdateDonationRequest $request, Donation $donation): RedirectResponse
    {
        $this->authorize('update', $donation);

        if ($donation->isVoided()) {
            return back()->with('error', 'Voided donations cannot be edited.');
        }

        $validated = $request->validated();

        if ($donation->isOnline()) {
            $donation->forceFill([
                'purpose' => $validated['purpose'],
                'reference' => $validated['reference'] ?? null,
                'donated_at' => $validated['donated_at'],
            ])->save();
        } else {
            if (! User::approvedAlumni()->where('id', $validated['user_id'])->exists()) {
                return back()->withErrors(['user_id' => 'Donations must be recorded for approved alumni users.'])->withInput();
            }

            $donation->forceFill($validated)->save();
        }

        AuditLog::record('donation.updated', $donation);

        return redirect()->route('admin.donations.index')
            ->with('success', 'Donation updated successfully.');
    }

    public function confirm(ConfirmDonationRequest $request, Donation $donation): RedirectResponse
    {
        if (! $donation->isPending()) {
            return back()->with('error', 'Only pending donations can be confirmed.');
        }

        $donation->forceFill([
            'payment_status' => 'completed',
            'donated_at' => now(),
        ])->save();

        AuditLog::record('donation.confirmed', $donation);

        $donation->user->notify(new DonationSubmitted($donation));

        return redirect()->route('admin.donations.index', ['payment_status' => 'pending'])
            ->with('success', 'Donation confirmed and receipt queued to '.$donation->user->name.'.');
    }

    public function void(VoidDonationRequest $request, Donation $donation): RedirectResponse
    {
        $this->authorize('void', $donation);

        $donation->forceFill([
            'voided_at' => now(),
            'void_reason' => $request->validated('void_reason'),
        ])->save();

        AuditLog::record('donation.voided', $donation);

        return redirect()->route('admin.donations.index')
            ->with('success', 'Donation voided successfully.');
    }

    public function destroy(Donation $donation): RedirectResponse
    {
        $this->authorize('delete', $donation);

        AuditLog::record('donation.deleted', $donation);

        $donation->delete();

        return redirect()->route('admin.donations.index')
            ->with('success', 'Donation deleted successfully.');
    }

    public function receipt(Donation $donation): View
    {
        $this->authorize('view', $donation);

        $donation->load('user');

        return view('admin.donations.receipt', compact('donation'));
    }

    public function export(DonationListRequest $request): StreamedResponse
    {
        $this->authorize('viewAny', Donation::class);

        $validated = $request->validated();

        $query = Donation::with('user')
            ->where('payment_status', 'completed')
            ->whereNull('voided_at')
            ->orderBy('donated_at');

        if (! empty($validated['from'])) {
            $query->whereDate('donated_at', '>=', $validated['from']);
        }

        if (! empty($validated['to'])) {
            $query->whereDate('donated_at', '<=', $validated['to']);
        }

        if (! empty($validated['payment_method'])) {
            $query->where('payment_method', $validated['payment_method']);
        }

        if (! empty($validated['collection_channel'])) {
            $query->where('collection_channel', $validated['collection_channel']);
        }

        $filename = 'donations-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Receipt #', 'Donor', 'Email', 'Amount', 'Purpose', 'Channel', 'Payment Method', 'Gateway', 'Reference', 'Date']);

            $query->chunk(100, function ($donations) use ($handle) {
                foreach ($donations as $donation) {
                    fputcsv($handle, [
                        $donation->receipt_number,
                        $donation->user->name,
                        $donation->user->email,
                        $donation->amount,
                        $donation->purpose,
                        $donation->collectionChannelLabel(),
                        $donation->paymentMethodLabel(),
                        $donation->paymentGatewayLabel(),
                        $donation->paystack_reference ?? $donation->payer_reference ?? $donation->reference,
                        $donation->donated_at->format('Y-m-d'),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
