<x-modal name="confirm-delete-task" :show="$errors->deleteTask->isNotEmpty()"  focusable>
    <form
        method="POST"
        action="{{ route('task.destroy', [$team->slug, $project->slug]) }}"
        class="p-6"
        x-data="{ submitting: false, confirmName: '' }"
        @submit.prevent="submitting = true; $el.submit()"
    >
        @csrf
        @method('DELETE')

        <div class="mb-5">

            <h2 class="text-xl font-semibold">
                Delete Task
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-muted-foreground">
                This action cannot be undone. The task will be permanently deleted.
                Type <span class="text-foreground font-semibold" x-text="selectedTask?.name"></span>
                to confirm deletion.
            </p>

        </div>

        {{-- Hidden task id --}}
        <input
            type="hidden"
            name="task_id"
            x-bind:value="selectedTask?.id"
        >

        {{-- Confirmation input --}}
        <div>

            <x-input-label for="delete_name" value="Confirm Task Name" class="sr-only" />

            <x-text-input
                id="delete_name"
                name="name"
                type="text"
            class="mt-2 block w-full border-border bg-background"
            placeholder="Enter task name"
            x-model="confirmName"
            required
        />

        <x-input-error :messages="$errors->get('name')" class="mt-2" />

    </div>

    <div class="mt-8 flex justify-end gap-3">

        <button
            type="button"
            class="rounded-lg border border-border px-4 py-2 text-sm font-medium text-foreground hover:bg-muted"
            x-on:click="$dispatch('close-modal', 'confirm-delete-task')"
        >
            Cancel
        </button>

        <x-danger-button
            x-bind:disabled="submitting || confirmName !== selectedTask?.name"
            class="disabled:opacity-20 disabled:cursor-not-allowed"
        >
            <span x-show="!submitting">Delete</span>
            <span x-show="submitting">Deleting...</span>
        </x-danger-button>

    </div>

</form>

</x-modal>