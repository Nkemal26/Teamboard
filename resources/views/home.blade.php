@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4 p-md-5">
                <span class="badge bg-primary-subtle text-primary mb-2">Phase 2 Foundation Ready</span>
                <h1 class="h3 fw-bold mb-2">Welcome to TeamBoard</h1>
                <p class="text-muted mb-4">
                    A lightweight internal intranet platform for connecting employees, sharing announcements,
                    and distributing internal documents securely.
                </p>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="border rounded p-3 h-100 bg-light">
                            <div class="text-primary fs-4 mb-2"><i class="bi bi-person-badge"></i></div>
                            <h2 class="h6 fw-semibold">Employee Directory</h2>
                            <p class="text-muted small mb-0">
                                Browse employee profiles, job titles, departments, and contact details.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="border rounded p-3 h-100 bg-light">
                            <div class="text-primary fs-4 mb-2"><i class="bi bi-megaphone"></i></div>
                            <h2 class="h6 fw-semibold">Internal Announcements</h2>
                            <p class="text-muted small mb-0">
                                Read categorised notices, staff meetings, and important updates.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="border rounded p-3 h-100 bg-light">
                            <div class="text-primary fs-4 mb-2"><i class="bi bi-folder2-open"></i></div>
                            <h2 class="h6 fw-semibold">Document Sharing</h2>
                            <p class="text-muted small mb-0">
                                Upload and download authorised PDF, Word, Excel, and PowerPoint files.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection