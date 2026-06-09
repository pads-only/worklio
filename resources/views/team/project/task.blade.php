<x-app-layout>

    <div class="min-h-screen bg-background">
        <div class="mx-auto max-w-5xl px-4 py-6 lg:px-8">

            @include('team.project.partials.header')

            {{-- TASKS --}}
            @include('team.project.partials.tabs.tasks')

        </div>
    </div>

</x-app-layout>
