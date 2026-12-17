<x-layout class="py-5">
    <div class="max-w-5xl mx-auto px-4">
        <br>
        {{-- Header --}}
        <header class="py-10">
            <h5 class="font-bold text-foreground">Ideas 💡</h5>
            <p class="text-muted-foreground text-sm mt-1">Capture your thoughts. Make a plan.</p>
        </header>
        <x-form.message />

        <x-card x-data @click="$dispatch('open-modal', { name: 'create-idea' })" data-test="create-idea-button" is="button"
            class="mt-10 space-y-3 cursor-pointer h-32 w-full text-left">
            <p>What'd the idea?</p>
        </x-card>
        <br>
        <x-filter />
        <br>
        {{-- Empty State --}}
        @if ($ideas->isEmpty())
            <div class="flex flex-col items-center justify-center py-24 text-center">
                <div class="text-6xl mb-4">💡</div>
                <h2 class="text-xl font-semibold mb-2">No ideas yet</h2>
                <p class="text-muted-foreground mb-6">Start by adding your first idea and let it grow.</p>
                <a href="#" class="btn">Get Started</a>
            </div>
        {{-- Ideas Grid --}}
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($ideas as $idea)
                    @php
                        $status = $idea->status->value;
                        $dotClass = match (true) {
                            str_contains(strtolower($status), 'open') => 'bg-emerald-400',
                            str_contains(strtolower($status), 'progress') => 'bg-amber-400',
                            str_contains(strtolower($status), 'closed') => 'bg-rose-400',
                            default => 'bg-slate-400',
                        };
                        $badgeClass = match (true) {
                            str_contains(strtolower($status), 'open')
                                => 'bg-emerald-500/10 text-emerald-400 ring-emerald-500/20',
                            str_contains(strtolower($status), 'progress')
                                => 'bg-amber-500/10 text-amber-400 ring-amber-500/20',
                            str_contains(strtolower($status), 'closed')
                                => 'bg-rose-500/10 text-rose-400 ring-rose-500/20',
                            default => 'bg-slate-500/10 text-slate-400 ring-slate-500/20',
                        };
                    @endphp
                    <x-card
                        class="group relative overflow-hidden transition-all duration-300 hover:shadow-xl hover:shadow-black/20 hover:-translate-y-1 hover:border-white/10">
                        @if ($idea->image_path)
                            <img src="{{ asset('storage/' . $idea->image_path) }}" alt="Idea Image"
                                class="w-full h-48 object-cover rounded-t-lg mb-4">
                        @endif
                        {{-- Subtle top gradient line --}}
                        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>
                        {{-- Status Badge --}}
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold ring-1 {{ $badgeClass }} mb-3">
                            <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }} animate-pulse"></span>
                            {{ $status }}
                        </span>
                        {{-- Title --}}
                        <h3 class="text-base font-semibold text-white leading-snug tracking-tight line-clamp-2 mb-2">
                            {{ $idea->title }}
                        </h3>
                        {{-- Description --}}
                        <p class="text-sm text-muted-foreground leading-relaxed line-clamp-3">
                            {{ $idea->description }}
                        </p>
                        {{-- Footer --}}
                        <div class="flex items-center justify-between mt-4 pt-3 border-t border-white/5">
                            <span class="text-xs text-muted-foreground/70">
                                {{ $idea->created_at->diffForHumans() }}
                            </span>
                            <a href="{{ route('ideas.show', $idea->id) }}"
                                class="inline-flex items-center gap-1.5 text-xs font-medium px-3 py-1.5 rounded-md
                                       bg-white/5 hover:bg-white/10 text-white/80 hover:text-white
                                       ring-1 ring-white/10 hover:ring-white/20
                                       transition-all duration-200">
                                Explore
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                    </x-card>
                @endforeach
            </div>
        @endif

        <x-idea.modal />

    </div>
</x-layout>
