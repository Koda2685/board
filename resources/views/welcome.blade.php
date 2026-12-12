<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Members Portal') }}</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen antialiased">
        <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(255,208,0,0.18),transparent_24%),linear-gradient(180deg,_#edf5ff_0%,_#f8fafc_100%)]">
            <header class="w-full shadow-[0_10px_24px_rgba(22,62,100,0.18)]" style="background-color: #163E64 !important; display: block !important; width: 100% !important; min-height: 84px;">
                <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-6 py-4" style="background-color: #163E64 !important;">
                    <div class="flex items-center gap-3">
                        <div class="flex h-20 w-auto items-center justify-center overflow-visible">
                            <img
                                src="{{ asset('logo.png') }}"
                                alt="Drivers United logo"
                                style="width: clamp(6.5rem, 13vw, 9rem) !important; height: auto !important; max-height: 5rem !important; object-fit: contain; display: block; background: transparent;"
                                class="drop-shadow-[0_4px_10px_rgba(0,0,0,0.12)]"
                            />
                        </div>
                        <div class="leading-none text-white">
                            <p class="text-[0.52rem] font-semibold uppercase tracking-[0.22em] text-white/90">Drivers United</p>
                            <h1 class="text-base font-bold text-white">Members Portal</h1>
                        </div>
                    </div>

                    @if (Route::has('login'))
                        <nav class="ml-auto flex items-center gap-3">
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full border border-white/20 bg-white/5 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/10">Log in</a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full bg-[#FFD000] px-4 py-2 text-sm font-bold text-[#163E64] shadow-[0_10px_22px_rgba(255,208,0,0.35)] transition hover:-translate-y-0.5">Register</a>
                            @endif
                        </nav>
                    @endif
                </div>
            </header>

            <main class="mx-auto max-w-6xl px-6 py-6 lg:py-8">
                <div class="grid items-center gap-6 lg:grid-cols-[1.1fr_0.9fr]">
                    <div>
                        <span class="status-pill">Secure members portal</span>

                        <h2 class="mt-4 text-3xl font-black tracking-tight text-[#163E64] sm:text-4xl">
                            Member access, training, and compliance in one place.
                        </h2>

                        <p class="mt-4 max-w-xl text-base text-slate-600">
                            Drivers United Members Portal brings member contributions, surplus updates, governance notices, and training into one secure place.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-4">
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full bg-[#FFD000] px-5 py-3 text-sm font-bold text-[#163E64] shadow-[0_10px_22px_rgba(255,208,0,0.35)] transition hover:-translate-y-0.5">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full bg-[#FFD000] px-5 py-3 text-sm font-bold text-[#163E64] shadow-[0_10px_22px_rgba(255,208,0,0.35)] transition hover:-translate-y-0.5">Register</a>
                                @endif
                            @endif

                            <a href="#overview" class="inline-flex items-center justify-center rounded-full border border-[#163E64]/20 bg-white px-5 py-3 text-sm font-bold text-[#163E64] shadow-sm transition hover:bg-slate-50">Portal overview</a>
                        </div>

                        <div id="overview" class="mt-10 grid gap-4 sm:grid-cols-3">
                            <div class="rounded-2xl border border-[#163E64]/10 bg-[#163E64] p-4 text-white shadow-sm">
                                <div class="text-2xl font-black text-[#FFD000]">24/7</div>
                                <div class="mt-1 text-sm text-white/90">Member access</div>
                            </div>
                            <div class="rounded-2xl border border-[#163E64]/10 bg-[#163E64] p-4 text-white shadow-sm">
                                <div class="text-2xl font-black text-[#FFD000]">100%</div>
                                <div class="mt-1 text-sm text-white/90">Surplus transparency</div>
                            </div>
                            <div class="rounded-2xl border border-[#163E64]/10 bg-[#163E64] p-4 text-white shadow-sm">
                                <div class="text-2xl font-black text-[#FFD000]">Live</div>
                                <div class="mt-1 text-sm text-white/90">Governance calendar</div>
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
                                    <p class="text-xs uppercase tracking-[0.2em] text-white/80">Special resolutions</p>
                                    <p class="mt-2 text-3xl font-black text-[#FFD000]">18</p>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="rounded-2xl bg-[#163E64]/75 p-4 ring-1 ring-white/10">
                                        <p class="text-xs uppercase tracking-[0.2em] text-white/80">Minutes</p>
                                        <p class="mt-2 text-2xl font-bold text-[#FFD000]">9</p>
                                    </div>
                                    <div class="rounded-2xl bg-[#163E64]/90 p-4 ring-1 ring-white/10">
                                        <p class="text-xs uppercase tracking-[0.2em] text-white/80">Supporting files</p>
                                        <p class="mt-2 text-2xl font-bold text-[#FFD000]">27</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <section class="mt-10 rounded-[2rem] border border-[#163E64]/10 bg-white/85 p-5 shadow-[0_18px_44px_rgba(22,62,100,0.12)] backdrop-blur-sm sm:p-6">
                    <div class="mb-5 flex items-center justify-between gap-3">
                        <div>
                            <span class="inline-flex items-center rounded-full border border-[#163E64]/10 bg-[#163E64]/5 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#163E64]">Members portal</span>
                            <h3 class="mt-3 text-2xl font-black tracking-tight text-[#163E64]">What members can review</h3>
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-3">
                        <div class="rounded-[1.5rem] border border-[#163E64]/10 bg-[#163E64] p-5 text-white shadow-sm">
                            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#FFD000] text-lg font-black text-[#163E64]">01</div>
                            <h4 class="mt-4 text-lg font-black text-white">Member contributions</h4>
                            <p class="mt-2 text-sm text-white/80">Track contributions and how they are reflected in annual reporting.</p>
                        </div>

                        <div class="rounded-[1.5rem] border border-[#163E64]/10 bg-[#FFD000]/12 p-5 shadow-sm">
                            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#163E64] text-lg font-black text-[#FFD000]">02</div>
                            <h4 class="mt-4 text-lg font-black text-[#163E64]">Share in surplus</h4>
                            <p class="mt-2 text-sm text-[#163E64]/80">Review surplus distribution updates and member entitlements.</p>
                        </div>

                        <div class="rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5 shadow-sm">
                            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#163E64]/10 text-lg font-black text-[#163E64]">03</div>
                            <h4 class="mt-4 text-lg font-black text-[#163E64]">Governance updates</h4>
                            <p class="mt-2 text-sm text-slate-600">See scheduled resolutions and governance updates affecting members.</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between mt-8">
                        <div>
                            <span class="inline-flex items-center rounded-full border border-[#FFD000]/60 bg-[#FFD000]/15 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#163E64]">Training access</span>
                            <h3 class="mt-3 text-2xl font-black tracking-tight text-[#163E64]">Member onboarding and training</h3>
                        </div>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full bg-[#FFD000] px-4 py-2 text-sm font-bold text-[#163E64] shadow-[0_10px_22px_rgba(255,208,0,0.32)] transition hover:-translate-y-0.5">Watch training</a>
                    </div>

                    <div class="mt-6 grid gap-5 lg:grid-cols-[1.1fr_0.9fr]">
                        <div class="overflow-hidden rounded-[1.5rem] border border-[#163E64]/10 bg-[#163E64] shadow-sm">
                            <video
                                class="h-full w-full object-cover"
                                controls
                                playsinline
                                preload="metadata"
                                poster="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80"
                            >
                                <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4" />
                                Your browser does not support the video tag.
                            </video>
                        </div>

                        <div class="space-y-4">
                            <div class="rounded-2xl border border-[#163E64]/10 bg-[#163E64] p-4 text-white shadow-sm">
                                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#FFD000]">Module 1</p>
                                <p class="mt-2 text-lg font-bold">Core compliance and governance process</p>
                                <p class="mt-2 text-sm text-white/80">Learn the minimum required actions, approval flow, and governance responsibilities for active members.</p>
                            </div>

                            <div class="rounded-2xl border border-[#163E64]/10 bg-[#FFD000]/12 p-4 shadow-sm">
                                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#163E64]">Included</p>
                                <ul class="mt-3 space-y-2 text-sm text-[#163E64]">
                                    <li class="flex items-center gap-2"><span class="inline-block h-2 w-2 rounded-full bg-[#163E64]"></span>Introductory onboarding video</li>
                                    <li class="flex items-center gap-2"><span class="inline-block h-2 w-2 rounded-full bg-[#163E64]"></span>Member contributions and surplus updates</li>
                                    <li class="flex items-center gap-2"><span class="inline-block h-2 w-2 rounded-full bg-[#163E64]"></span>Scheduled special resolutions and governance calendar</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mt-10">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-2xl font-black tracking-tight text-[#163E64]">Member resources</h3>
                        <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#163E64]/60">Quick access</span>
                    </div>

                    <div class="grid gap-4 md:grid-cols-3">
                        <div class="rounded-[1.5rem] border border-[#163E64]/10 bg-white/90 p-5 shadow-[0_16px_32px_rgba(22,62,100,0.08)]">
                            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#FFD000]/20 text-lg font-black text-[#163E64]">01</div>
                            <h4 class="mt-4 text-lg font-black text-[#163E64]">Policy briefings</h4>
                            <p class="mt-2 text-sm text-slate-600">Read the latest updates, standards, and governance guidance for members.</p>
                        </div>

                        <div class="rounded-[1.5rem] border border-[#163E64]/10 bg-white/90 p-5 shadow-[0_16px_32px_rgba(22,62,100,0.08)]">
                            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#163E64]/10 text-lg font-black text-[#163E64]">02</div>
                            <h4 class="mt-4 text-lg font-black text-[#163E64]">Compliance checklist</h4>
                            <p class="mt-2 text-sm text-slate-600">Track mandatory reviews, actions, and document completion before each cycle.</p>
                        </div>

                        <div class="rounded-[1.5rem] border border-[#163E64]/10 bg-white/90 p-5 shadow-[0_16px_32px_rgba(22,62,100,0.08)]">
                            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#FFD000]/20 text-lg font-black text-[#163E64]">03</div>
                            <h4 class="mt-4 text-lg font-black text-[#163E64]">Video library</h4>
                            <p class="mt-2 text-sm text-slate-600">Access short-form training, walkthroughs, and refreshers whenever you need them.</p>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>
