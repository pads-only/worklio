<section class="space-y-6">
    <x-modal name="create-project" :show="$errors->isNotEmpty()" focusable>
        <form class='p-6' method="POST" action="{{ route('project.store', $team->slug) }}" x-data="{submitting : false}" @submit.prevent='submitting = true; $el.submit()'>
            @csrf

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-foreground">
                    Create Project
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Define a new workspace for tasks, collaboration, and progress tracking.
                </p>
            </div>

            {{-- PROJECT NAME --}}
            <div>
                <x-input-label for="name" value="Project Name" required />

                <x-text-input
                    type="text"
                    name="name"
                    id="name"
                    :value="old('name')"
                    required
                    class="mt-2 "
                    placeholder="e.g. Backend API Revamp"
                />

                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            {{-- PROJECT DESCRIPTION --}}
            <div class="mt-6">
                <x-input-label for="description" value="Description (optional)" />

                <textarea
                    name="description"
                    id="description"
                    rows="4"
                    class="mt-2 block w-full rounded-md border border-border bg-background px-3 py-2 text-sm text-foreground shadow-soft focus:border-primary-500 focus:ring-primary-500"
                    placeholder="What is this project about?"
                >{{ old('description') }}</textarea>

                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            {{-- ACTIONS --}}
            <div class="mt-8 flex items-center justify-end gap-3">

                <x-secondary-button x-on:click="$dispatch('close')">
                    Cancel
                </x-secondary-button> 

                <x-primary-button x-bind:disabled="submitting" class="disabled:opacity-20 disabled:cursor-not-allowed">
                    <span x-show="!submitting">Create</span>
                    <span x-show="submitting">Creating...</span>
                </x-primary-button>

            </div>

        </form>
    </x-modal>
</section>