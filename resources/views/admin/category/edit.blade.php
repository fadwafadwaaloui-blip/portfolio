@extends('layouts.app')

@section('content')
<div class="container">
    <h1>تعديل التصنيف</h1>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>اسم التصنيف</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $category->name) }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-warning">تحديث</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection