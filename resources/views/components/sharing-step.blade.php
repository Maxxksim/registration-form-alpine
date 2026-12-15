@php
    $baseBtn = 'flex h-11 items-center justify-center whitespace-nowrap rounded-md px-4 font-bold transition-colors
        focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-purple-500 cursor-pointer';

    $primary = 'text-gray-700 bg-blue-200 hover:bg-blue-50 focus-visible:bg-blue-50';

    $secondary = 'text-gray-100 bg-gray-800 border-2 border-gray-600
        hover:border-purple-500 focus-visible:border-purple-500';
@endphp

<div {{ $attributes->class('mt-10 mb-5 flex w-full max-w-xl flex-col items-center gap-5 text-center') }}>
    <h1 class="text-3xl font-bold text-gray-100">Thanks for registering!</h1>

    <div class="grid w-full grid-cols-1 gap-3 sm:grid-cols-2">
        <a :href="sharingFacebookUrl" id="sharing-facebook-btn" target="_blank" rel="noopener noreferrer"
           class="{{ $baseBtn }} {{ $primary }}">
            Share to Facebook
        </a>

        <a :href="sharingTwitterUrl" id="sharing-twitter-btn" target="_blank" rel="noopener noreferrer"
           class="{{ $baseBtn }} {{ $primary }}">
            Share to Twitter
        </a>

        <a href="{{ route('members.index') }}" class="{{ $baseBtn }} {{ $secondary }}">
            All members (<span x-text="countMembers"></span>)
        </a>

        <a href="{{ route('start.over') }}" class="{{ $baseBtn }} {{ $secondary }}">
            Start Over
        </a>
    </div>
</div>