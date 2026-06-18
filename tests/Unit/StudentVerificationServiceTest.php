<?php

namespace Tests\Unit;

use App\Models\AuditLog;
use App\Models\User;
use App\Models\VerifiedGraduate;
use App\Services\StudentVerificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentVerificationServiceTest extends TestCase
{
    use RefreshDatabase;

    private StudentVerificationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(StudentVerificationService::class);
    }

    public function test_extract_index_from_email_returns_digits_only(): void
    {
        $this->assertSame('0325060001', $this->service->extractIndexFromEmail('0325060001@htu.edu.gh'));
        $this->assertSame('0325060001', $this->service->extractIndexFromEmail('03-25-06-0001@htu.edu.gh'));
    }

    public function test_valid_htu_student_email_accepts_index_format(): void
    {
        $this->assertTrue($this->service->isValidHtuStudentEmail('0325060001@htu.edu.gh'));
        $this->assertTrue($this->service->isValidHtuStudentEmail('0325060001@HTU.EDU.GH'));
    }

    public function test_valid_htu_student_email_rejects_wrong_domain(): void
    {
        $this->assertFalse($this->service->isValidHtuStudentEmail('0325060001@gmail.com'));
    }

    public function test_valid_htu_student_email_rejects_invalid_index_pattern(): void
    {
        $this->assertFalse($this->service->isValidHtuStudentEmail('0425060001@htu.edu.gh'));
        $this->assertFalse($this->service->isValidHtuStudentEmail('032506001@htu.edu.gh'));
        $this->assertFalse($this->service->isValidHtuStudentEmail('student@htu.edu.gh'));
    }

    public function test_email_proves_identity_when_index_matches(): void
    {
        $user = new User;
        $user->forceFill([
            'role' => 'student',
            'email' => '0325060001@htu.edu.gh',
            'htu_index_number' => '0325060001',
        ]);

        $this->assertTrue($this->service->emailProvesIdentity($user));
    }

    public function test_email_proves_identity_fails_on_mismatch(): void
    {
        $user = new User;
        $user->forceFill([
            'role' => 'student',
            'email' => '0325060001@htu.edu.gh',
            'htu_index_number' => '0325060002',
        ]);

        $this->assertFalse($this->service->emailProvesIdentity($user));
    }

    public function test_is_index_in_graduation_list(): void
    {
        VerifiedGraduate::create([
            'student_id' => '0322200017',
            'full_name' => 'DOE, JANE',
            'programme' => 'BSc IT',
            'qualification_level' => 'BTech',
            'graduation_year' => 2024,
            'graduating_class' => '2024',
        ]);

        $this->assertTrue($this->service->isIndexInGraduationList('0322200017'));
        $this->assertFalse($this->service->isIndexInGraduationList('0325060099'));
    }

    public function test_verify_and_approve_on_email_verified_for_valid_student(): void
    {
        $user = User::factory()->unverified()->pending()->create([
            'role' => 'student',
            'email' => '0325060001@htu.edu.gh',
            'htu_index_number' => '0325060001',
        ]);

        $result = $this->service->verifyAndMaybeApproveOnEmailVerified($user);

        $this->assertTrue($result['approved']);
        $this->assertSame('verified', $result['reason']);
        $this->assertTrue($user->fresh()->isApproved());
        $this->assertNotNull($user->fresh()->studentProfile);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'user.auto_approved_student',
            'model_id' => $user->id,
        ]);
    }

    public function test_verify_does_not_approve_graduated_index(): void
    {
        VerifiedGraduate::create([
            'student_id' => '0325060001',
            'full_name' => 'STUDENT, JOHN',
            'programme' => 'BSc IT',
            'qualification_level' => 'BTech',
            'graduation_year' => 2025,
            'graduating_class' => '2025',
        ]);

        $user = User::factory()->unverified()->pending()->create([
            'role' => 'student',
            'email' => '0325060001@htu.edu.gh',
            'htu_index_number' => '0325060001',
        ]);

        $result = $this->service->verifyAndMaybeApproveOnEmailVerified($user);

        $this->assertFalse($result['approved']);
        $this->assertSame('graduated', $result['reason']);
        $this->assertTrue($user->fresh()->isPending());
    }

    public function test_verify_does_not_approve_non_students(): void
    {
        $user = User::factory()->unverified()->pending()->alumni()->create([
            'email' => 'alumni@example.com',
        ]);

        $result = $this->service->verifyAndMaybeApproveOnEmailVerified($user);

        $this->assertFalse($result['approved']);
        $this->assertSame('not_student', $result['reason']);
    }
}
