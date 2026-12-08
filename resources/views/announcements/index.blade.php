@extends('layouts.app')

@section('title', 'Announcements')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1"><i class="bi bi-megaphone text-primary me-2"></i>Internal Announcements</h1>
        <p class="text-muted small mb-0">General university notices and updates for your department.</p>
    </div>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('announcements.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> New Announcement
        </a>
    @endif
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('announcements.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search announcements...">
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="visibility" class="form-select">
                    <option value="">All Scopes</option>
                    <option value="general" {{ request('visibility') === 'general' ? 'selected' : '' }}>General</option>
                    <option value="departmental" {{ request('visibility') === 'departmental' ? 'selected' : '' }}>Departmental</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                @if (request()->anyFilled(['search', 'category_id', 'visibility']))
                    <a href="{{ route('announcements.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="d-flex flex-column gap-3">
    @forelse ($announcements as $announcement)
        <div class="card {{ $announcement->is_important ? 'border-start border-4 border-warning' : '' }}">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @if ($announcement->is_important)
                            <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-circle-fill me-1"></i> Important</span>
                        @endif
                        <span class="badge bg-primary-subtle text-primary">{{ $announcement->category->name }}</span>
                        @if ($announcement->isDepartmental())
                            <span class="badge bg-info-subtle text-dark"><i class="bi bi-building me-1"></i>{{ $announcement->department?->name ?? 'Departmental' }}</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary">General</span>
                        @endif
                    </div>
                    <span class="text-muted small">{{ ($announcement->published_at ?? $announcement->created_at)->format('M d, Y') }}</span>
                </div>

                <h2 class="h5 fw-bold mb-2">
                    <a href="{{ route('announcements.show', $announcement) }}" class="text-decoration-none text-dark">{{ $announcement->title }}</a>
                </h2>
                <p class="text-muted mb-3">{{ \Illuminate\Support\Str::limit($announcement->content, 180) }}</p>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="small text-muted"><i class="bi bi-person me-1"></i> Posted by {{ $announcement->author->name }}</span>
                    <div class="d-flex gap-2">
                        <a href="{{ route('announcements.show', $announcement) }}" class="btn btn-sm btn-outline-primary">Read More</a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('announcements.edit', $announcement) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="card p-5 text-center text-muted">No announcements found.</div>
    @endforelse
</div>

@if ($announcements->hasPages())
    <div class="mt-4">{{ $announcements->links() }}</div>
@endif
@endsection