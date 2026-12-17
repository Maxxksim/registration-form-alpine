@props(['countries', 'initCountry', 'memberData' => []])
<div {{ $attributes->class('flex flex-col items-center w-full') }}>
    <div class="self-start mt-3 mb-3">
        To participate in the conference, please fill out the form:
    </div>

    <form @submit.prevent="post(@js(route('steps.one.store')), new FormData($event.target))" method="POST"
          class="relative mt-10 mb-5 grid grid-cols-[minmax(0,300px)] md:grid-cols-[repeat(2,minmax(0,300px))] gap-5 items-end lg:grid-cols-[repeat(3,minmax(0,300px))]"
          x-on:input="delete errors[$event.target.name]"
          x-on:change="delete errors[$event.target.name]">
        @csrf
        <div class="absolute -top-10 right-0 text-sm">
            Fields marked with <span class="text-red-500">*</span> are required.
        </div>
        <x-input name="first_name" label="First name" :maxlength="100"
                 :value="$memberData['first_name'] ?? ''"/>

        <x-input name="last_name" label="Last name" :maxlength="100"
                 :value="$memberData['last_name'] ?? ''"/>

        <x-datepicker name="birthdate" label="Birthdate" :value="$memberData['birthdate'] ?? ''"/>

        <x-input type="textarea" name="report_subject" label="Report subject" :maxlength="255"
                 :value="$memberData['report_subject'] ?? ''"/>

        <x-input class="invalid:text-gray-400 [&>option]:bg-gray-800 [&>option]:text-gray-400" placeholder="Select your country" type="select" name="country" label="Country">
            @foreach ($countries as $countryName)
                <option value="{{ $countryName }}"
                        @selected(($memberData['country'] ?? '') === $countryName)>
                    {{ $countryName }}
                </option>
            @endforeach
        </x-input>

        <x-phone name="phone" label="Phone" :country="$initCountry" :value="$memberData['phone'] ?? ''"/>

        <x-input type="email" name="email" label="Email" :maxlength="255"
                 :value="$memberData['email'] ?? ''"/>

        <button :disabled="sending" type="submit"
                class="w-full h-11 rounded-md font-bold text-gray-700 bg-blue-200 hover:bg-blue-50
            focus-visible:bg-blue-50 disabled:opacity-50 transition-colors cursor-pointer">
            Next
        </button>
    </form>
</div>