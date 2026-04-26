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
            <p style="color:var(--text-muted); grid-column: 1/-1; text-align: center;">لا توجد خدمات متاحة حالياً</p>
            @endforelse
        </div>
    </div>
</section>
