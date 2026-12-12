<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-4">
        <a href="/" class="inline-flex items-center justify-center gap-2 rounded-full border border-slate-300 bg-white px-4 py-2 text-[10px] font-bold uppercase tracking-[0.18em] text-[#163E64] shadow-sm transition hover:border-[#FFD000] hover:bg-[#FFD000]/15 hover:text-[#163E64]">
            <span aria-hidden="true">←</span>
            <span>Back</span>
        </a>
        <span class="mt-3 inline-flex items-center rounded-full border border-[#FFD000]/60 bg-[#FFD000]/15 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#163E64]">Members Portal</span>
        <h1 class="mt-3 text-xl font-black tracking-tight text-[#163E64]">{{ __('Welcome back') }}</h1>
        <p class="mt-1 text-sm text-slate-600">{{ __('Sign in to access your member dashboard and updates.') }}</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1 block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-[#163E64] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#FFD000]/60" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" inputmode="email" autocapitalize="off" spellcheck="false" maxlength="255" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="mt-1 block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-[#163E64] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#FFD000]/60"
                            type="password"
                            name="password"
                            required autocomplete="current-password" minlength="8"
                            placeholder="********" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#163E64] shadow-sm focus:ring-[#FFD000]" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#FFD000]" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
