@if (session('success'))
<div
    x-data="{ show: true }"
    x-show="show"
    x-init="setTimeout(() => show = false, 4000)"
    x-transition:leave="transition ease-in duration-300"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 -translate-y-2"
    role="alert"
    class="relative flex items-start gap-3.5 px-4 py-3.5 rounded-xl overflow-hidden
           border border-emerald-400/20
           bg-white/[0.03] backdrop-blur-md
           shadow-[0_0_0_1px_rgba(52,211,153,0.06)_inset,0_4px_24px_rgba(52,211,153,0.07)]">

    {{-- top streak --}}
    <div class="absolute top-0 left-0 right-0 h-px rounded-t-xl
                bg-gradient-to-r from-emerald-400/50 to-transparent"></div>

    {{-- icon --}}
    <div class="shrink-0 mt-0.5 w-8 h-8 rounded-full flex items-center justify-center
                bg-emerald-400/10 shadow-[0_0_10px_rgba(52,211,153,0.2)]">
        <svg class="w-4 h-4 text-emerald-400" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
        </svg>
    </div>

    {{-- text --}}
    <div class="flex-1">
        <p class="text-[0.7rem] font-semibold tracking-widest uppercase text-emerald-300 mb-0.5">
            Success
        </p>
        <p class="text-sm text-white/60 leading-relaxed">
            {{ session('success') }}
        </p>
    </div>

    {{-- dismiss --}}
    <button @click="show = false"
            class="shrink-0 mt-0.5 w-6 h-6 flex items-center justify-center rounded-md
                   bg-white/5 text-white/30 hover:bg-white/10 hover:text-white/60
                   transition-all duration-150 cursor-pointer">
        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
    </button>

    {{-- auto-dismiss progress bar --}}
    <div class="absolute bottom-0 left-0 h-0.5 rounded-bl-xl
                bg-gradient-to-r from-emerald-400 to-emerald-300
                animate-[shrink_4s_linear_forwards]"></div>
</div>
@endif
