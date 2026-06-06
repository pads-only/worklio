<x-app-layout>
    {{-- @include('team.partials.create-modal') --}}
    <div class=" bg-background">
        <div class="mx-auto max-w-5xl px-4 py-6 lg:px-8">

            {{-- HEADER --}}
            @include('team.partials.header')
            {{-- PROJECTS TAB --}}
            @include('team.partials.tabs.members-tab')

        </div>
    </div>

</x-app-layout>