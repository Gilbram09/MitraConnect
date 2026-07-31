@props(['label', 'value', 'icon' => 'trending-up', 'color' => 'green'])

@php
$colors = match ($color) {
    'orange' => 'bg-orange-50 text-orange-600',
    'red' => 'bg-red-50 text-red-600',
    default => 'bg-green-50 text-green-600',
};
@endphp

<div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
    <div class="flex items-center gap-4">
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg {{ $colors }}">
            <x-icon :name="$icon" class="h-6 w-6" />
        </span>
        <div>
            <p class="text-sm text-gray-500">{{ $label }}</p>
            <p class="text-2xl font-semibold text-gray-900">{{ $value }}</p>
        </div>
    </div>
</div>
