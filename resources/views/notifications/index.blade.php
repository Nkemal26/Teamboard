@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">
            <i class="bi bi-bell-fill text-primary me-2"></i>Notifications
        </h1>
        <p class="text-muted small mb-0">Stay up to date with new announcements and shared documents.</p>
    </div>
    @if (auth()->user()->unreadNotifications()->exists())
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-check2-all me-1"></i> Mark All as Read
            </button>
        </form>
    @endif
</div>

<div class="card">
    <div class="list-group list-group-flush">
        @forelse ($notifications as $notification)
            @php
                $isUnread = is_null($notification->read_at);
                $data = $notification->data;
            @endphp
            <a href="{{ route('notifications.read', $notification->id) }}"
               class="list-group-item list-group-item-action py-3 {{ $isUnread ? 'bg-primary-subtle bg-opacity-25' : '' }}">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div class="d-flex align-items-start gap-3">
                        <span class="rounded-3 p-2 {{ !empty($data['is_important']) ? 'bg-warning-subtle text-warning' : 'bg-light text-primary' }}">
                            <i class="bi {{ $data['icon'] ?? 'bi-bell' }} fs-5"></i>
                        </span>
                        <div>
                            <div class="fw-semibold text-dark d-flex align-items-center gap-2">
                                <span>{{ $data['message'] ?? 'New notification' }}</span>
                                @if ($isUnread)
                                    <span class="badge bg-primary">New</span>
                                @endif
                            </div>
                            <small class="text-muted">
                                {{ $data['category'] ?? 'General' }} &bull;
                                {{ $data['actor'] ?? 'System' }} &bull;
                                {{ $notification->created_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                    <span class="small text-primary flex-shrink-0">Open &rarr;</span>
                </div>
            </a>
        @empty
            <div class="p-5 text-center text-muted">
                <i class="bi bi-bell-slash fs-1 d-block mb-2 opacity-50"></i>
                No notifications yet.
            </div>
        @endforelse
    </div>

    @if ($notifications->hasPages())
        <div class="card-footer bg-white">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection