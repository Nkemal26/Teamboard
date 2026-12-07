@extends('layouts.app')

@section('title', 'Document Library')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">
            <i class="bi bi-folder2-open text-primary me-2"></i>Document Library
        </h1>
        <p class="text-muted small mb-0">Securely upload, browse, and download internal files.</p>
    </div>
    <a href="{{ route('documents.create') }}" class="btn btn-primary">
        <i class="bi bi-cloud-upload me-1"></i> Upload Document
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('documents.index') }}" class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search documents by title or description...">
                </div>
            </div>
            <div class="col-md-4">
                <select name="category_id" class="form-select">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                @if (request()->anyFilled(['search', 'category_id']))
                    <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Document</th>
                    <th>Category</th>
                    <th>Uploader</th>
                    <th>Size</th>
                    <th>Uploaded</th>
                    <th class="text-end pe-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($documents as $doc)
                    @php
                        $ext = strtolower(pathinfo($doc->original_name, PATHINFO_EXTENSION));
                        $iconClass = match ($ext) {
                            'pdf' => 'bi-file-earmark-pdf-fill text-danger',
                            'doc', 'docx' => 'bi-file-earmark-word-fill text-primary',
                            'xls', 'xlsx' => 'bi-file-earmark-excel-fill text-success',
                            'ppt', 'pptx' => 'bi-file-earmark-ppt-fill text-warning',
                            default => 'bi-file-earmark-fill text-secondary',
                        };
                    @endphp
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-start gap-3">
                                <i class="bi {{ $iconClass }} fs-3 mt-1"></i>
                                <div>
                                    <div class="fw-semibold">{{ $doc->title }}</div>
                                    @if ($doc->description)
                                        <div class="text-muted small">{{ \Illuminate\Support\Str::limit($doc->description, 80) }}</div>
                                    @endif
                                    <div class="text-muted small">{{ $doc->original_name }}</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ $doc->category->name }}</span></td>
                        <td class="small fw-medium">{{ $doc->uploader->name }}</td>
                        <td class="small text-muted">{{ $doc->formattedSize() }}</td>
                        <td class="small text-muted">{{ $doc->created_at->format('M d, Y') }}</td>
                        <td class="text-end pe-3">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('documents.download', $doc) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-download me-1"></i> Download
                                </a>
                                @if (auth()->user()->isAdmin() || $doc->user_id === auth()->id())
                                    <form method="POST" action="{{ route('documents.destroy', $doc) }}" onsubmit="return confirm('Delete this document permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-folder2 fs-1 d-block mb-2 opacity-50"></i>
                            No documents uploaded yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($documents->hasPages())
        <div class="card-footer bg-white">{{ $documents->links() }}</div>
    @endif
</div>
@endsection