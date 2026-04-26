<section id="contact" class="section">
    <div class="container">
        <div style="text-align:center;margin-bottom:16px;">
            <div class="section-badge" style="display:inline-flex;"><i class="fa-solid fa-envelope"></i> تواصل معي</div>
        </div>
        <h2 class="section-title reveal" style="text-align:center;">لنبني شيئاً <span class="gradient-text">رائعاً معاً</span></h2>
        <p class="section-desc reveal reveal-delay-1" style="text-align:center;margin:0 auto 48px;">هل لديك مشروع في ذهنك؟ تواصل معي الآن وسنحوّل أفكارك إلى واقع رقمي مبهر</p>

        <div class="contact-grid">
            <div class="reveal">
                @if($site->phone || $site->whatsapp_number)
                <div class="contact-info-card">
                    <div class="contact-icon"><i class="fa-solid fa-phone"></i></div>
                    <div>
                        <div class="contact-info-label">رقم الهاتف</div>
                        <div class="contact-info-value" dir="ltr">{{ $site->phone ?? $site->whatsapp_number }}</div>
                    </div>
                </div>
                @endif
                
                @if($site->email)
                <div class="contact-info-card">
                    <div class="contact-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div>
                        <div class="contact-info-label">البريد الإلكتروني</div>
                        <div class="contact-info-value">{{ $site->email }}</div>
                    </div>
                </div>
                @endif
                
                @if($site->location)
                <div class="contact-info-card">
                    <div class="contact-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div>
                        <div class="contact-info-label">الموقع</div>
                        <div class="contact-info-value">{{ $site->location }}</div>
                    </div>
                </div>
                @endif
                
                @if($site->working_hours)
                <div class="contact-info-card">
                    <div class="contact-icon"><i class="fa-solid fa-clock"></i></div>
                    <div>
                        <div class="contact-info-label">أوقات التواصل</div>
                        <div class="contact-info-value">{{ $site->working_hours }}</div>
                    </div>
                </div>
                @endif
                
                <div class="contact-social">
                    @if($site->whatsapp_number)
                    <a href="https://wa.me/{{ $site->whatsapp_number }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="واتساب">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                    @endif
                    
                    @if($site->twitter_url)
                    <a href="{{ $site->twitter_url }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="تويتر">
                        <i class="fa-brands fa-x-twitter"></i>
                    </a>
                    @endif
                    
                    @if($site->linkedin_url)
                    <a href="{{ $site->linkedin_url }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="لينكدإن">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>
                    @endif
                    
                    @if($site->github_url)
                    <a href="{{ $site->github_url }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="جيتهاب">
                        <i class="fa-brands fa-github"></i>
                    </a>
                    @endif
                    
                    @if($site->behance_url)
                    <a href="{{ $site->behance_url }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="بيهانس">
                        <i class="fa-brands fa-behance"></i>
                    </a>
                    @endif
                    
                    @if($site->instagram_url)
                    <a href="{{ $site->instagram_url }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="انستقرام">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    @endif
                </div>
            </div>

            <div class="contact-form-wrap reveal reveal-delay-2">
                <div class="form-title">أرسل رسالتك</div>
                <div class="form-subtitle">سأرد عليك خلال 24 ساعة كحد أقصى</div>
                <form action="{{ route('portfolio.contact', $tenant->slug) }}" method="POST" id="contact-form" novalidate>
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
