@extends('layouts.app')

@section('title', 'Employee Directory')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">
            <i class="bi bi-person-badge text-primary me-2"></i>Employee Directory
        </h1>
        <p class="text-muted small mb-0">Find colleagues across departments, job titles, and office locations.</p>
    </div>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('employees.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i> Add Employee
        </a>
    @endif
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('employees.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by name, employee ID, or job title...">
                </div>
            </div>
            <div class="col-md-3">
                <select name="department_id" class="form-select">
                    <option value="">All Departments</option>
                    @foreach ($departments as $dept)
                        <option value="{{ $dept->id }}" {{ (string) request('department_id') === (string) $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @if (auth()->user()->isAdmin())
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="active" {{ request('status') !== 'all' ? 'selected' : '' }}>Active Only</option>
                        <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>Include Inactive</option>
                    </select>
                </div>
            @endif
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                @if (request()->anyFilled(['search', 'department_id', 'status']))
                    <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    @forelse ($employees as $employee)
        <div class="col-md-6 col-lg-4">
            <div class="card tb-hover-card h-100 {{ $employee->isActive() ? '' : 'opacity-75' }}">
                <div class="card-body d-flex flex-column p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        @if ($employee->avatar_path)
                            <img src="{{ route('employees.avatar', $employee) }}" alt="{{ $employee->name }}" class="rounded-circle object-fit-cover border" width="58" height="58">
                        @else
                            <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width:58px;height:58px;font-size:1.1rem;background: linear-gradient(135deg, #0f2942, #2563eb);">
                                {{ $employee->initials() }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <h2 class="h6 fw-bold mb-0 text-truncate">{{ $employee->name }}</h2>
                            <div class="text-muted small text-truncate">{{ $employee->job_title ?? 'Staff Member' }}</div>
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                @if ($employee->employee_code)
                                    <span class="badge bg-light text-dark border">{{ $employee->employee_code }}</span>
                                @endif
                                @if (! $employee->isActive())
                                    <span class="badge bg-danger-subtle text-danger">Inactive</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="border-top pt-3 mb-3 small text-muted d-flex flex-column gap-1">
                        <div><i class="bi bi-building me-2 text-primary"></i>{{ $employee->department?->name ?? 'Unassigned' }}</div>
                        <div class="text-truncate"><i class="bi bi-envelope me-2 text-primary"></i>{{ $employee->email }}</div>
                        @if ($employee->office_location)
                            <div><i class="bi bi-geo-alt me-2 text-primary"></i>{{ $employee->office_location }}</div>
                        @endif
                    </div>

                    <div class="mt-auto d-flex gap-2">
                        <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-outline-primary flex-fill">
                            View Profile
                        </a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-light border">
                                <i class="bi bi-pencil"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card p-5 text-center text-muted">
                <i class="bi bi-people fs-1 mb-2 opacity-50"></i>
                <div>No employees matched your search criteria.</div>
            </div>
        </div>
    @endforelse
</div>

@if ($employees->hasPages())
    <div class="mt-4">{{ $employees->links() }}</div>
@endif
@endsection