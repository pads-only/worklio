<x-modal
    name="edit-task"
    :show="$errors->updateTask->isNotEmpty()"
    focusable
    >

    <form
        method="POST"
        action="{{ route('task.update', [$team->slug, $project->slug]) }}"
        x-data="{ submitting: false, confirmName: '' }"
        @submit.prevent="submitting = true; $el.submit()"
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
                Edit Task
            </h2>

            <p class="mt-1 text-sm text-muted-foreground">
                Update the task details below.
            </p>

            {{-- Name --}}
            <div class="mt-6">

                <x-input-label for="edit_name">
                    Task Name
                </x-input-label>

                <x-text-input
                    id="edit_name"
                    name="name"
                    class="mt-2 w-full"
                    x-bind:value="selectedTask?.name"
                    {{-- required --}}
                />

                <x-input-error
                    :messages="$errors->updateTask->first('name')"
                    class="mt-2"
                />

            </div>

            {{-- Description --}}
            <div class="mt-6">

                <x-input-label for="edit_description">
                    Description
                </x-input-label>

                <textarea
                    id="edit_description"
                    name="description"
                    rows="5"
                    class="mt-2 block w-full rounded-lg border-border bg-background"
                    x-text="selectedTask?.description"
                ></textarea>

                <x-input-error
                    :messages="$errors->updateTask->first('description')"
                    class="mt-2"
                />

            </div>

            {{-- Status --}}
            <div class="mt-6">

                <x-input-label for="edit_status">
                    Status
                </x-input-label>

                <select
                    id="edit_status"
                    name="status"
                    class="mt-2 block w-full rounded-lg border-border bg-background"
                    x-model="selectedTask.status"
                    required
                >
                    <option value="todo">
                        To Do
                    </option>

                    <option value="in_progress">
                        In Progress
                    </option>

                    <option value="done">
                        Completed
                    </option>

                </select>

                <x-input-error
                    :messages="$errors->updateTask->first('status')"
                    class="mt-2"
                />

            </div>

            {{-- Due Date --}}
            <div class="mt-6">

                <x-input-label for="edit_due_date">
                    Due Date
                </x-input-label>

                <input
                    id="edit_due_date"
                    type="date"
                    name="due_date"
                    class="mt-2 block w-full rounded-lg border-border bg-background"
                    x-bind:value="selectedTask?.due_date"
                >

                <x-input-error
                    :messages="$errors->updateTask->first('due_date')"
                    class="mt-2"
                />

            </div>

        </div>

        <div class="flex items-center justify-end gap-3 border-t border-border px-6 py-4">

            <button
                type="button"
                x-on:click="$dispatch('close-modal', 'edit-task')"
                class="rounded-lg border border-border px-4 py-2 text-sm font-medium text-foreground transition hover:bg-muted"
            >
                Cancel
            </button>

            <x-primary-button>
                Save Changes
            </x-primary-button>

        </div>

    </form>

</x-modal>