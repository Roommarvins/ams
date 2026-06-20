<?php

namespace Tests\Feature\Admin;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonationRefactorTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function alumni(): User
    {
        return User::factory()->alumni()->approved()->create();
    }

    public function test_alumni_can_submit_manual_donation_as_pending(): void
    {
        $alumni = $this->alumni();

        $this->actingAs($alumni)
            ->post(route('alumni.donations.store-manual'), [
                'amount' => 250,
                'purpose' => 'Library fund',
                'payment_method' => 'mobile_money',
                'payer_reference' => 'MOMO123',
            ])
            ->assertRedirect(route('alumni.donations.index'));

        $this->assertDatabaseHas('donations', [
            'user_id' => $alumni->id,
            'amount' => 250,
            'payment_method' => 'mobile_money',
            'collection_channel' => 'manual',
            'payment_status' => 'pending',
            'payer_reference' => 'MOMO123',
        ]);
    }

    public function test_admin_can_confirm_pending_manual_donation(): void
    {
        $admin = $this->admin();
        $alumni = $this->alumni();

        $donation = Donation::create([
            'user_id' => $alumni->id,
            'amount' => 100,
            'purpose' => 'Scholarship',
            'payment_method' => 'bank',
            'collection_channel' => 'manual',
            'payment_status' => 'pending',
            'receipt_number' => Donation::generateReceiptNumber(),
            'donated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.donations.confirm', $donation))
            ->assertRedirect();

        $donation->refresh();
        $this->assertSame('completed', $donation->payment_status);
    }

    public function test_admin_cannot_delete_online_donation(): void
    {
        $admin = $this->admin();
        $donation = Donation::create([
            'user_id' => $this->alumni()->id,
            'amount' => 100,
            'purpose' => 'Online gift',
            'payment_method' => 'card',
            'collection_channel' => 'online',
            'payment_gateway' => 'paystack',
            'payment_status' => 'completed',
            'receipt_number' => Donation::generateReceiptNumber(),
            'donated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.donations.destroy', $donation))
            ->assertForbidden();
    }

    public function test_alumni_can_view_own_donations_index(): void
    {
        $alumni = $this->alumni();

        Donation::create([
            'user_id' => $alumni->id,
            'amount' => 50,
            'purpose' => 'Test',
            'payment_method' => 'cash',
            'collection_channel' => 'in_person',
            'payment_status' => 'completed',
            'receipt_number' => Donation::generateReceiptNumber(),
            'donated_at' => now(),
        ]);

        $this->actingAs($alumni)
            ->get(route('alumni.donations.index'))
            ->assertOk()
            ->assertSee('My Donations');
    }
}
