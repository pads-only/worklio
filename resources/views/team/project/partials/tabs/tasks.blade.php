<div x-data="{
        selectedTask: null
    }" class="mt-8">

    <div class="mb-6 flex items-center justify-between">

        <div>
            <h2 class="text-lg font-semibold text-foreground">
                Tasks
            </h2>

            <p class="mt-1 text-sm text-muted-foreground">
                {{ $project->tasks->count() }} total tasks
            </p>
        </div>

        @can('create', App\Models\Task::class)    
        <x-link href="{{ route('task.create', [$team->slug, $project->slug]) }}">
            Create Task
        </x-link>
        @endcan

    </div>

    {{-- @if ($errors->updateTask->isNotEmpty())
    <div class="alert alert-danger">
        {{ implode(', ', $errors->updateTask->all()) }}
    </div>
@endif --}}

    {{-- TODO --}}
    @include('team.project.partials.task.todo')

    {{-- IN PROGRESS --}}
    @include('team.project.partials.task.in_progress')

    {{-- DONE --}}
    @include('team.project.partials.task.done')

    {{-- MODALS --}}
    @include('team.project.partials.task.modals.assign')

    @include('team.project.partials.task.modals.edit')

    @include('team.project.partials.task.modals.delete')
</div>
