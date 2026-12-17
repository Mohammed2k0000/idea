@props(['name', 'title'])
<div class="fixed inset-0 flex items-center justify-center z-50 bg-black/50 backdrop-blur-sm border border-border"
    x-data="{ show: false, name: @js($name) }"
    x-show="show"
    x-transition:enter="duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="duration-300"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    aria-modal="dialog"
    aria-labelledby="modal-{{ $name }}-title"
    :aria-hidden="!show"
    tabindex="-1"
    @open-modal.window="if($event.detail.name === name) show = true;"
    @close-modal.window="show = false;">

    <x-card @click.away="show = false" class="shadow-lg max-w-2xl w-full max-h-[80vh] overflow-y-auto">
        <div>
            <h2 id="modal-{{ $name }}-title" class="text-lg font-semibold">{{ $title }}</h2>
        </div>
        <div class="mt-4">
            {{ $slot }}
        </div>
    </x-card>
</div>
