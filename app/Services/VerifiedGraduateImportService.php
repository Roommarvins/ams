<?php

namespace App\Services;

use App\Models\VerifiedGraduate;
use DOMDocument;
use DOMXPath;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class VerifiedGraduateImportService
{
    public const HTU_2025_URL = 'https://htu.edu.gh/graduation-list-class-of-2025/';

    /**
     * @return array{imported: int, skipped: int, errors: list<string>}
     */
    public function importFromUrl(string $url, int $graduationYear): array
    {
        $html = $this->fetchUrl($url);
        if ($html === null) {
            return ['imported' => 0, 'skipped' => 0, 'errors' => ['Failed to fetch URL: '.$url]];
        }

        $rows = $this->parseHtmlTable($html);

        return $this->upsertRows($rows, $graduationYear);
    }

    /**
     * @return array{imported: int, skipped: int, errors: list<string>}
     */
    public function importFromCsvFile(string $path, int $graduationYear): array
    {
        if (! is_readable($path)) {
            return ['imported' => 0, 'skipped' => 0, 'errors' => ['CSV file is not readable.']];
        }

        $handle = fopen($path, 'r');
        if ($handle === false) {
            return ['imported' => 0, 'skipped' => 0, 'errors' => ['Failed to open CSV file.']];
        }

        $rows = [];
        $header = null;

        while (($data = fgetcsv($handle)) !== false) {
            if ($header === null) {
                $header = array_map(fn ($col) => strtolower(trim($col)), $data);
                continue;
            }

            if (count(array_filter($data)) === 0) {
                continue;
            }

            $row = [];
            foreach ($header as $index => $column) {
                $row[$column] = trim($data[$index] ?? '');
            }

            $rows[] = $this->normalizeCsvRow($row);
        }

        fclose($handle);

        return $this->upsertRows($rows, $graduationYear);
    }

    /**
     * @return array{imported: int, skipped: int, errors: list<string>}
     */
    public function importFromUploadedCsv(UploadedFile $file, int $graduationYear): array
    {
        return $this->importFromCsvFile($file->getRealPath(), $graduationYear);
    }

    /**
     * @param  list<array{student_id: string, full_name: string, programme: string, graduating_class: ?string}>  $rows
     * @return array{imported: int, skipped: int, errors: list<string>}
     */
    public function upsertRows(array $rows, int $graduationYear): array
    {
        $imported = 0;
        $skipped = 0;
        $errors = [];

        DB::transaction(function () use ($rows, $graduationYear, &$imported, &$skipped, &$errors) {
            foreach ($rows as $index => $row) {
                $studentId = preg_replace('/\D/', '', $row['student_id'] ?? '') ?? '';

                if ($studentId === '' || ($row['full_name'] ?? '') === '') {
                    $skipped++;
                    $errors[] = 'Row '.($index + 1).': missing student_id or full_name';

                    continue;
                }

                VerifiedGraduate::updateOrCreate(
                    ['student_id' => $studentId],
                    [
                        'full_name' => $row['full_name'],
                        'programme' => $row['programme'] ?? 'Unknown',
                        'qualification_level' => VerifiedGraduate::deriveQualificationLevel($row['programme'] ?? ''),
                        'graduation_year' => $graduationYear,
                        'graduating_class' => $row['graduating_class'] ?? null,
                    ]
                );

                $imported++;
            }
        });

        return compact('imported', 'skipped', 'errors');
    }

    /**
     * @return list<array{student_id: string, full_name: string, programme: string, graduating_class: ?string}>
     */
    public function parseHtmlTable(string $html): array
    {
        libxml_use_internal_errors(true);

        $dom = new DOMDocument;
        $dom->loadHTML($html);
        $xpath = new DOMXPath($dom);

        $rows = [];

        foreach ($xpath->query('//table//tr') as $tr) {
            $cells = [];
            foreach ($xpath->query('.//td', $tr) as $td) {
                $cells[] = trim(preg_replace('/\s+/', ' ', $td->textContent) ?? '');
            }

            if (count($cells) < 4) {
                continue;
            }

            // Skip header rows
            $first = strtoupper($cells[0]);
            if (in_array($first, ['S/N', 'SN', 'NO', 'NO.', '#'], true)
                || str_contains(strtoupper($cells[1] ?? ''), 'STUDENT')) {
                continue;
            }

            // Columns: S/N, STUDENT ID, CANDIDATE'S NAME, PROGRAMME, GRADUATING CLASS
            $studentId = $cells[1] ?? '';
            $fullName = $cells[2] ?? '';
            $programme = $cells[3] ?? '';
            $graduatingClass = $cells[4] ?? null;

            if (! preg_match('/\d{6,}/', $studentId)) {
                continue;
            }

            $rows[] = [
                'student_id' => $studentId,
                'full_name' => $fullName,
                'programme' => $programme,
                'graduating_class' => $graduatingClass ?: null,
            ];
        }

        libxml_clear_errors();

        return $rows;
    }

    /**
     * @param  array<string, string>  $row
     * @return array{student_id: string, full_name: string, programme: string, graduating_class: ?string}
     */
    private function normalizeCsvRow(array $row): array
    {
        $studentId = $row['student_id']
            ?? $row['student id']
            ?? $row['index']
            ?? $row['htu_index']
            ?? '';

        $fullName = $row['full_name']
            ?? $row['full name']
            ?? $row['name']
            ?? $row["candidate's name"]
            ?? $row['candidates name']
            ?? '';

        $programme = $row['programme']
            ?? $row['program']
            ?? 'Unknown';

        $graduatingClass = $row['graduating_class']
            ?? $row['graduating class']
            ?? $row['class']
            ?? null;

        return [
            'student_id' => $studentId,
            'full_name' => $fullName,
            'programme' => $programme,
            'graduating_class' => $graduatingClass ?: null,
        ];
    }

    private function fetchUrl(string $url): ?string
    {
        $context = stream_context_create([
            'http' => [
                'timeout' => 120,
                'header' => "User-Agent: AMS-HTU-Graduate-Import/1.0\r\n",
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
            ],
        ]);

        $html = @file_get_contents($url, false, $context);

        return ($html !== false && strlen($html) > 1000) ? $html : null;
    }
}
