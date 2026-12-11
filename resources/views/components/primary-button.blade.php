<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-full bg-[#FFD000] px-5 py-2.5 text-sm font-bold text-[#163E64] shadow-[0_12px_26px_rgba(255,208,0,0.28)] transition hover:-translate-y-0.5 hover:bg-[#ffe04a] focus:outline-none focus:ring-2 focus:ring-[#FFD000] focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
