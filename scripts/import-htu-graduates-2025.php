<?php
/**
 * Fetch and import HTU Class of 2025 graduation list into verified_graduates.
 *
 * Run: C:\xampp\php\php.exe scripts/import-htu-graduates-2025.php
 * Optional: --csv-only  (skip fetch; import database/seeders/data/htu-graduates-2025.csv)
 */

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Services\VerifiedGraduateImportService;

$csvOnly = in_array('--csv-only', $argv, true);
$year = 2025;
$csvPath = __DIR__.'/../database/seeders/data/htu-graduates-2025.csv';

/** @var VerifiedGraduateImportService $importService */
$importService = app(VerifiedGraduateImportService::class);

if ($csvOnly) {
    if (! is_readable($csvPath)) {
        fwrite(STDERR, "CSV not found: {$csvPath}\nRun without --csv-only to fetch from HTU website.\n");
        exit(1);
    }

    echo "Importing from local CSV...\n";
    $result = $importService->importFromCsvFile($csvPath, $year);
} else {
    echo "Fetching HTU Class of {$year} graduation list...\n";
    $result = $importService->importFromUrl(VerifiedGraduateImportService::HTU_2025_URL, $year);

    if ($result['imported'] === 0 && is_readable($csvPath)) {
        echo "Fetch/import returned 0 rows; falling back to local CSV...\n";
        $result = $importService->importFromCsvFile($csvPath, $year);
    }
}

echo "Imported: {$result['imported']}\n";
echo "Skipped: {$result['skipped']}\n";

if ($result['errors'] !== []) {
    echo "Errors (first 10):\n";
    foreach (array_slice($result['errors'], 0, 10) as $error) {
        echo "  - {$error}\n";
    }
}

exit($result['imported'] > 0 ? 0 : 1);
