<x-app title="Admin Panel">
    <section>
        <x-container class="flex flex-col items-center gap-8">
            <h1 class="text-3xl font-bold mt-2">Admin Panel</h1>

            <div class="w-full border-gray-600">
                <div class="hidden md:grid md:top-0 mb-5 grid-cols-[6rem_1fr_1.2fr_1.2fr_1fr_5rem_0.3fr]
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
                    <div id="members-list" class="flex flex-col gap-4 md:gap-0 text-balance">
                        @forelse ($members as $member)
                            <div x-data="member(@js($member))"
                                 x-on:member-updated.window="refresh($event.detail)"
                                 data-update-url="{{ route('admin.members.update', $member['id']) }}"
                                 class="grid grid-cols-1 wrap-break-word text-center bg-gray-500 md:bg-transparent
                                        rounded-xl border-2 border-gray-600
                                        md:grid-cols-[6rem_1fr_1.2fr_1.2fr_1fr_5rem_0.3fr] md:text-left text-xs md:text-sm
                                        md:rounded-none md:border-0">
                                <x-item class="flex justify-center md:justify-start">
                                    <img src="{{ $member['photo_url'] }}"
                                         :src="photo_url"
                                         alt="{{ $member['first_name'] }} {{ $member['last_name'] }}"
                                         loading="lazy"
                                         class="h-20 w-20 shrink-0 rounded-xl object-cover border-2">
                                </x-item>

                                <x-item class="flex flex-col gap-1">
                                    <div class="font-bold"
                                         x-text="first_name + ' ' + last_name">{{ $member['first_name'] }} {{ $member['last_name'] }}</div>
                                    <div><span class="text-gray-300">Birthdate:</span> <span
                                                x-text="birthdate">{{ $member['birthdate'] }}</span></div>
                                    <div><span class="text-gray-300">Country:</span> <span
                                                x-text="country">{{ $member['country'] }}</span></div>
                                </x-item>

                                <x-item class="flex flex-col gap-1">
                                    <div class="md:hidden text-xs uppercase font-bold text-gray-300">Report subject
                                    </div>
                                    <div class="font-bold" x-text="report_subject">{{ $member['report_subject'] }}</div>
                                    <div><span class="text-gray-300">Company:</span> <span
                                                x-text="company">{{ $member['company'] }}</span></div>
                                    <div><span class="text-gray-300">Position:</span> <span
                                                x-text="position">{{ $member['position'] }}</span></div>
                                </x-item>

                                <x-item class="flex flex-col gap-1">
                                    <div><span class="text-gray-300">Email:</span> <span
                                                x-text="email">{{ $member['email'] }}</span></div>
                                    <div><span class="text-gray-300">Phone:</span> <span
                                                x-text="phone">{{ $member['phone'] }}</span></div>
                                </x-item>

                                <x-item class="flex flex-col gap-1">
                                    <div class="md:hidden text-xs uppercase font-bold text-gray-300">About me</div>
                                    <div class="whitespace-pre-line" x-text="about_me">{{ $member['about_me'] }}</div>
                                </x-item>

                                <x-item class="flex flex-col gap-1">
                                    <div class="md:hidden text-xs uppercase font-bold">Status</div>
                                    <div class="font-bold text-xs text-center"
                                         :class="is_visible ? 'text-green-400' : 'text-red-400'"
                                         x-text="is_visible ? 'VISIBLE' : 'HIDDEN'">
                                        {{ $member['is_visible'] ? 'VISIBLE' : 'HIDDEN' }}
                                    </div>
                                </x-item>

                                <x-item class="flex flex-col items-center justify-start gap-3 text-xs font-bold">
                                    <button type="button" @click="edit()"
                                            class="w-11 h-11 hover:scale-110 cursor-pointer m-3
                                                   bg-gray-700 hover:bg-gray-600 text-gray-100 rounded-sm">Edit
                                    </button>
                                    <button type="button"
                                            class="w-11 h-11 hover:scale-110 cursor-pointer
                                                   bg-red-500/10 hover:bg-red-500/20 text-red-400 rounded-sm">Delete
                                    </button>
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