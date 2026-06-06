<div class="mt-8 overflow-hidden rounded-xl border border-border">

    <div class="border-b border-border px-4 py-3 flex items-center justify-between">
        <h2 class="font-semibold text-foreground">
            Recent Tasks
        </h2>
        <x-primary-button x-data="" x-on:click="$dispatch('open-modal', 'create-project')">
            Create Project
        </x-primary-button>
    </div>

    <div class="divide-y divide-border">

        @forelse ($project->tasks->take(5) as $task)

            <a
                {{-- href="{{ route('task.show', $task) }}" --}}
                class="flex items-center justify-between px-4 py-3 hover:bg-muted/30"
            >
                <span>{{ $task->name }}</span>

                <span class="text-sm text-muted-foreground">
                    {{ $task->status }}
                </span>
            </a>

        @empty

            <div class="px-6 py-16 text-center">

                <h3 class="font-semibold text-foreground">
                    No tasks yet
                </h3>

                <p class="mt-2 text-sm text-muted-foreground">
                    Create the first task for this project.
                </p>

                <div class="mt-6">
                    <x-primary-button>
                        Create Task
                    </x-primary-button>
                </div>

            </div>

        @endforelse

    </div>

</div>