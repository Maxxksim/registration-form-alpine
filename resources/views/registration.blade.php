<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Registration form') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-700 text-gray-100">

<section
        x-data="steps(@js(['currentStep' => $currentStep, 'countMembers' => $countMembers, 'sharingData' => $sharingData]))">
    <div class="max-w-[1600px] mx-auto px-[15px] box-content flex flex-col items-center">
        <x-map/>
        <form x-show="currentStep === 'one'" x-cloak @submit.prevent="submitRequest"
              method="POST" action="{{ route('steps.one') }}"
              class="mt-10 grid grid-cols-[minmax(0,300px)] gap-5 items-end lg:grid-cols-[repeat(3,minmax(0,300px))]">
            @csrf
            <x-input name="first_name" label="First name" :maxlength="100"
                     :value="$userData['first_name'] ?? ''"/>

            <x-input name="last_name" label="Last name" :maxlength="100"
                     :value="$userData['last_name'] ?? ''"/>

            <x-datepicker name="birthdate" label="Birthdate" :value="$userData['birthdate'] ?? ''"/>

            <x-input type="textarea" name="report_subject" label="Report subject" :maxlength="255"
                     :value="$userData['report_subject'] ?? ''"/>

            <x-input placeholder="Select your country" type="select" name="country" label="Country">
                @foreach ($countries as $countryName)
                    <option value="{{ $countryName }}"
                            @selected(($userData['country'] ?? '') === $countryName)>
                        {{ $countryName }}
                    </option>
                @endforeach
            </x-input>

            <x-phone name="phone" label="Phone" :country="$initCountry" :value="$userData['phone'] ?? ''"/>

            <x-input type="email" name="email" label="Email" :maxlength="255"
                     :value="$userData['email'] ?? ''"/>

            <button :disabled="sending"
                    class="w-full h-11 rounded-md font-bold text-gray-700 bg-blue-200 hover:bg-blue-50
                    focus-visible:bg-blue-50 disabled:opacity-50 transition-colors">
                Next
            </button>
        </form>

        <form x-show="currentStep === 'two'" x-cloak @submit.prevent="submitRequest"
              method="POST" action="{{ route('steps.two') }}" enctype="multipart/form-data"
              class="mt-10 mb-5 grid grid-cols-[minmax(0,350px)] gap-5 items-end lg:grid-cols-[repeat(3,minmax(0,350px))]">
            @csrf
            <x-input name="company" label="Company" :required="false" :maxlength="255"
                     :value="$userData['company'] ?? ''"/>

            <x-input name="position" label="Position" :required="false" :maxlength="255"
                     :value="$userData['position'] ?? ''"/>

            <x-input type="textarea" name="about_me" label="About me" :required="false" :maxlength="500"
                     :value="$userData['about_me'] ?? ''"/>

            <div class="relative">
                <x-input type="file" name="photo" label="Photo" :required="false"
                         accept="image/png,image/jpeg,image/webp"
                         x-ref="photo"
                         @change="choosePhoto($event)"
                         class="pr-12 file:mr-3 file:rounded file:border-0 file:bg-gray-600 file:px-3 file:py-1 file:text-gray-100"/>

                <button type="button" x-show="hasPhoto" x-cloak aria-label="Remove photo"
                        @click="cancelPhoto()"
                        class="absolute bottom-[4px] right-0 z-20 text-red-400 hover:text-red-300
                        transition-colors w-11 h-11 flex items-center justify-center">
                    <x-cancel-btn/>
                </button>
            </div>

            <button :disabled="sending"
                    class="w-full h-13 rounded-md font-bold text-gray-700 bg-blue-200 hover:bg-blue-50
            focus-visible:bg-blue-50 disabled:opacity-50 transition-colors">
                Next
            </button>
        </form>
        <x-step-thanks x-show="currentStep === 'thanks'" x-cloak/>
    </div>
</section>
</body>
</html>