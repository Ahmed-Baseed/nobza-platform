@extends('admin.layout')
@section('title', isset($project) ? 'تعديل مشروع' : 'مشروع جديد')
@section('header-title', isset($project) ? 'تعديل: '.$project->title : 'إضافة مشروع جديد')
@section('header-actions')
    <a href="{{ route('admin.projects.index') }}" class="header-btn header-btn-ghost">
        <i class="fa-solid fa-arrow-right"></i> العودة
    </a>
@endsection

@section('content')
<form action="{{ isset($project) ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
      method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($project)) @method('PUT') @endif

    <div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start;">

        {{-- Main column --}}
        <div style="display:flex;flex-direction:column;gap:20px;">

            {{-- Basic info --}}
            <div class="card">
                <div class="card-header"><span class="card-title">معلومات المشروع</span></div>
                <div class="card-body">
                    <div class="form-grid" style="gap:16px;">
                        <div class="form-group">
                            <label>عنوان المشروع <span class="req">*</span></label>
                            <input type="text" name="title" class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                                value="{{ old('title', $project->title ?? '') }}" placeholder="اسم المشروع" required id="project-title">
                            @error('title')<div class="invalid-msg">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label>الرابط المختصر (Slug)</label>
                            <input type="text" name="slug" id="project-slug" class="form-control {{ $errors->has('slug') ? 'is-invalid' : '' }}"
                                value="{{ old('slug', $project->slug ?? '') }}" placeholder="my-project-name" dir="ltr">
                            <div class="form-hint">يُنشأ تلقائياً من العنوان إن تُرك فارغاً</div>
                            @error('slug')<div class="invalid-msg">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label>وصف مختصر</label>
                            <input type="text" name="short_description" class="form-control"
                                value="{{ old('short_description', $project->short_description ?? '') }}"
                                placeholder="وصف مختصر يظهر في البطاقة (حتى 200 حرف)" maxlength="500">
                        </div>

                        <div class="form-group">
                            <label>الوصف الكامل</label>
                            <textarea name="description" class="form-control" rows="8"
                                placeholder="وصف تفصيلي للمشروع...">{{ old('description', $project->description ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Featured image --}}
            <div class="card">
                <div class="card-header"><span class="card-title">الصورة الرئيسية</span></div>
                <div class="card-body">
                    @if(isset($project) && $project->featured_image)
                        <div style="margin-bottom:12px;">
                            <img src="{{ asset('storage/'.$project->featured_image) }}" alt=""
                                style="max-height:160px;border-radius:10px;border:1px solid var(--border);">
                            <div style="font-size:.75rem;color:var(--text-muted);margin-top:6px;">الصورة الحالية — سيتم استبدالها بالرفع</div>
                        </div>
                    @endif
                    <input type="file" name="featured_image" class="form-control" accept="image/*">
                    <div class="form-hint">الحد الأقصى: 4 ميجابايت — JPG, PNG, WebP</div>
                    @error('featured_image')<div class="invalid-msg">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Gallery --}}
            <div class="card">
                <div class="card-header"><span class="card-title">معرض الصور</span></div>
                <div class="card-body">
                    @if(isset($project) && $project->gallery)
                        <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
                            @foreach($project->gallery as $i => $path)
                            <div style="position:relative;">
                                <img src="{{ asset('storage/'.$path) }}" alt=""
                                    style="width:90px;height:70px;object-fit:cover;border-radius:8px;border:1px solid var(--border);">
                                <label style="position:absolute;top:3px;right:3px;cursor:pointer;" title="حذف هذه الصورة">
                                    <input type="checkbox" name="gallery_remove[]" value="{{ $path }}"
                                        style="accent-color:var(--accent);">
                                </label>
                            </div>
                            @endforeach
                        </div>
                        <div style="font-size:.75rem;color:var(--text-muted);margin-bottom:10px;">ضع علامة على الصور لحذفها</div>
                    @endif
                    <input type="file" name="gallery[]" class="form-control" accept="image/*" multiple>
                    <div class="form-hint">يمكنك رفع عدة صور معاً</div>
                </div>
            </div>
        </div>

        {{-- Sidebar column --}}
        <div style="display:flex;flex-direction:column;gap:20px;">

            {{-- Publish settings --}}
            <div class="card">
                <div class="card-header"><span class="card-title">حالة النشر</span></div>
                <div class="card-body" style="display:flex;flex-direction:column;gap:14px;">
                    <div class="form-group">
                        <label>الحالة <span class="req">*</span></label>
                        <select name="status" class="form-control">
                            <option value="draft"     {{ old('status', $project->status ?? 'draft') === 'draft'     ? 'selected' : '' }}>📝 مسودة</option>
                            <option value="published" {{ old('status', $project->status ?? 'draft') === 'published' ? 'selected' : '' }}>✅ منشور</option>
                        </select>
                    </div>

                    <label class="form-check">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1"
                            {{ old('is_featured', $project->is_featured ?? false) ? 'checked' : '' }}>
                        <span class="form-check-label">⭐ مشروع مميز</span>
                    </label>

                    <div class="form-group">
                        <label>ترتيب العرض</label>
                        <input type="number" name="sort_order" class="form-control" min="0"
                            value="{{ old('sort_order', $project->sort_order ?? 0) }}">
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                        <i class="fa-solid fa-floppy-disk"></i>
                        {{ isset($project) ? 'حفظ التعديلات' : 'إنشاء المشروع' }}
                    </button>
                </div>
            </div>

            {{-- Category & Tech --}}
            <div class="card">
                <div class="card-header"><span class="card-title">التصنيف والتقنيات</span></div>
                <div class="card-body" style="display:flex;flex-direction:column;gap:14px;">
                    <div class="form-group">
                        <label>الفئة</label>
                        <select name="category_id" class="form-control">
                            <option value="">— بدون فئة —</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('category_id', $project->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-msg">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label>التقنيات المستخدمة</label>
                        <input type="text" name="technologies" class="form-control" dir="ltr"
                            value="{{ old('technologies', is_array($project->technologies ?? null) ? implode(', ', $project->technologies) : '') }}"
                            placeholder="Laravel, Vue.js, MySQL">
                        <div class="form-hint">افصل بين التقنيات بفاصلة</div>
                    </div>

                    <div class="form-group">
                        <label>رابط المشروع الخارجي</label>
                        <input type="url" name="external_url" class="form-control" dir="ltr"
                            value="{{ old('external_url', $project->external_url ?? '') }}"
                            placeholder="https://example.com">
                        @error('external_url')<div class="invalid-msg">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
// Auto-generate slug from title
const titleInput = document.getElementById('project-title');
const slugInput  = document.getElementById('project-slug');
let slugEdited = slugInput.value.length > 0;

slugInput.addEventListener('input', () => { slugEdited = true; });

titleInput.addEventListener('input', () => {
    if (slugEdited) return;
    slugInput.value = titleInput.value
        .toLowerCase()
        .trim()
        .replace(/[^\w\s\u0600-\u06FF-]/g, '')
        .replace(/[\s_]+/g, '-');
});
</script>
@endpush
