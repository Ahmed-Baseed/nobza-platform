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
                        <a href="{{ route('portfolio.show', ['tenant' => $tenant->slug, 'slug' => $project->slug]) }}" aria-label="عرض تفاصيل {{ $project->title }}">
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
                        <a href="{{ route('portfolio.show', ['tenant' => $tenant->slug, 'slug' => $project->slug]) }}" class="btn btn-ghost" style="padding:8px 16px;font-size:.8rem;">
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
