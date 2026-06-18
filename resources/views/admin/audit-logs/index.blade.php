@extends('layouts.admin')

@section('title', 'Audit Logs')

@section('content')
@include('partials.page-back', ['url' => route('admin.dashboard'), 'label' => 'Back to Dashboard'])

<div class="mb-4">
    <h1 class="h3 mb-1">Audit Logs</h1>
    <p class="mb-0 ams-page-subtitle">Admin actions recorded for accountability.</p>
</div>

<div class="card admin-card mb-4">
    <div class="card-body p-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="search" class="form-label">Search</label>
                <input type="text" name="search" id="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="Action, IP, admin name or email...">
            </div>
            <div class="col-md-3">
                <label for="action" class="form-label">Action</label>
                <select name="action" id="action" class="form-select">
                    <option value="">All actions</option>
                    @foreach($actionCategories as $category => $actions)
                        <optgroup label="{{ $category }}">
                            @foreach($actions as $action)
                                <option value="{{ $action }}" @selected(($filters['action'] ?? '') === $action)>{{ $action }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="from" class="form-label">From</label>
                <input type="date" name="from" id="from" class="form-control" value="{{ $filters['from'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <label for="to" class="form-label">To</label>
                <input type="date" name="to" id="to" class="form-control" value="{{ $filters['to'] ?? '' }}">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-secondary btn-sm">Clear</a>
            </div>
        </form>
    </div>
</div>

@php
    $hasActiveFilters = collect($filters ?? [])->filter()->isNotEmpty();
@endphp
@if($hasActiveFilters)
    <p class="small text-muted mb-3">Showing filtered results. <a href="{{ route('admin.audit-logs.index') }}">Clear all filters</a></p>
@endif

<div class="card admin-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>When</th>
                    <th>Admin</th>
                    <th>Action</th>
                    <th>Target</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td class="text-nowrap small">{{ $log->created_at->format('M d, Y H:i') }}</td>
                        <td>{{ $log->user?->name ?? '—' }}</td>
                        <td><span class="badge bg-secondary">{{ $log->action }}</span></td>
                        <td class="small">
                            @if($log->model_type)
                                {{ class_basename($log->model_type) }} #{{ $log->model_id }}
                            @else
                                —
                            @endif
                        </td>
                        <td class="small text-muted">{{ $log->ip ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="ams-empty-state">
                                @if($hasActiveFilters)
                                    No audit entries match your filters.
                                @else
                                    No audit entries yet.
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
        <div class="card-footer ams-pagination">{{ $logs->links() }}</div>
    @endif
</div>
@endsection
