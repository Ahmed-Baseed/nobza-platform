<section id="hero">
    <div class="hero-content">
        <div class="hero-avatar-wrap">
            @if($site->avatar)
                <img src="{{ asset('storage/'.$site->avatar) }}" alt="{{ $site->hero_title }}" class="hero-avatar-img">
            @else
                <div class="hero-avatar-fallback">{{ mb_substr($site->hero_title ?? $tenant->name, 0, 1) }}</div>
            @endif
            <div class="hero-status-dot" title="متاح للعمل"></div>
        </div>
        <div class="hero-greeting"><span>👋</span> مرحباً، أنا</div>
        <h1 class="hero-name"><span class="gradient-text">{{ $site->hero_title ?? $tenant->name }}</span></h1>
        
        @php 
            $subtitleStr = $site->hero_subtitle ?? 'مطور ويب · مصمم UI/UX · خبير تقني';
            $subtitleParts = explode('·', $subtitleStr); 
        @endphp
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
        <p class="hero-intro">{{ $site->hero_intro ?? '' }}</p>
        <div class="hero-cta">
            <a href="#portfolio" class="btn btn-primary"><i class="fa-solid fa-briefcase"></i> استعرض أعمالي</a>
            <a href="#contact" class="btn btn-outline"><i class="fa-solid fa-envelope"></i> تواصل معي</a>
            @if($site->whatsapp_number)
                <a href="https://wa.me/{{ $site->whatsapp_number }}?text={{ urlencode('مرحباً، أود التواصل معك بخصوص مشروع') }}"
                   class="btn btn-ghost" target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-whatsapp"></i> واتساب
                </a>
            @endif
        </div>
        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-num" data-count="{{ $projects->count() }}">0</div>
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
