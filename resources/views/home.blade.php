@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="card border-0 shadow-sm mb-4 bg-white">
    <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h1 class="h4 fw-bold mb-1">Welcome back, {{ $user->name }}!</h1>
            <p class="text-muted mb-0 small">
                {{ $user->job_title ?? 'Staff Member' }}
                @if ($user->department)
                    &bull; {{ $user->department->name }}
                @endif
                @if ($user->employee_code)
                    &bull; ID: {{ $user->employee_code }}
                @endif
                &bull; <span class="badge {{ $user->isAdmin() ? 'bg-warning text-dark' : 'bg-primary-subtle text-primary' }}">{{ ucfirst($user->role) }}</span>
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('employees.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-person-badge me-1"></i> Directory
            </a>
            <a href="{{ route('announcements.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-megaphone me-1"></i> Notice Board
            </a>
            <a href="{{ route('documents.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-folder2-open me-1"></i> Documents
            </a>
            @if ($user->isAdmin())
                <a href="{{ route('announcements.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Post Notice
                </a>
            @endif
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <a href="{{ route('employees.index') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Active Employees</div>
                    <div class="h3 fw-bold text-primary mb-0">{{ $stats['employees'] }}</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Departments</div>
                <div class="h3 fw-bold text-success mb-0">{{ $stats['departments'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('announcements.index') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Announcements</div>
                    <div class="h3 fw-bold text-warning mb-0">{{ $stats['announcements'] }}</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('documents.index') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Shared Documents</div>
                    <div class="h3 fw-bold text-info mb-0">{{ $stats['documents'] }}</div>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-megaphone text-primary me-2"></i>Recent Announcements</span>
                <a href="{{ route('announcements.index') }}" class="small text-decoration-none">View all</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse ($recentAnnouncements as $item)
                    <a href="{{ route('announcements.show', $item) }}" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold">
                                @if ($item->is_important)
                                    <span class="badge bg-warning text-dark me-1">Important</span>
                                @endif
                                {{ $item->title }}
                            </span>
                            <small class="text-muted">{{ ($item->published_at ?? $item->created_at)->format('M d') }}</small>
                        </div>
                        <small class="text-muted">{{ $item->category->name }} &bull; {{ $item->author->name }}</small>
                    </a>
                @empty
                    <div class="p-4 text-center text-muted small">No announcements yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-folder2-open text-primary me-2"></i>Recent Documents</span>
                <a href="{{ route('documents.index') }}" class="small text-decoration-none">View all</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse ($recentDocuments as $doc)
                    <div class="list-group-item d-flex justify-content-between align-items-center gap-2">
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate">{{ $doc->title }}</div>
                            <small class="text-muted">{{ $doc->category->name }} &bull; {{ $doc->formattedSize() }}</small>
                        </div>
                        <a href="{{ route('documents.download', $doc) }}" class="btn btn-sm btn-outline-primary flex-shrink-0" title="Download">
                            <i class="bi bi-download"></i>
                        </a>
                    </div>
                @empty
                    <div class="p-4 text-center text-muted small">No documents uploaded yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection