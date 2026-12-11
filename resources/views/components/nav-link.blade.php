@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#FFD000] text-sm font-medium leading-5 text-[#163E64] focus:outline-none focus:border-[#163E64] transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-[#163E64]/75 hover:text-[#163E64] hover:border-[#FFD000] focus:outline-none focus:text-[#163E64] focus:border-[#FFD000] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
