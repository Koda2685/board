<x-app-layout>

    @php
        $hasStoredFile = fn ($document) =>
            $document
            && filled($document->file_path)
            && Storage::disk('private')->exists($document->file_path);
    @endphp

    {{-- Board Dashboard Header --}}
    <x-slot name="header">
        <div class="rounded-[1.25rem] bg-[#163E64] px-4 py-4 shadow-sm">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#FFD000]">
                        Drivers United
                    </p>

                    <h2 class="mt-1 text-[1.6rem] font-black leading-tight tracking-wide text-white">
                        {{ __('Board Governance Dashboard') }}
                    </h2>
                </div>

                <div class="flex flex-wrap gap-2">

                    <a
                        href="{{ route('dashboard') }}"
                        class="inline-flex items-center justify-center rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold text-white transition hover:bg-white/20"
                    >
                        {{ __('Members Dashboard') }}
                    </a>

                    @if (auth()->user()?->is_admin)
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="inline-flex items-center justify-center rounded-full bg-[#FFD000] px-4 py-2 text-xs font-bold text-[#163E64] transition hover:bg-[#ffe04a]"
                        >
                            {{ __('Admin Dashboard') }}
                        </a>
                    @endif

                </div>
            </div>
        </div>
    </x-slot>

    <div class="bg-[radial-gradient(circle_at_top_left,_rgba(255,208,0,0.10),transparent_22%),linear-gradient(180deg,_#edf5ff_0%,_#f8fafc_100%)] py-8 sm:py-10">

        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Introduction --}}
            <section class="overflow-hidden rounded-[1.5rem] bg-[#163E64] shadow-[0_12px_30px_rgba(22,62,100,0.14)]">

                <div class="grid gap-0 lg:grid-cols-[1.2fr_0.8fr]">

                    <div class="p-6 text-white sm:p-8">

                        <span class="inline-flex rounded-full bg-[#FFD000]/20 px-3 py-1 text-xs font-black uppercase tracking-[0.18em] text-[#FFD000]">
                            Board access
                        </span>

                        <h3 class="mt-4 text-2xl font-black">
                            Governance information in one place
                        </h3>

                        <p class="mt-3 max-w-2xl text-sm leading-7 text-white/80">
                            Review board resolutions, minutes, policies, regulations,
                            correspondence and agreements relevant to Drivers United governance.
                        </p>

                    </div>

                    <div class="border-t border-white/10 bg-[#112F4D] p-6 lg:border-l lg:border-t-0 sm:p-8">

                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#FFD000]">
                            Read-only board view
                        </p>

                        <p class="mt-3 text-sm leading-6 text-white/80">
                            This area provides governance review access. Document entry,
                            editing and administrative controls remain within the
                            Admin Dashboard.
                        </p>

                    </div>

                </div>

            </section>


            {{-- Governance Report --}}
            <section class="overflow-hidden rounded-[1.5rem] border border-[#163E64]/10 bg-white shadow-sm">

                <div class="border-b border-slate-200 p-5 sm:p-6">

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-[#163E64]/60">
                        Governance
                    </p>

                    <h3 class="mt-1 text-xl font-black text-[#163E64]">
                        {{ __('Consolidated Resolution Report') }}
                    </h3>

                    <p class="mt-2 text-sm text-slate-600">
                        Review resolutions together with their related minutes and
                        supporting governance documents.
                    </p>

                </div>

                <div class="overflow-x-auto p-4 sm:p-6">

                    <table class="w-full min-w-[850px] table-fixed text-left text-sm">

                        <colgroup>
                            <col class="w-[28%]" />
                            <col class="w-[18%]" />
                            <col class="w-[18%]" />
                            <col class="w-[18%]" />
                            <col class="w-[18%]" />
                        </colgroup>

                        <thead>
                            <tr class="border-b-2 border-gray-300 bg-slate-50 text-gray-700">

                                <th class="border-r border-gray-300 px-3 py-3">
                                    {{ __('Title') }}
                                </th>

                                <th class="border-r border-gray-300 px-3 py-3">
                                    {{ __('Issued Date') }}
                                </th>

                                <th class="border-r border-gray-300 px-3 py-3">
                                    {{ __('Resolution') }}
                                </th>

                                <th class="border-r border-gray-300 px-3 py-3">
                                    {{ __('Minute') }}
                                </th>

                                <th class="px-3 py-3">
                                    {{ __('Documents Reviewed') }}
                                </th>

                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($consolidatedResolutionRegister as $entry)

                                <tr class="border-b border-gray-200 text-gray-900 odd:bg-white even:bg-slate-50">

                                    <td class="border-r border-gray-200 px-3 py-4 align-top font-semibold text-[#163E64]">
                                        {{ $entry['title'] ?? '-' }}
                                    </td>

                                    <td class="border-r border-gray-200 px-3 py-4 align-top text-gray-700">
                                        {{ $entry['issued_at'] ?? '-' }}
                                    </td>

                                    <td class="border-r border-gray-200 px-3 py-4 align-top">

                                        @if ($entry['resolution'])

                                            @php
                                                $resolutionHasFile = $hasStoredFile($entry['resolution']);
                                            @endphp

                                            <a
                                                href="{{ $resolutionHasFile
                                                    ? route('admin.governance-documents.viewer', $entry['resolution']->id)
                                                    : '#' }}"
                                                class="inline-flex w-full items-center justify-center rounded-md border px-3 py-2 text-xs font-semibold transition
                                                {{ $resolutionHasFile
                                                    ? 'border-[#163E64] bg-[#163E64]/5 text-[#163E64] hover:bg-[#163E64]/10'
                                                    : 'cursor-not-allowed border-gray-300 bg-gray-100 text-gray-400' }}"
                                                @if (! $resolutionHasFile)
                                                    aria-disabled="true"
                                                    onclick="return false;"
                                                @else
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                @endif
                                            >
                                                {{ $entry['resolution']->reference_no ?? __('Resolution') }}
                                            </a>

                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif

                                    </td>

                                    <td class="border-r border-gray-200 px-3 py-4 align-top">

                                        @if ($entry['minute'])

                                            @php
                                                $minuteHasFile = $hasStoredFile($entry['minute']);
                                            @endphp

                                            <a
                                                href="{{ $minuteHasFile
                                                    ? route('admin.governance-documents.viewer', $entry['minute']->id)
                                                    : '#' }}"
                                                class="inline-flex w-full items-center justify-center rounded-md border px-3 py-2 text-xs font-semibold transition
                                                {{ $minuteHasFile
                                                    ? 'border-[#163E64] bg-[#163E64]/5 text-[#163E64] hover:bg-[#163E64]/10'
                                                    : 'cursor-not-allowed border-gray-300 bg-gray-100 text-gray-400' }}"
                                                @if (! $minuteHasFile)
                                                    aria-disabled="true"
                                                    onclick="return false;"
                                                @else
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                @endif
                                            >
                                                {{ $entry['minute']->reference_no ?? __('Minute') }}
                                            </a>

                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif

                                    </td>

                                    <td class="px-3 py-4 align-top">

                                        @if ($entry['supporting_documents']->isNotEmpty())

                                            <ul class="space-y-2">

                                                @foreach ($entry['supporting_documents'] as $supportingDocument)

                                                    @php
                                                        $supportingHasFile = $hasStoredFile($supportingDocument);
                                                    @endphp

                                                    <li>
                                                        <a
                                                            href="{{ $supportingHasFile
                                                                ? route('admin.governance-documents.viewer', $supportingDocument->id)
                                                                : '#' }}"
                                                            class="inline-flex w-full items-center justify-center rounded-md border px-2.5 py-1.5 text-[11px] font-semibold transition
                                                            {{ $supportingHasFile
                                                                ? 'border-[#163E64] bg-[#163E64]/5 text-[#163E64] hover:bg-[#163E64]/10'
                                                                : 'cursor-not-allowed border-gray-300 bg-gray-100 text-gray-400' }}"
                                                            @if (! $supportingHasFile)
                                                                aria-disabled="true"
                                                                onclick="return false;"
                                                            @else
                                                                target="_blank"
                                                                rel="noopener noreferrer"
                                                            @endif
                                                        >
                                                            {{ $supportingDocument->reference_no ?? __('Supporting Document') }}
                                                        </a>
                                                    </li>

                                                @endforeach

                                            </ul>

                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td
                                        colspan="5"
                                        class="px-4 py-8 text-center text-sm text-gray-500"
                                    >
                                        {{ __('No board resolutions found.') }}
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>


            {{-- Governance Registers --}}
            <section>

                <div class="mb-4">

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-[#163E64]/60">
                        Reference
                    </p>

                    <h3 class="mt-1 text-2xl font-black text-[#163E64]">
                        {{ __('Governance Registers') }}
                    </h3>

                    <p class="mt-2 text-sm text-slate-600">
                        Read-only access to additional governance records.
                    </p>

                </div>

                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">

                    {{-- Resolutions --}}
                    <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-[#163E64] p-5 text-white shadow-sm">

                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#FFD000]">
                            Resolutions
                        </p>

                        <p class="mt-3 text-3xl font-black text-white">
                            {{ $resolutionRegister->count() }}
                        </p>

                        <p class="mt-2 text-sm text-white/70">
                            Resolution register entries
                        </p>

                    </article>

                    {{-- Minutes --}}
                    <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5 shadow-sm">

                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#163E64]/60">
                            Minutes
                        </p>

                        <p class="mt-3 text-3xl font-black text-[#163E64]">
                            {{ $minutesRegister->count() }}
                        </p>

                        <p class="mt-2 text-sm text-slate-500">
                            Board minute register entries
                        </p>

                    </article>

                    {{-- Policies --}}
                    <article class="rounded-[1.5rem] border border-[#FFD000]/50 bg-[#FFD000]/15 p-5 shadow-sm">

                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#163E64]/60">
                            Policies
                        </p>

                        <p class="mt-3 text-3xl font-black text-[#163E64]">
                            {{ $policiesRegister->count() }}
                        </p>

                        <p class="mt-2 text-sm text-[#163E64]/70">
                            Policy register entries
                        </p>

                    </article>

                    {{-- Regulations --}}
                    <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5 shadow-sm">

                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#163E64]/60">
                            Regulations
                        </p>

                        <p class="mt-3 text-3xl font-black text-[#163E64]">
                            {{ $regulationsRegister->count() }}
                        </p>

                        <p class="mt-2 text-sm text-slate-500">
                            Regulation register entries
                        </p>

                    </article>

                    {{-- Correspondence --}}
                    <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5 shadow-sm">

                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#163E64]/60">
                            Correspondence
                        </p>

                        <p class="mt-3 text-3xl font-black text-[#163E64]">
                            {{ $correspondenceRegister->count() }}
                        </p>

                        <p class="mt-2 text-sm text-slate-500">
                            Correspondence register entries
                        </p>

                    </article>

                    {{-- Agreements --}}
                    <article class="rounded-[1.5rem] border border-[#163E64]/10 bg-[#163E64] p-5 text-white shadow-sm">

                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#FFD000]">
                            Agreements &amp; Contracts
                        </p>

                        <p class="mt-3 text-3xl font-black text-white">
                            {{
                                $hrAgreementsRegister->count()
                                + $externalAgreementsRegister->count()
                                + $commercialContractsRegister->count()
                            }}
                        </p>

                        <p class="mt-2 text-sm text-white/70">
                            HR, external and commercial records
                        </p>

                    </article>

                </div>

            </section>


            {{-- Register details --}}
            <section class="grid gap-6 lg:grid-cols-2">

                {{-- Policies --}}
                <div class="rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5 shadow-sm sm:p-6">

                    <h3 class="text-lg font-black text-[#163E64]">
                        {{ __('Policies') }}
                    </h3>

                    <div class="mt-4 space-y-3">

                        @forelse ($policiesRegister as $entry)

                            @php
                                $policyHasFile = $hasStoredFile($entry['document']);
                            @endphp

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">

                                <p class="font-bold text-[#163E64]">
                                    {{ $entry['title'] ?? '-' }}
                                </p>

                                <div class="mt-2 flex flex-wrap items-center justify-between gap-3">

                                    <span class="text-xs text-slate-500">
                                        {{ $entry['reference_no'] ?? 'No reference' }}
                                    </span>

                                    @if ($entry['document'] && $policyHasFile)
                                        <a
                                            href="{{ route('admin.governance-documents.viewer', $entry['document']->id) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="text-xs font-bold text-[#163E64] hover:underline"
                                        >
                                            {{ __('View document') }}
                                        </a>
                                    @endif

                                </div>

                            </div>

                        @empty

                            <p class="rounded-xl border border-dashed border-slate-300 p-5 text-sm text-slate-500">
                                {{ __('No policies found.') }}
                            </p>

                        @endforelse

                    </div>

                </div>


                {{-- Regulations --}}
                <div class="rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5 shadow-sm sm:p-6">

                    <h3 class="text-lg font-black text-[#163E64]">
                        {{ __('Regulations') }}
                    </h3>

                    <div class="mt-4 space-y-3">

                        @forelse ($regulationsRegister as $entry)

                            @php
                                $regulationHasFile = $hasStoredFile($entry['document']);
                            @endphp

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">

                                <p class="font-bold text-[#163E64]">
                                    {{ $entry['title'] ?? '-' }}
                                </p>

                                <div class="mt-2 flex flex-wrap items-center justify-between gap-3">

                                    <span class="text-xs text-slate-500">
                                        {{ $entry['reference_no'] ?? 'No reference' }}
                                    </span>

                                    @if ($entry['document'] && $regulationHasFile)
                                        <a
                                            href="{{ route('admin.governance-documents.viewer', $entry['document']->id) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="text-xs font-bold text-[#163E64] hover:underline"
                                        >
                                            {{ __('View document') }}
                                        </a>
                                    @endif

                                </div>

                            </div>

                        @empty

                            <p class="rounded-xl border border-dashed border-slate-300 p-5 text-sm text-slate-500">
                                {{ __('No regulations found.') }}
                            </p>

                        @endforelse

                    </div>

                </div>


                {{-- Correspondence --}}
                <div class="rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5 shadow-sm sm:p-6">

                    <h3 class="text-lg font-black text-[#163E64]">
                        {{ __('Correspondence') }}
                    </h3>

                    <div class="mt-4 space-y-3">

                        @forelse ($correspondenceRegister as $entry)

                            @php
                                $correspondenceHasFile = $hasStoredFile($entry['document']);
                            @endphp

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">

                                <p class="font-bold text-[#163E64]">
                                    {{ $entry['title'] ?? '-' }}
                                </p>

                                <div class="mt-2 flex flex-wrap items-center justify-between gap-3">

                                    <span class="text-xs text-slate-500">
                                        {{ $entry['reference_no'] ?? 'No reference' }}
                                    </span>

                                    @if ($entry['document'] && $correspondenceHasFile)
                                        <a
                                            href="{{ route('admin.governance-documents.viewer', $entry['document']->id) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="text-xs font-bold text-[#163E64] hover:underline"
                                        >
                                            {{ __('View document') }}
                                        </a>
                                    @endif

                                </div>

                            </div>

                        @empty

                            <p class="rounded-xl border border-dashed border-slate-300 p-5 text-sm text-slate-500">
                                {{ __('No correspondence found.') }}
                            </p>

                        @endforelse

                    </div>

                </div>


                {{-- Agreements and contracts --}}
                <div class="rounded-[1.5rem] border border-[#163E64]/10 bg-white p-5 shadow-sm sm:p-6">

                    <h3 class="text-lg font-black text-[#163E64]">
                        {{ __('Agreements & Contracts') }}
                    </h3>

                    <div class="mt-4 space-y-3">

                        @forelse ($hrAgreementsRegister as $entry)

                            @php
                                $agreementHasFile = $hasStoredFile($entry['document']);
                            @endphp

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">

                                <p class="font-bold text-[#163E64]">
                                    {{ $entry['title'] ?? '-' }}
                                </p>

                                <p class="mt-1 text-xs font-bold uppercase tracking-wide text-slate-400">
                                    {{ __('HR Agreement') }}
                                </p>

                                @if ($entry['document'] && $agreementHasFile)
                                    <a
                                        href="{{ route('admin.governance-documents.viewer', $entry['document']->id) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="mt-2 inline-block text-xs font-bold text-[#163E64] hover:underline"
                                    >
                                        {{ __('View document') }}
                                    </a>
                                @endif

                            </div>

                        @empty
                        @endforelse


                        @foreach ($externalAgreementsRegister as $entry)

                            @php
                                $externalHasFile = $hasStoredFile($entry['document']);
                            @endphp

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">

                                <p class="font-bold text-[#163E64]">
                                    {{ $entry['title'] ?? '-' }}
                                </p>

                                <p class="mt-1 text-xs font-bold uppercase tracking-wide text-slate-400">
                                    {{ __('External Agreement') }}
                                </p>

                                @if ($entry['document'] && $externalHasFile)
                                    <a
                                        href="{{ route('admin.governance-documents.viewer', $entry['document']->id) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="mt-2 inline-block text-xs font-bold text-[#163E64] hover:underline"
                                    >
                                        {{ __('View document') }}
                                    </a>
                                @endif

                            </div>

                        @endforeach


                        @foreach ($commercialContractsRegister as $entry)

                            @php
                                $contractHasFile = $hasStoredFile($entry['document']);
                            @endphp

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">

                                <p class="font-bold text-[#163E64]">
                                    {{ $entry['title'] ?? '-' }}
                                </p>

                                <p class="mt-1 text-xs font-bold uppercase tracking-wide text-slate-400">
                                    {{ __('Commercial Contract') }}
                                </p>

                                @if ($entry['document'] && $contractHasFile)
                                    <a
                                        href="{{ route('admin.governance-documents.viewer', $entry['document']->id) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="mt-2 inline-block text-xs font-bold text-[#163E64] hover:underline"
                                    >
                                        {{ __('View document') }}
                                    </a>
                                @endif

                            </div>

                        @endforeach


                        @if (
                            $hrAgreementsRegister->isEmpty()
                            && $externalAgreementsRegister->isEmpty()
                            && $commercialContractsRegister->isEmpty()
                        )
                            <p class="rounded-xl border border-dashed border-slate-300 p-5 text-sm text-slate-500">
                                {{ __('No agreements or contracts found.') }}
                            </p>
                        @endif

                    </div>

                </div>

            </section>


            {{-- Access notice --}}
            <section class="rounded-[1.5rem] border border-[#FFD000]/50 bg-[#FFD000]/15 p-5">

                <p class="text-xs font-black uppercase tracking-[0.18em] text-[#163E64]">
                    Board access
                </p>

                <p class="mt-2 text-sm leading-6 text-[#163E64]/80">
                    This Board Governance Dashboard is read-only. Administrative
                    document entry and editing are available only through the
                    authorized Admin Dashboard.
                </p>

            </section>

        </div>

    </div>

</x-app-layout>