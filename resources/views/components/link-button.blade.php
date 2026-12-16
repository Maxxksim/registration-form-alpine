@props(['variant' => 'primary'])

@php
    $variants = [
        'primary' => 'text-gray-700 bg-blue-200 hover:bg-blue-50 focus-visible:bg-blue-50',
        'secondary' => 'text-gray-100 bg-gray-800 border-2 border-gray-600 hover:border-purple-500 focus-visible:border-purple-500',
    ];
@endphp

<a {{ $attributes->class([
    'flex h-11 items-center justify-center whitespace-nowrap rounded-md px-4 font-bold transition-colors',
    'focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-purple-500 cursor-pointer',
    $variants[$variant] ?? $variants['primary'],
]) }}>
    {{ $slot }}
</a>