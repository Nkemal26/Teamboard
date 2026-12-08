@extends('layouts.app')

@section('title', 'Upload Document')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 fw-bold mb-0"><i class="bi bi-cloud-upload text-primary me-2"></i>Upload Document</h1>
            <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary btn-sm">Back to Library</a>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Document Title</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label fw-semibold">Category</label>
                        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">Select category...</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3 p-3 rounded-3 bg-light border">
                        <label class="form-label fw-semibold d-block mb-2">Visibility</label>
                        <div class="form-check mb-2">
                            <input class="form-check-input doc-vis-radio" type="radio" name="visibility" id="doc_vis_general" value="general" {{ old('visibility', 'general') === 'general' ? 'checked' : '' }}>
                            <label class="form-check-label" for="doc_vis_general"><strong>General</strong> &ndash; All university employees</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input doc-vis-radio" type="radio" name="visibility" id="doc_vis_departmental" value="departmental" {{ old('visibility') === 'departmental' ? 'checked' : '' }}>
                            <label class="form-check-label" for="doc_vis_departmental"><strong>Departmental</strong> &ndash; Specific department only</label>
                        </div>

                        <div id="docDeptWrapper" class="mt-3 {{ old('visibility') === 'departmental' ? '' : 'd-none' }}">
                            <label for="department_id" class="form-label fw-semibold">Select Department</label>
                            <select id="department_id" name="department_id" class="form-select @error('department_id') is-invalid @enderror">
                                <option value="">Choose Department</option>
                                @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ (string) old('department_id') === (string) $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                            @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Description <span class="text-muted fw-normal">(Optional)</span></label>
                        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="document" class="form-label fw-semibold">Select File</label>
                        <input type="file" id="document" name="document" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" class="form-control @error('document') is-invalid @enderror" required>
                        <div class="form-text">Allowed formats: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX (max 10 MB).</div>
                        @error('document')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('documents.index') }}" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-cloud-upload me-1"></i> Upload Document</button>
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
        const radios = document.querySelectorAll('.doc-vis-radio');
        const wrapper = document.getElementById('docDeptWrapper');
        const select = document.getElementById('department_id');
        function toggleDepartment() {
            const isDept = document.getElementById('doc_vis_departmental').checked;
            wrapper.classList.toggle('d-none', !isDept);
            select.required = isDept;
            if (!isDept) select.value = '';
        }
        radios.forEach(r => r.addEventListener('change', toggleDepartment));
        toggleDepartment();
    })();
</script>
@endpush