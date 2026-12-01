@props(['type' => 'gray'])

@php
    $types = [
        'primary' => 'bg-blue-100 text-blue-800',
        'success' => 'bg-emerald-100 text-emerald-800',
        'warning' => 'bg-amber-100 text-amber-800',
        'danger' => 'bg-red-100 text-red-800',
        'gray' => 'bg-gray-100 text-gray-700',
    ];

    if (! array_key_exists($type, $types)) {
        throw new \InvalidArgumentException("Unsupported badge type [{$type}].");
    }
@endphp

<span {{ $attributes->class(['inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold', $types[$type]]) }}>
    {{ $slot }}
</span>
