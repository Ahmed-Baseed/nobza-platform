<footer>
    <div class="container">
        <div class="footer-grid">
            <div>
                <a href="#hero" class="footer-logo">
                    <div class="footer-logo-icon">✦</div>
                    {{ $site->hero_title ?? $tenant->name }}
                </a>
                <p class="footer-desc">{{ $site->site_tagline ?? 'مطور ومصمم ويب متخصص في بناء تجارب رقمية استثنائية.' }}</p>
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
            <div class="footer-copy">© {{ date('Y') }} {{ $site->hero_title ?? $tenant->name }}. صُنع بـ<span> ♥ </span>بواسطة <a href="/" class="text-primary-light">Nobza</a></div>
            <div class="footer-social">
                @if($site->whatsapp_number)
                <a href="https://wa.me/{{ $site->whatsapp_number }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="واتساب">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>
                @endif
                
                @if($site->twitter_url)<a href="{{ $site->twitter_url }}" class="social-btn" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-x-twitter"></i></a>@endif
                @if($site->linkedin_url)<a href="{{ $site->linkedin_url }}" class="social-btn" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-linkedin-in"></i></a>@endif
                @if($site->github_url)<a href="{{ $site->github_url }}" class="social-btn" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-github"></i></a>@endif
            </div>
        </div>
    </div>
</footer>

@if($site->whatsapp_number)
<!-- WHATSAPP FLOAT -->
<a href="https://wa.me/{{ $site->whatsapp_number }}?text={{ urlencode('مرحباً، أود التواصل معك بخصوص مشروع جديد') }}"
   class="whatsapp-float" target="_blank" rel="noopener noreferrer"
   id="whatsapp-float-btn" aria-label="تواصل عبر واتساب">
    <i class="fa-brands fa-whatsapp"></i>
    <span class="whatsapp-tooltip">تحدث معي على واتساب! 💬</span>
</a>
@endif
