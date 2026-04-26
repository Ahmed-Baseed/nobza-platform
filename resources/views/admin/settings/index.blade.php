@extends('admin.layout')
@section('title','إعدادات الموقع')
@section('header-title','إعدادات الموقع')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- Tabs --}}
    <div style="display:flex;gap:8px;margin-bottom:24px;flex-wrap:wrap;" role="tablist">
        @foreach(['general'=>'عام','contact'=>'التواصل','social'=>'السوشيال','media'=>'الميديا','seo'=>'SEO'] as $tab => $label)
            <button type="button" class="btn tab-btn {{ $loop->first ? 'btn-primary active' : 'btn-ghost' }}"
                    data-tab="{{ $tab }}" onclick="switchTab(this,'{{ $tab }}')" role="tab">
                {{ $label }}
            </button>
        @endforeach
    </div>

    {{-- General Tab --}}
    <div class="tab-pane" id="tab-general">
        <div class="card">
            <div class="card-header"><span class="card-title">الإعدادات العامة</span></div>
            <div class="card-body">
                <div class="form-grid form-grid-2" style="gap:16px;">
                    <div class="form-group">
                        <label>عنوان الموقع</label>
                        <input type="text" name="site_title" class="form-control"
                            value="{{ old('site_title', $settings['site_title'] ?? '') }}"
                            placeholder="أحمد العمري | مطور ويب">
                    </div>
                    <div class="form-group">
                        <label>الشعار النصي (Tagline)</label>
                        <input type="text" name="site_tagline" class="form-control"
                            value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}"
                            placeholder="مطور ومصمم إبداعي">
                    </div>
                    <div class="form-group" style="grid-column:span 2;">
                        <label>عنوان قسم الهيرو</label>
                        <input type="text" name="hero_title" class="form-control"
                            value="{{ old('hero_title', $settings['hero_title'] ?? '') }}"
                            placeholder="أحمد العمري">
                    </div>
                    <div class="form-group" style="grid-column:span 2;">
                        <label>التعريف الثانوي (Hero Subtitle)</label>
                        <input type="text" name="hero_subtitle" class="form-control"
                            value="{{ old('hero_subtitle', $settings['hero_subtitle'] ?? '') }}"
                            placeholder="مطور ويب | مصمم UI/UX | خبير تقني">
                    </div>
                    <div class="form-group" style="grid-column:span 2;">
                        <label>نص التعريف (Hero Intro)</label>
                        <textarea name="hero_intro" class="form-control" rows="3"
                            placeholder="أبني تجارب رقمية استثنائية...">{{ old('hero_intro', $settings['hero_intro'] ?? '') }}</textarea>
                    </div>
                    <div class="form-group" style="grid-column:span 2;">
                        <label>نص قسم "عني" (الفقرة الأولى)</label>
                        <textarea name="about_text" class="form-control" rows="4"
                            placeholder="نص عن نفسك...">{{ old('about_text', $settings['about_text'] ?? '') }}</textarea>
                    </div>
                    <div class="form-group" style="grid-column:span 2;">
                        <label>نص قسم "عني" (الفقرة الثانية)</label>
                        <textarea name="about_text_2" class="form-control" rows="4">{{ old('about_text_2', $settings['about_text_2'] ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Contact Tab --}}
    <div class="tab-pane" id="tab-contact" style="display:none;">
        <div class="card">
            <div class="card-header"><span class="card-title">معلومات التواصل</span></div>
            <div class="card-body">
                <div class="form-grid form-grid-2" style="gap:16px;">
                    <div class="form-group">
                        <label>رقم واتساب</label>
                        <input type="text" name="whatsapp_number" class="form-control" dir="ltr"
                            value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '') }}"
                            placeholder="966500000000">
                        <div class="form-hint">أدخل الرقم بدون + مثال: 966501234567</div>
                    </div>
                    <div class="form-group">
                        <label>البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control" dir="ltr"
                            value="{{ old('email', $settings['email'] ?? '') }}"
                            placeholder="ahmed@example.com">
                    </div>
                    <div class="form-group">
                        <label>الموقع الجغرافي</label>
                        <input type="text" name="location" class="form-control"
                            value="{{ old('location', $settings['location'] ?? '') }}"
                            placeholder="المملكة العربية السعودية، الرياض">
                    </div>
                    <div class="form-group">
                        <label>أوقات العمل</label>
                        <input type="text" name="working_hours" class="form-control"
                            value="{{ old('working_hours', $settings['working_hours'] ?? '') }}"
                            placeholder="السبت – الخميس، 9ص – 10م">
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Social Tab --}}
    <div class="tab-pane" id="tab-social" style="display:none;">
        <div class="card">
            <div class="card-header"><span class="card-title">روابط التواصل الاجتماعي</span></div>
            <div class="card-body">
                <div class="form-grid form-grid-2" style="gap:16px;">
                    @foreach(['twitter_url'=>'تويتر/X','linkedin_url'=>'لينكدإن','github_url'=>'جيتهاب','behance_url'=>'بيهانس','instagram_url'=>'انستغرام'] as $key => $label)
                    <div class="form-group">
                        <label>{{ $label }}</label>
                        <input type="url" name="{{ $key }}" class="form-control" dir="ltr"
                            value="{{ old($key, $settings[$key] ?? '') }}"
                            placeholder="https://">
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Media Tab --}}
    <div class="tab-pane" id="tab-media" style="display:none;">
        <div class="card">
            <div class="card-header"><span class="card-title">الشعار والفافيكون</span></div>
            <div class="card-body">
                <div class="form-grid form-grid-2" style="gap:20px;">
                    <div class="form-group">
                        <label>الشعار (Logo)</label>
                        @if(!empty($settings['logo']))
                            <img src="{{ asset('storage/'.$settings['logo']) }}" alt="Logo"
                                style="max-height:60px;margin-bottom:10px;display:block;">
                        @endif
                        <input type="file" name="logo" class="form-control" accept="image/*">
                        <div class="form-hint">PNG أو SVG شفاف، الحد الأقصى 2MB</div>
                    </div>
                    <div class="form-group">
                        <label>الفافيكون (Favicon)</label>
                        @if(!empty($settings['favicon']))
                            <img src="{{ asset('storage/'.$settings['favicon']) }}" alt="Favicon"
                                style="max-height:32px;margin-bottom:10px;display:block;">
                        @endif
                        <input type="file" name="favicon" class="form-control" accept="image/*">
                        <div class="form-hint">ICO أو PNG 32×32، الحد الأقصى 512KB</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SEO Tab --}}
    <div class="tab-pane" id="tab-seo" style="display:none;">
        <div class="card">
            <div class="card-header"><span class="card-title">إعدادات SEO</span></div>
            <div class="card-body">
                <div class="form-grid" style="gap:16px;">
                    <div class="form-group">
                        <label>عنوان Meta</label>
                        <input type="text" name="meta_title" class="form-control"
                            value="{{ old('meta_title', $settings['meta_title'] ?? '') }}"
                            placeholder="أحمد العمري - مطور ويب محترف">
                        <div class="form-hint">مثالي: 50-60 حرف</div>
                    </div>
                    <div class="form-group">
                        <label>وصف Meta</label>
                        <textarea name="meta_description" class="form-control" rows="3"
                            placeholder="وصف يظهر في نتائج البحث...">{{ old('meta_description', $settings['meta_description'] ?? '') }}</textarea>
                        <div class="form-hint">مثالي: 150-160 حرف</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top:20px;">
        <button type="submit" class="btn btn-primary" style="padding:12px 32px;font-size:1rem;">
            <i class="fa-solid fa-floppy-disk"></i>
            حفظ جميع الإعدادات
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
function switchTab(btn, tabId) {
    document.querySelectorAll('.tab-pane').forEach(p => p.style.display = 'none');
    document.querySelectorAll('.tab-btn').forEach(b => {
        b.classList.remove('btn-primary','active');
        b.classList.add('btn-ghost');
    });
    document.getElementById('tab-' + tabId).style.display = 'block';
    btn.classList.add('btn-primary','active');
    btn.classList.remove('btn-ghost');
}
</script>
@endpush
