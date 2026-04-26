@extends('admin.layout')
@section('title', isset($category) ? 'تعديل فئة' : 'فئة جديدة')
@section('header-title', isset($category) ? 'تعديل: '.$category->name : 'إضافة فئة جديدة')
@section('header-actions')
    <a href="{{ route('admin.categories.index') }}" class="header-btn header-btn-ghost">
        <i class="fa-solid fa-arrow-right"></i> العودة
    </a>
@endsection

@section('content')
<div class="card" style="max-width:680px;">
    <div class="card-body">
        <form action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST">
            @csrf
            @if(isset($category)) @method('PUT') @endif

            <div class="form-grid" style="gap:16px;">
                <div class="form-group">
                    <label>اسم الفئة <span class="req">*</span></label>
                    <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                        value="{{ old('name', $category->name ?? '') }}" required placeholder="مواقع ويب">
                    @error('name')<div class="invalid-msg">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label>الرابط (Slug)</label>
                    <input type="text" name="slug" class="form-control" dir="ltr"
                        value="{{ old('slug', $category->slug ?? '') }}" placeholder="web-sites">
                    <div class="form-hint">يُنشأ تلقائياً إن تُرك فارغاً</div>
                    @error('slug')<div class="invalid-msg">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label>الوصف</label>
                    <textarea name="description" class="form-control" rows="3"
                        placeholder="وصف اختياري للفئة">{{ old('description', $category->description ?? '') }}</textarea>
                </div>

                <div class="form-group">
                    <label>ترتيب العرض</label>
                    <input type="number" name="sort_order" class="form-control" min="0"
                        value="{{ old('sort_order', $category->sort_order ?? 0) }}">
                </div>

                <label class="form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1"
                        {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>
                    <span class="form-check-label">فئة نشطة</span>
                </label>

                <button type="submit" class="btn btn-primary" style="width:fit-content;">
                    <i class="fa-solid fa-floppy-disk"></i>
                    {{ isset($category) ? 'حفظ التعديلات' : 'إنشاء الفئة' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
