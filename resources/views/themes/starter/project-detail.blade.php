<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    @include('themes.starter.partials.head')
    <style>
        .project-detail-hero { padding: 120px 0 60px; text-align: center; }
        .project-gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 40px; }
        .gallery-img { width: 100%; border-radius: var(--radius-lg); border: 1px solid var(--border); transition: var(--transition); }
        .gallery-img:hover { transform: scale(1.02); border-color: var(--primary-light); }
        .project-content { max-width: 800px; margin: 0 auto; color: var(--text-light); font-size: 1.1rem; line-height: 1.8; }
        .project-meta { display: flex; flex-wrap: wrap; gap: 24px; justify-content: center; margin: 30px 0; padding: 20px; background: var(--card); border-radius: var(--radius-md); border: 1px solid var(--border); }
        .meta-item { display: flex; flex-direction: column; align-items: center; }
        .meta-label { font-size: 0.8rem; color: var(--text-muted); }
        .meta-value { font-weight: 700; color: var(--text); }
    </style>
</head>
<body>

@include('themes.starter.partials.navbar')

<div class="container">
    <div class="project-detail-hero reveal">
        <div class="section-badge">{{ $project->category?->name ?? 'مشروع' }}</div>
        <h1 class="section-title">{{ $project->title }}</h1>
        <p class="section-desc" style="margin: 0 auto;">{{ $project->short_description }}</p>
        
        <div class="project-meta">
            @if($project->published_at)
            <div class="meta-item">
                <span class="meta-label">تاريخ النشر</span>
                <span class="meta-value">{{ $project->published_at->format('d/m/Y') }}</span>
            </div>
            @endif
            @if($project->external_url)
            <div class="meta-item">
                <span class="meta-label">رابط المشروع</span>
                <span class="meta-value"><a href="{{ $project->external_url }}" target="_blank" class="text-primary-light">زيارة الموقع</a></span>
            </div>
            @endif
            <div class="meta-item">
                <span class="meta-label">العميل</span>
                <span class="meta-value">{{ $tenant->name }}</span>
            </div>
        </div>
    </div>

    @if($project->featured_image)
    <div class="reveal reveal-delay-1">
        <img src="{{ asset('storage/'.$project->featured_image) }}" alt="{{ $project->title }}" style="width: 100%; border-radius: var(--radius-xl); box-shadow: var(--shadow-lg);">
    </div>
    @endif

    <div class="project-content reveal reveal-delay-2" style="margin-top: 60px;">
        {!! $project->description !!}
        
        @if($project->technologies)
        <div style="margin-top: 40px;">
            <p style="font-weight: 700; margin-bottom: 12px;">التقنيات المستخدمة:</p>
            <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                @foreach($project->technologies as $tech)
                    <span class="project-tag" style="font-size: 0.9rem; padding: 6px 16px;">{{ $tech }}</span>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    @if($project->gallery)
    <div class="project-gallery reveal reveal-delay-3">
        @foreach($project->gallery as $image)
            <img src="{{ asset('storage/'.$image) }}" alt="Gallery" class="gallery-img">
        @endforeach
    </div>
    @endif

    <div style="text-align: center; margin: 80px 0;">
        <a href="{{ route('portfolio.index', $tenant->slug) }}#portfolio" class="btn btn-outline">
            <i class="fa-solid fa-arrow-right"></i> العودة للمشاريع
        </a>
    </div>
</div>

@include('themes.starter.partials.footer')
@include('themes.starter.partials.scripts')

</body>
</html>
