<x-app title="Registration form">
    <section
            x-data="steps(@js(['currentStep' => $currentStep, 'countMembers' => $countMembers, 'sharingData' => $sharingData]))">
        <x-container class=" flex flex-col items-center">
            <x-map/>

            <x-first-step x-show="currentStep === 'one'" x-cloak
                          :countries="$countries" :initCountry="$initCountry" :userData="$userData"/>

            <x-second-step x-show="currentStep === 'two'" x-cloak :userData="$userData"/>

            <x-sharing-step x-show="currentStep === 'sharing'" x-cloak/>
        </x-container>
    </section>
</x-app>