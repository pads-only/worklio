<x-app-layout>

    <div class="min-h-screen bg-background">
        <div class="mx-auto max-w-4xl px-4 py-6">

            {{-- HEADER --}}
            <div class="border-b border-border pb-6">

                <h1 class="text-2xl font-semibold text-foreground">
                    Notifications
                </h1>

                <p class="mt-1 text-sm text-muted-foreground">
                    Stay up to date with activity across your teams.
                </p>

            </div>

            {{-- FILTERS --}}
            <div class="mt-6 flex items-center justify-between">

                <div class="flex items-center gap-6 text-sm">

                    <button class="border-b-2 border-foreground pb-2 font-medium text-foreground">
                        All {{$notifications->count()}}
                    </button>

                    <button class="pb-2 text-muted-foreground hover:text-foreground">
                        Unread (3)
                    </button>

                </div>

                <button
                    class="text-sm text-muted-foreground hover:text-foreground"
                >
                    Mark all as read
                </button>

            </div>

            {{-- LIST --}}
            <div class="mt-6 overflow-hidden rounded-xl border border-border">

                @forelse ($notifications as $notification)

                    <div
                        class="flex gap-4 border-b border-border px-5 py-4 last:border-none hover:bg-muted/20"
                    >

                        <div class="pt-1">

                            @if (! $notification->read_at)
                                <div class="h-2.5 w-2.5 rounded-full bg-primary"></div>
                            @else
                                <div class="h-2.5 w-2.5 rounded-full bg-muted"></div>
                            @endif

                        </div>

                        <div class="min-w-0 flex-1">

                            <p class="text-sm text-foreground">
                                {{ $notification->data['message'] }}
                            </p>

                            <p class="mt-1 text-xs text-muted-foreground">
                                {{ $notification->created_at->diffForHumans() }}
                            </p>

                        </div>

                    </div>

                @empty

                    <div class="px-6 py-16 text-center">

                        <h3 class="text-lg font-medium text-foreground">
                            No notifications
                        </h3>

                        <p class="mt-2 text-sm text-muted-foreground">
                            When something important happens, you'll see it here.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>
    </div>

</x-app-layout>