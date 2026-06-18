<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Models\VerifiedGraduate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class StudentRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_registration_requires_htu_email(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test Student',
            'email' => 'student@gmail.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'student',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_student_registration_rejects_invalid_index_email(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test Student',
            'email' => 'student@htu.edu.gh',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'student',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_student_registration_rejects_graduated_index(): void
    {
        VerifiedGraduate::create([
            'student_id' => '0325060099',
            'full_name' => 'DOE, JANE',
            'programme' => 'BSc IT',
            'qualification_level' => 'BTech',
            'graduation_year' => 2025,
            'graduating_class' => '2025',
        ]);

        $response = $this->post('/register', [
            'name' => 'Jane Doe',
            'email' => '0325060099@htu.edu.gh',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'student',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_student_can_register_with_valid_htu_email(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test Student',
            'email' => '0325060099@htu.edu.gh',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'student',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('verification.notice', absolute: false));

        $user = User::where('email', '0325060099@htu.edu.gh')->first();
        $this->assertNotNull($user);
        $this->assertSame('student', $user->role);
        $this->assertSame('pending', $user->status);
        $this->assertSame('0325060099', $user->htu_index_number);
    }

    public function test_email_verification_auto_approves_student(): void
    {
        $user = User::factory()->unverified()->pending()->create([
            'role' => 'student',
            'email' => '0325060098@htu.edu.gh',
            'htu_index_number' => '0325060098',
        ]);

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $response = $this->actingAs($user)->get($verificationUrl);

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $this->assertTrue($user->fresh()->isApproved());
        $this->assertNotNull($user->fresh()->studentProfile);
        $response->assertRedirect(route('dashboard', absolute: false).'?verified=1');
    }
}
