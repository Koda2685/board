@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[#FFD000] text-start text-base font-medium text-[#163E64] bg-[#FFD000]/15 focus:outline-none focus:text-[#163E64] focus:bg-[#FFD000]/15 focus:border-[#163E64] transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-[#163E64] hover:bg-[#F6F9FD] hover:border-[#FFD000] focus:outline-none focus:text-[#163E64] focus:bg-[#F6F9FD] focus:border-[#FFD000] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
