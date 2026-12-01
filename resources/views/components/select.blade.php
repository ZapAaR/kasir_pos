@props([
    'name',
    'label' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => 'Pilih salah satu',
    'required' => false,
    'disabled' => false,
])

@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);
    $selectedValues = old($name, $selected);
    $selectedValues = is_array($selectedValues) ? $selectedValues : [$selectedValues];
    $isMultiple = $attributes->get('multiple', false) !== false;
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

    <select
        {{ $attributes->merge([
            'id' => $id,
            'name' => $name,
            'required' => $required,
            'disabled' => $disabled,
            'aria-invalid' => $hasError ? 'true' : null,
            'aria-describedby' => $hasError ? $id.'-error' : null,
        ])->class([
            'block w-full rounded-md border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 disabled:cursor-not-allowed disabled:bg-gray-100',
            $hasError ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-100',
        ]) }}
    >
        @if ($placeholder && ! $isMultiple)
            <option value="" @selected(in_array('', array_map('strval', $selectedValues), true))>{{ $placeholder }}</option>
        @endif
        @foreach ($options as $value => $optionLabel)
            <option value="{{ $value }}" @selected(in_array((string) $value, array_map('strval', $selectedValues), true))>
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>

    @if ($hasError)
        @error($name)
            <p id="{{ $id }}-error" class="text-sm text-red-600">{{ $message }}</p>
        @enderror
    @endif
</div>
