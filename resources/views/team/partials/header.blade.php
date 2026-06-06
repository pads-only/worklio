<section class="border-b border-border pb-6">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">

        <div>
            <div class="flex items-center gap-3">

                <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-border bg-muted text-sm font-bold text-foreground">
                    {{ Str::upper(Str::substr($team->name, 0, 2)) }}
                </div>

                <div>
                    <h1 class="text-2xl font-semibold tracking-tight text-foreground">
                        {{ $team->name }}
                    </h1>

                    <p class="mt-1 text-sm text-muted-foreground">
                        {{ $team->description ?? 'Manage projects, tasks, and collaborate with your team.' }}
                    </p>
                </div>

            </div>

            <div class="mt-4 flex flex-wrap items-center gap-3 text-sm text-muted-foreground">
                <span>
                    {{ $team->users->count() }} {{ Str::plural('member', $team->users->count()) }}
                </span>

                <span class="text-border">•</span>

                <span>
                    {{ $team->projects->count() ?? 0 }} {{ Str::plural('project', $team->projects->count() ?? 0) }}
                </span>

            </div>
        </div>

    </div>
</section>
<div class="mt-8">

    {{-- TABS --}}
    <div class="border-b border-border">
        <nav class="flex items-center gap-6 text-sm">

            <x-tab-link :href="route('team.projects', $team->slug)" :active="request()->routeIs('team.projects')">Project</x-tab-link>
            <x-tab-link :href="route('team.members', $team->slug)" :active="request()->routeIs('team.members')">Members</x-tab-link>
            @can('update', $team)    
                <x-tab-link :href="route('team.invitations', $team->slug)" :active="request()->routeIs('team.invitations')">Invitations</x-tab-link>
                <x-tab-link :href="route('team.settings', $team->slug)" :active="request()->routeIs('team.settings')">Setting</x-tab-link>
            @endcan

        </nav>
    </div>

</div>