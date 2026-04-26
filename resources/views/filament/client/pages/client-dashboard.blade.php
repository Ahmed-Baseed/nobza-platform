<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Total Projects --}}
        <div class="fi-wi-stats-overview-stat relative rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="flex items-center gap-x-3">
                <div class="rounded-lg bg-primary-50 p-2 dark:bg-primary-950">
                    <x-heroicon-o-folder-open class="h-6 w-6 text-primary-600 dark:text-primary-400" />
                </div>
                <div>
                    <p class="text-sm font-medium leading-6 text-gray-500 dark:text-gray-400">إجمالي المشاريع</p>
                    <p class="mt-1 text-3xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $this->totalProjects }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ \App\Filament\Client\Resources\ProjectResource::getUrl('index') }}" class="text-xs font-semibold text-primary-600 dark:text-primary-400 hover:underline">إدارة المشاريع &larr;</a>
            </div>
        </div>

        {{-- Total Services --}}
        <div class="fi-wi-stats-overview-stat relative rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="flex items-center gap-x-3">
                <div class="rounded-lg bg-amber-50 p-2 dark:bg-amber-950">
                    <x-heroicon-o-sparkles class="h-6 w-6 text-amber-600 dark:text-amber-400" />
                </div>
                <div>
                    <p class="text-sm font-medium leading-6 text-gray-500 dark:text-gray-400">خِدْماتِي</p>
                    <p class="mt-1 text-3xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $this->totalServices }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ \App\Filament\Client\Resources\ServiceResource::getUrl('index') }}" class="text-xs font-semibold text-amber-600 dark:text-amber-400 hover:underline">تعديل الخدمات &larr;</a>
            </div>
        </div>

        {{-- Unread Messages --}}
        <div class="fi-wi-stats-overview-stat relative rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="flex items-center gap-x-3">
                <div class="rounded-lg bg-rose-50 p-2 dark:bg-rose-950">
                    <x-heroicon-o-envelope-open class="h-6 w-6 text-rose-600 dark:text-rose-400" />
                </div>
                <div>
                    <p class="text-sm font-medium leading-6 text-gray-500 dark:text-gray-400">رسائل لم تُقرأ</p>
                    <p class="mt-1 text-3xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $this->unreadMessages }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ \App\Filament\Client\Resources\ContactMessageResource::getUrl('index') }}" class="text-xs font-semibold text-rose-600 dark:text-rose-400 hover:underline">عرض الرسائل &larr;</a>
            </div>
        </div>

        {{-- Publication Status --}}
        <div class="fi-wi-stats-overview-stat relative rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="flex items-center gap-x-3">
                <div class="rounded-lg {{ $this->isPublished ? 'bg-emerald-50 dark:bg-emerald-950' : 'bg-gray-50 dark:bg-gray-800' }} p-2">
                    <x-heroicon-o-globe-alt class="h-6 w-6 {{ $this->isPublished ? 'text-emerald-600 dark:text-emerald-400' : 'text-gray-500' }}" />
                </div>
                <div>
                    <p class="text-sm font-medium leading-6 text-gray-500 dark:text-gray-400">حالة الموقع</p>
                    <p class="mt-1 text-lg font-bold tracking-tight {{ $this->isPublished ? 'text-emerald-600 dark:text-emerald-400' : 'text-gray-500' }}">
                        {{ $this->isPublished ? 'مَنْشُور' : 'مخفي' }}
                    </p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ \App\Filament\Client\Pages\SiteSettingsPage::getUrl() }}" class="text-xs font-semibold text-gray-600 dark:text-gray-400 hover:underline">تغيير الحالة &larr;</a>
            </div>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <h3 class="text-lg font-bold text-gray-950 dark:text-white pb-4 border-b border-gray-100 dark:border-white/10">رابط محفظتك</h3>
            <div class="mt-4 flex items-center gap-3">
                <div class="flex-1 bg-gray-50 dark:bg-gray-800 p-3 rounded-lg border border-gray-200 dark:border-white/10 select-all font-mono text-sm">
                    {{ $this->portfolioUrl }}
                </div>
                <x-filament::button
                    href="{{ $this->portfolioUrl }}"
                    tag="a"
                    target="_blank"
                    icon="heroicon-o-arrow-top-right-on-square"
                >
                    زيارة الموقع
                </x-filament::button>
            </div>
            <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                هذا هو الرابط الذي يمكنك مشاركته مع عملائك لعرض أعمالك.
            </p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <h3 class="text-lg font-bold text-gray-950 dark:text-white pb-4 border-b border-gray-100 dark:border-white/10">إجراءات سريعة</h3>
            <div class="mt-4 grid grid-cols-2 gap-4">
                <x-filament::button
                    href="{{ \App\Filament\Client\Resources\ProjectResource::getUrl('create') }}"
                    tag="a"
                    icon="heroicon-o-plus"
                    outlined
                >
                    إضافة مشروع
                </x-filament::button>
                <x-filament::button
                    href="{{ \App\Filament\Client\Pages\SiteSettingsPage::getUrl() }}"
                    tag="a"
                    icon="heroicon-o-cog-6-tooth"
                    outlined
                    color="gray"
                >
                    إعدادات الموقع
                </x-filament::button>
            </div>
        </div>
    </div>
</x-filament-panels::page>
