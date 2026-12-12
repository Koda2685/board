<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Members Portal') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen overflow-y-auto font-sans text-slate-900 antialiased">
        <div class="flex min-h-screen items-center justify-center bg-[radial-gradient(circle_at_top_left,_rgba(255,208,0,0.2),transparent_24%),radial-gradient(circle_at_bottom_right,_rgba(22,62,100,0.24),transparent_30%),linear-gradient(180deg,_#f8fafc_0%,_#edf5ff_100%)] px-4 py-0 sm:px-6">
            <div class="mx-auto w-full max-w-5xl">
                <div class="mx-auto w-full max-w-md overflow-hidden rounded-[1.5rem] border border-[#163E64]/10 bg-[#163E64] shadow-[0_18px_44px_rgba(22,62,100,0.12)]">
                    <div class="border-b border-white/10 bg-[#163E64] px-5 py-5 sm:px-6">
                        <a href="/" class="flex items-center justify-center gap-3 text-center text-white">
                            <img
                                src="{{ asset('logo.png') }}"
                                alt="Drivers United logo"
                                class="block object-contain"
                                style="width: 5rem; height: auto; max-height: 5rem; display: block;"
                            />
                            <div class="text-left leading-tight">
                                <div class="text-[0.55rem] font-semibold uppercase tracking-[0.25em] text-[#FFD000]">Drivers United</div>
                                <div class="mt-1 text-base font-black tracking-wide text-white">Members Portal</div>
                            </div>
                        </a>
                    </div>

                    <div class="bg-white/95 px-5 py-4 backdrop-blur-sm sm:px-6">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
