<div {{ $attributes->class('mt-10 mb-5 flex w-full max-w-xl flex-col items-center gap-5 text-center') }}>
    <h1 class="text-3xl font-bold text-gray-100">Thanks for registering!</h1>

    <div class="grid w-full grid-cols-1 gap-3 sm:grid-cols-2">
        <x-link-button href="#" x-bind:href="sharingFacebookUrl" target="_blank" rel="noopener noreferrer">
            Share to Facebook
        </x-link-button>

        <x-link-button href="#" x-bind:href="sharingTwitterUrl" target="_blank" rel="noopener noreferrer">
            Share to Twitter
        </x-link-button>

        <x-link-button type="button" :href="route('members.index')" variant="secondary">
            All members (<span x-text="countMembers"></span>)
        </x-link-button>

        <x-link-button :href="route('start.over')" variant="secondary">
            Start Over
        </x-link-button>
    </div>
</div>