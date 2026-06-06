<x-app-layout>
    <div class=" bg-background">
        <div class="mx-auto max-w-5xl px-4 py-6 lg:px-8">

            {{-- HEADER --}}
            @include('team.project.partials.header')

            @include('team.project.partials.tabs.overview')

        </div>
    </div>

</x-app-layout>