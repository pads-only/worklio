<section class="mt-8">

    <div class="mb-4 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-foreground">
                Team Members
            </h2>

            <p class="mt-1 text-sm text-muted-foreground">
                People currently part of this workspace.
            </p>
        </div>

        <x-link href="">
            Manage Members
        </x-link>
    </div>

    <div class="overflow-hidden rounded-xl border border-border">

        @foreach ($members as $member)

            <div class="flex items-center justify-between border-b border-border/70 px-4 py-4 last:border-none">

                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 items-center justify-center rounded-full border border-border bg-muted text-xs font-bold text-foreground">
                        {{ Str::upper(Str::substr($member->name, 0, 2)) }}
                    </div>

                    <div>
                        <h3 class="font-medium text-foreground">
                            {{ $member->name }}
                        </h3>

                        <p class="text-sm text-muted-foreground">
                            {{ $member->email }}
                        </p>
                    </div>

                </div>

                <span class="text-sm text-muted-foreground capitalize">
                    {{$member->pivot->role}}
                </span>

            </div>

        @endforeach

    </div>

</section>