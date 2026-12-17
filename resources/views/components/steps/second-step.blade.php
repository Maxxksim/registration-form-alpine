@props(['memberData' => []])

<form {{ $attributes }} @submit.prevent="post(@js(route('steps.two.store')), new FormData($event.target))"
      method="POST"
      class="mt-10 mb-5 grid grid-cols-[minmax(0,350px)]
      md:grid-cols-[repeat(2,minmax(0,350px))] gap-5 items-end lg:grid-cols-[repeat(3,minmax(0,350px))]"
      x-on:input="delete errors[$event.target.name]"
      x-on:change="delete errors[$event.target.name]">
    @csrf
    <x-input name="company" label="Company" :required="false" :maxlength="255"
             :value="$memberData['company'] ?? ''"/>

    <x-input name="position" label="Position" :required="false" :maxlength="255"
             :value="$memberData['position'] ?? ''"/>

    <x-input type="textarea" name="about_me" label="About me" :required="false" :maxlength="500"
             :value="$memberData['about_me'] ?? ''"/>

    <div class="relative">
        <x-input type="file" name="photo" label="Photo" :required="false"
                 accept="image/png,image/jpeg,image/webp"
                 x-ref="photo"
                 @change="choosePhoto($event)"
                 class="pr-12 file:mr-3 file:rounded file:border-0 file:bg-gray-600 file:px-3 file:py-1 file:text-gray-100"/>

        <button type="button" x-show="hasPhoto" x-cloak aria-label="Remove photo"
                @click="cancelPhoto()"
                class="absolute bottom-1 right-0 z-20 text-red-400 hover:text-red-300
                transition-colors w-11 h-11 flex items-center justify-center">
            <x-cancel-btn/>
        </button>
    </div>

    <x-link-button @click="get('{{ route('steps.back') }}')" ::disabled="sending" variant="secondary">Back</x-link-button>

    <button :disabled="sending"
            class="w-full h-13 rounded-md font-bold text-gray-700 bg-blue-200 hover:bg-blue-50
            focus-visible:bg-blue-50 disabled:opacity-50 transition-colors cursor-pointer">
        Finish
    </button>

</form>