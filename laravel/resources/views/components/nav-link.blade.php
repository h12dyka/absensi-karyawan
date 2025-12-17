@props(['href', 'active' => false])

@php
$classes = $active
            ? 'inline-flex items-center px-3 py-2 border-b-2 border-indigo-500 text-sm font-medium text-indigo-600 focus:outline-none'
            : 'inline-flex items-center px-3 py-2 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
