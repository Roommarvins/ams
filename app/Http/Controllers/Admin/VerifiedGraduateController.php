<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ImportVerifiedGraduatesRequest;
use App\Models\VerifiedGraduate;
use App\Services\VerifiedGraduateImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerifiedGraduateController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', VerifiedGraduate::class);

        $search = trim((string) $request->query('search', ''));

        $query = VerifiedGraduate::query()->orderByDesc('graduation_year')->orderBy('full_name');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('student_id', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%");
            });
        }

        return view('admin.verified-graduates.index', [
            'graduates' => $query->paginate(25)->withQueryString(),
            'search' => $search,
            'totalCount' => VerifiedGraduate::count(),
        ]);
    }

    public function import(ImportVerifiedGraduatesRequest $request, VerifiedGraduateImportService $importService): RedirectResponse
    {
        $this->authorize('import', VerifiedGraduate::class);

        $result = $importService->importFromUploadedCsv(
            $request->file('csv'),
            (int) $request->validated('graduation_year')
        );

        $message = "Imported {$result['imported']} graduate record(s).";
        if ($result['skipped'] > 0) {
            $message .= " Skipped {$result['skipped']} row(s).";
        }

        return back()->with('success', $message);
    }
}
