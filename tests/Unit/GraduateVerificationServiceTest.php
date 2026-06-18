<?php

namespace Tests\Unit;

use App\Services\GraduateVerificationService;
use PHPUnit\Framework\TestCase;

class GraduateVerificationServiceTest extends TestCase
{
    private GraduateVerificationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new GraduateVerificationService;
    }

    public function test_full_name_tokens_match_in_any_order(): void
    {
        $this->assertTrue(
            $this->service->namesMatch('Emmanuel Kwame Segbe', 'SEGBE, EMMANUEL KWAME')
        );
    }

    public function test_official_format_matches(): void
    {
        $this->assertTrue(
            $this->service->namesMatch('SEGBE, EMMANUEL KWAME', 'SEGBE, EMMANUEL KWAME')
        );
    }

    public function test_partial_name_fails_when_tokens_missing(): void
    {
        $this->assertFalse(
            $this->service->namesMatch('Emmanuel Segbe', 'SEGBE, EMMANUEL KWAME')
        );
    }

    public function test_surname_only_fails(): void
    {
        $this->assertFalse(
            $this->service->namesMatch('Segbe', 'SEGBE, EMMANUEL KWAME')
        );
    }

    public function test_hyphenated_name_matches_official_record(): void
    {
        $this->assertTrue(
            $this->service->namesMatch('Ebenezer Agbovi-Amedi', 'AGBOVI-AMEDI, EBENEZER')
        );
    }

    public function test_unrelated_name_fails(): void
    {
        $this->assertFalse(
            $this->service->namesMatch('John Doe', 'SEGBE, EMMANUEL KWAME')
        );
    }
}
