<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    @include('themes.starter.partials.head')
</head>
<body>

<!-- Animated Background -->
<div class="bg-animated" aria-hidden="true">
    <div class="bg-orb bg-orb-1"></div>
    <div class="bg-orb bg-orb-2"></div>
    <div class="bg-orb bg-orb-3"></div>
</div>

@include('themes.starter.partials.navbar')

<!-- ALERT TOASTS -->
@if(session('success'))
<div class="alert-toast alert-success show" id="alert-toast" role="alert">
    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
</div>
@endif
@if($errors->any())
<div class="alert-toast alert-error show" id="alert-toast-error" role="alert">
    <i class="fa-solid fa-circle-xmark"></i> يوجد أخطاء في النموذج، يرجى مراجعة الحقول.
</div>
@endif

@include('themes.starter.partials.hero')
@include('themes.starter.partials.about')
@include('themes.starter.partials.portfolio-grid')
@include('themes.starter.partials.services-grid')
@include('themes.starter.partials.contact-form')
@include('themes.starter.partials.footer')

@include('themes.starter.partials.scripts')

</body>
</html>
