<?php

namespace Tests\Feature;

use App\Models\JobPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobApplyLinksTest extends TestCase
{
    use RefreshDatabase;

    private function createJob(array $attributes = []): JobPost
    {
        $alumni = User::factory()->alumni()->approved()->create();

        return JobPost::create(array_merge([
            'user_id' => $alumni->id,
            'title' => 'Software Engineer',
            'company' => 'HTU Labs',
            'type' => 'job',
            'description' => 'Build alumni tools.',
            'status' => 'active',
        ], $attributes));
    }

    public function test_normalized_phone_converts_ghana_local_format(): void
    {
        $job = $this->createJob(['contact_phone' => '0244123456']);

        $this->assertSame('233244123456', $job->normalizedPhone());
    }

    public function test_normalized_phone_keeps_international_format(): void
    {
        $job = $this->createJob(['contact_phone' => '+233 24 412 3456']);

        $this->assertSame('233244123456', $job->normalizedPhone());
    }

    public function test_tel_url_uses_plus_prefix(): void
    {
        $job = $this->createJob(['contact_phone' => '0244123456']);

        $this->assertSame('tel:+233244123456', $job->telUrl());
    }

    public function test_whatsapp_url_includes_prefill_message(): void
    {
        $job = $this->createJob(['contact_phone' => '0244123456']);

        $url = $job->whatsappUrl('Hello there');

        $this->assertStringStartsWith('https://wa.me/233244123456?text=', $url);
        $this->assertStringContainsString(rawurlencode('Hello there'), $url);
    }

    public function test_mailto_apply_url_includes_subject_and_body(): void
    {
        $job = $this->createJob([
            'application_email' => 'hr@example.com',
            'title' => 'Data Analyst',
            'company' => 'FinCo',
        ]);

        $url = $job->mailtoApplyUrl();

        $this->assertStringStartsWith('mailto:hr@example.com?', $url);
        $this->assertStringContainsString('subject='.rawurlencode('Application: Data Analyst'), $url);
        $this->assertStringContainsString('body=', $url);
    }

    public function test_apply_url_prefers_application_url_over_email(): void
    {
        $job = $this->createJob([
            'application_url' => 'https://example.com/apply',
            'application_email' => 'careers@example.com',
        ]);

        $this->assertTrue($job->hasApplyAction());
        $this->assertTrue($job->applyViaUrl());
        $this->assertSame('https://example.com/apply', $job->applyUrl());
    }

    public function test_apply_url_falls_back_to_mailto_when_no_url(): void
    {
        $job = $this->createJob(['application_email' => 'careers@example.com']);

        $this->assertTrue($job->hasApplyAction());
        $this->assertFalse($job->applyViaUrl());
        $this->assertSame($job->mailtoApplyUrl(), $job->applyUrl());
    }

    public function test_has_apply_action_is_false_for_phone_only(): void
    {
        $job = $this->createJob(['contact_phone' => '0244123456']);

        $this->assertFalse($job->hasApplyAction());
        $this->assertNull($job->applyUrl());
    }

    public function test_job_show_page_renders_single_apply_button_with_url(): void
    {
        $student = User::factory()->student()->approved()->create();
        $job = $this->createJob([
            'application_url' => 'https://example.com/apply',
            'application_email' => 'careers@example.com',
            'contact_phone' => '0244123456',
            'contact_name' => 'Jane Doe',
        ]);

        $this->actingAs($student)
            ->get(route('jobs.show', $job))
            ->assertOk()
            ->assertSee('Apply', false)
            ->assertSee('https://example.com/apply', false)
            ->assertSee('Opens the application page in a new tab.', false)
            ->assertSee('Application &amp; contact details', false)
            ->assertSee('Jane Doe', false)
            ->assertSee('0244123456', false)
            ->assertDontSee('Apply online', false)
            ->assertDontSee('Send email', false)
            ->assertDontSee('WhatsApp', false)
            ->assertDontSee('Call', false)
            ->assertDontSee('https://wa.me/', false)
            ->assertDontSee('tel:+', false);
    }

    public function test_job_show_page_renders_single_apply_button_with_email(): void
    {
        $student = User::factory()->student()->approved()->create();
        $job = $this->createJob([
            'application_email' => 'careers@example.com',
            'contact_phone' => '0244123456',
        ]);

        $this->actingAs($student)
            ->get(route('jobs.show', $job))
            ->assertOk()
            ->assertSee('Apply', false)
            ->assertSee('Opens your email app with a pre-filled message.', false)
            ->assertSee('mailto:careers@example.com', false)
            ->assertDontSee('WhatsApp', false)
            ->assertDontSee('Call', false)
            ->assertSee('0244123456', false);
    }

    public function test_job_show_page_hides_apply_button_for_phone_only(): void
    {
        $student = User::factory()->student()->approved()->create();
        $job = $this->createJob([
            'contact_phone' => '0244123456',
            'contact_name' => 'Jane Doe',
        ]);

        $response = $this->actingAs($student)
            ->get(route('jobs.show', $job));

        $response->assertOk()
            ->assertSee('Jane Doe', false)
            ->assertSee('0244123456', false)
            ->assertDontSee('job-apply-actions', false)
            ->assertDontSee('WhatsApp', false)
            ->assertDontSee('Call', false);
    }
}
