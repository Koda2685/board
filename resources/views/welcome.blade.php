<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Drivers United Governance') }}</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen antialiased">
        <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(255,208,0,0.18),transparent_24%),linear-gradient(180deg,_#edf5ff_0%,_#f8fafc_100%)]">
            <header class="w-full shadow-[0_10px_24px_rgba(22,62,100,0.18)]" style="background-color: #163E64 !important; display: block !important; width: 100% !important; min-height: 84px;">
                <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-6 py-4" style="background-color: #163E64 !important;">
                    <div class="flex items-center gap-3">
                        <div class="flex h-14 w-14 items-center justify-center">
                            <img
                                src="{{ asset('logo.png') }}"
                                alt="Drivers United logo"
                                style="width: 80% !important; height: 80% !important; object-fit: contain; display: block; background: transparent;"
                                class="drop-shadow-[0_4px_10px_rgba(0,0,0,0.12)]"
                            />
                        </div>
                        <div class="leading-none text-white">
                            <p class="text-[0.52rem] font-semibold uppercase tracking-[0.22em] text-white/90">Drivers United</p>
                            <h1 class="text-base font-bold text-white">Governance</h1>
                        </div>
                    </div>

                    @if (Route::has('login'))
                        <nav class="ml-auto flex items-center gap-3">
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full border border-white/20 bg-white/5 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/10">Log in</a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full bg-[#FFD000] px-4 py-2 text-sm font-bold text-white shadow-[0_10px_22px_rgba(255,208,0,0.35)] transition hover:-translate-y-0.5">Register</a>
                            @endif
                        </nav>
                    @endif
                </div>
            </header>

            <main class="mx-auto max-w-6xl px-6 py-6 lg:py-8">
                <div class="grid items-center gap-6 lg:grid-cols-[1.1fr_0.9fr]">
                    <div>
                        <span class="status-pill">Secure governance portal</span>

                        <h2 class="mt-4 text-3xl font-black tracking-tight text-[#163E64] sm:text-4xl">
                            Governance records, decisions, and document access in one place.
                        </h2>

                        <p class="mt-4 max-w-xl text-base text-slate-600">
                            Drivers United Governance brings together resolutions, minutes, supporting documents, and reporting in a secure portal designed for timely internal review and public access where needed.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-4">
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full bg-[#FFD000] px-5 py-3 text-sm font-bold text-[#163E64] shadow-[0_10px_22px_rgba(255,208,0,0.35)] transition hover:-translate-y-0.5">Access portal</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full border border-[#163E64]/20 bg-white px-5 py-3 text-sm font-bold text-[#163E64] shadow-sm transition hover:bg-slate-50">Register</a>
                                @endif
                            @endif

                            <a href="#overview" class="inline-flex items-center justify-center rounded-full border border-[#163E64]/20 bg-white px-5 py-3 text-sm font-bold text-[#163E64] shadow-sm transition hover:bg-slate-50">View overview</a>
                        </div>

                        <div id="overview" class="mt-10 grid gap-4 sm:grid-cols-3">
                            <div class="rounded-2xl border border-[#163E64]/10 bg-[#163E64] p-4 text-white shadow-sm">
                                <div class="text-2xl font-black text-[#FFD000]">24/7</div>
                                <div class="mt-1 text-sm text-slate-200">Secure access</div>
                            </div>
                            <div class="rounded-2xl border border-[#163E64]/10 bg-[#163E64] p-4 text-white shadow-sm">
                                <div class="text-2xl font-black text-[#FFD000]">100%</div>
                                <div class="mt-1 text-sm text-slate-200">Document traceability</div>
                            </div>
                            <div class="rounded-2xl border border-[#163E64]/10 bg-[#163E64] p-4 text-white shadow-sm">
                                <div class="text-2xl font-black text-[#FFD000]">Live</div>
                                <div class="mt-1 text-sm text-slate-200">Governance updates</div>
                            </div>
                        </div>
                    </div>

                    <div class="relative overflow-hidden rounded-[2rem] border border-[#FFD000]/30 bg-[#163E64] p-6 shadow-[0_18px_44px_rgba(22,62,100,0.26)]">
                        <div class="absolute -right-16 -top-16 h-40 w-40 rounded-full bg-[#FFD000]/20 blur-3xl"></div>
                        <div class="absolute -bottom-16 -left-16 h-40 w-40 rounded-full bg-[#9bc5f0]/20 blur-3xl"></div>

                        <div class="relative rounded-2xl border border-white/10 bg-[#112F4D]/80 p-5 backdrop-blur-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold uppercase tracking-[0.2em] text-[#FFD000]">Overview</span>
                                <span class="rounded-full bg-[#FFD000]/20 px-2.5 py-1 text-xs font-semibold text-[#FFD000]">Active</span>
                            </div>

                            <div class="mt-6 space-y-4">
                                <div class="rounded-2xl bg-[#163E64]/90 p-4 ring-1 ring-white/10">
                                    <p class="text-xs uppercase tracking-[0.2em] text-slate-200">Board resolutions</p>
                                    <p class="mt-2 text-3xl font-black text-white">18</p>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="rounded-2xl bg-[#163E64]/75 p-4 ring-1 ring-white/10">
                                        <p class="text-xs uppercase tracking-[0.2em] text-slate-200">Minutes</p>
                                        <p class="mt-2 text-2xl font-bold text-white">9</p>
                                    </div>
                                    <div class="rounded-2xl bg-[#FFD000]/15 p-4 ring-1 ring-[#FFD000]/20">
                                        <p class="text-xs uppercase tracking-[0.2em] text-[#FFD000]">Supporting files</p>
                                        <p class="mt-2 text-2xl font-bold text-white">27</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
