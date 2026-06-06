<section class="mt-8">

    <div class="mb-4 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-foreground">
                Pending Invitations
            </h2>

            <p class="mt-1 text-sm text-muted-foreground">
                People who have been invited but have not joined yet.
            </p>
        </div>

        <x-primary-button x-data="" x-on:click="$dispatch('open-modal', 'invite-member')">
            Invite Member
        </x-primary-button>
    </div>

    <div class="overflow-hidden rounded-xl border border-border">

        @forelse ($invitations as $invitation)

            <div class="flex items-center justify-between border-b border-border/70 px-4 py-4 last:border-none">

                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 items-center justify-center rounded-full border border-border bg-muted text-xs font-bold text-foreground">
                        {{ Str::upper(Str::substr($invitation->email, 0, 2)) }}
                    </div>

                    <div>
                        <h3 class="font-medium text-foreground">
                            {{ $invitation->email }}
                        </h3>

                        <p class="text-sm text-muted-foreground">
                            Invited {{ $invitation->created_at->diffForHumans() }}
                        </p>
                    </div>

                </div>

                <div class="flex items-center gap-2">

                    <span class="inline-flex rounded-md border border-border bg-background px-2 py-1 text-xs font-medium text-muted-foreground">
                        Pending
                    </span>

                    <button class="text-sm text-destructive transition hover:opacity-80">
                        Cancel
                    </button>

                </div>

            </div>

        @empty

            <div class="px-6 py-16 text-center">

                <h3 class="text-lg font-semibold text-foreground">
                    No pending invitations
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm text-muted-foreground">
                    Invite people to collaborate with your workspace.
                </p>

                <x-primary-button class="mt-6" x-data="" x-on:click="$dispatch('open-modal', 'invite-member')">
                    Invite Member
                </x-primary-button>

            </div>

        @endforelse

    </div>

</section>