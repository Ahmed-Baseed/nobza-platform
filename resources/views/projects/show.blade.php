<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $project->title }} — {{ $settings['site_title'] ?? 'محفظة أعمال' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        :root {
            --primary:#6C63FF; --bg:#0D0D1A; --bg2:#12122B; --card:#161630;
            --border:rgba(108,99,255,.18); --text:#E8E8FF; --text-muted:#9898BB;
            --font:'Cairo', sans-serif; --radius:14px;
        }
        body { font-family:var(--font); background:var(--bg); color:var(--text); line-height:1.7; }
        .container { max-width:1100px; margin:0 auto; padding:0 24px; }
        
        /* Navbar */
        .navbar { height:72px; display:flex; align-items:center; border-bottom:1px solid var(--border); background:rgba(13,13,26,.8); backdrop-filter:blur(10px); position:sticky; top:0; z-index:100; }
        .nav-logo { display:flex; align-items:center; gap:10px; text-decoration:none; color:var(--text); font-weight:800; font-size:1.2rem; }
        .nav-logo-icon { width:32px; height:32px; background:linear-gradient(135deg,var(--primary),#FF6584); border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:.8rem; }
        
        /* Content */
        .page-header { padding:60px 0 40px; text-align:center; }
        .project-category { display:inline-block; padding:4px 16px; background:rgba(108,99,255,.12); border:1px solid var(--border); border-radius:30px; color:var(--primary); font-size:.85rem; font-weight:700; margin-bottom:16px; }
        .project-title { font-size: clamp(2rem, 5vw, 3rem); font-weight:900; line-height:1.2; margin-bottom:20px; }
        
        .main-grid { display:grid; grid-template-columns: 1.8fr 1fr; gap:40px; margin-top:40px; }
        
        .project-main-img { width:100%; border-radius:var(--radius); border:1px solid var(--border); box-shadow:0 20px 50px rgba(0,0,0,.3); margin-bottom:30px; }
        
        .section-title { font-size:1.3rem; font-weight:800; margin-bottom:16px; display:flex; align-items:center; gap:10px; }
        .section-title::after { content:''; flex:1; height:1px; background:var(--border); }
        
        .project-description { font-size:1.05rem; color:var(--text-muted); white-space:pre-wrap; margin-bottom:40px; }
        
        /* Sidebar */
        .sidebar { position:sticky; top:100px; }
        .info-card { background:var(--card); border:1px solid var(--border); border-radius:var(--radius); padding:24px; margin-bottom:24px; }
        .info-item { margin-bottom:20px; }
        .info-label { font-size:.75rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:1px; margin-bottom:4px; }
        .info-value { font-size:1rem; font-weight:700; color:var(--text); }
        
        .tech-tags { display:flex; flex-wrap:wrap; gap:8px; margin-top:10px; }
        .tech-tag { padding:4px 12px; background:rgba(255,255,255,.05); border:1px solid var(--border); border-radius:6px; font-size:.8rem; font-weight:600; color:var(--text-muted); }
        
        /* Gallery */
        .gallery-grid { display:grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap:16px; margin-top:40px; }
        .gallery-item { border-radius:var(--radius); overflow:hidden; border:1px solid var(--border); cursor:pointer; transition:all .3s ease; }
        .gallery-item:hover { transform:scale(1.02); border-color:var(--primary); }
        .gallery-img { width:100%; height:160px; object-fit:cover; display:block; }
        
        /* Related */
        .related-section { padding:80px 0; border-top:1px solid var(--border); margin-top:60px; }
        .related-grid { display:grid; grid-template-columns: repeat(3, 1fr); gap:24px; margin-top:30px; }
        .related-card { background:var(--card); border:1px solid var(--border); border-radius:var(--radius); overflow:hidden; text-decoration:none; color:inherit; transition:all .3s ease; }
        .related-card:hover { transform:translateY(-5px); border-color:var(--primary); }
        .related-thumb { height:160px; background:var(--bg2); display:flex; align-items:center; justify-content:center; font-size:3rem; }
        .related-info { padding:20px; }
        .related-title { font-weight:800; font-size:1rem; margin-bottom:6px; }
        .related-cat { font-size:.75rem; color:var(--primary); font-weight:700; }
        
        .btn-back { display:inline-flex; align-items:center; gap:8px; color:var(--text-muted); text-decoration:none; font-weight:600; margin-bottom:30px; transition:color .2s; }
        .btn-back:hover { color:var(--primary); }

        @media (max-width: 768px) {
            .main-grid { grid-template-columns: 1fr; }
            .related-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container" style="display:flex; justify-content:space-between; width:100%;">
        <a href="{{ route('home') }}" class="nav-logo">
            <div class="nav-logo-icon">✦</div>
            <span>{{ $settings['hero_title'] ?? 'أحمد العمري' }}</span>
        </a>
        <a href="{{ route('home') }}" class="btn-back" style="margin-bottom:0;"><i class="fa-solid fa-arrow-left"></i> العودة للرئيسية</a>
    </div>
</nav>

<main class="container">
    <div class="page-header">
        @if($project->category)
            <div class="project-category">{{ $project->category->name }}</div>
        @endif
        <h1 class="project-title">{{ $project->title }}</h1>
        <p style="color:var(--text-muted); font-size:1.1rem; max-width:700px; margin:0 auto;">{{ $project->short_description }}</p>
    </div>

    <div class="main-grid">
        <div class="content">
            @if($project->featured_image)
                <img src="{{ asset('storage/'.$project->featured_image) }}" alt="{{ $project->title }}" class="project-main-img">
            @else
                <div class="project-main-img" style="height:400px; background:linear-gradient(135deg,var(--bg2),var(--card)); display:flex; align-items:center; justify-content:center; font-size:6rem;">🚀</div>
            @endif

            <h2 class="section-title">عن المشروع</h2>
            <div class="project-description">{{ $project->description }}</div>

            @if($project->gallery && count($project->gallery) > 0)
                <h2 class="section-title">معرض الصور</h2>
                <div class="gallery-grid">
                    @foreach($project->gallery as $img)
                        <div class="gallery-item">
                            <img src="{{ asset('storage/'.$img) }}" alt="Gallery image" class="gallery-img">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="sidebar">
            <div class="info-card">
                <div class="info-item">
                    <div class="info-label">التاريخ</div>
                    <div class="info-value">{{ $project->published_at ? $project->published_at->format('Y / m / d') : $project->created_at->format('Y / m / d') }}</div>
                </div>
                
                @if($project->category)
                <div class="info-item">
                    <div class="info-label">الفئة</div>
                    <div class="info-value">{{ $project->category->name }}</div>
                </div>
                @endif

                @if(!empty($project->technologies))
                <div class="info-item">
                    <div class="info-label">التقنيات</div>
                    <div class="tech-tags">
                        @foreach($project->technologies as $tech)
                            <span class="tech-tag">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($project->external_url)
                <a href="{{ $project->external_url }}" target="_blank" class="btn" style="background:var(--primary); color:white; width:100%; justify-content:center; margin-top:10px;">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> عرض المشروع المباشر
                </a>
                @endif
            </div>

            <div class="info-card" style="background:linear-gradient(135deg, rgba(108,99,255,.1), rgba(255,101,132,.1)); border-color:var(--primary);">
                <h3 style="font-size:1.1rem; font-weight:800; margin-bottom:12px;">أعجبك المشروع؟</h3>
                <p style="font-size:.85rem; color:var(--text-muted); margin-bottom:20px;">دعنا نتحدث عن كيف يمكنني مساعدتك في مشروعك القادم.</p>
                <a href="{{ route('home') }}#contact" class="btn" style="background:white; color:var(--bg); width:100%; justify-content:center;">
                    <i class="fa-solid fa-paper-plane"></i> تواصل معي الآن
                </a>
            </div>
        </div>
    </div>

    @if($related->count() > 0)
    <div class="related-section">
        <h2 class="section-title">مشاريع مشابهة</h2>
        <div class="related-grid">
            @foreach($related as $rel)
            <a href="{{ route('projects.show', $rel->slug) }}" class="related-card">
                <div class="related-thumb" style="background: {{ $rel->featured_image ? 'none' : 'linear-gradient(135deg,#1a1a4e,#2d2d8e)' }}">
                    @if($rel->featured_image)
                        <img src="{{ asset('storage/'.$rel->featured_image) }}" alt="" style="width:100%; height:100%; object-fit:cover;">
                    @else
                        📁
                    @endif
                </div>
                <div class="related-info">
                    <div class="related-cat">{{ $rel->category?->name }}</div>
                    <div class="related-title">{{ $rel->title }}</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</main>

<footer style="padding:40px 0; border-top:1px solid var(--border); text-align:center; color:var(--text-muted); font-size:.85rem; margin-top:40px;">
    <div class="container">
        © {{ date('Y') }} {{ $settings['hero_title'] ?? 'أحمد العمري' }}. جميع الحقوق محفوظة.
    </div>
</footer>

<script>
    // Simple lightbox logic if needed later
</script>
</body>
</html>
