@props([
    'type' => 'button',
    'variant' => 'primary',
    'disabled' => false,
])

@php
    $variants = [
        'primary' => 'bg-blue-600 text-white hover:bg-blue-700 focus-visible:ring-blue-500',
        'secondary' => 'bg-gray-600 text-white hover:bg-gray-700 focus-visible:ring-gray-500',
        'success' => 'bg-emerald-600 text-white hover:bg-emerald-700 focus-visible:ring-emerald-500',
        'danger' => 'bg-red-600 text-white hover:bg-red-700 focus-visible:ring-red-500',
        'warning' => 'bg-amber-500 text-white hover:bg-amber-600 focus-visible:ring-amber-500',
        'outline' => 'border-2 border-blue-600 bg-transparent text-blue-700 hover:bg-blue-600 hover:text-white focus-visible:ring-blue-500',
    ];

    if (! array_key_exists($variant, $variants)) {
        throw new \InvalidArgumentException("Unsupported button variant [{$variant}].");
    }
@endphp

<button type="{{ $type }}" @disabled($disabled)
        {{ $attributes->class(['inline-flex min-h-10 items-center justify-center rounded-md px-4 py-2 text-sm font-medium transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50', $variants[$variant]]) }}>
    {{ $slot }}
</button>
