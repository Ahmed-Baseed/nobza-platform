<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة التحكم') — {{ \App\Models\Setting::get('site_title', 'محفظة أعمال') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

        :root {
            --bg: #0d0d1a;
            --bg2: #12122b;
            --bg3: #1a1a35;
            --card: #161630;
            --border: rgba(108,99,255,.18);
            --primary: #6C63FF;
            --primary-dark: #5a52d5;
            --primary-light: #8b85ff;
            --accent: #FF6584;
            --accent2: #43E97B;
            --gold: #F7C948;
            --text: #E8E8FF;
            --text-muted: #9898BB;
            --sidebar-width: 260px;
            --header-height: 60px;
            --font: 'Cairo', sans-serif;
            --radius: 10px;
            --shadow: 0 4px 20px rgba(0,0,0,.3);
        }

        body { font-family:var(--font); background:var(--bg); color:var(--text); min-height:100vh; display:flex; }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--bg2);
            border-left: 1px solid var(--border);
            height: 100vh;
            position: fixed;
            right: 0; top: 0;
            display: flex;
            flex-direction: column;
            z-index: 200;
            transition: transform .3s;
        }

        .sidebar-logo {
            height: var(--header-height);
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 20px;
            border-bottom: 1px solid var(--border);
            text-decoration: none;
        }

        .sidebar-logo-icon {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: .85rem; color: white;
        }

        .sidebar-logo-text {
            font-size: .95rem;
            font-weight: 800;
            color: var(--text);
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 12px;
            overflow-y: auto;
        }

        .nav-section-title {
            font-size: .7rem;
            font-weight: 700;
            color: var(--text-muted);
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 12px 8px 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: var(--radius);
            color: var(--text-muted);
            text-decoration: none;
            font-size: .875rem;
            font-weight: 600;
            transition: all .2s;
            margin-bottom: 2px;
            position: relative;
        }

        .nav-item:hover { background: rgba(108,99,255,.1); color: var(--text); }
        .nav-item.active { background: rgba(108,99,255,.15); color: var(--primary-light); }
        .nav-item.active::before {
            content: '';
            position: absolute;
            right: 0; top: 20%; bottom: 20%;
            width: 3px;
            background: var(--primary);
            border-radius: 3px 0 0 3px;
        }

        .nav-item .nav-icon { width: 18px; text-align: center; font-size: .9rem; }

        .nav-badge {
            margin-right: auto; margin-left: 0;
            background: var(--accent);
            color: white;
            font-size: .68rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
            min-width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid var(--border);
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            background: var(--bg3);
            border-radius: var(--radius);
            margin-bottom: 10px;
        }

        .user-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: .9rem; color: white;
        }

        .user-name { font-size: .85rem; font-weight: 700; color: var(--text); }
        .user-role { font-size: .72rem; color: var(--text-muted); }

        /* Main content */
        .main {
            margin-right: var(--sidebar-width);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Header */
        .header {
            height: var(--header-height);
            background: var(--bg2);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky; top: 0; z-index: 100;
        }

        .header-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text);
        }

        .header-actions { display: flex; align-items: center; gap: 12px; }

        .header-btn {
            display: flex; align-items: center; gap: 6px;
            padding: 7px 14px;
            border-radius: var(--radius);
            font-family: var(--font); font-size: .82rem; font-weight: 600;
            cursor: pointer; text-decoration: none; border: none;
            transition: all .2s;
        }

        .header-btn-ghost {
            background: rgba(255,255,255,.05);
            border: 1px solid var(--border);
            color: var(--text-muted);
        }
        .header-btn-ghost:hover { color: var(--text); background: rgba(255,255,255,.08); }

        .header-btn-primary {
            background: var(--primary);
            color: white;
        }
        .header-btn-primary:hover { background: var(--primary-dark); }

        /* Page content */
        .content { padding: 28px; flex: 1; }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .page-title { font-size: 1.4rem; font-weight: 800; }
        .page-title small { display: block; font-size: .8rem; font-weight: 400; color: var(--text-muted); margin-top: 2px; }

        /* Cards */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }

        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }

        .card-title { font-size: .95rem; font-weight: 700; }
        .card-body { padding: 20px; }

        /* Stat cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: all .2s;
        }

        .stat-card:hover { border-color: rgba(108,99,255,.4); transform: translateY(-2px); }

        .stat-icon {
            width: 50px; height: 50px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .stat-value { font-size: 1.8rem; font-weight: 900; line-height: 1; }
        .stat-label { font-size: .78rem; color: var(--text-muted); margin-top: 3px; }

        /* Table */
        .table-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; }
        th {
            text-align: right;
            padding: 12px 16px;
            font-size: .78rem; font-weight: 700;
            color: var(--text-muted);
            background: rgba(255,255,255,.03);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border);
            font-size: .875rem;
            color: var(--text);
            vertical-align: middle;
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(255,255,255,.02); }

        /* Badges */
        .badge {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: .72rem; font-weight: 700;
        }

        .badge-green  { background: rgba(67,233,123,.12); color: var(--accent2); border: 1px solid rgba(67,233,123,.2); }
        .badge-red    { background: rgba(255,101,132,.12); color: var(--accent);  border: 1px solid rgba(255,101,132,.2); }
        .badge-purple { background: rgba(108,99,255,.12);  color: var(--primary-light); border: 1px solid rgba(108,99,255,.2); }
        .badge-gray   { background: rgba(255,255,255,.07); color: var(--text-muted); border: 1px solid var(--border); }
        .badge-gold   { background: rgba(247,201,72,.12);  color: var(--gold); border: 1px solid rgba(247,201,72,.2); }

        /* Buttons */
        .btn { display:inline-flex; align-items:center; gap:6px; padding:8px 16px; border-radius:var(--radius); font-family:var(--font); font-size:.85rem; font-weight:600; cursor:pointer; border:none; text-decoration:none; transition:all .2s; }
        .btn-sm { padding:5px 12px; font-size:.78rem; }
        .btn-primary { background:var(--primary); color:white; }
        .btn-primary:hover { background:var(--primary-dark); }
        .btn-danger { background:rgba(255,101,132,.12); color:var(--accent); border:1px solid rgba(255,101,132,.2); }
        .btn-danger:hover { background:rgba(255,101,132,.25); }
        .btn-ghost { background:rgba(255,255,255,.05); color:var(--text-muted); border:1px solid var(--border); }
        .btn-ghost:hover { background:rgba(255,255,255,.1); color:var(--text); }
        .btn-success { background:rgba(67,233,123,.12); color:var(--accent2); border:1px solid rgba(67,233,123,.2); }
        .btn-success:hover { background:rgba(67,233,123,.25); }
        .btn-warning { background:rgba(247,201,72,.12); color:var(--gold); border:1px solid rgba(247,201,72,.2); }
        .btn-warning:hover { background:rgba(247,201,72,.25); }

        /* Alerts */
        .alert { padding:12px 16px; border-radius:var(--radius); font-size:.875rem; font-weight:600; display:flex; align-items:center; gap:10px; margin-bottom:20px; }
        .alert-success { background:rgba(67,233,123,.1); border:1px solid rgba(67,233,123,.25); color:var(--accent2); }
        .alert-error   { background:rgba(255,101,132,.1); border:1px solid rgba(255,101,132,.25); color:var(--accent); }
        .alert-info    { background:rgba(108,99,255,.1);  border:1px solid rgba(108,99,255,.25);  color:var(--primary-light); }

        /* Forms */
        .form-grid { display:grid; gap:20px; }
        .form-grid-2 { grid-template-columns:1fr 1fr; }
        .form-grid-3 { grid-template-columns:1fr 1fr 1fr; }
        .form-group { display:flex; flex-direction:column; gap:6px; }
        .form-group label { font-size:.82rem; font-weight:600; color:var(--text-muted); }
        .form-group label .req { color:var(--accent); }
        .form-control {
            background:var(--bg3); border:1.5px solid rgba(255,255,255,.08);
            border-radius:var(--radius); color:var(--text); font-family:var(--font);
            font-size:.9rem; padding:10px 14px; outline:none; transition:all .2s;
            width:100%;
        }
        .form-control:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(108,99,255,.15); }
        .form-control.is-invalid { border-color:var(--accent); }
        .invalid-msg { font-size:.75rem; color:var(--accent); }
        textarea.form-control { resize:vertical; min-height:100px; }
        .form-hint { font-size:.75rem; color:var(--text-muted); }
        .form-check { display:flex; align-items:center; gap:8px; cursor:pointer; }
        .form-check input[type=checkbox] { width:16px; height:16px; accent-color:var(--primary); cursor:pointer; }
        .form-check-label { font-size:.875rem; font-weight:600; color:var(--text-muted); cursor:pointer; }

        /* Pagination */
        .pagination { display:flex; justify-content:center; gap:6px; padding:20px; }
        .pagination a, .pagination span { display:inline-flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:8px; font-size:.82rem; font-weight:600; text-decoration:none; border:1px solid var(--border); color:var(--text-muted); transition:all .2s; }
        .pagination a:hover { background:rgba(108,99,255,.1); color:var(--primary-light); border-color:rgba(108,99,255,.3); }
        .pagination .active { background:var(--primary); color:white; border-color:var(--primary); }

        /* Thumb */
        .project-thumb { width:50px; height:38px; border-radius:6px; object-fit:cover; background:var(--bg3); display:flex; align-items:center; justify-content:center; font-size:1.1rem; }

        /* Empty state */
        .empty-state { padding:60px 20px; text-align:center; color:var(--text-muted); }
        .empty-state-icon { font-size:3rem; margin-bottom:12px; opacity:.4; }
        .empty-state-text { font-size:.9rem; }

        /* Mobile sidebar toggle */
        .sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.6); z-index:199; }

        /* Toast */
        .toast-wrap { position:fixed; top:76px; left:50%; transform:translateX(-50%); z-index:9999; width:calc(100% - 40px); max-width:500px; }
        .toast {
            padding:12px 18px; border-radius:var(--radius); font-size:.875rem; font-weight:600;
            display:flex; align-items:center; gap:10px;
            animation: toastIn .4s ease forwards;
            margin-bottom:10px;
        }
        .toast-success { background:linear-gradient(135deg,#1a4731,#1f5c3a); border:1px solid rgba(67,233,123,.3); color:var(--accent2); }
        .toast-error   { background:linear-gradient(135deg,#4a1a2a,#5c1f35); border:1px solid rgba(255,101,132,.3); color:var(--accent); }
        @keyframes toastIn { from { opacity:0; transform:translateY(-10px); } to { opacity:1; transform:translateY(0); } }

        /* Responsive */
        @media (max-width:900px) {
            .sidebar { transform:translateX(100%); }
            .sidebar.open { transform:translateX(0); }
            .sidebar-overlay.open { display:block; }
            .main { margin-right:0; }
            .form-grid-2, .form-grid-3 { grid-template-columns:1fr; }
            .stats-grid { grid-template-columns:repeat(2,1fr); }
        }
        @media (max-width:500px) {
            .content { padding:16px; }
            .stats-grid { grid-template-columns:1fr; }
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- Sidebar overlay (mobile) -->
<div class="sidebar-overlay" id="sidebar-overlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<nav class="sidebar" id="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-logo">
        <div class="sidebar-logo-icon">✦</div>
        <span class="sidebar-logo-text">لوحة التحكم</span>
    </a>

    <div class="sidebar-nav">
        <div class="nav-section-title">الرئيسية</div>

        <a href="{{ route('admin.dashboard') }}"
           class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-pie nav-icon"></i>
            الإحصائيات
        </a>

        <div class="nav-section-title" style="margin-top:8px;">المحتوى</div>

        <a href="{{ route('admin.projects.index') }}"
           class="nav-item {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
            <i class="fa-solid fa-briefcase nav-icon"></i>
            المشاريع
        </a>

        <a href="{{ route('admin.categories.index') }}"
           class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="fa-solid fa-tags nav-icon"></i>
            الفئات
        </a>

        <a href="{{ route('admin.services.index') }}"
           class="nav-item {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
            <i class="fa-solid fa-gears nav-icon"></i>
            الخدمات
        </a>

        <div class="nav-section-title" style="margin-top:8px;">التواصل</div>

        <a href="{{ route('admin.messages.index') }}"
           class="nav-item {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
            <i class="fa-solid fa-envelope nav-icon"></i>
            الرسائل
            @php $unread = \App\Models\ContactMessage::whereNull('read_at')->count(); @endphp
            @if($unread > 0)
                <span class="nav-badge">{{ $unread }}</span>
            @endif
        </a>

        <div class="nav-section-title" style="margin-top:8px;">الإعدادات</div>

        <a href="{{ route('admin.settings.index') }}"
           class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <i class="fa-solid fa-sliders nav-icon"></i>
            إعدادات الموقع
        </a>

        <a href="{{ route('home') }}" class="nav-item" target="_blank">
            <i class="fa-solid fa-arrow-up-right-from-square nav-icon"></i>
            عرض الموقع
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">{{ substr(auth()->user()->name ?? 'A', 0, 1) }}</div>
            <div>
                <div class="user-name">{{ auth()->user()->name ?? 'المدير' }}</div>
                <div class="user-role">{{ auth()->user()->role === 'admin' ? 'مدير النظام' : 'محرر' }}</div>
            </div>
        </div>
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-ghost" style="width:100%;justify-content:center;">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                تسجيل الخروج
            </button>
        </form>
    </div>
</nav>

<!-- Main area -->
<div class="main">
    <!-- Header -->
    <header class="header">
        <div style="display:flex;align-items:center;gap:16px;">
            <button onclick="toggleSidebar()" style="display:none;background:none;border:none;color:var(--text);font-size:1.1rem;cursor:pointer;" id="mobile-toggle">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="header-title">@yield('header-title', 'لوحة التحكم')</div>
        </div>
        <div class="header-actions">
            @yield('header-actions')
            <a href="{{ route('home') }}" target="_blank" class="header-btn header-btn-ghost">
                <i class="fa-solid fa-globe"></i>
                الموقع
            </a>
        </div>
    </header>

    <!-- Toast Notifications -->
    <div class="toast-wrap" id="toast-wrap">
        @if(session('success'))
            <div class="toast toast-success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="toast toast-error">
                <i class="fa-solid fa-circle-xmark"></i>
                {{ session('error') }}
            </div>
        @endif
    </div>

    <!-- Content -->
    <main class="content">
        @if($errors->any())
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-xmark"></i>
                <div>
                    <div style="margin-bottom:4px;">يوجد أخطاء في البيانات المدخلة:</div>
                    <ul style="margin:0;padding-right:16px;font-weight:400;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebar-overlay').classList.toggle('open');
}
function closeSidebar(){
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebar-overlay').classList.remove('open');
}

// Auto-dismiss toasts
setTimeout(() => {
    document.querySelectorAll('.toast').forEach(t => {
        t.style.transition = 'opacity .4s';
        t.style.opacity = '0';
        setTimeout(() => t.remove(), 400);
    });
}, 4000);

// Show mobile toggle on small screens
if(window.innerWidth < 900){
    document.getElementById('mobile-toggle').style.display = 'block';
}
</script>
@stack('scripts')
</body>
</html>
