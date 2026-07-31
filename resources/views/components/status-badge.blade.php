@props(['status'])

@php
$classes = match ($status) {
    'approved' => 'bg-green-50 text-green-700',
    'rejected' => 'bg-red-50 text-red-700',
    default => 'bg-orange-50 text-orange-700',
};
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-lg px-2.5 py-1 text-xs font-medium $classes"]) }}>
    {{ \App\Models\PartnerRegistration::STATUSES[$status] ?? ucfirst($status) }}
</span>
