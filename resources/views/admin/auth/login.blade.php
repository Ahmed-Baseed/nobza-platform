<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول — لوحة التحكم</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
        :root{--primary:#6C63FF;--accent:#FF6584;--bg:#0d0d1a;--bg2:#12122b;--card:#161630;--border:rgba(108,99,255,.18);--text:#E8E8FF;--text-muted:#9898BB;--font:'Cairo',sans-serif;}
        body{font-family:var(--font);background:var(--bg);color:var(--text);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
        .orb{position:fixed;border-radius:50%;filter:blur(80px);opacity:.15;pointer-events:none;}
        .orb-1{width:500px;height:500px;background:radial-gradient(circle,#6C63FF,transparent);top:-150px;right:-150px;}
        .orb-2{width:400px;height:400px;background:radial-gradient(circle,#FF6584,transparent);bottom:-100px;left:-100px;}
        .login-box{width:100%;max-width:420px;background:var(--card);border:1px solid var(--border);border-radius:20px;padding:40px;position:relative;z-index:1;}
        .login-logo{text-align:center;margin-bottom:32px;}
        .login-logo-icon{width:56px;height:56px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:14px;display:inline-flex;align-items:center;justify-content:center;font-size:1.5rem;color:white;margin-bottom:12px;}
        .login-title{font-size:1.4rem;font-weight:800;}
        .login-sub{font-size:.85rem;color:var(--text-muted);margin-top:4px;}
        .form-group{margin-bottom:18px;}
        .form-group label{display:block;font-size:.82rem;font-weight:600;color:var(--text-muted);margin-bottom:7px;}
        .form-input-wrap{position:relative;}
        .form-input-icon{position:absolute;right:12px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.85rem;}
        .form-input{width:100%;background:rgba(255,255,255,.04);border:1.5px solid rgba(255,255,255,.08);border-radius:10px;color:var(--text);font-family:var(--font);font-size:.9rem;padding:11px 38px 11px 14px;outline:none;transition:all .2s;}
        .form-input:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(108,99,255,.15);}
        .form-input.is-invalid{border-color:var(--accent);}
        .invalid-msg{font-size:.78rem;color:var(--accent);margin-top:5px;display:flex;align-items:center;gap:4px;}
        .remember{display:flex;align-items:center;gap:8px;font-size:.85rem;color:var(--text-muted);}
        .remember input{accent-color:var(--primary);}
        .btn-login{width:100%;padding:13px;background:linear-gradient(135deg,var(--primary),#5a52d5);color:white;border:none;border-radius:10px;font-family:var(--font);font-size:.95rem;font-weight:700;cursor:pointer;margin-top:24px;transition:all .2s;}
        .btn-login:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(108,99,255,.4);}
        .back-link{display:block;text-align:center;margin-top:18px;font-size:.82rem;color:var(--text-muted);text-decoration:none;transition:color .2s;}
        .back-link:hover{color:var(--primary-light);}
    </style>
</head>
<body>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<div class="login-box">
    <div class="login-logo">
        <div class="login-logo-icon">✦</div>
        <div class="login-title">لوحة التحكم</div>
        <div class="login-sub">سجّل الدخول للمتابعة</div>
    </div>

    <form action="{{ route('admin.login.post') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">البريد الإلكتروني</label>
            <div class="form-input-wrap">
                <i class="fa-solid fa-envelope form-input-icon"></i>
                <input type="email" id="email" name="email" class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                    value="{{ old('email') }}" placeholder="admin@example.com" autocomplete="email" required>
            </div>
            @error('email')
                <div class="invalid-msg"><i class="fa-solid fa-circle-exclamation"></i>{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">كلمة المرور</label>
            <div class="form-input-wrap">
                <i class="fa-solid fa-lock form-input-icon"></i>
                <input type="password" id="password" name="password" class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                    placeholder="••••••••" autocomplete="current-password" required>
            </div>
            @error('password')
                <div class="invalid-msg"><i class="fa-solid fa-circle-exclamation"></i>{{ $message }}</div>
            @enderror
        </div>

        <label class="remember">
            <input type="checkbox" name="remember"> تذكّرني
        </label>

        <button type="submit" class="btn-login">
            <i class="fa-solid fa-unlock-keyhole" style="margin-left:6px;"></i>
            دخول
        </button>
    </form>

    <a href="{{ route('home') }}" class="back-link">
        <i class="fa-solid fa-arrow-right" style="margin-left:4px;"></i>
        العودة للموقع
    </a>
</div>
</body>
</html>
