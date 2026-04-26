<nav class="navbar" id="navbar">
    <div class="nav-inner">
        <a href="#hero" class="nav-logo">
            @if($site->logo)
                <img src="{{ asset('storage/'.$site->logo) }}" alt="Logo" style="height:36px;width:auto;">
            @else
                <div class="nav-logo-icon">✦</div>
            @endif
            <span>{{ $site->hero_title ?? $tenant->name }}</span>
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
