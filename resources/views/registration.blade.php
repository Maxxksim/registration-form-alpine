<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Registration form') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-700 text-gray-100">

<section x-data="steps(@js(['currentStep' => $currentStep, 'countMembers' => $countMembers, 'sharingData' => $sharingData]))">
    <div class="max-w-[1600px] mx-auto px-[15px] box-content flex flex-col items-center">
        <x-map/>

        <x-first-step x-show="currentStep === 'one'" x-cloak
                      :countries="$countries" :initCountry="$initCountry" :userData="$userData"/>

        <x-second-step x-show="currentStep === 'two'" x-cloak :userData="$userData"/>

        <x-sharing-step x-show="currentStep === 'sharing'" x-cloak/>
    </div>
</section>
</body>
</html>