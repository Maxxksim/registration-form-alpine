<x-app title="Log in">
    <section>
        <x-container class="flex flex-col items-center gap-8 mt-25 text-balance">
            <h1 class="text-3xl font-bold mt-2 text-center ">Log in to Admin Panel</h1>
            <form x-data="AdminLogin" @submit.prevent="login($event)"
                  method="POST" action="{{ route('admin.login') }}"
                  class="w-full max-w-md flex flex-col gap-5 rounded-xl border-2 border-gray-600
             bg-gray-800 p-6 text-gray-300">
                @csrf

                <x-input label="Username" name="username" type="text"/>

                <x-input label="Password" name="password" type="password"
                         autocomplete="new-password"/>
                <div class="h-5">
                    <p class="text-sm text-red-400"
                       x-show="errors.credentials" x-text="errors.credentials?.[0]"></p>
                </div>
                <x-link-button type="submit" x-bind:disabled="sending">
                    Log in
                </x-link-button>
            </form>
        </x-container>
    </section>
</x-app>