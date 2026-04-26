<script>
(function(){
    'use strict';
    const navbar = document.getElementById('navbar');
    if(navbar) window.addEventListener('scroll', () => navbar.classList.toggle('scrolled', window.scrollY > 40), {passive:true});

    const sections = ['hero','about','portfolio','services','contact'];
    const navLinks = sections.reduce((a,id) => { a[id]=document.getElementById('nav-'+id); return a; }, {});
    const obs = new IntersectionObserver(entries => {
        entries.forEach(e => { if(e.isIntersecting) { Object.values(navLinks).forEach(l=>l&&l.classList.remove('active')); navLinks[e.target.id]?.classList.add('active'); } });
    }, {threshold:.4});
    sections.forEach(id => { const el=document.getElementById(id); if(el) obs.observe(el); });

    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobile-menu');
    if(hamburger && mobileMenu){
        hamburger.addEventListener('click', () => { const open=mobileMenu.classList.toggle('open'); hamburger.classList.toggle('open',open); hamburger.setAttribute('aria-expanded',open); });
        document.querySelectorAll('.mobile-nav-link').forEach(l => l.addEventListener('click', () => { mobileMenu.classList.remove('open'); hamburger.classList.remove('open'); hamburger.setAttribute('aria-expanded','false'); }));
        document.addEventListener('click', e => { if(!hamburger.contains(e.target)&&!mobileMenu.contains(e.target)) { mobileMenu.classList.remove('open'); hamburger.classList.remove('open'); } });
    }

    const revObs = new IntersectionObserver(entries => { entries.forEach(e => { if(e.isIntersecting){ e.target.classList.add('visible'); revObs.unobserve(e.target); } }); }, {threshold:.12});
    document.querySelectorAll('.reveal').forEach(el => revObs.observe(el));

    function animateCounter(el, target) {
        if(target <= 0) { el.textContent = '0+'; return; }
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
        if(spinner) spinner.style.display='block'; if(icon) icon.style.display='none'; if(text) text.textContent='جاري الإرسال...'; if(btn) { btn.disabled=true; btn.style.opacity='.75'; }
    }); }

    document.querySelectorAll('a[href^="#"]').forEach(a => a.addEventListener('click', function(e){
        const attr = this.getAttribute('href');
        if(attr === '#') return;
        const t=document.querySelector(attr);
        if(t){ e.preventDefault(); const top=t.getBoundingClientRect().top+window.scrollY-72-8; window.scrollTo({top,behavior:'smooth'}); }
    }));

    const hc = document.querySelector('.hero-content');
    if(hc){ hc.style.opacity='0'; hc.style.transform='translateY(30px)'; requestAnimationFrame(()=>{ hc.style.transition='opacity .9s ease,transform .9s ease'; hc.style.opacity='1'; hc.style.transform='translateY(0)'; }); }
})();
</script>

{!! $site->custom_js !!}

@if($site->google_analytics_id)
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $site->google_analytics_id }}"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '{{ $site->google_analytics_id }}');
</script>
@endif
