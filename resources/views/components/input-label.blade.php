@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-[#163E64]']) }}>
    {{ $value ?? $slot }}
</label>
