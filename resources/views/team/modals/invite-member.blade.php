<section class="space-y-6">
    
    <x-modal name="invite-member" :show="$errors->updateProject->isNotEmpty()" focusable>
        
        <form class="p-6" action="{{ route('team.invite.store', $team->slug) }}" method="POST" x-data="{ submitting: false }" @submit.prevent="submitting = true; $el.submit()">
            @csrf

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-foreground">
                    Invite Member
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Send an invitation to join this team workspace.
                </p>
            </div>
            {{-- EMAIL --}}
            <div>
                <x-input-label for="email" value="Email Address" required />

                <x-text-input
                    type="email"
                    name="email"
                    id="email"
                    required
                    :value="old('email')"
                    class="mt-2 block w-full"
                    placeholder="name@example.com"
                />

                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            {{-- ACTIONS --}}
            <div class="mt-8 flex items-center justify-end gap-3">

                <x-secondary-button x-on:click="$dispatch('close')">
                    Cancel
                </x-secondary-button>   

                <x-primary-button x-bind:disabled="submitting" class="disabled:opacity-20 disabled:cursor-not-allowed">
                    <span x-show="!submitting">Send</span>
                    <span x-show="submitting">Sending...</span>
                </x-primary-button>

            </div>

        </form>        
    </x-modal>
</section>