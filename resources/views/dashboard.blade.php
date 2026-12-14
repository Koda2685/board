<x-app-layout>

    {{-- Page header --}}
    <x-slot name="header">
        <div class="rounded-[1.5rem] bg-[#163E64] px-5 py-5 shadow-[0_12px_30px_rgba(22,62,100,0.18)] sm:px-6">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#FFD000]">
                        Drivers United
                    </p>

                    <h2 class="mt-1 text-2xl font-black tracking-tight text-white">
                        Member Dashboard
                    </h2>
                </div>

                <span class="inline-flex w-fit rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white/90">
                    Powered by cooperation
                </span>
            </div>
        </div>
    </x-slot>

    <div class="bg-[radial-gradient(circle_at_top_left,_rgba(255,208,0,0.12),transparent_22%),linear-gradient(180deg,_#edf5ff_0%,_#f8fafc_100%)] py-8 sm:py-10">

        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            {{-- Welcome --}}
            <section class="overflow-hidden rounded-[2rem] border border-[#163E64]/10 bg-white shadow-[0_18px_44px_rgba(22,62,100,0.10)]">

                <div class="grid lg:grid-cols-[1.3fr_0.7fr]">

                    <div class="p-6 sm:p-8">
                        <span class="inline-flex rounded-full bg-[#FFD000]/20 px-3 py-1 text-xs font-black uppercase tracking-[0.18em] text-[#163E64]">
                            Member home
                        </span>

                        <h1 class="mt-4 text-3xl font-black tracking-tight text-[#163E64]">
                            Welcome back, {{ $member->name ?? 'Member' }}
                        </h1>

                        <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600 sm:text-base">
                            Your membership, individual activity, cooperative information,
                            training and member resources in one place.
                        </p>
                    </div>

                    <div class="flex items-center bg-[#163E64] p-6 sm:p-8">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#FFD000]">
                                Signed in as
                            </p>

                            <p class="mt-2 break-all text-sm font-semibold text-white">
                                {{ $member->email }}
                            </p>

                            <a
                                href="{{ route('profile.edit') }}"
                                class="mt-4 inline-flex items-center justify-center rounded-full bg-[#FFD000] px-4 py-2 text-sm font-bold text-[#163E64] transition hover:-translate-y-0.5"
                            >
                                Manage profile
                            </a>
                        </div>
                    </div>

                </div>
            </section>

{{-- Operational account and profile status --}}
@if (! $operationalConnectionAvailable)

    <section class="rounded-[1.5rem] border border-amber-300 bg-amber-50 p-5 shadow-sm">
        <div class="flex gap-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-amber-200 font-black text-amber-900">
                !
            </div>

            <div>
                <h3 class="font-black text-amber-950">
                    Operational information temporarily unavailable
                </h3>

                <p class="mt-1 text-sm leading-6 text-amber-900/80">
                    {{ $operationalMessage }}
                </p>
            </div>
        </div>
    </section>

@elseif (! $operationalUserConnected)

    <section class="rounded-[1.5rem] border border-[#163E64]/15 bg-white p-5 shadow-sm">
        <div class="flex gap-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FFD000] font-black text-[#163E64]">
                i
            </div>

            <div>
                <h3 class="font-black text-[#163E64]">
                    Operational account not yet connected
                </h3>

                <p class="mt-1 text-sm leading-6 text-slate-600">
                    {{ $operationalMessage }}
                </p>
            </div>
        </div>
    </section>

@elseif (! $driverProfileConnected)

    <section class="rounded-[1.5rem] border border-[#FFD000]/50 bg-[#FFD000]/10 p-5 shadow-sm">
        <div class="flex gap-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FFD000] font-black text-[#163E64]">
                i
            </div>

            <div>
                <h3 class="font-black text-[#163E64]">
                    Driver profile pending
                </h3>

                <p class="mt-1 text-sm leading-6 text-[#163E64]/75">
                    {{ $operationalMessage }}
                </p>
            </div>
        </div>
    </section>

@elseif (! $coopMembershipConnected)

    <section class="rounded-[1.5rem] border border-[#163E64]/15 bg-[#163E64]/5 p-5 shadow-sm">
        <div class="flex gap-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#163E64] font-black text-[#FFD000]">
                i
            </div>

            <div>
                <h3 class="font-black text-[#163E64]">
                    Cooperative membership record pending
                </h3>

                <p class="mt-1 text-sm leading-6 text-slate-600">
                    {{ $operationalMessage }}
                </p>
            </div>
        </div>
    </section>

@endif

            {{-- Membership --}}
            <section>
                <div class="mb-4">
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-[#163E64]/60">
                        My cooperative
                    </p>

                    <h2 class="mt-1 text-2xl font-black tracking-tight text-[#163E64]">
                        My Membership
                    </h2>
                </div>

                <div class="grid gap-4 md:grid-cols-3">

                    {{-- Membership status --}}
                    <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-[#163E64] p-5 text-white shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#FFD000]">
                            Membership status
                        </p>

                        @if ($coopMembershipConnected)
                            <p class="mt-4 text-2xl font-black text-white">
                                {{ $coopMembership->membershipStatus ?? 'Not specified' }}
                            </p>
                        @elseif ($operationalUserConnected)
                            <p class="mt-4 text-xl font-black text-white">
                                Membership record pending
                            </p>
                        @else
                            <p class="mt-4 text-xl font-black text-white">
                                Not yet connected
                            </p>
                        @endif
                    </article>

                    {{-- Member since --}}
                    <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#163E64]/60">
                            Member since
                        </p>

                        @if ($operationalProfileConnected && $coopMembership?->joinedAt)
                            <p class="mt-4 text-2xl font-black text-[#163E64]">
                                {{ \Illuminate\Support\Carbon::parse($coopMembership->joinedAt)->format('d M Y') }}
                            </p>
                        @else
                            <p class="mt-4 text-xl font-black text-[#163E64]">
                                Not available
                            </p>
                        @endif
                    </article>

                    {{-- Driver status --}}
                    <article class="rounded-[1.5rem] border border-[#FFD000]/40 bg-[#FFD000]/15 p-5 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#163E64]/60">
                            Driver status
                        </p>

                        @if ($driverStatus)
                            <p class="mt-4 text-2xl font-black text-[#163E64]">
                                {{ $driverStatus->status ?? 'Not specified' }}
                            </p>
                        @elseif ($driverProfileConnected)
                            <p class="mt-4 text-xl font-black text-[#163E64]">
                                Profile available
                            </p>
                        @else
                            <p class="mt-4 text-xl font-black text-[#163E64]">
                                Not available
                            </p>
                        @endif
                    </article>

                </div>
            </section>


            {{-- Individual activity only shown when PostgreSQL profile exists --}}
            @if ($operationalProfileConnected)

                <section>
                    <div class="mb-4">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-[#163E64]/60">
                            Individual activity
                        </p>

                        <h2 class="mt-1 text-2xl font-black tracking-tight text-[#163E64]">
                            My Activity
                        </h2>

                        <p class="mt-2 text-sm text-slate-600">
                            Activity associated with your Drivers United operational profile.
                        </p>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

                        <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-[#163E64] p-5 text-white shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-white/65">
                                Completed trips
                            </p>

                            <p class="mt-3 text-3xl font-black text-[#FFD000]">
                                {{ number_format($memberAnalytics['completedTrips']) }}
                            </p>

                            <p class="mt-2 text-xs text-white/65">
                                {{ number_format($memberAnalytics['totalTrips']) }} total trip records
                            </p>
                        </article>

                        <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5 shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#163E64]/60">
                                Distance
                            </p>

                            <p class="mt-3 text-3xl font-black text-[#163E64]">
                                {{ number_format($memberAnalytics['totalDistanceKm'], 1) }}
                            </p>

                            <p class="mt-2 text-xs font-semibold text-slate-500">
                                Completed-trip kilometres
                            </p>
                        </article>

                        <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5 shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#163E64]/60">
                                Driving activity
                            </p>

                            @php
                                $activityHours = intdiv((int) $memberAnalytics['totalDurationMinutes'], 60);
                                $activityMinutes = (int) $memberAnalytics['totalDurationMinutes'] % 60;
                            @endphp

                            <p class="mt-3 text-3xl font-black text-[#163E64]">
                                {{ $activityHours }}h
                                <span class="text-lg">{{ $activityMinutes }}m</span>
                            </p>

                            <p class="mt-2 text-xs font-semibold text-slate-500">
                                Completed-trip duration
                            </p>
                        </article>

                        <article class="rounded-[1.5rem] border border-[#FFD000]/40 bg-[#FFD000]/15 p-5 shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#163E64]/60">
                                Profile
                            </p>

                            <p class="mt-3 text-xl font-black text-[#163E64]">
                                {{ $driverProfile ? 'Connected' : 'Pending' }}
                            </p>

                            <p class="mt-2 text-xs font-semibold text-[#163E64]/60">
                                Operational driver profile
                            </p>
                        </article>

                    </div>
                </section>


                {{-- Earnings --}}
                <section>
                    <div class="mb-4">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-[#163E64]/60">
                            Individual financial activity
                        </p>

                        <h2 class="mt-1 text-2xl font-black tracking-tight text-[#163E64]">
                            My Earnings &amp; Payouts
                        </h2>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

                        <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-[#163E64] p-5 text-white shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-white/65">
                                Driver earnings
                            </p>

                            <p class="mt-3 text-3xl font-black text-[#FFD000]">
                                £{{ number_format($memberAnalytics['totalEarnings'], 2) }}
                            </p>
                        </article>

                        <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5 shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#163E64]/60">
                                Completed payouts
                            </p>

                            <p class="mt-3 text-3xl font-black text-[#163E64]">
                                £{{ number_format($memberAnalytics['totalPayouts'], 2) }}
                            </p>
                        </article>

                        <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5 shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#163E64]/60">
                                Pending payouts
                            </p>

                            <p class="mt-3 text-3xl font-black text-[#163E64]">
                                £{{ number_format($memberAnalytics['pendingPayouts'], 2) }}
                            </p>
                        </article>

                        <article class="rounded-[1.5rem] border border-[#FFD000]/40 bg-[#FFD000]/15 p-5 shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#163E64]/60">
                                Cooperative fees
                            </p>

                            <p class="mt-3 text-3xl font-black text-[#163E64]">
                                £{{ number_format($memberAnalytics['cooperativeFees'], 2) }}
                            </p>
                        </article>

                    </div>
                </section>


                {{-- Recent activity --}}
                <section class="rounded-[2rem] border border-[#163E64]/10 bg-white p-5 shadow-[0_18px_44px_rgba(22,62,100,0.08)] sm:p-6">

                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-[#163E64]/60">
                            Latest records
                        </p>

                        <h2 class="mt-1 text-2xl font-black tracking-tight text-[#163E64]">
                            Recent Activity
                        </h2>
                    </div>

                    <div class="mt-6 grid gap-6 lg:grid-cols-2">

                        {{-- Recent trips --}}
                        <div>
                            <h3 class="font-black text-[#163E64]">
                                Recent trips
                            </h3>

                            <div class="mt-3 space-y-3">

                                @forelse ($recentTrips as $trip)
                                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                        <div class="flex items-start justify-between gap-4">
                                            <div>
                                                <p class="font-bold text-[#163E64]">
                                                    Trip #{{ $trip->id }}
                                                </p>

                                                <p class="mt-1 text-xs text-slate-500">
                                                    @if ($trip->requestedAt)
                                                        {{ \Illuminate\Support\Carbon::parse($trip->requestedAt)->format('d M Y, H:i') }}
                                                    @else
                                                        Date unavailable
                                                    @endif
                                                </p>
                                            </div>

                                            <span class="rounded-full bg-[#163E64]/10 px-2.5 py-1 text-xs font-bold text-[#163E64]">
                                                {{ $trip->status ?? 'Status unavailable' }}
                                            </span>
                                        </div>

                                        <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-xs text-slate-600">
                                            <span>
                                                Distance:
                                                {{ $trip->distanceKm !== null ? number_format((float) $trip->distanceKm, 1).' km' : '—' }}
                                            </span>

                                            <span>
                                                Duration:
                                                {{ $trip->durationMinutes !== null ? number_format((int) $trip->durationMinutes).' min' : '—' }}
                                            </span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="rounded-xl border border-dashed border-slate-300 p-5 text-sm text-slate-500">
                                        No trip activity is available yet.
                                    </div>
                                @endforelse

                            </div>
                        </div>

                        {{-- Recent payments / earnings --}}
                        <div>
                            <h3 class="font-black text-[#163E64]">
                                Recent earnings
                            </h3>

                            <div class="mt-3 space-y-3">

                                @forelse ($recentEarnings as $earning)
                                    <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                                        <div>
                                            <p class="font-bold text-[#163E64]">
                                                Trip #{{ $earning->tripId }}
                                            </p>

                                            <p class="mt-1 text-xs text-slate-500">
                                                @if ($earning->createdAt)
                                                    {{ \Illuminate\Support\Carbon::parse($earning->createdAt)->format('d M Y, H:i') }}
                                                @else
                                                    Date unavailable
                                                @endif
                                            </p>
                                        </div>

                                        <p class="text-lg font-black text-[#163E64]">
                                            £{{ number_format((float) $earning->amount, 2) }}
                                        </p>
                                    </div>
                                @empty
                                    <div class="rounded-xl border border-dashed border-slate-300 p-5 text-sm text-slate-500">
                                        No earnings activity is available yet.
                                    </div>
                                @endforelse

                            </div>
                        </div>

                    </div>
                </section>

            @else

                {{-- No operational profile --}}
                <section class="rounded-[2rem] border border-[#163E64]/10 bg-[#163E64] p-6 text-white shadow-[0_18px_44px_rgba(22,62,100,0.16)] sm:p-8">

                    <div class="max-w-3xl">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-[#FFD000]">
                            My activity
                        </p>

                        <h2 class="mt-3 text-2xl font-black">
                            Your individual activity will appear here
                        </h2>

                        <p class="mt-3 text-sm leading-7 text-white/80">
                            Once your operational Drivers United profile is connected,
                            this area will show your individual trip activity, earnings,
                            payouts and other relevant operational information.
                        </p>
                    </div>

                </section>

            @endif


            {{-- Cooperative participation --}}
            <section>
                <div class="mb-4">
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-[#163E64]/60">
                        Participation
                    </p>

                    <h2 class="mt-1 text-2xl font-black tracking-tight text-[#163E64]">
                        My Cooperative
                    </h2>
                </div>

                <div class="grid gap-4 md:grid-cols-3">

                    <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-[#163E64] p-5 text-white shadow-sm">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#FFD000] text-lg font-black text-[#163E64]">
                            01
                        </div>

                        <h3 class="mt-4 text-lg font-black">
                            Membership
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-white/80">
                            Access information relevant to your membership,
                            participation and responsibilities within Drivers United.
                        </p>
                    </article>

                    <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-[#FFD000]/15 p-5 shadow-sm">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#163E64] text-lg font-black text-[#FFD000]">
                            02
                        </div>

                        <h3 class="mt-4 text-lg font-black text-[#163E64]">
                            Governance
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-[#163E64]/80">
                            Stay informed about member-relevant governance,
                            cooperative decisions and important updates.
                        </p>
                    </article>

                    <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5 shadow-sm">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#163E64]/10 text-lg font-black text-[#163E64]">
                            03
                        </div>

                        <h3 class="mt-4 text-lg font-black text-[#163E64]">
                            Participation
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Keep track of information that supports informed,
                            active participation in your cooperative.
                        </p>
                    </article>

                </div>
            </section>


            {{-- Training --}}
            <section class="overflow-hidden rounded-[2rem] border border-[#163E64]/10 bg-white shadow-[0_18px_44px_rgba(22,62,100,0.08)]">

                <div class="grid lg:grid-cols-[0.75fr_1.25fr]">

                    <div class="bg-[#163E64] p-6 text-white sm:p-8">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-[#FFD000]">
                            Learning
                        </p>

                        <h2 class="mt-3 text-2xl font-black">
                            Training &amp; Development
                        </h2>

                        <p class="mt-3 text-sm leading-7 text-white/80">
                            Access member onboarding, cooperative learning and
                            professional-development resources.
                        </p>
                    </div>

                    <div class="grid gap-4 p-6 sm:grid-cols-2 sm:p-8">

                        <div class="rounded-2xl border border-[#163E64]/10 bg-slate-50 p-5">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#163E64]/60">
                                Onboarding
                            </p>

                            <h3 class="mt-2 font-black text-[#163E64]">
                                Member learning
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-slate-600">
                                Access the information and learning resources supporting
                                your participation in Drivers United.
                            </p>
                        </div>

                        <div class="rounded-2xl border border-[#FFD000]/40 bg-[#FFD000]/15 p-5">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#163E64]/60">
                                Resources
                            </p>

                            <h3 class="mt-2 font-black text-[#163E64]">
                                Training library
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-[#163E64]/80">
                                Training materials and member resources will be
                                available through the secure portal.
                            </p>
                        </div>

                    </div>
                </div>

            </section>


            {{-- News & Views --}}
            <section class="rounded-[2rem] border border-[#163E64]/10 bg-white p-5 shadow-[0_18px_44px_rgba(22,62,100,0.08)] sm:p-6">

                <div class="max-w-3xl">
                    <span class="inline-flex rounded-full bg-[#FFD000]/20 px-3 py-1 text-xs font-black uppercase tracking-[0.18em] text-[#163E64]">
                        News &amp; Views
                    </span>

                    <h2 class="mt-4 text-2xl font-black tracking-tight text-[#163E64]">
                        Stay connected with the industry
                    </h2>

                    <p class="mt-2 text-sm leading-7 text-slate-600">
                        Follow developments across taxi, private-hire and passenger
                        transport, alongside Drivers United perspectives on the issues
                        that matter to members.
                    </p>
                </div>

                <div class="mt-6 grid gap-4 md:grid-cols-2">

                    <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-slate-50 p-5">
                        <span class="rounded-full bg-[#FFD000] px-3 py-1 text-xs font-black uppercase tracking-wider text-[#163E64]">
                            News
                        </span>

                        <h3 class="mt-4 text-lg font-black text-[#163E64]">
                            Industry developments
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Relevant developments in licensing, regulation,
                            technology, vehicle policy and professional driving.
                        </p>
                    </article>

                    <article class="rounded-[1.5rem] bg-[#163E64] p-5 text-white">
                        <span class="rounded-full bg-[#FFD000] px-3 py-1 text-xs font-black uppercase tracking-wider text-[#163E64]">
                            Views
                        </span>

                        <h3 class="mt-4 text-lg font-black">
                            Drivers United perspectives
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-white/80">
                            Cooperative perspectives on the changes, opportunities
                            and decisions shaping our industry.
                        </p>
                    </article>

                </div>

                <div class="mt-5 flex flex-wrap gap-2">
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

            </section>


            {{-- Resources --}}
            <section>
                <div class="mb-4">
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-[#163E64]/60">
                        Quick access
                    </p>

                    <h2 class="mt-1 text-2xl font-black tracking-tight text-[#163E64]">
                        Member Resources
                    </h2>
                </div>

                <div class="grid gap-4 md:grid-cols-3">

                    <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5 shadow-sm">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#FFD000]/20 text-lg font-black text-[#163E64]">
                            01
                        </div>

                        <h3 class="mt-4 text-lg font-black text-[#163E64]">
                            Policy briefings
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Member-relevant policies, standards and cooperative guidance.
                        </p>
                    </article>

                    <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5 shadow-sm">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#163E64]/10 text-lg font-black text-[#163E64]">
                            02
                        </div>

                        <h3 class="mt-4 text-lg font-black text-[#163E64]">
                            Governance information
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Information about cooperative governance and decisions
                            relevant to members.
                        </p>
                    </article>

                    <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5 shadow-sm">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#FFD000]/20 text-lg font-black text-[#163E64]">
                            03
                        </div>

                        <h3 class="mt-4 text-lg font-black text-[#163E64]">
                            Learning resources
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Onboarding, training and development material for members.
                        </p>
                    </article>

                </div>
            </section>

        </div>
    </div>

</x-app-layout>