<x-layout>
    <div class="py-8 max-w-5xl mx-auto px-4">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-8">
            <a href="{{ route('ideas.index') }}"
                class="inline-flex items-center gap-1.5 text-sm font-medium px-3 py-1.5 rounded-md
                       bg-white/5 hover:bg-white/10 text-white/70 hover:text-white
                       ring-1 ring-white/10 hover:ring-white/20
                       transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                        clip-rule="evenodd" />
                </svg>
                Back to Ideas
            </a>

            <div class="flex items-center gap-2">
                <button href="#"  x-data @click="$dispatch('open-modal', { name: 'edit-idea' })"
                    class="inline-flex items-center gap-1.5 text-sm font-medium px-4 py-2 rounded-md
                           bg-indigo-500/10 hover:bg-indigo-500/20 text-indigo-300 hover:text-indigo-200
                           ring-1 ring-indigo-400/20 hover:ring-indigo-400/40
                           transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                        <path
                            d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                    </svg>
                    Edit
                </button>

                <form action="{{ route('ideas.destroy', $idea->id) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this idea?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 text-sm font-medium px-4 py-2 rounded-md
                               bg-red-500/10 hover:bg-red-500/20 text-red-300 hover:text-red-200
                               ring-1 ring-red-400/20 hover:ring-red-400/40
                               transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm4 0a1 1 0 112 0v6a1 1 0 11-2 0V8z"
                                clip-rule="evenodd" />
                        </svg>
                        Delete
                    </button>
                </form>
            </div>
        </div>
        <x-form.message />
        <br>
        @if ($idea->image_path)
            <img src="{{ asset('storage/' . $idea->image_path) }}" alt="Idea Image"
                class="w-full h-48 object-cover rounded-t-lg mb-4">
        @endif

        {{-- Title --}}
        <div class="mb-8">
            <h1 class="text-3xl sm:text-4xl font-bold text-foreground tracking-tight">
                {{ $idea->title }}
            </h1>
            <p class="mt-2 text-sm text-white/40">
                Created {{ $idea->created_at->diffForHumans() }}
            </p>
        </div>
        {{-- Status Badge --}}
        <span
            class="inline-block mb-8 px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider ring-1 bg-white/5 text-white/60 ring-white/15">
            {{ $idea->status->name }}
        </span>
        {{-- Description Card --}}
        <div class="rounded-2xl bg-white/5 backdrop-blur-xl ring-1 ring-white/10 shadow-xl p-6 mb-8">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-emerald-400/80 mb-3">
                Description
            </h2>
            <p class="text-foreground/90 leading-relaxed whitespace-pre-line">
                {{ $idea->description }}
            </p>
        </div>

        @if (!empty($idea->links))
            <div class="rounded-2xl bg-white/5 backdrop-blur-xl ring-1 ring-white/10 shadow-xl p-6 mt-8">
                <h2 class="text-sm font-semibold uppercase tracking-wider text-emerald-400/80 mb-5">
                    Resources
                </h2>

                <div class="space-y-3">
                    @foreach ($idea->links as $link)
                        <a href="{{ $link }}" target="_blank" rel="noopener noreferrer"
                            class="group flex items-center gap-3 px-4 py-3 rounded-xl
                           bg-white/5 hover:bg-white/10
                           ring-1 ring-white/10 hover:ring-emerald-400/30
                           transition-all duration-200">

                            <span
                                class="flex-shrink-0 w-9 h-9 flex items-center justify-center rounded-lg
                                 bg-emerald-500/10 text-emerald-400
                                 ring-1 ring-emerald-400/20">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path
                                        d="M12.586 4.586a2 2 0 112.828 2.828l-3 3a2 2 0 01-2.828 0 1 1 0 00-1.414 1.414 4 4 0 005.656 0l3-3a4 4 0 00-5.656-5.656l-1.5 1.5a1 1 0 101.414 1.414l1.5-1.5z" />
                                    <path
                                        d="M7.414 15.414a2 2 0 01-2.828-2.828l3-3a2 2 0 012.828 0 1 1 0 001.414-1.414 4 4 0 00-5.656 0l-3 3a4 4 0 005.656 5.656l1.5-1.5a1 1 0 10-1.414-1.414l-1.5 1.5z" />
                                </svg>
                            </span>

                            <span
                                class="flex-1 min-w-0 text-sm text-foreground/80 group-hover:text-foreground truncate">
                                {{ $link }}
                            </span>

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-4 h-4 flex-shrink-0 text-white/30 group-hover:text-emerald-400 transition-colors"
                                viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M5.22 14.78a.75.75 0 001.06 0l7.22-7.22v5.69a.75.75 0 001.5 0v-7.5a.75.75 0 00-.75-.75h-7.5a.75.75 0 000 1.5h5.69l-7.22 7.22a.75.75 0 000 1.06z"
                                    clip-rule="evenodd" />
                            </svg>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
        <br>
        {{-- Steps --}}
        @if ($idea->steps->isNotEmpty())
            <div class="rounded-2xl bg-white/5 backdrop-blur-xl ring-1 ring-white/10 shadow-xl p-6">
                <h2 class="text-sm font-semibold uppercase tracking-wider text-indigo-400/80 mb-5">
                    Steps
                </h2>

                <ol class="space-y-3">
                    @foreach ($idea->steps as $step)
                        <x-card>
                            <form action="{{ route('steps.update', $step->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="flex items-center gap-x-4 w-full text-left">
                                    <span
                                        class="size-5 flex-shrink-0 rounded-full flex items-center justify-center transition-colors
                                {{ $step->completed == 1
                                    ? 'bg-emerald-500 text-white ring-1 ring-emerald-400'
                                    : 'bg-white/5 ring-1 ring-white/20 hover:ring-white/40' }}">
                                        @if ($step->completed == 1)
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 20 20"
                                                fill="currentColor">
                                                <path fill-rule="evenodd"
                                                    d="M16.704 5.29a1 1 0 010 1.42l-7.5 7.5a1 1 0 01-1.42 0l-3.5-3.5a1 1 0 111.42-1.42L8.5 12.08l6.79-6.79a1 1 0 011.42 0z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        @endif
                                    </span>

                                    <span
                                        class="{{ $step->completed == 1 ? 'text-foreground/60 line-through' : 'text-foreground/85' }}">
                                        {{ $step->description }}
                                    </span>
                                </button>
                            </form>
                        </x-card>
                    @endforeach
                </ol>
            </div>
        @endif

    </div>

    {{-- Model --}}

      <x-idea.modal  :idea="$idea"/>
</x-layout>
