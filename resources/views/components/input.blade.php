@props(['name', 'label', 'type' => 'text', 'required' => true, 'value' => '', 'placeholder' => null])

@php
    $class = 'rounded-md p-2 font-semibold bg-gray-800 border-2 border-gray-600
        focus-visible:outline-none focus-visible:border-purple-500 focus-visible:ring-1 focus-visible:ring-purple-500';
    $selectClass = $class . ' invalid:text-gray-400 [&>option]:text-white';
@endphp

<x-field :name="$name" :label="$label">
    @if ($type === 'select')
        <select id="{{ $name }}" name="{{ $name }}" @required($required)
                {{ $attributes->class($selectClass) }}>
            @if ($placeholder)
                <option value="" disabled hidden selected>{{ $placeholder }}</option>
            @endif
            {{ $slot }}
        </select>
    @elseif ($type === 'textarea')
        <textarea rows="1" id="{{ $name }}" name="{{ $name }}" @required($required)
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
                {{ $attributes->class($class) }}>{{ $value }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $value }}"
               @required($required) autocomplete="off"
               @if ($placeholder) placeholder="{{ $placeholder }}" @endif
                {{ $attributes->class($class) }}>
    @endif
</x-field>