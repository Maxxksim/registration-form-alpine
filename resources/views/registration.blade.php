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
        x-data="steps(@js(['currentStep' => $currentStep, 'countMembers' => $countMembers, 'initCountry' => $initCountry]))"
        class="">
    <div class="max-w-[1600px] mx-auto px-[15px] box-content flex flex-col items-center">
        <x-map/>
        <form x-show="currentStep === 'one'" x-cloak @submit.prevent="submitRequest"
              method="POST" action="{{ route('steps.one') }}"
              class="max-w-500 my-10 grid grid-cols-1 gap-2 items-center lg:grid-cols-3">
            @csrf
            <x-input name="first_name" label="First name" :value="$userData['first_name'] ?? 'first name'"/>

            <x-input name="last_name" label="Last name" :value="$userData['last_name'] ?? 'last name'"/>

            <x-datepicker name="birthdate" label="Birthdate" :value="$userData['birthdate'] ?? '2026-12-01'"/>

            <x-input type="textarea" name="report_subject" label="Report subject"
                     :value="$userData['report_subject'] ?? 'report subject'"/>

            <x-input placeholder="Select your country" type="select" name="country" label="Country">
                @foreach ($countries as $countryName)
                    <option value="{{ $countryName }}"
                            @selected(($userData['country'] ?? 'Ukraine') === $countryName)>
                        {{ $countryName }}
                    </option>
                @endforeach
            </x-input>

            <x-phone name="phone" label="Phone" :country="$initCountry" :value="$userData['phone'] ?? ''"/>

            <x-input type="email" name="email" label="Email" :value="$userData['email'] ?? 'example@gmail.com'"/>

            <button :disabled="sending"
                    class="w-full h-11 rounded-md font-bold text-gray-700 bg-blue-200 hover:bg-blue-50
                    focus-visible:bg-blue-50 disabled:opacity-50 transition-colors mt-6">
                Next
            </button>
        </form>

        <form x-show="currentStep === 'two'" x-cloak @submit.prevent="submitRequest">
            <h1><strong>step 2</strong></h1>
        </form>
    </div>
</section>
</body>
</html>
