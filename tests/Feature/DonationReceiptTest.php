<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonationReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_receipt_page_returns_ok_and_shows_receipt_number(): void
    {
        $admin = User::factory()->admin()->create();
        $alumni = User::factory()->alumni()->approved()->create();

        $donation = Donation::create([
            'user_id' => $alumni->id,
            'amount' => 500,
            'purpose' => 'Scholarship fund',
            'payment_method' => 'bank',
            'collection_channel' => 'manual',
            'payment_status' => 'completed',
            'receipt_number' => Donation::generateReceiptNumber(),
            'donated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.donations.receipt', $donation))
            ->assertOk()
            ->assertSee($donation->receipt_number)
            ->assertSee('Official Donation Receipt')
            ->assertSee('Manual transfer')
            ->assertSee('Bank')
            ->assertSee('GHS 500.00');
    }

    public function test_alumni_receipt_page_returns_ok_and_shows_back_link_to_own_donations(): void
    {
        $alumni = User::factory()->alumni()->approved()->create();

        $donation = Donation::create([
            'user_id' => $alumni->id,
            'amount' => 75,
            'purpose' => 'Library',
            'payment_method' => 'cash',
            'collection_channel' => 'in_person',
            'payment_status' => 'completed',
            'receipt_number' => Donation::generateReceiptNumber(),
            'donated_at' => now(),
        ]);

        $this->actingAs($alumni)
            ->get(route('alumni.donations.receipt', $donation))
            ->assertOk()
            ->assertSee($donation->receipt_number)
            ->assertSee(route('alumni.donations.index'), false)
            ->assertSee('Back to My Donations');
    }
}
