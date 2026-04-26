<section id="about" class="section">
    <div class="container">
        <div class="about-grid">
            <div class="about-image-wrap reveal">
                <div class="about-image-card">
                    @if($site->about_image)
                        <img src="{{ asset('storage/'.$site->about_image) }}" alt="About" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <span class="about-emoji">👨‍💻</span>
                    @endif
                </div>
                <div class="about-float-card about-float-card-1">
                    <div class="float-card-icon float-card-icon-green"><i class="fa-solid fa-check"></i></div>
                    <div class="float-card-text">
                        <strong>مشاريع ناجحة</strong>
                        <span>+{{ $projects->count() }} مشروع منجز</span>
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
                <p class="about-text">{{ $site->about_text ?? '' }}</p>
                @if($site->about_text_2)
                    <p class="about-text" style="margin-top:-20px;">{{ $site->about_text_2 }}</p>
                @endif
                
                @if($site->skills)
                    <p style="font-size:1rem;font-weight:700;margin-bottom:16px;">المهارات التقنية</p>
                    <div class="skills-grid">
                        @foreach($site->skills as $skill)
                            <div class="skill-item">{{ $skill }}</div>
                        @endforeach
                    </div>
                @else
                    <p style="font-size:1rem;font-weight:700;margin-bottom:16px;">المهارات التقنية</p>
                    <div class="skills-grid">
                        @foreach(['⚡ Laravel / PHP','🎨 HTML / CSS','⚙️ JavaScript / Vue','🗄️ MySQL / SQLite','📱 تصميم متجاوب','🎭 Figma / UI UX','🚀 Git / DevOps','🔒 الأمن وAPI','📊 SEO / Analytics'] as $skill)
                        <div class="skill-item">{{ $skill }}</div>
                        @endforeach
                    </div>
                @endif
                
                <div style="display:flex;gap:16px;flex-wrap:wrap;">
                    <a href="#portfolio" class="btn btn-primary"><i class="fa-solid fa-eye"></i> استعرض أعمالي</a>
                    <a href="#contact" class="btn btn-outline"><i class="fa-solid fa-download"></i> تحميل السيرة الذاتية</a>
                </div>
            </div>
        </div>
    </div>
</section>
