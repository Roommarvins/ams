<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AlumniDirectoryListRequest;
use App\Models\AlumniProfile;
use App\Models\User;
use Illuminate\View\View;

class AlumniDirectoryController extends Controller
{
    public function index(AlumniDirectoryListRequest $request): View
    {
        $this->authorize('viewDirectory', User::class);

        $validated = $request->validated();

        $query = AlumniProfile::with('user')
            ->whereHas('user', fn ($q) => $q->where('status', 'approved'));

        if (! empty($validated['department'])) {
            $query->where('department', $validated['department']);
        }

        if (! empty($validated['graduation_year'])) {
            $query->where('graduation_year', $validated['graduation_year']);
        }

        if (! empty($validated['search'])) {
            $search = $validated['search'];
            $query->where(function ($q) use ($search) {
                $q->where('company', 'like', "%{$search}%")
                    ->orWhere('job_title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%"));
            });
        }

        $departments = AlumniProfile::whereNotNull('department')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        $graduationYears = AlumniProfile::whereNotNull('graduation_year')
            ->distinct()
            ->orderByDesc('graduation_year')
            ->pluck('graduation_year');

        return view('admin.alumni.index', [
            'profiles' => $query->orderBy('graduation_year', 'desc')->paginate(15)->withQueryString(),
            'departments' => $departments,
            'graduationYears' => $graduationYears,
            'filters' => $validated,
        ]);
    }
}
