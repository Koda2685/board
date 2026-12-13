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

    {{-- Header --}}
    <header
        class="w-full shadow-[0_10px_24px_rgba(22,62,100,0.18)]"
        style="background-color: #163E64 !important; display: block !important; width: 100% !important; min-height: 84px;"
    >
        <div
            class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-6 py-4"
            style="background-color: #163E64 !important;"
        >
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
                    <p class="text-[0.52rem] font-semibold uppercase tracking-[0.22em] text-white/90">
                        Drivers United
                    </p>

                    <h1 class="text-base font-bold text-white">
                        Members Portal
                    </h1>
                </div>
            </div>

            @if (Route::has('login'))
                <nav class="ml-auto flex items-center gap-3">
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex items-center justify-center rounded-full border border-white/20 bg-white/5 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/10"
                    >
                        Log in
                    </a>

                    @if (Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="inline-flex items-center justify-center rounded-full bg-[#FFD000] px-4 py-2 text-sm font-bold text-[#163E64] shadow-[0_10px_22px_rgba(255,208,0,0.35)] transition hover:-translate-y-0.5"
                        >
                            Register
                        </a>
                    @endif
                </nav>
            @endif
        </div>
    </header>

    {{-- Main content --}}
    <main class="mx-auto max-w-6xl px-6 py-6 lg:py-8">

        {{-- Hero --}}
        <div class="grid items-center gap-6 lg:grid-cols-[1.1fr_0.9fr]">

            {{-- Hero introduction --}}
            <div>
                <span class="status-pill">
                    Secure members portal
                </span>

                <h2 class="mt-4 text-3xl font-black tracking-tight text-[#163E64] sm:text-4xl">
                    Member access, training and cooperative information in one place.
                </h2>

                <p class="mt-4 max-w-xl text-base leading-7 text-slate-600">
                    The Drivers United Members Portal brings together membership
                    information, governance updates, training and cooperative
                    resources in one secure place.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">

                    @if (Route::has('login'))
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center justify-center rounded-full bg-[#FFD000] px-5 py-3 text-sm font-bold text-[#163E64] shadow-[0_10px_22px_rgba(255,208,0,0.35)] transition hover:-translate-y-0.5"
                        >
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="inline-flex items-center justify-center rounded-full bg-[#FFD000] px-5 py-3 text-sm font-bold text-[#163E64] shadow-[0_10px_22px_rgba(255,208,0,0.35)] transition hover:-translate-y-0.5"
                            >
                                Register
                            </a>
                        @endif
                    @endif

                    <a
                        href="#overview"
                        class="inline-flex items-center justify-center rounded-full border border-[#163E64]/20 bg-white px-5 py-3 text-sm font-bold text-[#163E64] shadow-sm transition hover:bg-slate-50"
                    >
                        Portal overview
                    </a>
                </div>

                {{-- General portal information --}}
                <div id="overview" class="mt-10 grid gap-4 sm:grid-cols-3">

                    <div class="rounded-2xl border border-[#163E64]/10 bg-[#163E64] p-4 text-white shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#FFD000]">
                            Membership
                        </p>

                        <h3 class="mt-2 text-base font-black text-white">
                            Membership &amp; Participation
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-white/80">
                            Access information about cooperative membership,
                            participation and member responsibilities.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-[#163E64]/10 bg-[#163E64] p-4 text-white shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#FFD000]">
                            Governance
                        </p>

                        <h3 class="mt-2 text-base font-black text-white">
                            Governance &amp; Transparency
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-white/80">
                            Keep up with governance information, member decisions
                            and important cooperative updates.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-[#163E64]/10 bg-[#163E64] p-4 text-white shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#FFD000]">
                            Development
                        </p>

                        <h3 class="mt-2 text-base font-black text-white">
                            Training &amp; Resources
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-white/80">
                            Access onboarding, learning and professional development
                            resources supporting your participation in Drivers United.
                        </p>
                    </div>

                </div>
            </div>

            {{-- Cooperative overview --}}
            <div class="relative overflow-hidden rounded-[2rem] border border-[#FFD000]/30 bg-[#163E64] p-6 shadow-[0_18px_44px_rgba(22,62,100,0.26)]">

                <div class="absolute -right-16 -top-16 h-40 w-40 rounded-full bg-[#FFD000]/20 blur-3xl"></div>
                <div class="absolute -bottom-16 -left-16 h-40 w-40 rounded-full bg-[#9bc5f0]/20 blur-3xl"></div>

                <div class="relative rounded-2xl border border-white/10 bg-[#112F4D]/80 p-5 backdrop-blur-sm">

                    <div class="flex items-center justify-between gap-3">
                        <span class="text-sm font-semibold uppercase tracking-[0.2em] text-[#FFD000]">
                            Members Portal
                        </span>

                        <span class="rounded-full bg-[#FFD000]/20 px-2.5 py-1 text-xs font-semibold text-[#FFD000]">
                            Powered by cooperation
                        </span>
                    </div>

                    <h3 class="mt-6 text-2xl font-black leading-tight text-white">
                        Your cooperative. Your information. Your voice.
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-white/80">
                        A central place for members to access cooperative information,
                        governance updates, learning resources and the information
                        that supports active participation in Drivers United.
                    </p>

                    <div class="mt-6 space-y-3">

                        <div class="rounded-xl border border-white/10 bg-[#163E64]/80 p-4">
                            <p class="font-bold text-[#FFD000]">
                                Stay informed
                            </p>

                            <p class="mt-1 text-sm leading-6 text-white/75">
                                Follow cooperative updates, governance information
                                and member communications.
                            </p>
                        </div>

                        <div class="rounded-xl border border-white/10 bg-[#163E64]/80 p-4">
                            <p class="font-bold text-[#FFD000]">
                                Take part
                            </p>

                            <p class="mt-1 text-sm leading-6 text-white/75">
                                Understand the decisions, responsibilities and
                                opportunities that shape the cooperative.
                            </p>
                        </div>

                        <div class="rounded-xl border border-white/10 bg-[#163E64]/80 p-4">
                            <p class="font-bold text-[#FFD000]">
                                Keep developing
                            </p>

                            <p class="mt-1 text-sm leading-6 text-white/75">
                                Access onboarding, training and resources designed
                                to support members.
                            </p>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        {{-- Member information and training --}}
        <section class="mt-10 rounded-[2rem] border border-[#163E64]/10 bg-white/85 p-5 shadow-[0_18px_44px_rgba(22,62,100,0.12)] backdrop-blur-sm sm:p-6">

            <div class="mb-5 flex items-center justify-between gap-3">
                <div>
                    <span class="inline-flex items-center rounded-full border border-[#163E64]/10 bg-[#163E64]/5 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#163E64]">
                        Members portal
                    </span>

                    <h3 class="mt-3 text-2xl font-black tracking-tight text-[#163E64]">
                        What members can review
                    </h3>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-3">

                <div class="rounded-[1.5rem] border border-[#163E64]/10 bg-[#163E64] p-5 text-white shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#FFD000] text-lg font-black text-[#163E64]">
                        01
                    </div>

                    <h4 class="mt-4 text-lg font-black text-white">
                        Member participation
                    </h4>

                    <p class="mt-2 text-sm leading-6 text-white/80">
                        Review information relevant to your participation in
                        Drivers United and the cooperative.
                    </p>
                </div>

                <div class="rounded-[1.5rem] border border-[#163E64]/10 bg-[#FFD000]/12 p-5 shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#163E64] text-lg font-black text-[#FFD000]">
                        02
                    </div>

                    <h4 class="mt-4 text-lg font-black text-[#163E64]">
                        Cooperative information
                    </h4>

                    <p class="mt-2 text-sm leading-6 text-[#163E64]/80">
                        Access information about cooperative activity,
                        member matters and relevant updates.
                    </p>
                </div>

                <div class="rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5 shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#163E64]/10 text-lg font-black text-[#163E64]">
                        03
                    </div>

                    <h4 class="mt-4 text-lg font-black text-[#163E64]">
                        Governance updates
                    </h4>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Follow governance information, decisions and updates
                        relevant to members.
                    </p>
                </div>

            </div>

            {{-- Training --}}
            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">

                <div>
                    <span class="inline-flex items-center rounded-full border border-[#FFD000]/60 bg-[#FFD000]/15 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#163E64]">
                        Training access
                    </span>

                    <h3 class="mt-3 text-2xl font-black tracking-tight text-[#163E64]">
                        Member onboarding and training
                    </h3>
                </div>

                @if (Route::has('login'))
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex items-center justify-center rounded-full bg-[#FFD000] px-4 py-2 text-sm font-bold text-[#163E64] shadow-[0_10px_22px_rgba(255,208,0,0.32)] transition hover:-translate-y-0.5"
                    >
                        Access training
                    </a>
                @endif
            </div>

            <div class="mt-6 grid gap-5 lg:grid-cols-[1.1fr_0.9fr]">

                <div class="flex min-h-[260px] items-center justify-center overflow-hidden rounded-[1.5rem] border border-[#163E64]/10 bg-[#163E64] p-6 shadow-sm">
                    <div class="max-w-md text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#FFD000] text-xl font-black text-[#163E64]">
                            DU
                        </div>

                        <h4 class="mt-4 text-xl font-black text-white">
                            Member learning
                        </h4>

                        <p class="mt-2 text-sm leading-6 text-white/75">
                            Training and onboarding resources are available through
                            the secure Members Portal.
                        </p>
                    </div>
                </div>

                <div class="space-y-4">

                    <div class="rounded-2xl border border-[#163E64]/10 bg-[#163E64] p-4 text-white shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#FFD000]">
                            Learning
                        </p>

                        <p class="mt-2 text-lg font-bold">
                            Cooperative participation and governance
                        </p>

                        <p class="mt-2 text-sm leading-6 text-white/80">
                            Build an understanding of member participation,
                            cooperative responsibilities and Drivers United governance.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-[#163E64]/10 bg-[#FFD000]/12 p-4 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#163E64]">
                            Member resources
                        </p>

                        <ul class="mt-3 space-y-2 text-sm text-[#163E64]">
                            <li class="flex items-center gap-2">
                                <span class="inline-block h-2 w-2 rounded-full bg-[#163E64]"></span>
                                Member onboarding and learning
                            </li>

                            <li class="flex items-center gap-2">
                                <span class="inline-block h-2 w-2 rounded-full bg-[#163E64]"></span>
                                Cooperative information and updates
                            </li>

                            <li class="flex items-center gap-2">
                                <span class="inline-block h-2 w-2 rounded-full bg-[#163E64]"></span>
                                Governance information and member communications
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
        </section>

        {{-- News & Views --}}
        <section class="mt-10 rounded-[2rem] border border-[#163E64]/10 bg-white/90 p-5 shadow-[0_18px_44px_rgba(22,62,100,0.10)] sm:p-6">

            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center rounded-full border border-[#FFD000]/60 bg-[#FFD000]/15 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#163E64]">
                    News &amp; Views
                </span>

                <h3 class="mt-4 text-2xl font-black tracking-tight text-[#163E64] sm:text-3xl">
                    The industry is changing. Drivers should be part of the conversation.
                </h3>

                <p class="mt-3 text-sm leading-6 text-slate-600 sm:text-base">
                    Stay connected with developments across the taxi, private-hire
                    and passenger transport industry, and explore what they could
                    mean for drivers, passengers and the future of driver-owned transport.
                </p>
            </div>

            <div class="mt-8 grid gap-5 md:grid-cols-2">

                {{-- Industry News --}}
                <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-slate-50 p-5 shadow-sm">

                    <div class="flex items-center gap-3">
                        <span class="rounded-full bg-[#FFD000] px-3 py-1 text-xs font-black uppercase tracking-wider text-[#163E64]">
                            News
                        </span>

                        <span class="text-xs font-semibold text-slate-500">
                            Industry developments
                        </span>
                    </div>

                    <h4 class="mt-5 text-xl font-black text-[#163E64]">
                        What's happening across our industry?
                    </h4>

                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        Follow developments in taxi and private-hire transport,
                        including licensing, regulation, technology, vehicle policy,
                        passenger needs and the changing environment in which
                        professional drivers work.
                    </p>

                    <p class="mt-5 text-sm font-bold text-[#163E64]">
                        Industry news and updates
                    </p>
                </article>

                {{-- Drivers United Views --}}
                <article class="rounded-[1.5rem] border border-[#163E64] bg-[#163E64] p-5 text-white shadow-sm">

                    <div class="flex items-center gap-3">
                        <span class="rounded-full bg-[#FFD000] px-3 py-1 text-xs font-black uppercase tracking-wider text-[#163E64]">
                            Views
                        </span>

                        <span class="text-xs font-semibold text-white/70">
                            Drivers United perspectives
                        </span>
                    </div>

                    <h4 class="mt-5 text-xl font-black text-white">
                        What does it mean for drivers?
                    </h4>

                    <p class="mt-3 text-sm leading-6 text-white/80">
                        Explore Drivers United commentary and member perspectives
                        on the issues, opportunities and decisions shaping our
                        working environment and the future of cooperative,
                        driver-owned transport.
                    </p>

                    <p class="mt-5 text-sm font-bold text-[#FFD000]">
                        Drivers United views &amp; insights
                    </p>
                </article>

            </div>

            {{-- Industry topics --}}
            <div class="mt-6 rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5">

                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-[#163E64]">
                            What we're following
                        </p>

                        <p class="mt-2 text-sm text-slate-600">
                            Issues that matter to professional drivers and the cooperative.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        @foreach ([
                            'Licensing & Regulation',
                            'Driver Economics',
                            'Technology',
                            'Electric Vehicles',
                            'Safety & Welfare',
                            'Accessibility',
                            'Cooperative Transport'
                        ] as $topic)
                            <span class="rounded-full border border-[#163E64]/15 bg-[#163E64]/5 px-3 py-2 text-xs font-semibold text-[#163E64]">
                                {{ $topic }}
                            </span>
                        @endforeach
                    </div>

                </div>
            </div>

        </section>

        {{-- Member resources --}}
        <section class="mt-10">

            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-2xl font-black tracking-tight text-[#163E64]">
                    Member resources
                </h3>

                <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#163E64]/60">
                    Quick access
                </span>
            </div>

            <div class="grid gap-4 md:grid-cols-3">

                <div class="rounded-[1.5rem] border border-[#163E64]/10 bg-white/90 p-5 shadow-[0_16px_32px_rgba(22,62,100,0.08)]">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#FFD000]/20 text-lg font-black text-[#163E64]">
                        01
                    </div>

                    <h4 class="mt-4 text-lg font-black text-[#163E64]">
                        Policy briefings
                    </h4>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Review relevant policies, standards and governance
                        guidance available to members.
                    </p>
                </div>

                <div class="rounded-[1.5rem] border border-[#163E64]/10 bg-white/90 p-5 shadow-[0_16px_32px_rgba(22,62,100,0.08)]">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#163E64]/10 text-lg font-black text-[#163E64]">
                        02
                    </div>

                    <h4 class="mt-4 text-lg font-black text-[#163E64]">
                        Member guidance
                    </h4>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Access practical information supporting participation,
                        responsibilities and cooperative processes.
                    </p>
                </div>

                <div class="rounded-[1.5rem] border border-[#163E64]/10 bg-white/90 p-5 shadow-[0_16px_32px_rgba(22,62,100,0.08)]">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#FFD000]/20 text-lg font-black text-[#163E64]">
                        03
                    </div>

                    <h4 class="mt-4 text-lg font-black text-[#163E64]">
                        Learning library
                    </h4>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Access training material, member learning and useful
                        resources whenever you need them.
                    </p>
                </div>

            </div>
        </section>

    </main>

</div>

</body>
</html>