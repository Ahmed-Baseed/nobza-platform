<x-filament-panels::page>
    <form wire:submit.prevent="save">
        {{ $this->form }}

        <div class="mt-6 flex items-center justify-end gap-x-3">
            <x-filament::button type="submit" size="lg">
                حفظ التغييرات
            </x-filament::button>

            <x-filament::button
                href="{{ route('portfolio.index', auth()->user()->tenant->slug) }}"
                tag="a"
                target="_blank"
                color="gray"
                icon="heroicon-o-eye"
                size="lg"
            >
                معاينة الموقع
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
