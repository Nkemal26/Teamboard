@extends('layouts.app')

@section('title', $announcement->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('announcements.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Announcements
            </a>
            @if (auth()->user()->isAdmin())
                <div class="d-flex gap-2">
                    <a href="{{ route('announcements.edit', $announcement) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil me-1"></i> Edit</a>
                    <form method="POST" action="{{ route('announcements.destroy', $announcement) }}" onsubmit="return confirm('Delete this announcement?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i> Delete</button>
                    </form>
                </div>
            @endif
        </div>

        <div class="card {{ $announcement->is_important ? 'border-top border-4 border-warning' : '' }}">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @if ($announcement->is_important)
                        <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-circle-fill me-1"></i> Important Notice</span>
                    @endif
                    <span class="badge bg-primary-subtle text-primary">{{ $announcement->category->name }}</span>
                    @if ($announcement->isDepartmental())
                        <span class="badge bg-info-subtle text-dark"><i class="bi bi-building me-1"></i>{{ $announcement->department?->name ?? 'Departmental' }} Only</span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary">General (All Departments)</span>
                    @endif
                </div>

                <h1 class="h3 fw-bold mb-2">{{ $announcement->title }}</h1>

                <div class="text-muted small pb-3 mb-4 border-bottom">
                    <span class="me-3"><i class="bi bi-person me-1"></i> {{ $announcement->author->name }}</span>
                    <span><i class="bi bi-calendar3 me-1"></i> {{ ($announcement->published_at ?? $announcement->created_at)->format('M d, Y \a\t h:i A') }}</span>
                </div>

                <div class="lh-lg" style="white-space: pre-line;">{{ $announcement->content }}</div>
            </div>
        </div>
    </div>
</div>
@endsection