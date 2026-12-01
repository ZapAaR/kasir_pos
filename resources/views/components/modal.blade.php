@props([
    'id',
    'title',
    'trigger' => 'Buka modal',
])

<button type="button" data-modal-open="{{ $id }}"
        class="inline-flex min-h-10 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
    {{ $trigger }}
</button>

<dialog id="{{ $id }}" data-ui-modal aria-labelledby="{{ $id }}-title"
        class="m-auto w-[min(90vw,32rem)] rounded-xl border-0 bg-transparent p-0 shadow-xl backdrop:bg-black/50">
    <div class="rounded-xl bg-white p-6">
        <div class="mb-4 flex items-start justify-between gap-4">
            <h2 id="{{ $id }}-title" class="text-xl font-semibold text-gray-900">{{ $title }}</h2>
            <button type="button" data-modal-close aria-label="Tutup modal"
                    class="-mr-2 -mt-2 inline-flex size-9 shrink-0 items-center justify-center rounded-md text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                <svg class="size-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="m5 5 10 10M15 5 5 15"/>
                </svg>
            </button>
        </div>

        <div class="text-sm text-gray-700">{{ $slot }}</div>
    </div>
</dialog>
