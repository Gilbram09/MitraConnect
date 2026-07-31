@props(['href', 'active' => false])

@php
$classes = ($active ?? false)
            ? 'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium bg-green-50 text-green-700'
            : 'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-colors duration-150';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    @isset($icon)
        <span class="h-5 w-5 shrink-0">{{ $icon }}</span>
    @endisset
    <span>{{ $slot }}</span>
</a>
