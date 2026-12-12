<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center rounded-full border border-[#163E64]/20 bg-white px-4 py-2 text-xs font-bold uppercase tracking-[0.12em] text-[#163E64] shadow-sm transition hover:border-[#FFD000] hover:bg-[#FFD000]/10 focus:outline-none focus:ring-2 focus:ring-[#FFD000] focus:ring-offset-2 disabled:opacity-25 ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
