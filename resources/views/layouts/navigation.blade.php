<nav x-data="{ open: false }" class="border-b border-[#163E64]/15 bg-[#163E64] text-white shadow-sm">

    <!-- Primary Navigation Menu -->
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="flex h-24 justify-between">

            <div class="flex items-center gap-3">

                <!-- Logo -->
                <div class="flex shrink-0 items-center">
                    <a
                        href="{{ route('dashboard') }}"
                        class="flex h-full items-center overflow-visible bg-transparent"
                    >
                        <x-application-logo class="block h-16 w-auto max-w-none object-contain sm:h-20" />
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                @auth
                    <div class="hidden h-full items-center space-x-8 sm:-my-px sm:ms-4 sm:flex">

                        <!-- Members Dashboard -->
                        <x-nav-link
                            :href="route('dashboard')"
                            :active="request()->routeIs('dashboard')"
                            class="flex h-full items-center text-base font-semibold text-white hover:text-[#FFD000]"
                        >
                            {{ __('Members Dashboard') }}
                        </x-nav-link>

                        <!-- Board Governance -->
                        @if (auth()->user()?->is_board_member || auth()->user()?->is_admin)
                            <x-nav-link
                                :href="route('board.dashboard')"
                                :active="request()->routeIs('board.*')"
                                class="flex h-full items-center text-base font-semibold text-white hover:text-[#FFD000]"
                            >
                                {{ __('Board Governance') }}
                            </x-nav-link>
                        @endif

                        <!-- Admin Dashboard -->
                        @if (auth()->user()?->is_admin)
                            <x-nav-link
                                :href="route('admin.dashboard')"
                                :active="request()->routeIs('admin.*')"
                                class="flex h-full items-center text-base font-semibold text-white hover:text-[#FFD000]"
                            >
                                {{ __('Admin Dashboard') }}
                            </x-nav-link>
                        @endif

                    </div>
                @endauth

            </div>

            @auth

                <!-- Settings Dropdown -->
                <div class="hidden sm:flex sm:items-center sm:ms-6">

                    <x-dropdown align="right" width="48">

                        <x-slot name="trigger">

                            <button
                                class="inline-flex items-center rounded-md border border-[#FFD000]/50 bg-white/5 px-3 py-2 text-sm font-medium leading-4 text-white transition duration-150 ease-in-out hover:bg-white/10 focus:outline-none"
                            >
                                <div>
                                    {{ auth()->user()?->name ?? __('Guest') }}
                                </div>

                                <div class="ms-1">
                                    <svg
                                        class="h-4 w-4 fill-current"
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                </div>
                            </button>

                        </x-slot>

                        <x-slot name="content">

                            <x-dropdown-link
                                :href="route('profile.edit')"
                                class="text-slate-700 hover:bg-[#eff6ff]"
                            >
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link
                                    :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    class="text-slate-700 hover:bg-[#eff6ff]"
                                >
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>

                        </x-slot>

                    </x-dropdown>

                </div>

            @else

                <div class="hidden sm:flex sm:items-center sm:ms-6">

                    <a
                        href="{{ route('login') }}"
                        class="inline-flex items-center rounded-md border border-white/15 bg-white/5 px-3 py-2 text-sm font-medium text-white hover:bg-white/10"
                    >
                        {{ __('Log in') }}
                    </a>

                </div>

            @endauth


            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">

                @auth

                    <button
                        type="button"
                        @click="open = ! open"
                        class="inline-flex items-center justify-center rounded-md p-2 text-white/80 transition duration-150 ease-in-out hover:bg-white/10 hover:text-[#FFD000] focus:outline-none"
                    >

                        <svg
                            class="h-6 w-6"
                            stroke="currentColor"
                            fill="none"
                            viewBox="0 0 24 24"
                        >

                            <path
                                :class="{'hidden': open, 'inline-flex': ! open}"
                                class="inline-flex"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"
                            />

                            <path
                                :class="{'hidden': ! open, 'inline-flex': open}"
                                class="hidden"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"
                            />

                        </svg>

                    </button>

                @else

                    <a
                        href="{{ route('login') }}"
                        class="inline-flex items-center justify-center rounded-md border border-white/15 bg-white/5 px-3 py-2 text-sm font-medium text-white hover:bg-white/10"
                    >
                        {{ __('Log in') }}
                    </a>

                @endauth

            </div>

        </div>

    </div>


    <!-- Responsive Navigation Menu -->
    <div
        :class="{'block': open, 'hidden': ! open}"
        class="hidden border-t border-white/10 bg-[#163E64] sm:hidden"
    >

        @auth

            <div class="space-y-1 pb-3 pt-2">

                <!-- Members Dashboard -->
                <x-responsive-nav-link
                    :href="route('dashboard')"
                    :active="request()->routeIs('dashboard')"
                >
                    {{ __('Members Dashboard') }}
                </x-responsive-nav-link>


                <!-- Board Governance -->
                @if (auth()->user()?->is_board_member || auth()->user()?->is_admin)

                    <x-responsive-nav-link
                        :href="route('board.dashboard')"
                        :active="request()->routeIs('board.*')"
                    >
                        {{ __('Board Governance') }}
                    </x-responsive-nav-link>

                @endif


                <!-- Admin Dashboard -->
                @if (auth()->user()?->is_admin)

                    <x-responsive-nav-link
                        :href="route('admin.dashboard')"
                        :active="request()->routeIs('admin.*')"
                    >
                        {{ __('Admin Dashboard') }}
                    </x-responsive-nav-link>

                @endif

            </div>


            <!-- Responsive Settings Options -->
            <div class="border-t border-white/10 pb-1 pt-4">

                <div class="px-4">

                    <div class="text-base font-medium text-white">
                        {{ auth()->user()?->name ?? __('Guest') }}
                    </div>

                    <div class="text-sm font-medium text-white/60">
                        {{ auth()->user()?->email ?? '' }}
                    </div>

                </div>


                <div class="mt-3 space-y-1">

                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>


                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-responsive-nav-link
                            :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                        >
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>

                    </form>

                </div>

            </div>

        @else

            <div class="border-t border-white/10 px-4 pb-3 pt-4">

                <a
                    href="{{ route('login') }}"
                    class="block rounded-md bg-[#FFD000] px-3 py-2 text-center text-sm font-bold text-[#163E64] hover:bg-[#ffe04a]"
                >
                    {{ __('Log in') }}
                </a>

            </div>

        @endauth

    </div>

</nav>