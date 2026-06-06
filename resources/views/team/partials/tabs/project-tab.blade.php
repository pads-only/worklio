<section class="mt-8">

    <div class="mb-4 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-foreground">
                Active Projects
            </h2>

            <p class="mt-1 text-sm text-muted-foreground">
                Projects currently being worked on by your team.
            </p>
        </div>

        @can('create', $projects)    
        <x-primary-button x-data="" x-on:click="$dispatch('open-modal', 'create-project')">
            Create Project
        </x-primary-button>
        @endcan
    </div>

    <div class="overflow-hidden rounded-xl border border-border">

        <div class="grid grid-cols-12 gap-2 border-b border-border bg-muted/20 px-4 py-2 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">
            <div class="col-span-5">
                Project
            </div>

            <div class="col-span-3 text-center">
                Status
            </div>

            <div class="col-span-2 text-center">
                Tasks
            </div>

            <div class="col-span-2 text-right">
                Due Date
            </div>
        </div>

        @forelse ($team->projects as $project)

            <a
                href="{{ route('project.show', [ $team->slug, $project->slug]) }}"
                class="grid grid-cols-12 items-center gap-2 border-b border-border/70 px-4 py-4 transition hover:bg-muted/30"
            >

                <div class="col-span-5">
                    <div class="flex items-center gap-3">

                        <div class="flex h-10 w-10 items-center justify-center rounded-lg border border-border bg-muted text-xs font-semibold text-foreground">
                            {{ Str::upper(Str::substr($project->name, 0, 2)) }}
                        </div>

                        <div>
                            <h3 class="font-medium text-foreground">
                                {{ $project->name }}
                            </h3>

                            <p class="mt-0.5 line-clamp-1 text-xs text-muted-foreground">
                                {{ $project->description ?? 'No project description available.' }}
                            </p>
                        </div>

                    </div>
                </div>

                <div class="col-span-3 flex justify-center">
                    <span class="inline-flex rounded-md border border-border bg-background px-2 py-1 text-xs font-medium text-muted-foreground">
                        Active
                    </span>
                </div>

                <div class="col-span-2 text-center text-sm font-medium text-foreground">
                    {{ $project->tasks->count() ?? 0 }}
                </div>

                <div class="col-span-2 text-right text-sm text-muted-foreground">
                    {{ optional($project->due_date)->format('M d, Y') ?? 'No deadline' }}
                </div>

            </a>

        @empty

            <div class="px-6 py-16 text-center">

                <h3 class="text-lg font-semibold text-foreground">
                    No projects yet
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm text-muted-foreground">
                    Create your first project to start assigning tasks and organizing work.
                </p>

                <x-primary-button class="mt-6" x-data="" x-on:click="$dispatch('open-modal', 'create-project')">
                    Create Project
                </x-primary-button>

            </div>

        @endforelse

    </div>

</section>