@extends('layouts.app')

@section('title', 'Edit Announcement')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 fw-bold mb-0"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Announcement</h1>
            <a href="{{ route('announcements.show', $announcement) }}" class="btn btn-outline-secondary btn-sm">Back</a>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('announcements.update', $announcement) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Announcement Title</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $announcement->title) }}" class="form-control @error('title') is-invalid @enderror" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label fw-semibold">Category</label>
                        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) old('category_id', $announcement->category_id) === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3 p-3 rounded-3 bg-light border">
                        <label class="form-label fw-semibold d-block mb-2">Visibility</label>
                        @php $currentVis = old('visibility', $announcement->visibility ?? 'general'); @endphp
                        <div class="form-check mb-2">
                            <input class="form-check-input visibility-radio" type="radio" name="visibility" id="vis_general" value="general" {{ $currentVis === 'general' ? 'checked' : '' }}>
                            <label class="form-check-label" for="vis_general"><strong>General</strong> &ndash; All university employees</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input visibility-radio" type="radio" name="visibility" id="vis_departmental" value="departmental" {{ $currentVis === 'departmental' ? 'checked' : '' }}>
                            <label class="form-check-label" for="vis_departmental"><strong>Departmental</strong> &ndash; Specific department only</label>
                        </div>

                        <div id="departmentWrapper" class="mt-3 {{ $currentVis === 'departmental' ? '' : 'd-none' }}">
                            <label for="department_id" class="form-label fw-semibold">Select Department</label>
                            <select id="department_id" name="department_id" class="form-select @error('department_id') is-invalid @enderror">
                                <option value="">Choose Department</option>
                                @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ (string) old('department_id', $announcement->department_id) === (string) $dept->id ? 'selected' : '' }}>
                                        {{ $dept->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label fw-semibold">Announcement Content</label>
                        <textarea id="content" name="content" rows="6" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $announcement->content) }}</textarea>
                        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="is_important" name="is_important" value="1" {{ old('is_important', $announcement->is_important) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_important">Mark as Important Announcement</label>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('announcements.show', $announcement) }}" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const radios = document.querySelectorAll('.visibility-radio');
        const wrapper = document.getElementById('departmentWrapper');
        const select = document.getElementById('department_id');
        function toggleDepartment() {
            const isDept = document.getElementById('vis_departmental').checked;
            wrapper.classList.toggle('d-none', !isDept);
            select.required = isDept;
            if (!isDept) select.value = '';
        }
        radios.forEach(r => r.addEventListener('change', toggleDepartment));
        toggleDepartment();
    })();
</script>
@endpush