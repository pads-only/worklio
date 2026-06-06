<x-app-layout>

    {{-- CREATE TEAM MODAL --}}
    @include('team.partials.create-modal')

    <div class="bg-background">
        <div class="mx-auto max-w-7xl px-4 py-4 lg:px-8">

            {{-- HEADER --}}
            <section class="mb-8">
                <div class="flex items-center justify-between">

                    <div>
                        <h1 class="text-xl font-bold text-foreground">
                            Teams
                        </h1>

                        <p class="mt-1 text-sm text-muted-foreground">
                            Manage your workspaces, collaborate with members, and access projects.
                        </p>
                    </div>

                    <button
                        x-data
                        x-on:click="$dispatch('open-modal', 'create-team')"
                        class="inline-flex items-center justify-center rounded-lg border border-border p-2 text-muted-foreground transition hover:bg-muted hover:text-foreground"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </button>

                </div>
            </section>

            {{-- TEAM TABLE --}}
            <div class="overflow-hidden rounded-xl">

                <div class="flex items-center justify-between border-b border-border px-4 py-3 text-xs font-medium text-muted-foreground">
                    <span>{{ $teams->count() }} {{ Str::plural('team', $teams->count()) }}</span>

                    <x-link href="{{ route('team.invite.invitation') }}">
                        Invitations
                    </x-link>
                </div>

                <div class="grid grid-cols-12 gap-2 border-b border-border bg-surface/50 px-4 py-2 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">
                    <div class="col-span-6 md:col-span-5">
                        Name
                    </div>

                    <div class="col-span-3 md:col-span-3 text-right sm:text-left">
                        Membership
                    </div>

                    <div class="col-span-3 md:col-span-2 text-center">
                        Members
                    </div>

                    <div class="hidden md:block md:col-span-2 text-right">
                        Projects
                    </div>
                </div>

                @forelse ($teams as $team)

                    <a
                        href="{{ route('team.show', $team) }}"
                        class="grid grid-cols-12 items-center gap-2 border-b border-border/70 px-4 py-3 text-sm transition hover:bg-surface/50"
                    >

                        {{-- TEAM NAME --}}
                        <div class="col-span-6 flex items-center gap-2 md:col-span-5">
                            <span class="font-medium text-foreground">
                                {{ $team->name }}
                            </span>

                            <span class="text-xs font-bold uppercase tracking-wider text-muted-foreground">
                                {{ Str::upper(Str::substr($team->name, 0, 3)) }}
                            </span>
                        </div>

                        {{-- MEMBERSHIP --}}
                        <div class="col-span-3 text-right sm:text-left md:col-span-3">
                            <span class="inline-flex items-center gap-1 rounded-md border border-border bg-background px-2 py-1 text-[11px] font-medium text-muted-foreground">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>

                                {{$team->pivot->role}}
                            </span>
                        </div>

                        {{-- MEMBERS --}}
                        <div class="col-span-3 flex justify-center md:col-span-2">
                            <div class="flex -space-x-2">
                                @foreach ($team->users->take(3) as $member)
                                    <div class="flex h-7 w-7 items-center justify-center rounded-full border-2 border-border bg-primary-100 text-[10px] font-bold text-foreground">
                                        {{  Str::upper(Str::substr($member->first_name, 0, 1)) . Str::upper(Str::substr($member->last_name, 0, 1)) }}
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- PROJECT COUNT --}}
                        <div class="hidden items-center justify-end gap-1 text-xs font-medium text-muted-foreground md:flex md:col-span-2">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                            </svg>

                            <span>{{ $team->projects->count()}}</span>
                        </div>

                    </a>

                @empty

                    {{-- EMPTY STATE --}}
                    <div class="px-6 py-16 text-center">

                        <h3 class="text-xl font-semibold text-foreground">
                            No teams yet
                        </h3>

                        <p class="mx-auto mt-2 max-w-md text-sm text-muted-foreground">
                            Create your first workspace to organize projects, assign tasks, and collaborate with your team.
                        </p>

                        <div class="mt-6 flex items-center justify-center gap-3">

                            <x-primary-button
                                x-data
                                x-on:click="$dispatch('open-modal', 'create-team')"
                            >
                                Create Team
                            </x-primary-button>

                            <x-link href="{{ route('team.invite.invitation') }}">
                                View Invitations
                            </x-link>

                        </div>

                    </div>

                @endforelse

            </div>

        </div>
    </div>

</x-app-layout>