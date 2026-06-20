@extends('layouts.admin')

@section('title', 'Verified Graduates')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h1 class="h3 mb-1">Verified Graduates</h1>
        <p class="mb-0 ams-page-subtitle">
            HTU graduation records used for alumni auto-approval.
            <span class="badge bg-secondary">{{ number_format($totalCount) }} total</span>
        </p>
    </div>
</div>

<div class="card admin-card mb-4">
    <div class="card-header bg-white">
        <h2 class="h6 mb-0">Bulk import</h2>
    </div>
    <div class="card-body">
        <p class="text-muted small mb-3">Import the HTU Class of 2025 graduation list without uploading a file.</p>
        <div class="d-flex flex-wrap gap-2 mb-4">
            <form method="POST" action="{{ route('admin.verified-graduates.import.htu-website') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-primary" onclick="return confirm('Fetch and import graduates from the HTU website? This may take a minute.');">
                    Import from HTU website
                </button>
            </form>
            <form method="POST" action="{{ route('admin.verified-graduates.import.bundled-csv') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-secondary" onclick="return confirm('Import graduates from the bundled Class of 2025 CSV?');">
                    Import bundled CSV
                </button>
            </form>
        </div>
        <hr class="my-4">
        <h3 class="h6 mb-3">Manual CSV upload</h3>
        <form method="POST" action="{{ route('admin.verified-graduates.import') }}" enctype="multipart/form-data" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-4">
                <label for="graduation_year" class="form-label">Graduation year</label>
                <input type="number" name="graduation_year" id="graduation_year" value="{{ old('graduation_year', date('Y')) }}" min="2000" max="2100" required class="form-control @error('graduation_year') is-invalid @enderror">
                @error('graduation_year')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-5">
                <label for="csv" class="form-label">CSV file</label>
                <input type="file" name="csv" id="csv" accept=".csv,text/csv" required class="form-control @error('csv') is-invalid @enderror">
                @error('csv')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Columns: student_id, full_name, programme, graduating_class (optional)</div>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Import CSV</button>
            </div>
        </form>
    </div>
</div>

<div class="card admin-card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.verified-graduates.index') }}" class="row g-2 align-items-end">
            <div class="col-md-8">
                <label for="search" class="form-label">Search by index or name</label>
                <input type="search" name="search" id="search" value="{{ $search }}" placeholder="e.g. 0322200017 or AGBOVI" class="form-control">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-secondary">Search</button>
                @if($search)
                    <a href="{{ route('admin.verified-graduates.index') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card admin-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Programme</th>
                    <th>Level</th>
                    <th>Year</th>
                    <th>Class</th>
                </tr>
            </thead>
            <tbody>
                @forelse($graduates as $graduate)
                    <tr>
                        <td class="text-nowrap"><code>{{ $graduate->student_id }}</code></td>
                        <td>{{ $graduate->full_name }}</td>
                        <td class="small">{{ $graduate->programme }}</td>
                        <td><span class="badge bg-secondary">{{ $graduate->qualification_level }}</span></td>
                        <td>{{ $graduate->graduation_year }}</td>
                        <td class="small text-muted">{{ $graduate->graduating_class ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="ams-empty-state">
                                No verified graduates yet. Run the import script or upload a CSV.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($graduates->hasPages())
        <div class="card-footer ams-pagination">{{ $graduates->links() }}</div>
    @endif
</div>
@endsection
