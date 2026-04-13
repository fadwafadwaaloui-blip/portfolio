@extends('admin.layout.layout')

@section('content')
<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold text-dark mb-0">
            <i class="bi bi-plus-circle me-2 text-primary"></i> إضافة منتج جديد
        </h1>
        <a href="{{ route('admin.product.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-right me-1"></i> رجوع
        </a>
    </div>

    {{-- Form Card --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('admin.product.store') }}" method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="row g-4">

                    {{-- Nom du produit --}}
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">
                            اسم المنتج <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="أدخل اسم المنتج">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- selectbox --}}
                    <div class="mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <label for="">Choose </label>
                            </div>
                            <div class="col-md-9">
                                <select name="category_id" class="form-select" aria-label="Default select example">
                                    <option selected disabled>Open this select menu</option>

                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach

                                </select>
                                @error('category_id')
                                <div class="alert alert-danger py-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Prix --}}
                    <div class="col-md-6">
                        <label for="price" class="form-label fw-semibold">
                            السعر (د.ت) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-tag"></i>
                            </span>
                            <input type="number"
                                   id="price"
                                   name="price"
                                   step="0.01"
                                   min="0"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price') }}"
                                   placeholder="0.00">
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Stock --}}
                    <div class="col-md-6">
                        <label for="stock" class="form-label fw-semibold">
                            الكمية في المخزون <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-boxes"></i>
                            </span>
                            <input type="number"
                                   id="stock"
                                   name="stock"
                                   min="0"
                                   class="form-control @error('stock') is-invalid @enderror"
                                   value="{{ old('stock', 0) }}">
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">الوصف</label>
                        <textarea id="description"
                                  name="description"
                                  rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="أدخل وصف المنتج...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Image --}}
                    <div class="col-12">
                        <label for="image" class="form-label fw-semibold">صورة المنتج</label>
                        <input type="file"
                               id="image"
                               name="image"
                               accept="image/*"
                               class="form-control @error('image') is-invalid @enderror"
                               onchange="previewImage(event)">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        {{-- Aperçu de l'image --}}
                        <div class="mt-3" id="imagePreviewContainer" style="display:none;">
                            <p class="text-muted small mb-1">معاينة الصورة:</p>
                            <img id="imagePreview" src="#" alt="معاينة"
                                 class="rounded border"
                                 style="max-height:180px; object-fit:cover;">
                        </div>
                    </div>

                </div>

                {{-- Buttons --}}
                <div class="d-flex gap-2 mt-4 pt-3 border-top">
                    <button type="submit" class="btn btn-primary px-5">
                        <i class="bi bi-save me-1"></i> حفظ المنتج
                    </button>
                    <a href="{{ route('admin.product.index') }}" class="btn btn-outline-secondary px-4">
                        إلغاء
                    </a>
                </div>

            </form>
        </div>
    </div>

</div>

{{-- Script aperçu image --}}
<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').src = e.target.result;
                document.getElementById('imagePreviewContainer').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
