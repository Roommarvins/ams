<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerifiedGraduate extends Model
{
    protected $fillable = [
        'student_id',
        'full_name',
        'programme',
        'qualification_level',
        'graduation_year',
        'graduating_class',
    ];

    protected function casts(): array
    {
        return [
            'graduation_year' => 'integer',
        ];
    }

    public static function deriveQualificationLevel(string $programme): string
    {
        $upper = strtoupper($programme);

        if (str_starts_with($upper, 'HND')) {
            return 'HND';
        }

        if (str_contains($upper, 'BTECH') || str_contains($upper, 'BACHELOR')) {
            return 'BTech';
        }

        if (str_contains($upper, 'MTECH') || str_contains($upper, 'MASTER')) {
            return 'MTech';
        }

        if (str_contains($upper, 'DIPLOMA')) {
            return 'Diploma';
        }

        return 'Other';
    }
}
