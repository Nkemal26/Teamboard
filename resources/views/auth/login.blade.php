@extends('layouts.app')

@section('title', 'Sign In')

@section('content')
<div class="row justify-content-center align-items-center py-3 py-md-5">
    <div class="col-lg-10 col-xl-9">
        <div class="card border-0 shadow overflow-hidden">
            <div class="row g-0">
                <!-- Left Brand Panel -->
                <div class="col-md-6 text-white p-4 p-lg-5 d-flex flex-column justify-content-between" style="background: linear-gradient(155deg, #0f2942 0%, #163a5c 65%, #0d4b6e 100%);">
                    <div>
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-4 small" style="background: rgba(255,255,255,0.12);">
                            <i class="bi bi-shield-check text-info"></i>
                            <span>Internal Employee Portal</span>
                        </div>
                        <h1 class="h2 fw-bold mb-3">Welcome to TeamBoard</h1>
                        <p class="text-white-50 mb-4">
                            Your central workspace for connecting with colleagues, staying updated on internal notices, and accessing shared organisational documents.
                        </p>
                    </div>

                    <div class="d-flex flex-column gap-3 small">
                        <div class="d-flex align-items-center gap-3">
                            <span class="rounded-3 p-2" style="background: rgba(255,255,255,0.1);"><i class="bi bi-person-badge fs-5 text-info"></i></span>
                            <div>
                                <div class="fw-semibold">Employee Directory</div>
                                <div class="text-white-50">Search staff profiles and departments</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="rounded-3 p-2" style="background: rgba(255,255,255,0.1);"><i class="bi bi-megaphone fs-5 text-warning"></i></span>
                            <div>
                                <div class="fw-semibold">Internal Announcements</div>
                                <div class="text-white-50">Read important company &amp; staff updates</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="rounded-3 p-2" style="background: rgba(255,255,255,0.1);"><i class="bi bi-folder2-open fs-5 text-success"></i></span>
                            <div>
                                <div class="fw-semibold">Protected Document Library</div>
                                <div class="text-white-50">Share and download authorised files safely</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sign-In Form -->
                <div class="col-md-6 bg-white p-4 p-lg-5 d-flex flex-column justify-content-center">
                    <h2 class="h4 fw-bold mb-1">Sign in to your account</h2>
                    <p class="text-muted small mb-4">Enter your employee credentials issued by the administrator.</p>

                    <form method="POST" action="{{ route('login.attempt') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope"></i></span>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="name@teamboard.local"
                                    required
                                    autofocus
                                >
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-lock"></i></span>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Enter your password"
                                    required
                                >
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword" title="Show/Hide Password">
                                    <i class="bi bi-eye"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small text-muted" for="remember">
                                Keep me signed in on this device
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('togglePassword')?.addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });
</script>
@endpush