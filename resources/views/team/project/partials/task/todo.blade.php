<div class="rounded-xl border border-border">

    <div class="border-b border-border px-4 py-3">
        <h3 class="font-medium text-foreground">
            Todo ({{ $todoTasks->count() }})
        </h3>
    </div>

    @forelse ($todoTasks as $task)
        <div class="flex items-center justify-between border-b border-border px-4 py-3 transition hover:bg-muted/30 last:border-none">

            <div class="flex items-center gap-3">

                <div class="h-2 w-2 rounded-full bg-muted-foreground"></div>

                <div>
                    <p class="font-medium text-foreground">
                        {{ $task->name }}
                    </p>

                    @if ($task->assignee)
                        <p class="text-sm text-muted-foreground">
                            @if ($task->assignee->id === Auth::id())
                                (You)
                            @endif
                            {{ $task->assignee->first_name }} {{ $task->assignee->last_name }}
                        </p>
                    @else
                        <button
                            x-data
                            x-on:click="
                            selectedTask = {
                                id: {{ $task->id }},
                                name: '{{ addslashes($task->name) }}',

                                assigned_to: {{ $task->assignee ? json_encode([
                                    'id' => $task->assignee->id,
                                    'name' => $task->assignee->first_name . ' ' . $task->assignee->last_name,
                                ]) : 'null' }}
                            };
                            assignedTo = {
                                id: {{ $task->id }},
                                name: '{{ addslashes($task->name) }}'
                            };
                            $dispatch('open-modal', 'assign-task')"
                            class="text-sm text-primary hover:underline"
                        >
                            + Assign member
                        </button>
                    @endif
                </div>

            </div>

            <div class="flex items-center gap-2">

                <span class="text-sm text-muted-foreground">
                    {{ optional($task->due_date)->format('M d') }}
                </span>

                {{-- DROPDOWN --}}
                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">
                        <button class="rounded-md p-1 text-muted-foreground hover:bg-muted hover:text-foreground">
                            ⋯
                        </button>
                    </x-slot>

                    <x-slot name="content">

                        {{-- STATUS --}}
                        @if ($task->status !== 'in_progress')
                            <form method="POST" action="{{route('task.update.in_progress', [$team->slug, $project->slug, $task->slug])}}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="in_progress">

                                <button class="w-full px-4 py-2 text-left text-sm hover:bg-muted">
                                    Move to In Progress
                                </button>
                            </form>
                        @endif

                        @if ($task->status !== 'done')
                            <form method="POST" action="{{route('task.update.done', [$team->slug, $project->slug, $task->slug])}}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="done">

                                <button class="w-full px-4 py-2 text-left text-sm hover:bg-muted">
                                    Mark Done
                                </button>
                            </form>
                        @endif

                        
                        {{-- ASSIGN --}}
                        @can('update', $task)
                        <div class="border-t border-border my-1"></div>
                            <button
                            x-data
                            x-on:click="
                            selectedTask = {
                                id: {{ $task->id }},
                                name: '{{ addslashes($task->name) }}',

                                assigned_to: {{ $task->assignee ? json_encode([
                                    'id' => $task->assignee->id,
                                    'name' => $task->assignee->first_name . ' ' . $task->assignee->last_name,
                                ]) : 'null' }}
                            };
                            assignedTo = {
                                id: {{ $task->id }},
                                name: '{{ addslashes($task->name) }}'
                            };
                            $dispatch('open-modal', 'assign-task')"
                            class="w-full px-4 py-2 text-left text-sm hover:bg-muted"
                        >
                            {{ $task->assignee ? 'Reassign Member' : 'Assign Member' }}
                            </button>

                            {{-- EDIT --}}
                            <button
                                x-data
                                x-on:click="
                                    selectedTask = @js([
                                        'id' => $task->id,
                                        'name' => $task->name,
                                        'description' => $task->description,
                                        'status' => $task->status,
                                        'due_date' => optional($task->due_date)->format('Y-m-d'),
                                    ]);

                                    $dispatch('open-modal', 'edit-task');
                                "
                                class="w-full px-4 py-2 text-left text-sm hover:bg-muted"
                            >
                                Edit
                            </button>
                        @endcan
                        
                        {{-- DELETE --}}
                        @can('delete', $task)
                            <div class="border-t border-border my-1"></div>
                            <button
                            x-on:click="
                            selectedTask = @js([
                                'id' => $task->id,
                                'name' => $task->name,
                            ]);

                            confirmName = '';

                            $dispatch('open-modal', 'confirm-delete-task');"
                            class="w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-muted"
                            >
                                Delete Task
                            </button>    
                        @endcan
                        

                    </x-slot>

                </x-dropdown>

            </div>

        </div>

    @empty

        <div class="px-6 py-10 text-center">
            <p class="text-sm text-muted-foreground">
                No todo tasks.
            </p>
        </div>

    @endforelse

</div>