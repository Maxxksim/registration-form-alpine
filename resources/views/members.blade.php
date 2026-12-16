<x-app title="All members">
    <section>
        <x-container class="flex flex-col items-center gap-8">
            <h1 class="text-3xl font-bold mt-2">All members</h1>

            <div class="w-full border-gray-600">
                <div class="hidden md:grid grid-cols-[5rem_1fr_1fr_1fr] gap-4 text-center
                            bg-gray-800 px-4 py-3 text-sm text-gray-300 rounded-md">
                    <div>Photo</div>
                    <div>Full name</div>
                    <div>Report subject</div>
                    <div>Email</div>
                </div>
                <div x-data="pagination">
                    <div id="members-list" class="flex flex-col gap-4 md:gap-0">
                        @forelse ($members as $member)
                            <div class="grid grid-cols-1 wrap-break-word text-center bg-gray-500 md:bg-transparent
                                        rounded-xl border-2 border-gray-600
                                        md:grid-cols-[auto_1fr_1fr_1fr] md:text-left text-xs md:text-lg
                                        md:rounded-none md:border-0">
                                <x-item class="flex justify-center">
                                    <img src="{{ $member['photo_url'] }}" alt="{{ $member['full_name'] }}"
                                         class="h-20 w-20 shrink-0 rounded-xl object-cover border-2">
                                </x-item>

                                <x-item>
                                    <div class="text-xs uppercase font-bold text-gray-300 md:hidden mb-3">Full name
                                    </div>
                                    <div>{{ $member['full_name'] }}</div>
                                </x-item>
                                <x-item>
                                    <div class="text-xs uppercase font-bold text-gray-300 md:hidden mb-3">Report subject
                                    </div>
                                    <div>{{ $member['report_subject'] }}</div>
                                </x-item>
                                <x-item>
                                    <div class="text-xs uppercase font-bold text-gray-300 md:hidden mb-3">Email</div>
                                    <div>{{ $member['email'] }}</div>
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
</x-app>