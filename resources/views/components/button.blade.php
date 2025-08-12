@props([
    'type'=> 'text',
    'value'=> 'text'
])

<Button {{ $attributes->merge([
    'class' => 'bg-primary rounded-md text-white text-xl font-semibold p-4 cursor-pointer hover:brightness-120 transition duration-500'
]) }}>
    {{ $value }}
</Button>