@extends('admin.layout')
@section('title', isset($service) ? 'تعديل خدمة' : 'خدمة جديدة')
@section('header-title', isset($service) ? 'تعديل: '.$service->title : 'إضافة خدمة جديدة')
@section('header-actions')
    <a href="{{ route('admin.services.index') }}" class="header-btn header-btn-ghost">
        <i class="fa-solid fa-arrow-right"></i> العودة
    </a>
@endsection

@section('content')
<div class="card" style="max-width:720px;">
    <div class="card-body">
        <form action="{{ isset($service) ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST">
            @csrf
            @if(isset($service)) @method('PUT') @endif

            <div class="form-grid" style="gap:16px;">
                <div class="form-group">
                    <label>عنوان الخدمة <span class="req">*</span></label>
                    <input type="text" name="title" class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                        value="{{ old('title', $service->title ?? '') }}" required placeholder="تطوير مواقع الويب">
                    @error('title')<div class="invalid-msg">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label>الوصف</label>
                    <textarea name="description" class="form-control" rows="3"
                        placeholder="وصف الخدمة">{{ old('description', $service->description ?? '') }}</textarea>
                </div>

                <div class="form-group">
                    <label>الميزات (كل ميزة في سطر)</label>
                    <textarea name="features_raw" class="form-control" rows="5"
                        placeholder="مواقع تعريفية&#10;تحسين SEO&#10;تصميم متجاوب">{{ old('features_raw', is_array($service->features ?? null) ? implode("\n", $service->features) : '') }}</textarea>
                    <div class="form-hint">أدخل كل ميزة في سطر منفصل</div>
                </div>

                <div class="form-grid form-grid-2">
                    <div class="form-group">
                        <label>الأيقونة (emoji أو fa class)</label>
                        <input type="text" name="icon" class="form-control"
                            value="{{ old('icon', $service->icon ?? '') }}" placeholder="🌐">
                    </div>
                    <div class="form-group">
                        <label>اللون (اختياري)</label>
                        <input type="text" name="color" class="form-control" dir="ltr"
                            value="{{ old('color', $service->color ?? '') }}" placeholder="#6C63FF">
                    </div>
                </div>

                <div class="form-grid form-grid-2">
                    <div class="form-group">
                        <label>ترتيب العرض</label>
                        <input type="number" name="sort_order" class="form-control" min="0"
                            value="{{ old('sort_order', $service->sort_order ?? 0) }}">
                    </div>
                    <div class="form-group" style="justify-content:flex-end;padding-top:8px;">
                        <label class="form-check">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1"
                                {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
                            <span class="form-check-label">خدمة نشطة</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:fit-content;">
                    <i class="fa-solid fa-floppy-disk"></i>
                    {{ isset($service) ? 'حفظ التعديلات' : 'إنشاء الخدمة' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
