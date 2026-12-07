@extends('layouts.app')

@section('title', 'Search')

@section('content')
<h1 class="h4 fw-bold mb-3"><i class="bi bi-search text-primary me-2"></i>Search TeamBoard</h1>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('search') }}" class="row g-2">
            <div class="col-md-7">
                <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Search employees, announcements, or documents..." autofocus>
            </div>
            <div class="col-md-3">
                <select name="type" class="form-select">
                    <option value="all" {{ $type === 'all' ? 'selected' : '' }}>All Sections</option>
                    <option value="employees" {{ $type === 'employees' ? 'selected' : '' }}>Employees</option>
                    <option value="announcements" {{ $type === 'announcements' ? 'selected' : '' }}>Announcements</option>
                    <option value="documents" {{ $type === 'documents' ? 'selected' : '' }}>Documents</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Search</button>
            </div>
        </form>
    </div>
</div>

@if ($q === '')
    <div class="alert alert-light border text-muted">Enter a keyword above to search across employees, announcements, and documents.</div>
@else
    @if ($employees->isEmpty() && $announcements->isEmpty() && $documents->isEmpty())
        <div class="alert alert-light border text-muted">No results found for <strong>"{{ $q }}"</strong>.</div>
    @endif

    @if ($employees->isNotEmpty())
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Employees ({{ $employees->count() }})</div>
            <div class="list-group list-group-flush">
                @foreach ($employees as $emp)
                    <a href="{{ route('employees.show', $emp) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold">{{ $emp->name }}</div>
                            <small class="text-muted">{{ $emp->job_title ?? 'Staff' }} &bull; {{ $emp->department?->name ?? 'Unassigned' }}</small>
                        </div>
                        <span class="badge bg-light text-dark border">{{ $emp->employee_code ?? 'View' }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if ($announcements->isNotEmpty())
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Announcements ({{ $announcements->count() }})</div>
            <div class="list-group list-group-flush">
                @foreach ($announcements as $ann)
                    <a href="{{ route('announcements.show', $ann) }}" class="list-group-item list-group-item-action">
                        <div class="fw-semibold">{{ $ann->title }}</div>
                        <small class="text-muted">{{ $ann->category->name }} &bull; {{ $ann->author->name }} &bull; {{ $ann->created_at->format('M d, Y') }}</small>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if ($documents->isNotEmpty())
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Documents ({{ $documents->count() }})</div>
            <div class="list-group list-group-flush">
                @foreach ($documents as $doc)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold">{{ $doc->title }}</div>
                            <small class="text-muted">{{ $doc->category->name }} &bull; {{ $doc->original_name }}</small>
                        </div>
                        <a href="{{ route('documents.download', $doc) }}" class="btn btn-sm btn-outline-primary">Download</a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endif
@endsection