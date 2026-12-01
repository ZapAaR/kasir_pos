@props([
    'name',
    'label' => null,
    'value' => null,
    'placeholder' => null,
    'help' => null,
    'rows' => 4,
    'required' => false,
    'disabled' => false,
])

@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);
    $content = old($name, $value ?? $slot);
@endphp

<div class="space-y-1.5">
    @if ($label)
        <label for="{{ $id }}" class="block text-sm font-medium text-gray-700">
            {{ $label }}
            @if ($required)
                <span class="text-red-600" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <textarea
        {{ $attributes->merge([
            'id' => $id,
            'name' => $name,
            'rows' => $rows,
            'placeholder' => $placeholder,
            'required' => $required,
            'disabled' => $disabled,
            'aria-invalid' => $hasError ? 'true' : null,
            'aria-describedby' => $hasError ? $id.'-error' : ($help ? $id.'-help' : null),
        ])->class([
            'block w-full rounded-md border px-3 py-2 text-sm shadow-sm transition focus:outline-none focus:ring-2 disabled:cursor-not-allowed disabled:bg-gray-100',
            $hasError ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-100',
        ]) }}
    >{{ $content }}</textarea>

    @if ($hasError)
        @error($name)
            <p id="{{ $id }}-error" class="text-sm text-red-600">{{ $message }}</p>
        @enderror
    @elseif ($help)
        <p id="{{ $id }}-help" class="text-sm text-gray-500">{{ $help }}</p>
    @endif
</div>
