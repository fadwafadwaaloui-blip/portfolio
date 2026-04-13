@extends('admin.layout.layout')

@section('content')
<div class="container">
    <h1>إضافة تصنيف جديد</h1>

    <form action="{{ route('admin.category.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>اسم التصنيف</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-success">حفظ</button>
        <a href="{{ route('admin.category.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection