<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Total Tenants --}}
        <div class="fi-wi-stats-overview-stat relative rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="flex items-center gap-x-3">
                <div class="rounded-lg bg-violet-50 p-2 dark:bg-violet-950">
                    <x-heroicon-o-building-storefront class="h-6 w-6 text-violet-600 dark:text-violet-400" />
                </div>
                <div>
                    <p class="text-sm font-medium leading-6 text-gray-500 dark:text-gray-400">إجمالي المستأجرين</p>
                    <p class="mt-1 text-3xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $this->totalTenants }}</p>
                </div>
            </div>
            <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                <span class="font-semibold text-violet-600 dark:text-violet-400">{{ $this->activeTenants }}</span> نشط حالياً
            </p>
        </div>

        {{-- Active Subscriptions --}}
        <div class="fi-wi-stats-overview-stat relative rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="flex items-center gap-x-3">
                <div class="rounded-lg bg-emerald-50 p-2 dark:bg-emerald-950">
                    <x-heroicon-o-credit-card class="h-6 w-6 text-emerald-600 dark:text-emerald-400" />
                </div>
                <div>
                    <p class="text-sm font-medium leading-6 text-gray-500 dark:text-gray-400">اشتراكات نشطة</p>
                    <p class="mt-1 text-3xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $this->activeSubscriptions }}</p>
                </div>
            </div>
        </div>

        {{-- Total Clients --}}
        <div class="fi-wi-stats-overview-stat relative rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="flex items-center gap-x-3">
                <div class="rounded-lg bg-sky-50 p-2 dark:bg-sky-950">
                    <x-heroicon-o-users class="h-6 w-6 text-sky-600 dark:text-sky-400" />
                </div>
                <div>
                    <p class="text-sm font-medium leading-6 text-gray-500 dark:text-gray-400">إجمالي العملاء</p>
                    <p class="mt-1 text-3xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $this->totalUsers }}</p>
                </div>
            </div>
        </div>

        {{-- New Messages --}}
        <div class="fi-wi-stats-overview-stat relative rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="flex items-center gap-x-3">
                <div class="rounded-lg bg-rose-50 p-2 dark:bg-rose-950">
                    <x-heroicon-o-envelope class="h-6 w-6 text-rose-600 dark:text-rose-400" />
                </div>
                <div>
                    <p class="text-sm font-medium leading-6 text-gray-500 dark:text-gray-400">رسائل جديدة</p>
                    <p class="mt-1 text-3xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $this->newMessages }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent tenants --}}
    <div class="mt-6 rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-white/10">
            <h3 class="text-base font-semibold text-gray-950 dark:text-white">آخر المستأجرين المنضمين</h3>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-white/10">
            @foreach(\App\Models\Tenant::with('plan')->latest()->take(5)->get() as $tenant)
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $tenant->name }}</p>
                    <p class="text-sm text-gray-500">/p/{{ $tenant->slug }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {{ $tenant->is_active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-400' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400' }}">
                        {{ $tenant->is_active ? 'نشط' : 'موقوف' }}
                    </span>
                    <span class="text-sm text-gray-500">{{ $tenant->created_at->diffForHumans() }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-filament-panels::page>
