<section class="mt-8">

    <div class="space-y-6">
        @include('team.partials.delete-modal')

        {{-- GENERAL --}}
        <div class="overflow-hidden rounded-xl border border-border">

            <div class="border-b border-border px-4 py-3">
                <h2 class="font-semibold text-foreground">
                    General
                </h2>

                <p class="mt-1 text-sm text-muted-foreground">
                    Update your workspace information.
                </p>
            </div>

            <form class="space-y-5 p-4" method="POST" action="{{ route('team.update', $team->slug) }}">
                @csrf
                @method('PATCH')

                <div>
                    <x-input-label for="name">
                        Team Name
                    </x-input-label>

                    <x-text-input
                        id="name"
                        name="name"
                        type="text"
                        class="mt-2 w-full"
                        :value="$team->name"
                    />
                </div>

                <div>
                    <x-input-label for="description">
                        Description
                    </x-input-label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        class="mt-2 w-full rounded-lg border-border bg-background text-sm shadow-sm focus:border-primary focus:ring-primary"
                    >{{ $team->description }}</textarea>
                </div>

                <div class="flex justify-end">
                    <x-primary-button>
                        Save Changes
                    </x-primary-button>
                </div>

            </form>

        </div>

        {{-- DANGER ZONE --}}
        <div class="overflow-hidden rounded-xl border border-destructive/30">

            <div class="border-b border-destructive/20 px-4 py-3">
                <h2 class="font-semibold text-destructive">
                    Danger Zone
                </h2>

                <p class="mt-1 text-sm text-muted-foreground">
                    These actions are irreversible.
                </p>
            </div>

            <div class="space-y-4 p-4">

                <div class="flex items-center justify-between rounded-lg border border-border p-4">

                    <div>
                        <h3 class="font-medium text-foreground">
                            Leave Team
                        </h3>

                        <p class="mt-1 text-sm text-muted-foreground">
                            Remove yourself from this workspace.
                        </p>
                    </div>

                    <button
                        class="text-sm font-medium text-destructive transition hover:opacity-80"
                    >
                        Leave
                    </button>

                </div>

                <div class="flex items-center justify-between rounded-lg border border-destructive/20 bg-destructive/5 p-4">

                    <div>
                        <h3 class="font-medium text-destructive">
                            Delete Team
                        </h3>

                        <p class="mt-1 text-sm text-muted-foreground">
                            Permanently delete this workspace and all related data.
                        </p>
                    </div>

                    <x-danger-button x-data="" x-on:click="$dispatch('open-modal', 'confirm-delete-team')"
                    >
                        Delete
                    </x-danger-button>

                </div>

            </div>

        </div>

    </div>

</section>