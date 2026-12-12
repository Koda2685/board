<x-guest-layout>
    <div class="mb-4">
        <a href="/" class="inline-flex items-center justify-center gap-2 rounded-full border border-slate-300 bg-white px-4 py-2 text-[10px] font-bold uppercase tracking-[0.18em] text-[#163E64] shadow-sm transition hover:border-[#FFD000] hover:bg-[#FFD000]/15 hover:text-[#163E64]">
            <span aria-hidden="true">←</span>
            <span>Back</span>
        </a>
        <span class="mt-3 inline-flex items-center rounded-full border border-[#FFD000]/60 bg-[#FFD000]/15 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#163E64]">Members Portal</span>
        <h1 class="mt-3 text-xl font-black tracking-tight text-[#163E64]">{{ __('Create your account') }}</h1>
        <p class="mt-1 text-sm text-slate-600">{{ __('Set up your member account to access contributions, updates and training.') }}</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="mt-1 block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-[#163E64] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#FFD000]/60" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Jane Doe" maxlength="255" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1 block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-[#163E64] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#FFD000]/60" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="you@example.com" inputmode="email" autocapitalize="off" spellcheck="false" maxlength="255" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="mt-1 block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-[#163E64] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#FFD000]/60"
                            type="password"
                            name="password"
                            required autocomplete="new-password" minlength="8"
                            placeholder="At least 8 characters" />

            <p class="mt-1 text-xs text-gray-500">{{ __('Use at least 8 characters.') }}</p>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="mt-1 block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-[#163E64] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#FFD000]/60"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password"
                            placeholder="Repeat your password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#FFD000]" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
