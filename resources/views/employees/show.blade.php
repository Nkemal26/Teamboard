@extends('layouts.app')

@section('title', $employee->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Directory
            </a>
            @if (auth()->user()->isAdmin())
                <div class="d-flex gap-2">
                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-pencil me-1"></i> Edit Profile
                    </a>
                    @if ($employee->id !== auth()->id())
                        <form method="POST" action="{{ route('employees.toggle-status', $employee) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $employee->isActive() ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                {{ $employee->isActive() ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                    @endif
                </div>
            @endif
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-sm-row align-items-center gap-4 pb-4 border-bottom mb-4">
                    @if ($employee->avatar_path)
                        <img src="{{ route('employees.avatar', $employee) }}" alt="{{ $employee->name }}" class="rounded-circle object-fit-cover" width="96" height="96">
                    @else
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width:96px;height:96px;font-size:2rem;">
                            {{ $employee->initials() }}
                        </div>
                    @endif
                    <div class="text-center text-sm-start">
                        <h1 class="h3 fw-bold mb-1">{{ $employee->name }}</h1>
                        <p class="text-muted mb-2">{{ $employee->job_title ?? 'Staff Member' }}</p>
                        <div class="d-flex flex-wrap justify-content-center justify-content-sm-start gap-2">
                            @if ($employee->employee_code)
                                <span class="badge bg-light text-dark border">ID: {{ $employee->employee_code }}</span>
                            @endif
                            <span class="badge bg-primary-subtle text-primary">{{ $employee->department?->name ?? 'No Department' }}</span>
                            <span class="badge {{ $employee->isActive() ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                {{ $employee->isActive() ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="small text-muted">Email Address</div>
                        <div class="fw-semibold">{{ $employee->email }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">Phone Number</div>
                        <div class="fw-semibold">{{ $employee->phone ?? 'Not provided' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">Department</div>
                        <div class="fw-semibold">{{ $employee->department?->name ?? 'Unassigned' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">Office Location</div>
                        <div class="fw-semibold">{{ $employee->office_location ?? 'Not provided' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection