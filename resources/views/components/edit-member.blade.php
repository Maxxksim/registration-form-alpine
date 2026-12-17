@props(['countries' => []])

<div x-data="memberEditor"
     x-on:edit-member.window="show($event.detail)"
     x-effect="document.body.classList.toggle('overflow-hidden', open)"
     x-show="open" x-cloak x-transition.opacity
     class="fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm">

    <div class="flex min-h-full items-center justify-center p-4" x-on:click.self="close()">
        <form :action="action" method="POST" enctype="multipart/form-data"
              x-on:submit.prevent="update($event)"
              x-on:input="delete errors[$event.target.name]"
              x-on:change="delete errors[$event.target.name]"
              class="w-full max-w-3xl rounded-md border-2 border-gray-600 bg-gray-800 p-5">
            @csrf
            @method('PATCH')

            <div class="grid gap-x-6 gap-y-8 md:grid-cols-2">
                <div class="flex flex-col gap-8">
                    <x-input name="first_name" label="First name" maxlength="100" x-model="currentData.first_name"/>
                    <x-input name="last_name" label="Last name" maxlength="100" x-model="currentData.last_name"/>
                    <x-datepicker name="birthdate" label="Birthdate" x-model="currentData.birthdate"/>
                    <x-input name="report_subject" label="Report subject" maxlength="255"
                             x-model="currentData.report_subject"/>

                    <x-input name="country" label="Country" type="select" x-model="currentData.country">
                        @foreach ($countries as $country)
                            <option value="{{ $country }}">{{ $country }}</option>
                        @endforeach
                    </x-input>

                    <x-phone name="phone" label="Phone"/>
                    <x-input name="email" label="Email" type="email" maxlength="255" x-model="currentData.email"/>
                </div>

                <div class="flex flex-col gap-8">
                    <x-input name="company" label="Company" maxlength="255" :required="false"
                             x-model="currentData.company"/>
                    <x-input name="position" label="Position" maxlength="255" :required="false"
                             x-model="currentData.position"/>
                    <x-input name="about_me" label="About me" type="textarea" maxlength="500"
                             :required="false" class="h-28 resize-y" x-model="currentData.about_me"/>

                    <div class="flex flex-col items-center gap-3">
                        <img :src="currentData.photo_url" alt="Current photo" class="h-20 w-20 rounded-md object-cover">
                        <x-input name="photo" label="Upload new photo" type="file" accept="image/*"
                                 :required="false" x-ref="photo"/>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex gap-4">
                <button type="button" x-on:click="close()"
                        class="w-full rounded-md bg-gray-500 px-3 py-2 font-bold hover:bg-gray-600
                        cursor-pointer">Cancel
                </button>
                <button type="submit" :disabled="sending"
                        class="w-full rounded-md bg-blue-500 px-3 py-2 font-bold hover:bg-blue-600
                               disabled:opacity-50 cursor-pointer">Update
                </button>
            </div>
        </form>
    </div>
</div>