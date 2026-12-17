@props(['name', 'label', 'type' => 'text', 'required' => true, 'value' => '', 'placeholder' => null, 'maxlength' => null])

@php
    $class = 'rounded-md p-2 font-semibold bg-gray-800 border-2 border-gray-600 max-w-100 w-full
        focus-visible:outline-none focus-visible:border-purple-500 focus-visible:ring-1 focus-visible:ring-purple-500';
@endphp

<x-field :name="$name" :label="$label" :required="$required">
    @if ($type === 'select')
        <select id="{{ $name }}" name="{{ $name }}" @required($required)
                {{ $attributes->class($class) }}>
            @if ($placeholder)
                <option value="" disabled hidden selected>{{ $placeholder }}</option>
            @endif
            {{ $slot }}
        </select>
    @elseif ($type === 'textarea')
        <textarea rows="1" id="{{ $name }}" name="{{ $name }}" @required($required)
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
                  @if ($maxlength) maxlength="{{ $maxlength }}" @endif
                {{ $attributes->class($class) }}>{{ $value }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $value }}"
               @required($required)
               @if ($placeholder) placeholder="{{ $placeholder }}" @endif
               @if ($maxlength) maxlength="{{ $maxlength }}" @endif
                {{ $attributes->merge(['autocomplete' => 'off'])->class($class) }}>
    @endif
</x-field>