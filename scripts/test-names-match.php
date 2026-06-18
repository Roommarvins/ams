<?php

require __DIR__.'/../vendor/autoload.php';

use App\Services\GraduateVerificationService;

$service = new GraduateVerificationService;

$tests = [
    ['Emmanuel Kwame Segbe', 'SEGBE, EMMANUEL KWAME', true],
    ['SEGBE, EMMANUEL KWAME', 'SEGBE, EMMANUEL KWAME', true],
    ['Emmanuel Segbe', 'SEGBE, EMMANUEL KWAME', false],
    ['Segbe', 'SEGBE, EMMANUEL KWAME', false],
    ['Ebenezer Agbovi-Amedi', 'AGBOVI-AMEDI, EBENEZER', true],
    ['John Doe', 'SEGBE, EMMANUEL KWAME', false],
];

$passed = 0;
$failed = 0;

foreach ($tests as [$registered, $graduate, $expected]) {
    $result = $service->namesMatch($registered, $graduate);
    $ok = $result === $expected;
    echo ($ok ? 'PASS' : 'FAIL').": namesMatch('{$registered}', '{$graduate}') => ".($result ? 'true' : 'false')."\n";
    $ok ? $passed++ : $failed++;
}

echo "\n{$passed} passed, {$failed} failed\n";
exit($failed > 0 ? 1 : 0);
