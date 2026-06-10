<x-modal
    name="assign-task"
    :show="$errors->updateAssign->isNotEmpty()"
    focusable
    >

    <form
        method="POST"
        action="{{ route('task.update.assign', [$team->slug, $project->slug]) }}"
    >
        @csrf
        @method('PATCH')

        <input
            type="hidden"
            name="task_id"
            x-bind:value="selectedTask?.id"
        >

        <div class="p-6">

            <h2 class="text-lg font-semibold text-foreground">
                <span x-text="selectedTask?.assigned_to ? 'Reassign Task' : 'Assign Task'"></span>
            </h2>

            <p class="mt-1 text-sm text-muted-foreground">
                <span x-text="selectedTask?.assigned_to
                    ? 'Select a new team member for this task.'
                    : 'Select a team member for this task.'">
                </span>
            </p>

            {{-- Task Info --}}
            <div
                x-show="selectedTask"
                class="mt-4 rounded-lg border border-border bg-muted/30 p-3"
            >
                <p class="text-xs uppercase tracking-wide text-muted-foreground">
                    Task
                </p>

                <p
                    x-text="selectedTask?.name"
                    class="mt-1 font-medium text-foreground"
                ></p>
            </div>

            {{-- Current Assignee --}}
            <div
                x-show="selectedTask?.assigned_to"
                class="mt-3 rounded-lg border border-border bg-background p-3"
            >
                <p class="text-xs uppercase tracking-wide text-muted-foreground">
                    Currently Assigned To
                </p>

                <p
                    x-text="selectedTask?.assigned_to?.name"
                    class="mt-1 font-medium text-foreground"
                ></p>
            </div>

            {{-- Team Member Select --}}
            <div class="mt-6">

                <x-input-label for="assignee_id">
                    Team Member
                </x-input-label>

                <select
                    id="assignee_id"
                    name="assigned_to"
                    class="mt-2 block w-full rounded-lg border-border bg-background"
                    x-bind:value="selectedTask?.assigned_to?.id"
                    {{-- required --}}
                >
                    <option value="">
                        Select member
                    </option>

                    @foreach ($team->users as $member)

                        <option value="{{ $member->id }}">
                            @if ($member->id === Auth::id())
                                (You)
                            @endif
                            {{ $member->first_name }}
                            {{ $member->last_name }}
                        </option>

                    @endforeach

                </select>

                <x-input-error
                    :messages="$errors->get('assigned_to')"
                    class="mt-2"
                />

            </div>

        </div>

        <div class="flex items-center justify-end gap-3 border-t border-border px-6 py-4">

            <button
                type="button"
                x-on:click="$dispatch('close-modal', 'assign-task')"
                class="rounded-lg border border-border px-4 py-2 text-sm font-medium text-foreground transition hover:bg-muted"
            >
                Cancel
            </button>

            <x-primary-button>
                <span
                    x-text="selectedTask?.assigned_to ? 'Reassign Task' : 'Assign Task'"
                >
                    Assign Task
                </span>
            </x-primary-button>

        </div>

    </form>

</x-modal>