@props([
    'type' => 'info',
    'title' => null,
    'dismissible' => true,
])

@php
    $types = [
        'info' => 'border-sky-500 bg-sky-50 text-sky-900',
        'success' => 'border-emerald-500 bg-emerald-50 text-emerald-900',
        'warning' => 'border-amber-500 bg-amber-50 text-amber-900',
        'danger' => 'border-red-500 bg-red-50 text-red-900',
    ];

    if (! array_key_exists($type, $types)) {
        throw new \InvalidArgumentException("Unsupported alert type [{$type}].");
    }
@endphp

<div role="alert" {{ $attributes->class(['flex items-start gap-3 rounded-lg border-l-4 p-4', $types[$type]]) }}>
    <span class="mt-0.5 shrink-0" aria-hidden="true">
        @if ($type === 'info')
            <svg class="size-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10A8 8 0 1 1 2 10a8 8 0 0 1 16 0ZM9 8a1 1 0 1 1 2 0v.5a1 1 0 0 1-.5.866l-.75.433a1 1 0 1 0 1 1.732l.75-.433A3 3 0 0 0 12 10.5V10a3 3 0 1 0-6 0 1 1 0 1 0 2 0V8Zm1 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
        @elseif ($type === 'success')
            <svg class="size-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.707-9.293a1 1 0 0 0-1.414-1.414L9 10.586 7.707 9.293a1 1 0 0 0-1.414 1.414l2 2a1 1 0 0 0 1.414 0l4-4Z" clip-rule="evenodd"/></svg>
        @elseif ($type === 'warning')
            <svg class="size-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.485 2.495a1.75 1.75 0 0 1 3.03 0l6.16 10.8A1.75 1.75 0 0 1 16.16 16H3.84a1.75 1.75 0 0 1-1.515-2.705l6.16-10.8ZM10 6a1 1 0 0 1 1 1v3a1 1 0 1 1-2 0V7a1 1 0 0 1 1-1Zm0 8a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
        @else
            <svg class="size-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10A8 8 0 1 1 2 10a8 8 0 0 1 16 0ZM7.293 7.293a1 1 0 0 1 1.414 0L10 8.586l1.293-1.293a1 1 0 1 1 1.414 1.414L11.414 10l1.293 1.293a1 1 0 0 1-1.414 1.414L10 11.414l-1.293 1.293a1 1 0 0 1-1.414-1.414L8.586 10 7.293 8.707a1 1 0 0 1 0-1.414Z" clip-rule="evenodd"/></svg>
        @endif
    </span>
    <div class="min-w-0 flex-1">
        @if ($title)
            <p class="mb-1 font-semibold">{{ $title }}</p>
        @endif
        <div class="text-sm">{{ $slot }}</div>
    </div>

    @if ($dismissible)
        <button type="button" data-dismiss-alert aria-label="Tutup notifikasi"
                class="-m-1 inline-flex size-8 shrink-0 items-center justify-center rounded transition-colors hover:bg-black/5 focus:outline-none focus:ring-2 focus:ring-current">
            <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" d="m5 5 10 10M15 5 5 15"/>
            </svg>
        </button>
    @endif
</div>
