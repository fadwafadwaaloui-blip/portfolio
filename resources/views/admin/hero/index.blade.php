@extends('admin.layout.layout')
@section('page_title', 'Hero Section')

@section('content')
<div>

    @if(!$hero)
    <div class="alert alert-warning d-flex align-items-center gap-2 mb-4">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <div>
            <strong>Hero Section Not Configured</strong><br>
            <small>Fill the form below to activate it.</small>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-image me-2 text-primary"></i>Create Hero Section</h5>
            <form action="{{ route('admin.hero.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Title *</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Subtitle</label>
                    <input type="text" name="subtitle" class="form-control">
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Button Text</label>
                        <input type="text" name="btn_text" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Button URL</label>
                        <input type="text" name="btn_url" class="form-control">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Hero Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Create Hero Section
                </button>
            </form>
        </div>
    </div>

    @else
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Hero Section</h2>
            <p class="text-muted small mt-1">Your landing page hero configuration</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success">Live</span>
            <a href="{{ route('admin.hero.edit', $hero->id) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-pencil me-1"></i> Edit Settings
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold">Active Configuration</div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <tbody>
                            <tr><th class="ps-4 text-muted" style="width:30%">TITLE</th><td>{{ $hero->title }}</td></tr>
                            <tr><th class="ps-4 text-muted">SLOGAN</th><td>{{ $hero->slogan ?: '—' }}</td></tr>
                            <tr><th class="ps-4 text-muted">BUTTON TEXT</th><td>{{ $hero->btn_content ?: '—' }}</td></tr>
                            <tr><th class="ps-4 text-muted">BUTTON URL</th><td>{{ $hero->btn_link ?: '—' }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold">Hero Image</div>
                <div class="card-body text-center">
                    @if($hero->image)
                        <img src="{{ asset('storage/' . $hero->image) }}" class="img-fluid rounded" alt="Hero Image">
                    @else
                        <p class="text-muted small">No image uploaded</p>
                        <a href="{{ route('admin.hero.edit', $hero->id) }}" class="btn btn-sm btn-outline-primary">Add Image</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection