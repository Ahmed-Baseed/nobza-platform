<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nobza | نُبذة - منصة إنشاء محافظ الأعمال الاحترافية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Cairo', sans-serif; background: #fafafa; }
        .gradient-text { background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .pricing-card:hover { transform: translateY(-8px); transition: all 0.3s ease; }
    </style>
</head>
<body class="text-gray-800">

    <nav class="container mx-auto px-6 py-6 flex justify-between items-center">
        <div class="text-2xl font-black text-indigo-600">نُبذة <span class="text-gray-400 font-light">Nobza</span></div>
        <div class="hidden md:flex space-x-8 space-x-reverse text-sm font-bold">
            <a href="#" class="hover:text-indigo-600">المميزات</a>
            <a href="#pricing" class="hover:text-indigo-600">الأسعار</a>
            <a href="/dashboard/login" class="hover:text-indigo-600">تسجيل الدخول</a>
        </div>
        <a href="/dashboard/register" class="bg-indigo-600 text-white px-6 py-2 rounded-full font-bold shadow-lg hover:bg-indigo-700 transition">ابدأ مجاناً</a>
    </nav>

    <header class="container mx-auto px-6 py-20 text-center">
        <h1 class="text-5xl md:text-7xl font-black mb-6 leading-tight">اصنع محفظة أعمالك <br> <span class="gradient-text">بأناقة واحترافية</span></h1>
        <p class="text-xl text-gray-500 mb-10 max-w-2xl mx-auto">نُبذة هي المنصة الأسهل للمستقلين والمبدعين في العالم العربي لإنشاء موقع شخصي يعكس هويتهم ويجذب عملائهم.</p>
        <div class="flex flex-col md:flex-row justify-center gap-4">
            <a href="/dashboard/register" class="bg-indigo-600 text-white px-10 py-4 rounded-xl text-lg font-bold shadow-xl hover:bg-indigo-700 transition">أنشئ حسابك الآن</a>
            <a href="#pricing" class="bg-white border border-gray-200 px-10 py-4 rounded-xl text-lg font-bold hover:bg-gray-50 transition">شاهد الخطط</a>
        </div>
    </header>

    <section id="pricing" class="bg-white py-24">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-black mb-4">خطط تناسب طموحك</h2>
                <p class="text-gray-500">اختر الخطة المناسبة وابدأ في بناء علامتك التجارية الشخصية</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($plans as $plan)
                <div class="pricing-card bg-gray-50 border border-gray-100 p-8 rounded-3xl @if($plan->is_featured) ring-4 ring-indigo-500 @endif relative">
                    @if($plan->is_featured)
                    <span class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-indigo-500 text-white px-4 py-1 rounded-full text-sm font-bold">الأكثر طلباً</span>
                    @endif
                    <h3 class="text-xl font-bold mb-4">{{ $plan->name }}</h3>
                    <div class="mb-6">
                        <span class="text-4xl font-black">{{ $plan->price_monthly_sar }}</span>
                        <span class="text-gray-500">ر.س / شهرياً</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        @foreach($plan->features as $feature)
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-green-500 text-sm"></i>
                            <span>{{ $feature }}</span>
                        </li>
                        @endforeach
                    </ul>
                    <a href="/dashboard/register?plan={{ $plan->id }}" class="block text-center w-full py-3 rounded-xl font-bold @if($plan->is_featured) bg-indigo-600 text-white @else bg-white border border-gray-200 @endif">اشترك الآن</a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-6 text-center">
            <div class="text-2xl font-black mb-4">نُبذة</div>
            <p class="text-gray-400 mb-8">نحوّل أعمالك إلى قصة نجاح بصرية.</p>
            <div class="text-sm text-gray-500">© {{ date('Y') }} نُبذة - جميع الحقوق محفوظة</div>
        </div>
    </footer>

</body>
</html>
