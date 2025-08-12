@props([
    'id' => $name ?? null,
    'name',
    'label' => null,
    'type' => 'text',
])

@if($label)
    <label for="{{ $id ?? $name }}" class="block text-sm font-medium text-gray-700">
        {{ $label }}
    </label>
@endif

<input
    type="{{ $type }}"
    id="{{ $id ?? $name }}"
    name="{{ $name }}"
    value="{{ old($name) }}"
    {{ $attributes->merge([
        'class' => 'mt-1 block w-full rounded-md border-gray-300 border shadow-sm 
                    focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm h-10 p-2'
    ]) }}
>
@error($name)
    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
@enderror