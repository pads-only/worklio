<section class="border-b border-border pb-6">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-foreground">
            Website Redesign
        </h1>

        <p class="mt-1 text-sm text-muted-foreground">
            Redesign the company website and migrate content.
        </p>

        <div class="mt-4 flex flex-wrap items-center gap-3 text-sm text-muted-foreground">
            <span>12 tasks</span>

            <span class="text-border">•</span>

            <span>4 members</span>

            <span class="text-border">•</span>

            <span>Due Jun 20, 2026</span>
        </div>
    </div>
</section>
<div class="mt-8">
    <nav class="flex items-center gap-6 border-b border-border text-sm">
    
        <x-tab-link
            :href="route('project.show', [$team->slug, $project->slug])"
        >
            Overview
        </x-tab-link>
    
        <x-tab-link :href="route('team.project.tasks', [$team->slug, $project->slug])">
            Tasks
        </x-tab-link>
    
        <x-tab-link
    
        >
            Members
        </x-tab-link>
    
        <x-tab-link
    
        >
            Settings
        </x-tab-link>
    
    </nav>
</div>