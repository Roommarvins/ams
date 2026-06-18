<?php

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\VerifiedGraduate;

$path = __DIR__.'/../database/seeders/data/htu-graduates-2025.csv';
$dir = dirname($path);

if (! is_dir($dir)) {
    mkdir($dir, 0755, true);
}

$handle = fopen($path, 'w');
fputcsv($handle, ['student_id', 'full_name', 'programme', 'graduating_class']);

$count = 0;

VerifiedGraduate::query()
    ->where('graduation_year', 2025)
    ->orderBy('student_id')
    ->chunk(500, function ($graduates) use ($handle, &$count) {
        foreach ($graduates as $graduate) {
            fputcsv($handle, [
                $graduate->student_id,
                $graduate->full_name,
                $graduate->programme,
                $graduate->graduating_class ?? '',
            ]);
            $count++;
        }
    });

fclose($handle);

echo "Exported {$count} rows to {$path}\n";
