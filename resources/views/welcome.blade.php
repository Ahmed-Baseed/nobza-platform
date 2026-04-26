<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $settings['meta_description'] ?? 'محفظة أعمال احترافية - مطور ومصمم إبداعي متخصص في بناء تجارب رقمية استثنائية' }}">
    <meta name="keywords" content="مطور ويب, مصمم, محفظة أعمال, تطوير مواقع">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="{{ $settings['meta_title'] ?? $settings['site_title'] ?? 'أحمد العمري' }}">
    <meta property="og:description" content="{{ $settings['meta_description'] ?? '' }}">
    <title>{{ $settings['site_title'] ?? 'أحمد العمري | مطور ومصمم إبداعي' }}</title>

    @if(!empty($settings['favicon']))
        <link rel="icon" href="{{ asset('storage/'.$settings['favicon']) }}" type="image/x-icon">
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
        .nav-links { display:flex; align-items:center; gap:4px; list-style:none; }
        .nav-links a { display:block; padding:8px 16px; color:var(--text-muted); text-decoration:none; font-size:.9rem; font-weight:600; border-radius:var(--radius-full); transition:var(--transition); }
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
    </style>
</head>
<body>

<!-- Animated Background -->
<div class="bg-animated" aria-hidden="true">
    <div class="bg-orb bg-orb-1"></div>
    <div class="bg-orb bg-orb-2"></div>
    <div class="bg-orb bg-orb-3"></div>
</div>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
    <div class="nav-inner">
        <a href="#hero" class="nav-logo">
            @if(!empty($settings['logo']))
                <img src="{{ asset('storage/'.$settings['logo']) }}" alt="Logo" style="height:36px;width:auto;">
            @else
                <div class="nav-logo-icon">✦</div>
            @endif
            <span>{{ $settings['hero_title'] ?? 'أحمد العمري' }}</span>
        </a>
        <ul class="nav-links">
            <li><a href="#hero" class="active" id="nav-hero">الرئيسية</a></li>
            <li><a href="#about" id="nav-about">عني</a></li>
            <li><a href="#portfolio" id="nav-portfolio">أعمالي</a></li>
            <li><a href="#services" id="nav-services">خدماتي</a></li>
            <li><a href="#contact" id="nav-contact">تواصل</a></li>
        </ul>
        <a href="#contact" class="btn btn-primary nav-cta">
            <i class="fa-solid fa-paper-plane"></i> ابدأ مشروعك
        </a>
        <button class="hamburger" id="hamburger" aria-label="فتح القائمة" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobile-menu">
    <ul>
        <li><a href="#hero" class="mobile-nav-link">🏠 الرئيسية</a></li>
        <li><a href="#about" class="mobile-nav-link">👤 عني</a></li>
        <li><a href="#portfolio" class="mobile-nav-link">💼 أعمالي</a></li>
        <li><a href="#services" class="mobile-nav-link">⚙️ خدماتي</a></li>
        <li><a href="#contact" class="mobile-nav-link">✉️ تواصل معي</a></li>
    </ul>
</div>

<!-- ALERT TOASTS -->
@if(session('success'))
<div class="alert-toast alert-success show" id="alert-toast" role="alert">
    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
</div>
@endif
@if($errors->any())
<div class="alert-toast alert-error show" id="alert-toast-error" role="alert">
    <i class="fa-solid fa-circle-xmark"></i> يوجد أخطاء في النموذج، يرجى مراجعة الحقول.
</div>
@endif

<!-- HERO -->
<section id="hero">
    <div class="hero-content">
        <div class="hero-avatar-wrap">
            <div class="hero-avatar-fallback">{{ mb_substr($settings['hero_title'] ?? 'أ', 0, 1) }}</div>
            <div class="hero-status-dot" title="متاح للعمل"></div>
        </div>
        <div class="hero-greeting"><span>👋</span> مرحباً، أنا</div>
        <h1 class="hero-name"><span class="gradient-text">{{ $settings['hero_title'] ?? 'أحمد العمري' }}</span></h1>
        @php $subtitleParts = explode('·', $settings['hero_subtitle'] ?? 'مطور ويب · مصمم UI/UX · خبير تقني'); @endphp
        <div class="hero-title-wrap">
            @foreach($subtitleParts as $i => $part)
                @if($i === 0)
                    <span class="hero-title-highlight">{{ trim($part) }}</span>
                @else
                    <span class="hero-divider"></span>
                    <span class="hero-title">{{ trim($part) }}</span>
                @endif
            @endforeach
        </div>
        <p class="hero-intro">{{ $settings['hero_intro'] ?? '' }}</p>
        <div class="hero-cta">
            <a href="#portfolio" class="btn btn-primary"><i class="fa-solid fa-briefcase"></i> استعرض أعمالي</a>
            <a href="#contact" class="btn btn-outline"><i class="fa-solid fa-envelope"></i> تواصل معي</a>
            <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '966500000000' }}?text={{ urlencode('مرحباً، أود التواصل معك بخصوص مشروع') }}"
               class="btn btn-ghost" target="_blank" rel="noopener noreferrer">
                <i class="fa-brands fa-whatsapp"></i> واتساب
            </a>
        </div>
        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-num" data-count="{{ $projects->count() ?: 50 }}">0</div>
                <div class="hero-stat-label">مشروع منجز</div>
            </div>
            <div class="hero-stat-sep"></div>
            <div class="hero-stat">
                <div class="hero-stat-num" data-count="5">0</div>
                <div class="hero-stat-label">سنوات خبرة</div>
            </div>
            <div class="hero-stat-sep"></div>
            <div class="hero-stat">
                <div class="hero-stat-num" data-count="30">0</div>
                <div class="hero-stat-label">عميل راضٍ</div>
            </div>
            <div class="hero-stat-sep"></div>
            <div class="hero-stat">
                <div class="hero-stat-num" data-count="100">0</div>
                <div class="hero-stat-label">% التزام</div>
            </div>
        </div>
        <div style="display:flex;flex-direction:column;align-items:center;gap:8px;margin-top:40px;color:var(--text-muted);">
            <div class="scroll-line"></div>
            <span style="font-size:.75rem;">اكتشف المزيد</span>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section id="about" class="section">
    <div class="container">
        <div class="about-grid">
            <div class="about-image-wrap reveal">
                <div class="about-image-card">
                    <span class="about-emoji">👨‍💻</span>
                </div>
                <div class="about-float-card about-float-card-1">
                    <div class="float-card-icon float-card-icon-green"><i class="fa-solid fa-check"></i></div>
                    <div class="float-card-text">
                        <strong>مشاريع ناجحة</strong>
                        <span>+{{ $projects->count() ?: 50 }} مشروع منجز</span>
                    </div>
                </div>
                <div class="about-float-card about-float-card-2">
                    <div class="float-card-icon float-card-icon-purple"><i class="fa-solid fa-star"></i></div>
                    <div class="float-card-text">
                        <strong>تقييم العملاء</strong>
                        <span>⭐⭐⭐⭐⭐</span>
                    </div>
                </div>
            </div>
            <div class="reveal reveal-delay-2">
                <div class="section-badge"><i class="fa-solid fa-user"></i> من أنا؟</div>
                <h2 class="section-title">مطور شغوف بصنع <span class="gradient-text">تجارب لا تُنسى</span></h2>
                <p class="about-text">{{ $settings['about_text'] ?? '' }}</p>
                @if(!empty($settings['about_text_2']))
                <p class="about-text" style="margin-top:-20px;">{{ $settings['about_text_2'] }}</p>
                @endif
                <p style="font-size:1rem;font-weight:700;margin-bottom:16px;">المهارات التقنية</p>
                <div class="skills-grid">
                    @foreach(['⚡ Laravel / PHP','🎨 HTML / CSS','⚙️ JavaScript / Vue','🗄️ MySQL / SQLite','📱 تصميم متجاوب','🎭 Figma / UI UX','🚀 Git / DevOps','🔒 الأمن وAPI','📊 SEO / Analytics'] as $skill)
                    <div class="skill-item">{{ $skill }}</div>
                    @endforeach
                </div>
                <div style="display:flex;gap:16px;flex-wrap:wrap;">
                    <a href="#portfolio" class="btn btn-primary"><i class="fa-solid fa-eye"></i> استعرض أعمالي</a>
                    <a href="#contact" class="btn btn-outline"><i class="fa-solid fa-download"></i> تحميل السيرة الذاتية</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PORTFOLIO -->
<section id="portfolio" class="section">
    <div class="container">
        <div style="text-align:center;margin-bottom:16px;">
            <div class="section-badge" style="display:inline-flex;"><i class="fa-solid fa-briefcase"></i> أعمالي</div>
        </div>
        <h2 class="section-title reveal" style="text-align:center;">مشاريع تُعبّر عن <span class="gradient-text">شغفي وإبداعي</span></h2>
        <p class="section-desc reveal reveal-delay-1" style="text-align:center;margin:0 auto 48px;">مجموعة مختارة من أبرز مشاريعي التي تعكس مستوى جودتي وتنوع خبرتي</p>

        <!-- Category Filter -->
        <div class="portfolio-filter reveal reveal-delay-2">
            <button class="filter-btn active" data-filter="all">الكل</button>
            @foreach($categories as $cat)
                <button class="filter-btn" data-filter="{{ $cat->slug }}">{{ $cat->name }}</button>
            @endforeach
        </div>

        <div class="projects-grid" id="projects-grid">
            @forelse($projects as $i => $project)
            <article class="project-card reveal {{ $i % 3 !== 0 ? 'reveal-delay-'.($i % 3) : '' }}"
                     data-category="{{ $project->category?->slug ?? 'general' }}">
                <div class="project-thumbnail">
                    @if($project->featured_image)
                        <img src="{{ asset('storage/'.$project->featured_image) }}" alt="{{ $project->title }}"
                             style="width:100%;height:100%;object-fit:cover;">
                    @else
                        @php
                            $gradients = [
                                'linear-gradient(135deg,#1a1a4e,#2d2d8e)',
                                'linear-gradient(135deg,#2d1a4e,#5a2d8e)',
                                'linear-gradient(135deg,#1a3a2d,#2d6e50)',
                                'linear-gradient(135deg,#3a1a1a,#8e3030)',
                                'linear-gradient(135deg,#1a2d4e,#2d508e)',
                                'linear-gradient(135deg,#2d2a1a,#8e7a30)',
                            ];
                            $emojis = ['🚀','🛍️','📊','📱','🌐','📅'];
                        @endphp
                        <div class="project-thumbnail-bg" style="background: {{ $gradients[$i % count($gradients)] }};">
                            {{ $emojis[$i % count($emojis)] }}
                        </div>
                    @endif
                    <div class="project-overlay">
                        <a href="{{ route('projects.show', $project->slug) }}" aria-label="عرض تفاصيل {{ $project->title }}">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        @if($project->external_url)
                        <a href="{{ $project->external_url }}" target="_blank" rel="noopener noreferrer" aria-label="رابط المشروع">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                        @endif
                    </div>
                    @if($project->is_featured)
                        <span class="project-badge">مميز ⭐</span>
                    @endif
                </div>
                <div class="project-info">
                    <div class="project-tags">
                        @if($project->category)
                            <span class="project-tag">{{ $project->category->name }}</span>
                        @endif
                        @foreach(array_slice($project->technologies ?? [], 0, 3) as $tech)
                            <span class="project-tag">{{ $tech }}</span>
                        @endforeach
                    </div>
                    <h3 class="project-title">{{ $project->title }}</h3>
                    <p class="project-desc">{{ $project->short_description }}</p>
                    <div class="project-footer">
                        <div style="display:flex;gap:16px;">
                            <span style="display:flex;align-items:center;gap:6px;font-size:.8rem;color:var(--text-muted);">
                                <i class="fa-solid fa-star"></i> 4.9
                            </span>
                        </div>
                        <a href="{{ route('projects.show', $project->slug) }}" class="btn btn-ghost" style="padding:8px 16px;font-size:.8rem;">
                            التفاصيل
                        </a>
                    </div>
                </div>
            </article>
            @empty
            <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--text-muted);">
                <p>لا توجد مشاريع منشورة حتى الآن</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- SERVICES -->
<section id="services" class="section">
    <div class="container">
        <div style="text-align:center;margin-bottom:16px;">
            <div class="section-badge" style="display:inline-flex;"><i class="fa-solid fa-gear"></i> خدماتي</div>
        </div>
        <h2 class="section-title reveal" style="text-align:center;">ماذا أستطيع <span class="gradient-text">أن أقدم لك؟</span></h2>
        <p class="section-desc reveal reveal-delay-1" style="text-align:center;margin:0 auto 48px;">طيف واسع من الخدمات التقنية والإبداعية تلائم احتياجاتك وطموحاتك</p>
        <div class="services-grid">
            @forelse($services as $i => $service)
            <div class="service-card reveal {{ $i % 3 !== 0 ? 'reveal-delay-'.($i % 3) : '' }}">
                <div class="service-icon">{{ $service->icon ?: '⚙️' }}</div>
                <h3 class="service-title">{{ $service->title }}</h3>
                <p class="service-desc">{{ $service->description }}</p>
                @if($service->features)
                <ul class="service-list">
                    @foreach($service->features as $feature)
                        <li>{{ $feature }}</li>
                    @endforeach
                </ul>
                @endif
            </div>
            @empty
            <p style="color:var(--text-muted);">لا توجد خدمات متاحة حالياً</p>
            @endforelse
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" class="section">
    <div class="container">
        <div style="text-align:center;margin-bottom:16px;">
            <div class="section-badge" style="display:inline-flex;"><i class="fa-solid fa-envelope"></i> تواصل معي</div>
        </div>
        <h2 class="section-title reveal" style="text-align:center;">لنبني شيئاً <span class="gradient-text">رائعاً معاً</span></h2>
        <p class="section-desc reveal reveal-delay-1" style="text-align:center;margin:0 auto 48px;">هل لديك مشروع في ذهنك؟ تواصل معي الآن وسنحوّل أفكارك إلى واقع رقمي مبهر</p>

        <div class="contact-grid">
            <div class="reveal">
                <div class="contact-info-card">
                    <div class="contact-icon"><i class="fa-solid fa-phone"></i></div>
                    <div>
                        <div class="contact-info-label">رقم الهاتف</div>
                        <div class="contact-info-value" dir="ltr">+{{ $settings['whatsapp_number'] ?? '966 50 000 0000' }}</div>
                    </div>
                </div>
                <div class="contact-info-card">
                    <div class="contact-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div>
                        <div class="contact-info-label">البريد الإلكتروني</div>
                        <div class="contact-info-value">{{ $settings['email'] ?? 'ahmed@example.com' }}</div>
                    </div>
                </div>
                <div class="contact-info-card">
                    <div class="contact-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div>
                        <div class="contact-info-label">الموقع</div>
                        <div class="contact-info-value">{{ $settings['location'] ?? 'المملكة العربية السعودية، الرياض' }}</div>
                    </div>
                </div>
                <div class="contact-info-card">
                    <div class="contact-icon"><i class="fa-solid fa-clock"></i></div>
                    <div>
                        <div class="contact-info-label">أوقات التواصل</div>
                        <div class="contact-info-value">{{ $settings['working_hours'] ?? 'السبت – الخميس، 9ص – 10م' }}</div>
                    </div>
                </div>
                <div class="contact-social">
                    <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '966500000000' }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="واتساب">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                    @if(!empty($settings['twitter_url']))
                    <a href="{{ $settings['twitter_url'] }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="تويتر">
                        <i class="fa-brands fa-x-twitter"></i>
                    </a>
                    @endif
                    @if(!empty($settings['linkedin_url']))
                    <a href="{{ $settings['linkedin_url'] }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="لينكدإن">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>
                    @endif
                    @if(!empty($settings['github_url']))
                    <a href="{{ $settings['github_url'] }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="جيتهاب">
                        <i class="fa-brands fa-github"></i>
                    </a>
                    @endif
                    @if(!empty($settings['behance_url']))
                    <a href="{{ $settings['behance_url'] }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="بيهانس">
                        <i class="fa-brands fa-behance"></i>
                    </a>
                    @endif
                </div>
            </div>

            <div class="contact-form-wrap reveal reveal-delay-2">
                <div class="form-title">أرسل رسالتك</div>
                <div class="form-subtitle">سأرد عليك خلال 24 ساعة كحد أقصى</div>
                <form action="{{ route('contact.store') }}" method="POST" id="contact-form" novalidate>
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">الاسم الكامل <span class="required">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                placeholder="أحمد محمد" class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                                required autocomplete="name">
                            @error('name')<div class="invalid-feedback"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="phone">رقم الهاتف</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                placeholder="+966 5X XXX XXXX" class="{{ $errors->has('phone') ? 'is-invalid' : '' }}"
                                autocomplete="tel" dir="ltr">
                            @error('phone')<div class="invalid-feedback"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">البريد الإلكتروني <span class="required">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            placeholder="your@email.com" class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                            required autocomplete="email" dir="ltr">
                        @error('email')<div class="invalid-feedback"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="subject">موضوع الرسالة <span class="required">*</span></label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                            placeholder="مثال: أريد بناء موقع إلكتروني" class="{{ $errors->has('subject') ? 'is-invalid' : '' }}" required>
                        @error('subject')<div class="invalid-feedback"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="message">تفاصيل الرسالة <span class="required">*</span></label>
                        <textarea id="message" name="message"
                            placeholder="أخبرني عن مشروعك، احتياجاتك، ميزانيتك، والوقت المتاح..."
                            class="{{ $errors->has('message') ? 'is-invalid' : '' }}" required>{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary form-submit" id="contact-submit">
                        <div class="spinner" id="form-spinner"></div>
                        <i class="fa-solid fa-paper-plane" id="submit-icon"></i>
                        <span id="submit-text">إرسال الرسالة</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="footer-grid">
            <div>
                <a href="#hero" class="footer-logo">
                    <div class="footer-logo-icon">✦</div>
                    {{ $settings['hero_title'] ?? 'أحمد العمري' }}
                </a>
                <p class="footer-desc">{{ $settings['site_tagline'] ?? 'مطور ومصمم ويب متخصص في بناء تجارب رقمية استثنائية.' }}</p>
            </div>
            <div>
                <div class="footer-col-title">روابط سريعة</div>
                <ul class="footer-links">
                    <li><a href="#hero">الرئيسية</a></li>
                    <li><a href="#about">عني</a></li>
                    <li><a href="#portfolio">أعمالي</a></li>
                    <li><a href="#services">خدماتي</a></li>
                    <li><a href="#contact">تواصل معي</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-col-title">الخدمات</div>
                <ul class="footer-links">
                    @foreach($services->take(5) as $svc)
                    <li><a href="#services">{{ $svc->title }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="footer-copy">© {{ date('Y') }} {{ $settings['hero_title'] ?? 'أحمد العمري' }}. صُنع بـ<span> ♥ </span>في المملكة العربية السعودية</div>
            <div class="footer-social">
                <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '966500000000' }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="واتساب">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>
                @if(!empty($settings['twitter_url']))<a href="{{ $settings['twitter_url'] }}" class="social-btn" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-x-twitter"></i></a>@endif
                @if(!empty($settings['linkedin_url']))<a href="{{ $settings['linkedin_url'] }}" class="social-btn" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-linkedin-in"></i></a>@endif
                @if(!empty($settings['github_url']))<a href="{{ $settings['github_url'] }}" class="social-btn" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-github"></i></a>@endif
            </div>
        </div>
    </div>
</footer>

<!-- WHATSAPP FLOAT -->
<a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '966500000000' }}?text={{ urlencode('مرحباً، أود التواصل معك بخصوص مشروع جديد') }}"
   class="whatsapp-float" target="_blank" rel="noopener noreferrer"
   id="whatsapp-float-btn" aria-label="تواصل عبر واتساب">
    <i class="fa-brands fa-whatsapp"></i>
    <span class="whatsapp-tooltip">تحدث معي على واتساب! 💬</span>
</a>

<script>
(function(){
    'use strict';
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => navbar.classList.toggle('scrolled', window.scrollY > 40), {passive:true});

    const sections = ['hero','about','portfolio','services','contact'];
    const navLinks = sections.reduce((a,id) => { a[id]=document.getElementById('nav-'+id); return a; }, {});
    const obs = new IntersectionObserver(entries => {
        entries.forEach(e => { if(e.isIntersecting) { Object.values(navLinks).forEach(l=>l&&l.classList.remove('active')); navLinks[e.target.id]?.classList.add('active'); } });
    }, {threshold:.4});
    sections.forEach(id => { const el=document.getElementById(id); if(el) obs.observe(el); });

    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobile-menu');
    hamburger.addEventListener('click', () => { const open=mobileMenu.classList.toggle('open'); hamburger.classList.toggle('open',open); hamburger.setAttribute('aria-expanded',open); });
    document.querySelectorAll('.mobile-nav-link').forEach(l => l.addEventListener('click', () => { mobileMenu.classList.remove('open'); hamburger.classList.remove('open'); hamburger.setAttribute('aria-expanded','false'); }));
    document.addEventListener('click', e => { if(!hamburger.contains(e.target)&&!mobileMenu.contains(e.target)) { mobileMenu.classList.remove('open'); hamburger.classList.remove('open'); } });

    const revObs = new IntersectionObserver(entries => { entries.forEach(e => { if(e.isIntersecting){ e.target.classList.add('visible'); revObs.unobserve(e.target); } }); }, {threshold:.12});
    document.querySelectorAll('.reveal').forEach(el => revObs.observe(el));

    function animateCounter(el, target) {
        let start=0; const step=target/112;
        const timer = setInterval(() => { start+=step; if(start>=target){ start=target; clearInterval(timer); } el.textContent=Math.floor(start)+'+'; }, 16);
    }
    const cntObs = new IntersectionObserver(entries => { entries.forEach(e => { if(e.isIntersecting){ document.querySelectorAll('[data-count]').forEach(el=>animateCounter(el,parseInt(el.dataset.count))); cntObs.disconnect(); } }); }, {threshold:.5});
    const stats = document.querySelector('.hero-stats'); if(stats) cntObs.observe(stats);

    const filterBtns = document.querySelectorAll('.filter-btn');
    const projectCards = document.querySelectorAll('.project-card');
    filterBtns.forEach(btn => btn.addEventListener('click', () => {
        filterBtns.forEach(b=>b.classList.remove('active')); btn.classList.add('active');
        const filter = btn.dataset.filter;
        projectCards.forEach(card => {
            const match = filter==='all' || card.dataset.category===filter;
            card.style.transition='opacity .3s,transform .3s';
            if(match){ card.style.opacity='1'; card.style.transform=''; card.style.display=''; }
            else { card.style.opacity='0'; card.style.transform='scale(.95)'; setTimeout(()=>{ card.style.display='none'; },300); }
        });
    }));

    ['alert-toast','alert-toast-error'].forEach(id => { const t=document.getElementById(id); if(t) setTimeout(()=>t.classList.remove('show'),5500); });

    const form = document.getElementById('contact-form');
    if(form){ form.addEventListener('submit', function(e){
        let valid=true;
        [{id:'name',r:v=>v.trim().length>=2},{id:'email',r:v=>/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)},{id:'subject',r:v=>v.trim().length>=3},{id:'message',r:v=>v.trim().length>=10}]
        .forEach(({id,r}) => { const el=document.getElementById(id); if(el){ const ok=r(el.value); el.classList.toggle('is-invalid',!ok); if(!ok) valid=false; } });
        if(!valid){e.preventDefault();return;}
        const spinner=document.getElementById('form-spinner'),icon=document.getElementById('submit-icon'),text=document.getElementById('submit-text'),btn=document.getElementById('contact-submit');
        spinner.style.display='block'; icon.style.display='none'; text.textContent='جاري الإرسال...'; btn.disabled=true; btn.style.opacity='.75';
    }); }

    document.querySelectorAll('a[href^="#"]').forEach(a => a.addEventListener('click', function(e){
        const t=document.querySelector(this.getAttribute('href'));
        if(t){ e.preventDefault(); const top=t.getBoundingClientRect().top+window.scrollY-72-8; window.scrollTo({top,behavior:'smooth'}); }
    }));

    const hc = document.querySelector('.hero-content');
    if(hc){ hc.style.opacity='0'; hc.style.transform='translateY(30px)'; requestAnimationFrame(()=>{ hc.style.transition='opacity .9s ease,transform .9s ease'; hc.style.opacity='1'; hc.style.transform='translateY(0)'; }); }
})();
</script>
</body>
</html>
