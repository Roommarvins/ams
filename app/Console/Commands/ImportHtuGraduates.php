<?php

namespace App\Console\Commands;

use App\Services\VerifiedGraduateImportService;
use Illuminate\Console\Command;

class ImportHtuGraduates extends Command
{
    protected $signature = 'htu:import-graduates
                            {--year=2025 : Graduation year}
                            {--csv= : Import from local CSV path instead of fetching URL}
                            {--url= : Override source URL}';

    protected $description = 'Import HTU verified graduates from website or CSV';

    public function handle(VerifiedGraduateImportService $importService): int
    {
        $year = (int) $this->option('year');
        $csv = $this->option('csv');

        if ($csv) {
            $result = $importService->importFromCsvFile($csv, $year);
        } else {
            $url = $this->option('url') ?? VerifiedGraduateImportService::HTU_2025_URL;
            $this->info("Fetching {$url}...");
            $result = $importService->importFromUrl($url, $year);
        }

        $this->info("Imported: {$result['imported']}");
        $this->info("Skipped: {$result['skipped']}");

        foreach (array_slice($result['errors'], 0, 10) as $error) {
            $this->warn($error);
        }

        return $result['imported'] > 0 ? self::SUCCESS : self::FAILURE;
    }
}
