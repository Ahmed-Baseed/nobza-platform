<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="{{ $site->meta_description ?? 'محفظة أعمال احترافية - مطور ومصمم إبداعي متخصص في بناء تجارب رقمية استثنائية' }}">
<meta name="keywords" content="{{ $site->meta_keywords ?? 'مطور ويب, مصمم, محفظة أعمال, تطوير مواقع' }}">
<meta name="robots" content="index, follow">
<meta property="og:title" content="{{ $site->meta_title ?? $site->hero_title ?? $tenant->name }}">
<meta property="og:description" content="{{ $site->meta_description ?? '' }}">
<title>{{ $site->meta_title ?? $site->hero_title ?? $tenant->name }} | {{ $site->site_tagline ?? 'مطور ومصمم إبداعي' }}</title>

@if($site->favicon)
    <link rel="icon" href="{{ asset('storage/'.$site->favicon) }}" type="image/x-icon">
@endif

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    :root {
        --primary:#6C63FF; --primary-dark:#5a52d5; --primary-light:#8b85ff;
        --accent:#FF6584; --accent2:#43E97B; --gold:#F7C948;
        --bg:#0D0D1A; --bg2:#12122B; --bg3:#1A1A35; --card:#161630; --card-hover:#1E1E3D;
        --border:rgba(108,99,255,.18); --text:#E8E8FF; --text-muted:#9898BB; --text-light:#C0C0DD;
        --shadow-sm:0 2px 12px rgba(108,99,255,.10); --shadow-md:0 8px 32px rgba(108,99,255,.18);
        --shadow-lg:0 20px 60px rgba(108,99,255,.25); --shadow-glow:0 0 40px rgba(108,99,255,.35);
        --radius-sm:8px; --radius-md:14px; --radius-lg:20px; --radius-xl:28px; --radius-full:9999px;
        --transition:all .3s cubic-bezier(.4,0,.2,1);
        --font:'Cairo','Tajawal',sans-serif; --nav-height:72px;
    }
    html { scroll-behavior:smooth; }
    body { font-family:var(--font); background:var(--bg); color:var(--text); line-height:1.7; overflow-x:hidden; }
    ::selection { background:var(--primary); color:white; }
    ::-webkit-scrollbar { width:6px; }
    ::-webkit-scrollbar-track { background:var(--bg2); }
    ::-webkit-scrollbar-thumb { background:var(--primary); border-radius:3px; }

    .container { max-width:1200px; margin:0 auto; padding:0 24px; }
    .section { padding:100px 0; }
    .section-badge { display:inline-flex; align-items:center; gap:8px; background:rgba(108,99,255,.12); border:1px solid rgba(108,99,255,.3); color:var(--primary-light); padding:6px 18px; border-radius:var(--radius-full); font-size:.82rem; font-weight:600; margin-bottom:16px; }
    .section-title { font-size:clamp(1.9rem,4vw,2.8rem); font-weight:800; line-height:1.25; margin-bottom:16px; }
    .gradient-text { background:linear-gradient(135deg,var(--primary-light) 0%,var(--accent) 100%); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
    .section-desc { color:var(--text-muted); font-size:1.05rem; max-width:560px; margin-bottom:56px; line-height:1.9; }

    .btn { display:inline-flex; align-items:center; gap:10px; padding:14px 32px; border-radius:var(--radius-full); font-family:var(--font); font-size:.95rem; font-weight:700; cursor:pointer; border:none; text-decoration:none; transition:var(--transition); position:relative; overflow:hidden; }
    .btn::before { content:''; position:absolute; inset:0; background:rgba(255,255,255,.08); opacity:0; transition:var(--transition); }
    .btn:hover::before { opacity:1; }
    .btn-primary { background:linear-gradient(135deg,var(--primary),var(--primary-dark)); color:white; box-shadow:0 4px 20px rgba(108,99,255,.45); }
    .btn-primary:hover { transform:translateY(-2px); box-shadow:0 8px 30px rgba(108,99,255,.55); }
    .btn-outline { background:transparent; color:var(--primary-light); border:1.5px solid rgba(108,99,255,.5); }
    .btn-outline:hover { background:rgba(108,99,255,.1); border-color:var(--primary-light); transform:translateY(-2px); }
    .btn-ghost { background:rgba(255,255,255,.05); color:var(--text); border:1px solid var(--border); }
    .btn-ghost:hover { background:rgba(255,255,255,.1); transform:translateY(-2px); }

    /* Background */
    .bg-animated { position:fixed; inset:0; z-index:0; pointer-events:none; overflow:hidden; }
    .bg-orb { position:absolute; border-radius:50%; filter:blur(80px); opacity:.18; animation:orbFloat 12s ease-in-out infinite; }
    .bg-orb-1 { width:600px; height:600px; background:radial-gradient(circle,#6C63FF,transparent); top:-200px; right:-200px; animation-delay:0s; }
    .bg-orb-2 { width:500px; height:500px; background:radial-gradient(circle,#FF6584,transparent); bottom:-150px; left:-150px; animation-delay:-4s; }
    .bg-orb-3 { width:350px; height:350px; background:radial-gradient(circle,#43E97B,transparent); top:40%; left:40%; animation-delay:-8s; }
    @keyframes orbFloat { 0%,100% { transform:translate(0,0) scale(1); } 33% { transform:translate(30px,-20px) scale(1.05); } 66% { transform:translate(-20px,30px) scale(.95); } }

    /* Navbar */
    .navbar { position:fixed; top:0; left:0; right:0; z-index:1000; height:var(--nav-height); display:flex; align-items:center; transition:var(--transition); }
    .navbar.scrolled { background:rgba(13,13,26,.88); backdrop-filter:blur(20px); -webkit-backdrop-filter:blur(20px); border-bottom:1px solid var(--border); box-shadow:var(--shadow-md); }
    .nav-inner { display:flex; align-items:center; justify-content:space-between; width:100%; max-width:1200px; margin:0 auto; padding:0 24px; }
    .nav-logo { display:flex; align-items:center; gap:10px; text-decoration:none; font-size:1.35rem; font-weight:900; color:var(--text); }
    .nav-logo-icon { width:40px; height:40px; background:linear-gradient(135deg,var(--primary),var(--accent)); border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1rem; }
    .nav-links { display:flex !important; flex-direction:row !important; align-items:center; gap:4px; list-style:none; margin:0; padding:0; }
    .nav-links a { display:block; padding:8px 16px; color:var(--text-muted); text-decoration:none; font-size:.9rem; font-weight:600; border-radius:var(--radius-full); transition:var(--transition); white-space:nowrap; }
    .nav-links a:hover, .nav-links a.active { color:var(--text); background:rgba(108,99,255,.12); }
    .hamburger { display:none; flex-direction:column; gap:5px; cursor:pointer; padding:8px; background:none; border:none; }
    .hamburger span { display:block; width:24px; height:2px; background:var(--text); border-radius:2px; transition:var(--transition); }
    .hamburger.open span:nth-child(1) { transform:rotate(45deg) translate(5px,5px); }
    .hamburger.open span:nth-child(2) { opacity:0; }
    .hamburger.open span:nth-child(3) { transform:rotate(-45deg) translate(5px,-5px); }
    .mobile-menu { display:none; position:fixed; top:var(--nav-height); left:0; right:0; background:rgba(13,13,26,.97); backdrop-filter:blur(20px); border-bottom:1px solid var(--border); padding:16px 0 24px; z-index:999; transform:translateY(-110%); transition:transform .35s cubic-bezier(.4,0,.2,1); }
    .mobile-menu.open { display:block; transform:translateY(0); }
    .mobile-menu ul { list-style:none; padding:0 24px; }
    .mobile-menu ul li { border-bottom:1px solid var(--border); }
    .mobile-menu ul a { display:block; padding:14px 4px; color:var(--text-muted); text-decoration:none; font-weight:600; transition:var(--transition); }
    .mobile-menu ul a:hover { color:var(--primary-light); }

    /* Hero */
    #hero { min-height:100vh; display:flex; align-items:center; justify-content:center; padding-top:var(--nav-height); position:relative; z-index:1; overflow:hidden; }
    .hero-content { text-align:center; padding:60px 24px; max-width:820px; margin:0 auto; }
    .hero-avatar-wrap { display:inline-flex; position:relative; margin-bottom:36px; }
    .hero-avatar-fallback { width:140px; height:140px; border-radius:50%; background:linear-gradient(135deg,var(--primary),var(--accent)); display:flex; align-items:center; justify-content:center; font-size:3rem; font-weight:900; color:white; box-shadow:0 0 0 8px rgba(108,99,255,.1),var(--shadow-glow); animation:avatarPulse 3s ease-in-out infinite; }
    .hero-avatar-img { width:140px; height:140px; border-radius:50%; object-fit:cover; border:3px solid transparent; background:linear-gradient(var(--card),var(--card)) padding-box, linear-gradient(135deg,var(--primary),var(--accent)) border-box; box-shadow:0 0 0 8px rgba(108,99,255,.1),var(--shadow-glow); animation:avatarPulse 3s ease-in-out infinite; }
    .hero-status-dot { position:absolute; bottom:10px; left:10px; width:18px; height:18px; background:var(--accent2); border-radius:50%; border:3px solid var(--bg); box-shadow:0 0 12px var(--accent2); animation:statusPulse 2s ease-in-out infinite; }
    @keyframes avatarPulse { 0%,100% { box-shadow:0 0 0 8px rgba(108,99,255,.1),var(--shadow-glow); } 50% { box-shadow:0 0 0 12px rgba(108,99,255,.15),0 0 60px rgba(108,99,255,.4); } }
    @keyframes statusPulse { 0%,100% { transform:scale(1); opacity:1; } 50% { transform:scale(1.2); opacity:.8; } }
    .hero-greeting { display:inline-flex; align-items:center; gap:10px; background:rgba(108,99,255,.08); border:1px solid rgba(108,99,255,.25); padding:8px 22px; border-radius:var(--radius-full); color:var(--primary-light); font-size:.9rem; font-weight:600; margin-bottom:24px; }
    .hero-name { font-size:clamp(2.4rem,7vw,4.5rem); font-weight:900; line-height:1.15; margin-bottom:16px; letter-spacing:-1px; }
    .hero-title-wrap { display:flex; align-items:center; justify-content:center; gap:12px; margin-bottom:28px; flex-wrap:wrap; }
    .hero-title { font-size:clamp(1rem,2.5vw,1.35rem); font-weight:500; color:var(--text-muted); }
    .hero-title-highlight { background:linear-gradient(135deg,var(--primary-light),var(--accent)); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; font-weight:700; }
    .hero-divider { width:4px; height:4px; background:var(--text-muted); border-radius:50%; }
    .hero-intro { font-size:clamp(1rem,2vw,1.15rem); color:var(--text-muted); line-height:2; max-width:620px; margin:0 auto 40px; }
    .hero-cta { display:flex; align-items:center; justify-content:center; flex-wrap:wrap; gap:16px; margin-bottom:52px; }
    .hero-stats { display:flex; align-items:center; justify-content:center; gap:40px; margin-top:20px; padding:28px 40px; background:rgba(255,255,255,.03); border:1px solid var(--border); border-radius:var(--radius-xl); backdrop-filter:blur(10px); flex-wrap:wrap; }
    .hero-stat { text-align:center; }
    .hero-stat-num { font-size:2rem; font-weight:900; background:linear-gradient(135deg,var(--primary-light),var(--accent)); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
    .hero-stat-label { font-size:.8rem; color:var(--text-muted); margin-top:2px; }
    .hero-stat-sep { width:1px; height:40px; background:var(--border); }
    .scroll-line { width:1px; height:48px; background:linear-gradient(to bottom,var(--primary),transparent); animation:scrollDown 1.8s ease-in-out infinite; }
    @keyframes scrollDown { 0%,100% { transform:scaleY(1); opacity:1; } 50% { transform:scaleY(.6); opacity:.5; } }

    /* About */
    #about { position:relative; z-index:1; }
    .about-grid { display:grid; grid-template-columns:1fr 1fr; gap:64px; align-items:center; }
    .about-image-card { width:100%; aspect-ratio:4/5; border-radius:var(--radius-xl); background:linear-gradient(135deg,var(--primary),var(--accent) 50%,var(--gold)); display:flex; align-items:center; justify-content:center; font-size:8rem; position:relative; overflow:hidden; box-shadow:var(--shadow-lg); }
    .about-image-card::before { content:''; position:absolute; inset:0; background:linear-gradient(135deg,rgba(108,99,255,.3),rgba(255,101,132,.3)); }
    .about-emoji { position:relative; z-index:1; }
    .about-float-card { position:absolute; background:var(--card); border:1px solid var(--border); border-radius:var(--radius-md); padding:14px 20px; box-shadow:var(--shadow-md); display:flex; align-items:center; gap:12px; }
    .about-float-card-1 { bottom:-20px; right:-20px; }
    .about-float-card-2 { top:30px; left:-20px; }
    .float-card-icon { width:36px; height:36px; border-radius:var(--radius-sm); display:flex; align-items:center; justify-content:center; font-size:1rem; }
    .float-card-icon-green { background:rgba(67,233,123,.15); color:var(--accent2); }
    .float-card-icon-purple { background:rgba(108,99,255,.15); color:var(--primary-light); }
    .float-card-text strong { display:block; font-size:.9rem; font-weight:700; color:var(--text); }
    .float-card-text span { font-size:.75rem; color:var(--text-muted); }
    .about-text { color:var(--text-muted); font-size:1.05rem; line-height:2; margin-bottom:40px; }
    .skills-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:10px; margin-bottom:40px; }
    .skill-item { background:rgba(108,99,255,.07); border:1px solid rgba(108,99,255,.15); border-radius:var(--radius-sm); padding:10px 12px; font-size:.82rem; font-weight:600; color:var(--text-muted); display:flex; align-items:center; gap:8px; transition:var(--transition); }
    .skill-item:hover { background:rgba(108,99,255,.15); color:var(--primary-light); transform:translateY(-2px); }

    /* Portfolio */
    #portfolio { position:relative; z-index:1; background:linear-gradient(180deg,transparent,rgba(108,99,255,.04),transparent); }
    .portfolio-filter { display:flex; flex-wrap:wrap; gap:10px; margin-bottom:48px; }
    .filter-btn { padding:8px 22px; border-radius:var(--radius-full); border:1px solid var(--border); background:transparent; color:var(--text-muted); font-family:var(--font); font-size:.85rem; font-weight:600; cursor:pointer; transition:var(--transition); }
    .filter-btn:hover, .filter-btn.active { background:var(--primary); border-color:var(--primary); color:white; box-shadow:0 4px 16px rgba(108,99,255,.35); }
    .projects-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(340px,1fr)); gap:28px; }
    .project-card { background:var(--card); border:1px solid var(--border); border-radius:var(--radius-lg); overflow:hidden; transition:var(--transition); }
    .project-card:hover { transform:translateY(-6px); box-shadow:var(--shadow-lg); border-color:rgba(108,99,255,.4); }
    .project-thumbnail { height:220px; position:relative; overflow:hidden; }
    .project-thumbnail-bg { width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-size:4rem; transition:transform .5s ease; }
    .project-card:hover .project-thumbnail-bg { transform:scale(1.08); }
    .project-overlay { position:absolute; inset:0; background:linear-gradient(135deg,rgba(108,99,255,.85),rgba(255,101,132,.85)); display:flex; align-items:center; justify-content:center; gap:16px; opacity:0; transition:var(--transition); }
    .project-card:hover .project-overlay { opacity:1; }
    .project-overlay a { width:44px; height:44px; background:rgba(255,255,255,.2); border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; text-decoration:none; font-size:1rem; transition:var(--transition); backdrop-filter:blur(8px); }
    .project-overlay a:hover { background:rgba(255,255,255,.35); transform:scale(1.1); }
    .project-badge { position:absolute; top:14px; right:14px; background:rgba(108,99,255,.9); color:white; font-size:.72rem; font-weight:600; padding:4px 12px; border-radius:var(--radius-full); backdrop-filter:blur(8px); }
    .project-info { padding:24px; }
    .project-tags { display:flex; flex-wrap:wrap; gap:6px; margin-bottom:12px; }
    .project-tag { font-size:.72rem; font-weight:600; padding:3px 10px; border-radius:var(--radius-full); border:1px solid var(--border); color:var(--text-muted); background:rgba(255,255,255,.03); }
    .project-title { font-size:1.1rem; font-weight:800; color:var(--text); margin-bottom:8px; }
    .project-desc { font-size:.875rem; color:var(--text-muted); line-height:1.7; }
    .project-footer { display:flex; align-items:center; justify-content:space-between; margin-top:20px; padding-top:16px; border-top:1px solid var(--border); }

    /* Services */
    #services { position:relative; z-index:1; }
    .services-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:24px; }
    .service-card { background:var(--card); border:1px solid var(--border); border-radius:var(--radius-lg); padding:36px 28px; transition:var(--transition); position:relative; overflow:hidden; }
    .service-card::after { content:''; position:absolute; inset:0; background:linear-gradient(135deg,var(--primary),var(--accent)); opacity:0; transition:opacity .4s ease; z-index:0; }
    .service-card:hover { transform:translateY(-6px); border-color:transparent; }
    .service-card:hover::after { opacity:1; }
    .service-card > * { position:relative; z-index:1; }
    .service-icon { width:64px; height:64px; background:rgba(108,99,255,.12); border:1px solid rgba(108,99,255,.25); border-radius:var(--radius-md); display:flex; align-items:center; justify-content:center; font-size:1.6rem; margin-bottom:24px; transition:var(--transition); }
    .service-card:hover .service-icon { background:rgba(255,255,255,.15); border-color:rgba(255,255,255,.25); }
    .service-title { font-size:1.1rem; font-weight:800; margin-bottom:12px; }
    .service-desc { font-size:.9rem; color:var(--text-muted); line-height:1.8; transition:color .3s ease; }
    .service-card:hover .service-desc { color:rgba(255,255,255,.8); }
    .service-list { list-style:none; margin-top:20px; }
    .service-list li { display:flex; align-items:center; gap:8px; font-size:.85rem; color:var(--text-muted); padding:4px 0; transition:color .3s ease; }
    .service-card:hover .service-list li { color:rgba(255,255,255,.8); }
    .service-list li::before { content:'✓'; display:flex; align-items:center; justify-content:center; width:18px; height:18px; background:rgba(67,233,123,.15); color:var(--accent2); border-radius:50%; font-size:.7rem; font-weight:700; flex-shrink:0; transition:background .3s; }
    .service-card:hover .service-list li::before { background:rgba(255,255,255,.2); color:white; }

    /* Contact */
    #contact { position:relative; z-index:1; background:linear-gradient(180deg,transparent,rgba(108,99,255,.04),transparent); }
    .contact-grid { display:grid; grid-template-columns:1fr 1.6fr; gap:56px; align-items:start; }
    .contact-info-card { display:flex; align-items:flex-start; gap:16px; padding:20px; background:var(--card); border:1px solid var(--border); border-radius:var(--radius-md); margin-bottom:14px; transition:var(--transition); }
    .contact-info-card:hover { border-color:rgba(108,99,255,.4); transform:translateX(-4px); }
    .contact-icon { width:44px; height:44px; background:rgba(108,99,255,.12); border-radius:var(--radius-sm); display:flex; align-items:center; justify-content:center; font-size:1rem; color:var(--primary-light); flex-shrink:0; }
    .contact-info-label { font-size:.78rem; color:var(--text-muted); margin-bottom:2px; }
    .contact-info-value { font-size:.9rem; font-weight:600; color:var(--text); }
    .contact-social { display:flex; gap:12px; margin-top:24px; }
    .social-btn { width:44px; height:44px; border-radius:var(--radius-sm); background:var(--card); border:1px solid var(--border); display:flex; align-items:center; justify-content:center; color:var(--text-muted); text-decoration:none; font-size:1rem; transition:var(--transition); }
    .social-btn:hover { background:var(--primary); border-color:var(--primary); color:white; transform:translateY(-3px); box-shadow:0 6px 20px rgba(108,99,255,.35); }
    .contact-form-wrap { background:var(--card); border:1px solid var(--border); border-radius:var(--radius-xl); padding:40px; }
    .form-title { font-size:1.3rem; font-weight:800; margin-bottom:8px; }
    .form-subtitle { font-size:.875rem; color:var(--text-muted); margin-bottom:32px; }
    .form-row { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
    .form-group { margin-bottom:20px; }
    .form-group label { display:block; font-size:.85rem; font-weight:600; color:var(--text-muted); margin-bottom:8px; }
    .form-group label span.required { color:var(--accent); margin-right:2px; }
    .form-group input, .form-group textarea { width:100%; background:var(--bg3); border:1.5px solid rgba(255,255,255,.08); border-radius:var(--radius-sm); color:var(--text); font-family:var(--font); font-size:.92rem; padding:13px 16px; transition:var(--transition); outline:none; direction:rtl; }
    .form-group input:focus, .form-group textarea:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(108,99,255,.15); background:var(--bg2); }
    .form-group input.is-invalid, .form-group textarea.is-invalid { border-color:var(--accent); }
    .form-group input::placeholder, .form-group textarea::placeholder { color:rgba(152,152,187,.5); }
    .form-group textarea { resize:vertical; min-height:130px; }
    .invalid-feedback { font-size:.78rem; color:var(--accent); margin-top:6px; display:flex; align-items:center; gap:4px; }
    .form-submit { width:100%; padding:15px; font-size:1rem; }
    .form-submit .spinner { display:none; width:18px; height:18px; border:2px solid rgba(255,255,255,.3); border-top-color:white; border-radius:50%; animation:spin .7s linear infinite; }
    @keyframes spin { to { transform:rotate(360deg); } }

    /* Alert Toast */
    .alert-toast { position:fixed; top:90px; left:50%; transform:translateX(-50%) translateY(-20px); z-index:9999; padding:16px 28px; border-radius:var(--radius-md); font-size:.92rem; font-weight:600; display:flex; align-items:center; gap:12px; box-shadow:var(--shadow-lg); opacity:0; transition:all .4s cubic-bezier(.4,0,.2,1); pointer-events:none; max-width:500px; width:calc(100% - 48px); }
    .alert-toast.show { opacity:1; transform:translateX(-50%) translateY(0); }
    .alert-success { background:linear-gradient(135deg,#1a4731,#1f5c3a); border:1px solid rgba(67,233,123,.3); color:#43E97B; }
    .alert-error   { background:linear-gradient(135deg,#4a1a2a,#5c1f35); border:1px solid rgba(255,101,132,.3); color:var(--accent); }

    /* Footer */
    footer { position:relative; z-index:1; border-top:1px solid var(--border); padding:60px 0 30px; }
    .footer-grid { display:grid; grid-template-columns:1.5fr 1fr 1fr; gap:48px; margin-bottom:48px; }
    .footer-logo { display:inline-flex; align-items:center; gap:10px; font-size:1.3rem; font-weight:900; color:var(--text); text-decoration:none; margin-bottom:16px; }
    .footer-logo-icon { width:38px; height:38px; background:linear-gradient(135deg,var(--primary),var(--accent)); border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:.9rem; }
    .footer-desc { font-size:.875rem; color:var(--text-muted); line-height:1.9; max-width:280px; }
    .footer-col-title { font-size:.95rem; font-weight:700; color:var(--text); margin-bottom:20px; }
    .footer-links { list-style:none; }
    .footer-links li { margin-bottom:10px; }
    .footer-links a { color:var(--text-muted); text-decoration:none; font-size:.875rem; transition:var(--transition); display:flex; align-items:center; gap:6px; }
    .footer-links a:hover { color:var(--primary-light); }
    .footer-bottom { display:flex; align-items:center; justify-content:space-between; padding-top:28px; border-top:1px solid var(--border); flex-wrap:wrap; gap:16px; }
    .footer-copy { font-size:.82rem; color:var(--text-muted); }
    .footer-copy span { color:var(--accent); }
    .footer-social { display:flex; gap:10px; }

    /* WhatsApp */
    .whatsapp-float { position:fixed; bottom:32px; left:32px; z-index:1000; width:60px; height:60px; background:linear-gradient(135deg,#25D366,#128C7E); border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; font-size:1.6rem; text-decoration:none; box-shadow:0 4px 24px rgba(37,211,102,.45); animation:waFloat 2.5s ease-in-out infinite; transition:var(--transition); }
    .whatsapp-float:hover { transform:scale(1.12) rotate(-5deg); box-shadow:0 8px 32px rgba(37,211,102,.6); }
    .whatsapp-float::before { content:''; position:absolute; inset:-4px; border-radius:50%; background:rgba(37,211,102,.25); animation:waPulse 2s ease-in-out infinite; }
    @keyframes waFloat { 0%,100% { transform:translateY(0); } 50% { transform:translateY(-6px); } }
    @keyframes waPulse { 0%,100% { transform:scale(1); opacity:.6; } 50% { transform:scale(1.25); opacity:0; } }
    .whatsapp-tooltip { position:absolute; right:calc(100% + 14px); top:50%; transform:translateY(-50%); background:var(--card); border:1px solid var(--border); color:var(--text); padding:8px 14px; border-radius:var(--radius-sm); font-size:.8rem; font-weight:600; white-space:nowrap; opacity:0; transition:var(--transition); pointer-events:none; }
    .whatsapp-float:hover .whatsapp-tooltip { opacity:1; }

    /* Reveal */
    .reveal { opacity:0; transform:translateY(28px); transition:opacity .65s ease,transform .65s ease; }
    .reveal.visible { opacity:1; transform:translateY(0); }
    .reveal-delay-1 { transition-delay:.1s!important; }
    .reveal-delay-2 { transition-delay:.2s!important; }
    .reveal-delay-3 { transition-delay:.3s!important; }

    /* Responsive */
    @media (max-width:1024px) {
        .about-grid { grid-template-columns:1fr; gap:48px; }
        .about-image-wrap { order:-1; max-width:380px; margin:0 auto; }
        .contact-grid { grid-template-columns:1fr; gap:40px; }
        .footer-grid { grid-template-columns:1fr 1fr; }
    }
    @media (max-width:768px) {
        .section { padding:72px 0; }
        .nav-links, .nav-cta { display:none; }
        .hamburger { display:flex; }
        .hero-stats { gap:24px; padding:20px 24px; }
        .hero-stat-sep { display:none; }
        .form-row { grid-template-columns:1fr; }
        .contact-form-wrap { padding:28px 20px; }
        .projects-grid { grid-template-columns:1fr; }
        .services-grid { grid-template-columns:1fr; }
        .skills-grid { grid-template-columns:1fr 1fr; }
        .footer-grid { grid-template-columns:1fr; }
        .footer-bottom { flex-direction:column; text-align:center; }
        .whatsapp-float { bottom:20px; left:20px; width:54px; height:54px; font-size:1.4rem; }
    }
    @media (max-width:480px) {
        .hero-cta { flex-direction:column; align-items:center; }
        .hero-cta .btn { width:100%; max-width:300px; justify-content:center; }
    }

    /* Theme Custom CSS */
    {!! $site->custom_css ?? '' !!}
</style>
