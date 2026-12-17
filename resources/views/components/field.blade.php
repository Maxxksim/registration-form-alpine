@props(['name', 'label', 'required' => true])

@php
    $class = 'rounded-md p-2 font-semibold text-gray-100 bg-gray-800 border-2 border-gray-600
        focus-visible:outline-none focus-visible:border-purple-500 focus-visible:ring-1 focus-visible:ring-purple-500';
@endphp

<div class="flex flex-col gap-3 relative z-10">
    <label for="{{ $name }}" class="font-thin">{{ $label }}
        @if($required)
            <span class="text-red-500">*</span>
        @endif
    </label>
    {{ $slot }}
    <p class="absolute z-10 -bottom-5 text-sm text-red-400" x-text="errors['{{ $name }}']"></p>
</div>