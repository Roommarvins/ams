<?php

namespace Tests\Feature\Admin;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonationPolicyTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function alumniDonor(): User
    {
        return User::factory()->alumni()->approved()->create();
    }

    private function makeDonation(User $donor, array $overrides = []): Donation
    {
        return Donation::create(array_merge([
            'user_id' => $donor->id,
            'amount' => 100,
            'purpose' => 'Scholarship fund',
            'payment_method' => 'cash',
            'collection_channel' => 'in_person',
            'payment_status' => 'completed',
            'receipt_number' => Donation::generateReceiptNumber(),
            'donated_at' => now(),
        ], $overrides));
    }

    public function test_admin_cannot_delete_online_donation(): void
    {
        $admin = $this->admin();
        $donation = $this->makeDonation($this->alumniDonor(), [
            'payment_method' => 'card',
            'collection_channel' => 'online',
            'payment_gateway' => 'paystack',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.donations.destroy', $donation))
            ->assertForbidden();

        $this->assertDatabaseHas('donations', ['id' => $donation->id]);
    }

    public function test_admin_can_delete_offline_donation(): void
    {
        $admin = $this->admin();
        $donation = $this->makeDonation($this->alumniDonor());

        $this->actingAs($admin)
            ->delete(route('admin.donations.destroy', $donation))
            ->assertRedirect(route('admin.donations.index'));

        $this->assertDatabaseMissing('donations', ['id' => $donation->id]);
    }

    public function test_admin_can_void_online_donation(): void
    {
        $admin = $this->admin();
        $donation = $this->makeDonation($this->alumniDonor(), [
            'payment_method' => 'card',
            'collection_channel' => 'online',
            'payment_gateway' => 'paystack',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.donations.void', $donation), [
                'void_reason' => 'Duplicate payment recorded in error.',
            ])
            ->assertRedirect(route('admin.donations.index'));

        $donation->refresh();
        $this->assertNotNull($donation->voided_at);
        $this->assertSame('Duplicate payment recorded in error.', $donation->void_reason);
    }

    public function test_voided_donations_are_excluded_from_index_totals(): void
    {
        $admin = $this->admin();
        $donation = $this->makeDonation($this->alumniDonor(), [
            'payment_method' => 'card',
            'collection_channel' => 'online',
            'payment_gateway' => 'paystack',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.donations.void', $donation), [
                'void_reason' => 'Test void',
            ]);

        $this->actingAs($admin)
            ->get(route('admin.donations.index'))
            ->assertOk()
            ->assertDontSee($donation->receipt_number);
    }
}
