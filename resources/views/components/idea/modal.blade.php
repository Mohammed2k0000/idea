@props(['idea' => new \App\Models\Idea()])
        <x-model name="{{ $idea->exists ? 'edit-idea' : 'create-idea' }}" title="{{ $idea->exists ? 'Edit Idea' : 'Create New Idea' }}">
            <form x-data="{
               status: @js(old('status', $idea->status->value ?? \App\IdeaStatus::Draft->value)),
                newLink: '',
                links: @js(old('links', $idea->links ?? [])),
                newStep: '',
               steps: @js(
    old(
        'steps',
        $idea->steps
            ->map(fn ($step) => [
                'id' => $step->id,
                'description' => $step->description,
                'completed' => $step->completed,
            ])
            ->values()
            ->toArray()
    )
)
            }"
                method="POST"
                action="{{ $idea->exists ? route('ideas.update', $idea->id) : route('ideas.store') }}" class="space-y-4"
                enctype="multipart/form-data">

                @csrf

                @if($idea->exists)
                @method('PATCH')
                @endif

                @if ($errors->any())
                    <pre>{{ print_r($errors->all(), true) }}</pre>
                @endif
                {{-- Title Field --}}
                <div>
                    <x-form.field label="Title" name="title" id="title" type="text"
                        description="What's the idea?" :value="$idea->title ?? ''" autofocus required />
                </div>

                {{-- Status Selection --}}
                <div>
                    <label class="label mb-2 block text-sm font-medium text-white/70">Status</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach (\app\IdeaStatus::cases() as $statusCase)
                            <button type="button" @click="status = @js($statusCase->value)"
                                :class="status === @js($statusCase->value) ?
                                    'bg-indigo-500/30 text-indigo-200 ring-indigo-400/50 shadow-inner' :
                                    'bg-white/5 text-white/50 ring-white/10 hover:bg-white/10 hover:text-white/80 hover:ring-white/20'"
                                data-test="button-status-{{ $statusCase->value }}"
                                class="px-4 py-1.5 rounded-full text-xs font-semibold ring-1 transition-all duration-200 cursor-pointer">
                                {{ $statusCase->label() }}
                            </button>
                        @endforeach
                    </div>
                    <input type="hidden" name="status" :value="status">
                    <x-form.error name="status" />
                </div>

                {{-- Description Field --}}
                <div>
                    <x-form.field label="Description" name="description" id="description" type="textarea"
                        description="Describe your idea in detail." :value="$idea->description ?? ''" required />
                </div>
                {{-- Image Field --}}
                <div class="space-y-2">
                    <label for="image" class="label">Image</label>
                    <input type="file" name="image" accept="image/*">
                    <x-form.error name="image" />
                    @if($idea->image_path)
                    <p class="text-sm text-white/50">Current Image:</p> <center>
                        <img src="{{ asset('storage/' . $idea->image_path) }}" alt="Idea Image" class="w-full h-48 object-cover rounded-lg border border-white/10">
                        </center>
                        <button type="submit" form="delete-image-form" class=" w-full h-10 px-3 py-1 bg-rose-500/10 text-rose-400 hover:bg-rose-500/20 rounded text-xs transition whitespace-nowrap mt-2"
                            >
                            Remove Image
                    @endif
                </div>

        {{-- Steps Field --}}
<div class="pt-2">
    <fieldset class="space-y-3">
        <legend class="text-sm font-medium text-white/70 mb-2">Steps</legend>

        <div class="space-y-2">
            <template x-for="(step, index) in steps" :key="step.id ?? index">
                <div class="flex items-center gap-x-2">

                    <div
                        class="input w-full bg-white/5 text-white/80 px-3 py-2 rounded border border-white/10 text-sm truncate"
                        x-text="step.description">
                    </div>

                    <input
                        type="hidden"
                        :name="`steps[${index}][id]`"
                        :value="step.id">

                    <input
                        type="hidden"
                        :name="`steps[${index}][description]`"
                        :value="step.description">

                    <input
                        type="hidden"
                        :name="`steps[${index}][completed]`"
                        :value="step.completed ? 1 : 0">

                    <button
                        type="button"
                        class="px-3 py-2 bg-rose-500/10 text-rose-400 hover:bg-rose-500/20 rounded text-xs transition whitespace-nowrap"
                        @click="steps.splice(index, 1)">
                        Remove
                    </button>

                </div>
            </template>
        </div>

        <div class="flex gap-x-2 items-center mt-2">

            <input
                x-model="newStep"
                type="text"
                id="new-step"
                placeholder="What's the next step?"
                class="input flex-1 bg-white/5 border border-white/10 rounded px-3 py-2 text-white text-sm"
                spellcheck="false"

                @keydown.enter.prevent="
                    if(newStep.trim()) {
                        steps.push({
                            id: null,
                            description: newStep.trim(),
                            completed: false
                        });

                        newStep = '';
                    }
                "
            >

            <button
                type="button"
                id="add-step"
                class="btn bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded text-sm disabled:opacity-50 transition whitespace-nowrap"

                @click="
                    if(newStep.trim()) {
                        steps.push({
                            id: null,
                            description: newStep.trim(),
                            completed: false
                        });

                        newStep = '';
                    }
                "

                :disabled="!newStep.trim()">

                Add Step

            </button>

        </div>
    </fieldset>
</div>
                {{-- Links Field --}}
                <div class="pt-2">
                    <fieldset class="space-y-3">
                        <legend class="text-sm font-medium text-white/70 mb-2">Links</legend>

                        <div class="space-y-2">
                            <template x-for="(link, index) in links" :key="index">
                                <div class="flex items-center gap-x-2">
                                    <div class="input w-full bg-white/5 text-white/80 px-3 py-2 rounded border border-white/10 text-sm truncate"
                                        x-text="link"></div>

                                    <input type="hidden" name="links[]" :value="link">

                                    <button
    type="button"
    class="px-3 py-2 bg-rose-500/10 text-rose-400 hover:bg-rose-500/20 rounded text-xs transition whitespace-nowrap"
    @click="links.splice(index, 1)">
    Remove
</button>
                                </div>
                            </template>
                        </div>

                        <div class="flex gap-x-2 items-center mt-2">
                            <input x-model="newLink" type="url" id="new-link" placeholder="https://example.com"
                                autocomplete="url"
                                class="input flex-1 bg-white/5 border border-white/10 rounded px-3 py-2 text-white text-sm"
                                spellcheck="false"
                                @keydown.enter.prevent="if(newLink.trim()) { links.push(newLink.trim()); newLink = ''; }">

                            <button type="button"
                                class="btn bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded text-sm disabled:opacity-50 transition whitespace-nowrap"
                                id="add-link"
                                @click="if(newLink.trim()) { links.push(newLink.trim()); newLink = ''; }"
                                :disabled="!newLink.trim()">
                                Add Link
                            </button>
                        </div>
                    </fieldset>
                </div>

                {{-- Actions --}}
                <div class="flex justify-end gap-x-3 pt-4 border-t border-white/5">
                    <button type="button" @click="$dispatch('close-model')"
                        class="px-4 py-2 bg-white/5 text-white/50 ring-white/10 hover:bg-white/10 hover:text-white/80 hover:ring-white/20 transition-all duration-200">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-indigo-500 text-white hover:bg-indigo-600 transition-all duration-200">
                        {{ $idea->exists ? 'Update' : 'Create' }} Idea
                    </button>
                </div>
            </form>
            @if($idea->image_path)
            <form id="delete-image-form" method="POST" action="{{ route('ideas.deleteImage', $idea->id) }}">
                @csrf
                @method('DELETE')
            </form>
            @endif

        </x-model>
