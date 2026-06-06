<x-app-layout>

    <div class="min-h-screen bg-background">

        <div class="mx-auto max-w-6xl px-4 py-10">

            {{-- HEADER --}}
            <div class="flex flex-col gap-4 border-b border-border pb-6 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h1 class="text-2xl font-bold text-foreground">
                        Tasks
                    </h1>

                    <p class="mt-1 text-sm text-muted-foreground">
                        Track all tasks, assignments, and deadlines across this project.
                    </p>
                </div>

                <div class="flex items-center gap-3">

                    <x-link href="{{ route('project.show', [$team->slug, $project->slug]) }}">
                        Back to Project
                    </x-link>

                    <x-primary-button
                        tag="a"
                        href="{{ route('task.create', [$team->slug, $project->id]) }}"
                    >
                        Create Task
                    </x-primary-button>

                </div>

            </div>

            {{-- TASK LIST --}}
            <div class="mt-8 space-y-4">

                @forelse ($tasks as $task)

                    <div class="rounded-xl border border-border bg-surface p-5 shadow-soft transition hover:border-primary-500/40">

                        <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">

                            {{-- LEFT --}}
                            <div class="min-w-0 flex-1">

                                <div class="flex items-start gap-3">

                                    {{-- STATUS --}}
                                    <div class="mt-1 h-3 w-3 rounded-full bg-primary-500"></div>

                                    <div class="min-w-0 flex-1">

                                        {{-- TITLE --}}
                                        <div class="flex flex-wrap items-center gap-2">

                                            <h2 class="text-base font-semibold text-foreground">
                                                {{ $task->name }}
                                            </h2>

                                            @if ($task->completed_at)
                                                <span class="rounded-md border border-green-500/20 bg-green-500/10 px-2 py-1 text-xs font-medium text-green-600">
                                                    Completed
                                                </span>
                                            @else
                                                <span class="rounded-md border border-yellow-500/20 bg-yellow-500/10 px-2 py-1 text-xs font-medium text-yellow-600">
                                                    In Progress
                                                </span>
                                            @endif

                                        </div>

                                        {{-- DESCRIPTION --}}
                                        @if ($task->description)
                                            <p class="mt-2 line-clamp-2 text-sm text-muted-foreground">
                                                {{ $task->description }}
                                            </p>
                                        @endif

                                        {{-- META --}}
                                        <div class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-muted-foreground">

                                            {{-- ASSIGNED --}}
                                            <div class="flex items-center gap-2">
                                                <span class="font-medium text-foreground">
                                                    Assigned:
                                                </span>

                                                <span>
                                                    {{ $task->assignee?->username ?? 'Unassigned' }}
                                                </span>
                                            </div>

                                            {{-- DUE DATE --}}
                                            <div class="flex items-center gap-2">
                                                <span class="font-medium text-foreground">
                                                    Due:
                                                </span>

                                                <span>
                                                    {{ $task->due_date ?? 'No due date' }}
                                                </span>
                                            </div>

                                            {{-- CREATED --}}
                                            <div class="flex items-center gap-2">
                                                <span class="font-medium text-foreground">
                                                    Created:
                                                </span>

                                                <span>
                                                    {{ $task->created_at->diffForHumans() }}
                                                </span>
                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            {{-- ACTIONS --}}
                            <div class="flex items-center gap-3">

                                <x-link href="">
                                    View
                                </x-link>

                                <x-primary-button
                                    tag="a"
                                    href=""
                                >
                                    Edit
                                </x-primary-button>

                            </div>

                        </div>

                    </div>

                @empty

                    {{-- EMPTY STATE --}}
                    <div class="rounded-xl border border-dashed border-border bg-surface px-6 py-14 text-center">

                        <div class="mx-auto max-w-md">

                            <h2 class="text-lg font-semibold text-foreground">
                                No tasks yet
                            </h2>

                            <p class="mt-2 text-sm text-muted-foreground">
                                Start organizing work by creating your first task for this project.
                            </p>

                            <div class="mt-6">
                                <x-primary-button
                                    tag="a"
                                    href="{{ route('task.create', [$team->slug, $project->id]) }}"
                                >
                                    Create First Task
                                </x-primary-button>
                            </div>

                        </div>

                    </div>

                @endforelse

            </div>

            {{-- PAGINATION --}}
            {{-- @if ($tasks->hasPages())
                <div class="mt-8">
                    {{ $tasks->links() }}
                </div>
            @endif --}}

        </div>

    </div>

</x-app-layout>