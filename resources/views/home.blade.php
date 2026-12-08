@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="card border-0 shadow-sm mb-4 text-white overflow-hidden" style="background: linear-gradient(135deg, #0f2942 0%, #1e4b75 100%);">
    <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-3">
            @if ($user->avatar_path)
                <img src="{{ route('employees.avatar', $user) }}" alt="{{ $user->name }}" class="rounded-circle object-fit-cover border border-2 border-white border-opacity-50" width="60" height="60">
            @else
                <div class="rounded-circle bg-white bg-opacity-25 text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width:60px;height:60px;font-size:1.25rem;">
                    {{ $user->initials() }}
                </div>
            @endif
            <div>
                <h1 class="h4 fw-bold mb-1">Welcome back, {{ $user->name }}!</h1>
                <div class="text-white-50 small d-flex flex-wrap align-items-center gap-2">
                    <span>{{ $user->job_title ?? 'Staff Member' }}</span>
                    @if ($user->department)<span>&bull; {{ $user->department->name }}</span>@endif
                    @if ($user->employee_code)<span>&bull; {{ $user->employee_code }}</span>@endif
                    <span class="badge {{ $user->isAdmin() ? 'bg-warning text-dark' : 'bg-info-subtle text-dark' }}">{{ ucfirst($user->role) }}</span>
                </div>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('employees.index') }}" class="btn btn-light btn-sm"><i class="bi bi-person-badge me-1"></i> Directory</a>
            <a href="{{ route('announcements.index') }}" class="btn btn-light btn-sm"><i class="bi bi-megaphone me-1"></i> Notice Board</a>
            <a href="{{ route('documents.create') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-cloud-upload me-1"></i> Upload File</a>
            @if ($user->isAdmin())
                <a href="{{ route('announcements.create') }}" class="btn btn-warning btn-sm fw-semibold text-dark"><i class="bi bi-plus-lg me-1"></i> Post Notice</a>
            @endif
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <a href="{{ route('employees.index') }}" class="text-decoration-none text-dark">
            <div class="card tb-hover-card h-100"><div class="card-body d-flex align-items-center justify-content-between">
                <div><div class="text-muted small fw-medium">Active Employees</div><div class="h3 fw-bold mb-0 mt-1">{{ $stats['employees'] }}</div></div>
                <span class="rounded-3 p-3 bg-primary-subtle text-primary"><i class="bi bi-people-fill fs-4"></i></span>
            </div></div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card tb-hover-card h-100"><div class="card-body d-flex align-items-center justify-content-between">
            <div><div class="text-muted small fw-medium">Active Departments</div><div class="h3 fw-bold mb-0 mt-1">{{ $stats['departments'] }}</div></div>
            <span class="rounded-3 p-3 bg-success-subtle text-success"><i class="bi bi-building fs-4"></i></span>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('announcements.index') }}" class="text-decoration-none text-dark">
            <div class="card tb-hover-card h-100"><div class="card-body d-flex align-items-center justify-content-between">
                <div><div class="text-muted small fw-medium">Visible Announcements</div><div class="h3 fw-bold mb-0 mt-1">{{ $stats['announcements'] }}</div></div>
                <span class="rounded-3 p-3 bg-warning-subtle text-warning"><i class="bi bi-megaphone-fill fs-4"></i></span>
            </div></div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('documents.index') }}" class="text-decoration-none text-dark">
            <div class="card tb-hover-card h-100"><div class="card-body d-flex align-items-center justify-content-between">
                <div><div class="text-muted small fw-medium">Visible Documents</div><div class="h3 fw-bold mb-0 mt-1">{{ $stats['documents'] }}</div></div>
                <span class="rounded-3 p-3 bg-info-subtle text-info"><i class="bi bi-folder2-open fs-4"></i></span>
            </div></div>
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-globe2 text-primary me-2"></i>General University Announcements</span>
                <a href="{{ route('announcements.index', ['visibility' => 'general']) }}" class="small text-decoration-none">View all &rarr;</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse ($generalAnnouncements as $item)
                    <a href="{{ route('announcements.show', $item) }}" class="list-group-item list-group-item-action py-3 {{ $item->is_important ? 'border-start border-4 border-warning' : '' }}">
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold text-dark">@if ($item->is_important)<span class="badge bg-warning text-dark me-1">Important</span>@endif {{ $item->title }}</span>
                            <small class="text-muted">{{ ($item->published_at ?? $item->created_at)->format('M d') }}</small>
                        </div>
                        <small class="text-muted">{{ $item->category->name }} &bull; {{ $item->author->name }}</small>
                    </a>
                @empty
                    <div class="p-4 text-center text-muted small">No general announcements yet.</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-building text-info me-2"></i>{{ $user->department?->name ?? 'Departmental' }} Announcements</span>
                <a href="{{ route('announcements.index', ['visibility' => 'departmental']) }}" class="small text-decoration-none">View all &rarr;</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse ($departmentalAnnouncements as $item)
                    <a href="{{ route('announcements.show', $item) }}" class="list-group-item list-group-item-action py-3 {{ $item->is_important ? 'border-start border-4 border-warning' : '' }}">
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold text-dark">@if ($item->is_important)<span class="badge bg-warning text-dark me-1">Important</span>@endif {{ $item->title }}</span>
                            <small class="text-muted">{{ ($item->published_at ?? $item->created_at)->format('M d') }}</small>
                        </div>
                        <small class="text-muted">{{ $item->category->name }} &bull; {{ $item->author->name }}</small>
                    </a>
                @empty
                    <div class="p-4 text-center text-muted small">No announcements for your department yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-folder2-open text-primary me-2"></i>General Documents</span>
                <a href="{{ route('documents.index', ['visibility' => 'general']) }}" class="small text-decoration-none">View all &rarr;</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse ($generalDocuments as $doc)
                    <div class="list-group-item py-3 d-flex justify-content-between align-items-center gap-2">
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate">{{ $doc->title }}</div>
                            <small class="text-muted">{{ $doc->category->name }} &bull; {{ $doc->formattedSize() }}</small>
                        </div>
                        <a href="{{ route('documents.download', $doc) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-download"></i></a>
                    </div>
                @empty
                    <div class="p-4 text-center text-muted small">No general documents yet.</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-lock text-info me-2"></i>{{ $user->department?->name ?? 'Departmental' }} Documents</span>
                <a href="{{ route('documents.index', ['visibility' => 'departmental']) }}" class="small text-decoration-none">View all &rarr;</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse ($departmentalDocuments as $doc)
                    <div class="list-group-item py-3 d-flex justify-content-between align-items-center gap-2">
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate">{{ $doc->title }}</div>
                            <small class="text-muted">{{ $doc->category->name }} &bull; {{ $doc->formattedSize() }}</small>
                        </div>
                        <a href="{{ route('documents.download', $doc) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-download"></i></a>
                    </div>
                @empty
                    <div class="p-4 text-center text-muted small">No documents for your department yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection