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

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('documents.index') }}" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search documents by title or description...">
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
                <button type="submit" class="btn btn-outline-primary flex-fill">Filter</button>
                @if (request()->anyFilled(['search', 'category_id']))
                    <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Document</th>
                    <th>Category</th>
                    <th>Uploader</th>
                    <th>Size</th>
                    <th>Uploaded</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($documents as $doc)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $doc->title }}</div>
                            @if ($doc->description)
                                <div class="text-muted small">{{ \Illuminate\Support\Str::limit($doc->description, 80) }}</div>
                            @endif
                            <div class="text-muted small">
                                <i class="bi bi-file-earmark me-1"></i>{{ $doc->original_name }}
                            </div>
                        </td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ $doc->category->name }}</span></td>
                        <td class="small">{{ $doc->uploader->name }}</td>
                        <td class="small text-muted">{{ $doc->formattedSize() }}</td>
                        <td class="small text-muted">{{ $doc->created_at->format('M d, Y') }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('documents.download', $doc) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-download me-1"></i> Download
                                </a>
                                @if (auth()->user()->isAdmin() || $doc->user_id === auth()->id())
                                    <form method="POST" action="{{ route('documents.destroy', $doc) }}" onsubmit="return confirm('Delete this document permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No documents uploaded yet.</td>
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