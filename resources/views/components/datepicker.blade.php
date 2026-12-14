@props(['name', 'label', 'required' => true, 'value' => ''])

@php
    $class = 'rounded-md p-2 font-semibold text-gray-100 bg-gray-800 border-2 border-gray-600
        focus-visible:outline-none focus-visible:border-purple-500 focus-visible:ring-1 focus-visible:ring-purple-500';
@endphp

<x-field :name="$name" :label="$label">
    <input id="{{ $name }}" name="{{ $name }}" type="text" value="{{ $value }}"
           @required($required) autocomplete="off" x-data="datePicker"
            {{ $attributes->class($class) }}>
</x-field>