<x-app-layout>

    <div class="min-h-screen bg-background">
        <div class="mx-auto max-w-2xl px-4 py-10">

            {{-- HEADER --}}
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-foreground">
                    Create Task
                </h1>

                <p class="mt-1 text-sm text-muted-foreground">
                    Add a new task, assign it to a team member, and set a due date.
                </p>
            </div>

            {{-- FORM CONTAINER --}}
            <div class="rounded-xl border border-border bg-surface p-6 shadow-soft">

                <form
                    method="POST"
                    action="{{route('task.store', [$team->slug, $project->slug])}}"
                    x-data="{ submitting: false }"
                    @submit.prevent="submitting = true; $el.submit()"
                >
                    @csrf

                    {{-- TASK NAME --}}
                    <div>
                        <x-input-label for="name" value="Task Name" required />

                        <x-text-input
                            type="text"
                            name="name"
                            id="name"
                            :value="old('name')"
                            required
                            class="mt-2"
                            placeholder="e.g. Build authentication API"
                        />

                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    {{-- DESCRIPTION --}}
                    <div class="mt-6">
                        <x-input-label for="description" value="Description (optional)" />

                        <textarea
                            name="description"
                            id="description"
                            rows="4"
                            class="mt-2 block w-full rounded-md border border-border bg-background px-3 py-2 text-sm text-foreground shadow-soft focus:border-primary-500 focus:ring-primary-500"
                            placeholder="Describe the task..."
                        >{{ old('description') }}</textarea>

                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    {{-- ASSIGNED TO --}}
                    <div class="mt-6">
                        <x-input-label for="assigned_to" value="Assign To" />

                        <select
                            name="assigned_to"
                            id="assigned_to"
                            class="mt-2 block w-full rounded-md border border-border bg-background px-3 py-2 text-sm text-foreground shadow-soft focus:border-primary-500 focus:ring-primary-500"
                        >
                            <option value="">Unassigned</option>

                            @foreach ($team->users as $member)
                                <option
                                    value="{{ $member->id }}"
                                    @selected(old('assigned_to') == $member->id)
                                >
                                    {{ $member->first_name . ' ' . $member->last_name }}
                                </option>
                            @endforeach
                        </select>

                        <x-input-error :messages="$errors->get('assigned_to')" class="mt-2" />
                    </div>

                    {{-- DUE DATE --}}
                    <div class="mt-6">
                        <x-input-label for="due_date" value="Due Date" />

                        <x-text-input
                            type="date"
                            name="due_date"
                            id="due_date"
                            :value="old('due_date')"
                            class="mt-2"
                        />

                        <x-input-error :messages="$errors->get('due_date')" class="mt-2" />
                    </div>

                    {{-- ACTIONS --}}
                    <div class="mt-8 flex items-center justify-end gap-3">

                        <x-link href="{{ route('project.show', [$team->slug, $project->slug]) }}">
                            Cancel
                        </x-link>

                        <x-primary-button
                            x-bind:disabled="submitting"
                            class="disabled:cursor-not-allowed disabled:opacity-20"
                        >
                            <span x-show="!submitting">Create Task</span>
                            <span x-show="submitting">Creating Task...</span>
                        </x-primary-button>

                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>