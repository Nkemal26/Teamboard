@extends('layouts.app')

@section('title', $department->name . ' — Employees')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h1 class="h4 fw-bold mb-0">{{ $department->name }}</h1>
            <span class="badge bg-primary-subtle text-primary">{{ $department->code }}</span>
            <span class="badge {{ $department->isActive() ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                {{ $department->isActive() ? 'Active' : 'Inactive' }}
            </span>
        </div>
        <p class="text-muted small mb-0">{{ $department->description ?? 'Department staff directory' }}</p>
    </div>
    <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to Departments
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Employee ID</th>
                    <th>Name</th>
                    <th>Position / Job Title</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th class="text-end">Profile</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $emp)
                    <tr>
                        <td><span class="badge bg-light text-dark border">{{ $emp->employee_code ?? '—' }}</span></td>
                        <td class="fw-semibold">{{ $emp->name }}</td>
                        <td>{{ $emp->job_title ?? 'Staff Member' }}</td>
                        <td class="text-muted">{{ $emp->email }}</td>
                        <td>
                            <span class="badge {{ $emp->isActive() ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                {{ $emp->isActive() ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('employees.show', $emp) }}" class="btn btn-sm btn-outline-primary">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No employees assigned to this department yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($employees->hasPages())
        <div class="card-footer bg-white">{{ $employees->links() }}</div>
    @endif
</div>
@endsection