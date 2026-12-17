<x-app title="Admin Panel">
    <section>
        <x-container class="flex flex-col items-center gap-8">
            <h1 class="text-3xl font-bold mt-2">Admin Panel</h1>

            <div class="w-full border-gray-600">
                <div class="hidden lg:grid lg:top-0 mb-5 grid-cols-[6rem_1fr_1.2fr_1fr_1fr_5rem_0.5fr]
                             bg-gray-800 py-3 text-center text-sm text-gray-300 rounded-md ">
                    <div>Photo</div>
                    <div>Member</div>
                    <div>Report</div>
                    <div>Contacts</div>
                    <div>About me</div>
                    <div>Status</div>
                    <div>Action</div>
                </div>

                <div x-data="pagination">
                    <div id="members-list"
                         class="grid grid-cols-1 sm:grid-cols-2 gap-4 lg:flex lg:flex-col lg:gap-0 text-balance">
                        @forelse ($members as $member)
                            <div x-data="member(@js($member))"
                                 x-on:member-updated.window="refresh($event.detail)"
                                 data-update-url="{{ route('admin.members.update', $member['id']) }}"
                                 data-visibility-url="{{ route('admin.members.visibility', $member['id']) }}"
                                 data-delete-url="{{ route('admin.members.delete', $member['id']) }}"
                                 class="flex flex-col gap-1 wrap-break-word text-left text-sm
                                        bg-gray-500 rounded-xl p-5
                                        lg:grid lg:grid-cols-[6rem_1fr_1.2fr_1fr_1fr_5rem_0.5fr] lg:gap-0 lg:p-0
                                        lg:bg-transparent lg:rounded-none">

                                <x-item class="flex justify-center lg:justify-start gap-3">
                                    <img src="{{ $member['photo_url'] }}"
                                         :src="photo_url"
                                         alt="{{ $member['first_name'] }} {{ $member['last_name'] }}"
                                         loading="lazy"
                                         class="h-20 w-20 shrink-0 rounded-xl object-cover border-2">

                                    <div class="lg:hidden h-20 px-4 flex flex-col justify-center text-center
                                                border rounded-md text-xs"
                                         :class="is_visible
                                            ? 'bg-green-500/20 border-green-400 text-green-400'
                                            : 'bg-red-500/20 border-red-400 text-red-400'">
                                        <span class="text-gray-100">STATUS:</span>
                                        <span x-text="is_visible ? 'VISIBLE' : 'HIDDEN'"></span>
                                    </div>
                                </x-item>

                                <x-item class="flex flex-col gap-1 bg-gray-700 lg:bg-none rounded-md">
                                    <div class="lg:hidden">
                                        <span class="text-gray-300 font-bold">First name:</span> <span x-text="first_name"></span>
                                    </div>
                                    <div class="lg:hidden">
                                        <span class="text-gray-300 font-bold">Last name:</span> <span x-text="last_name"></span>
                                    </div>
                                    <div class="hidden lg:block"
                                         x-text="first_name + ' ' + last_name"></div>
                                    <div><span class="text-gray-300 font-bold">Birthdate:</span>
                                        <span x-text="birthdate"></span></div>
                                    <div><span class="text-gray-300 font-bold">Country:</span>
                                        <span x-text="country"></span></div>
                                </x-item>

                                <x-item class="flex flex-col gap-1 bg-gray-700 lg:bg-none rounded-md">
                                    <div>
                                        <span class="lg:hidden text-gray-300 font-bold">Report subject:</span>
                                        <span x-text="report_subject"></span>
                                    </div>
                                    <div><span class="text-gray-300 font-bold">Company:</span>
                                        <span x-text="company ?? '-'"></span></div>
                                    <div><span class="text-gray-300 font-bold">Position:</span>
                                        <span x-text="position ?? '-'"></span></div>
                                </x-item>

                                <x-item class="flex flex-col gap-1 bg-gray-700 lg:bg-none rounded-md">
                                    <div><span class="text-gray-300 font-bold">Email:</span>
                                        <span x-text="email"></span></div>
                                    <div><span class="text-gray-300 font-bold">Phone:</span>
                                        <span x-text="phone"></span></div>
                                </x-item>

                                <x-item class="bg-gray-700 lg:bg-none rounded-md">
                                    <span class="lg:hidden text-gray-300 font-bold">About me:</span>
                                    <span class="whitespace-pre-line" x-text="about_me ?? '-'"></span>
                                </x-item>

                                <x-item class="hidden flex-col gap-1 lg:flex">
                                    <div class="text-xs text-center"
                                         :class="is_visible ? 'text-green-400' : 'text-red-400'"
                                         x-text="is_visible ? 'VISIBLE' : 'HIDDEN'">
                                    </div>
                                </x-item>

                                <x-item class="grid grid-cols-3 gap-1 mt-auto text-xs font-bold
                                               lg:flex lg:flex-col lg:items-center lg:justify-start lg:gap-4 lg:mt-0">
                                    <button type="button" @click="toggleVisibility()"
                                            class="order-1 lg:order-3 w-full lg:w-11 h-11 hover:scale-105 lg:hover:scale-110 cursor-pointer rounded-sm"
                                            x-text="is_visible ? 'HIDE' : 'SHOW'"
                                            :class="is_visible
                                                ? 'bg-amber-500/10 hover:bg-amber-500/20 text-amber-400'
                                                : 'bg-green-500/10 hover:bg-green-500/20 text-green-400'">
                                    </button>

                                    <button type="button" @click="edit()"
                                            class="order-2 lg:order-1 w-full lg:w-11 h-11 hover:scale-105 lg:hover:scale-110 cursor-pointer
                                                   bg-gray-600 hover:bg-gray-600 text-gray-100 rounded-sm">Edit
                                    </button>

                                    <div class="order-3 lg:order-2 relative w-full lg:w-11 h-11">
                                        <button type="button" @click="removeConfirming = true"
                                                :class="removeConfirming && 'invisible'"
                                                class="w-full h-11 hover:scale-105 lg:hover:scale-110 cursor-pointer
                                                       bg-red-500/10 hover:bg-red-500/20 text-red-400 rounded-sm">Delete
                                        </button>

                                        <div x-show="removeConfirming" x-cloak
                                             class="absolute top-0 right-0 lg:right-auto lg:left-1/2 lg:-translate-x-1/2
                                                    z-10 flex gap-1 text-[10px]">
                                            <button type="button" @click="remove()" :disabled="sending"
                                                    class="w-13 h-11 hover:scale-105 cursor-pointer shadow-lg rounded-sm leading-tight
                                                           bg-red-500 hover:bg-red-500 text-white disabled:opacity-50">
                                                Confirm deletion
                                            </button>

                                            <button type="button" @click="removeConfirming = false" :disabled="sending"
                                                    class="w-13 h-11 hover:scale-105 cursor-pointer shadow-lg rounded-sm
                                                           bg-gray-200 hover:bg-white/80 text-gray-800 disabled:opacity-50">
                                                Cancel
                                            </button>
                                        </div>
                                    </div>
                                </x-item>
                            </div>
                        @empty
                            <div class="px-4 py-6 text-center text-gray-300">No members yet.</div>
                        @endforelse
                    </div>

                    <div id="load-more" class="mt-5 text-center">
                        @if ($members->nextPageUrl())
                            <a href="{{ $members->nextPageUrl() }}" class="h-11 font-bold
                            inline-block transition-transform duration-200 hover:scale-110 focus-visible:scale-110"
                               @click.prevent="loadMore($el.href, '#members-list')">Load more...</a>
                        @endif
                    </div>

                    <div x-show="error" x-text="error"
                         class="mt-3 text-center text-red-400">
                    </div>
                </div>
            </div>
        </x-container>
    </section>

    <x-edit-member :countries="$countries"/>
</x-app>