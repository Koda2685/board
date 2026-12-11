<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-full bg-gradient-to-r from-[#163E64] to-[#112f4d] px-5 py-2.5 text-sm font-bold text-white shadow-[0_12px_26px_rgba(22,62,100,0.24)] transition hover:-translate-y-0.5 hover:shadow-[0_16px_30px_rgba(22,62,100,0.28)] focus:outline-none focus:ring-2 focus:ring-[#FFD000] focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
