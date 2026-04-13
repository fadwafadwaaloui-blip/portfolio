@extends('layouts.app')

@section('content')
<div class="container">
    <h1>تفاصيل التصنيف</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>الاسم:</strong> {{ $category->name }}</p>
            <p><strong>Slug:</strong> {{ $category->slug }}</p>
            <p><strong>تاريخ الإنشاء:</strong> {{ $category->created_at->format('d/m/Y') }}</p>
        </div>
    </div>

    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-warning mt-3">تعديل</a>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary mt-3">رجوع</a>
</div>
@endsection