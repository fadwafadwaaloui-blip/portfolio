@extends('admin.layout.layout')
@section('page_title', 'Categories')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-0">Categories</h2>
            <p class="text-muted small mt-1">Organize your portfolio projects into segments</p>
        </div>
        <a href="{{ route('admin.category.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> New Category
        </a>
    </div>

    {{-- Success Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Category Name</th>
                            <th>Slug</th>
                            <th>Projects</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                        @php $projectCount = $category->products()->count(); @endphp
                        <tr>
                            <td><span class="text-muted small">#{{ str_pad($category->id, 3, '0', STR_PAD_LEFT) }}</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold"
                                         style="width:36px;height:36px;font-size:14px;">
                                        {{ strtoupper(substr($category->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="fw-semibold mb-0">{{ $category->name }}</p>
                                        <small class="text-muted">{{ $projectCount }} projects</small>
                                    </div>
                                </div>
                            </td>
                            <td><code>/{{ $category->slug }}</code></td>
                            <td><span class="badge bg-primary">{{ $projectCount }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.category.edit', $category->id) }}"
                                   class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.category.destroy', $category->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete {{ $category->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-tag fs-1 text-muted d-block mb-3"></i>
                                <h5 class="text-muted">No categories yet</h5>
                                <p class="text-muted small">Create a category to start organizing your projects.</p>
                                <a href="{{ route('admin.category.create') }}" class="btn btn-primary mt-2">
                                    <i class="bi bi-plus-lg me-1"></i> Create First Category
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-4 d-flex justify-content-center">
        {{ $categories->links() }}
    </div>

</div>
@endsection