<nav x-data="{ open: false }" class="bg-velvet-900 border-b border-velvet-800 sticky top-0 z-50 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">

                        <img src="{{ asset('images/logo.png') }}"
                             alt="Velvet ERP Logo"
                             class="block h-10 w-auto transition duration-300 hover:scale-110 drop-shadow-[0_0_8px_rgba(251,191,36,0.4)]">

                        <div class="flex flex-col leading-none">
                            <span class="font-black text-xl tracking-wide text-red-500 drop-shadow-sm group-hover:text-red-400 transition">
                                VELVET
                            </span>
                            <span class="font-medium text-[10px] tracking-[0.4em] text-white mt-0.5 group-hover:text-gold-400 transition">
                                ERP SYSTEM
                            </span>
                        </div>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                        class="text-velvet-100 hover:text-gold-400 hover:border-gold-400 focus:text-gold-400 focus:border-gold-400">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <x-nav-link :href="route('materials.index')" :active="request()->routeIs('materials.*')"
                        class="text-velvet-100 hover:text-gold-400 hover:border-gold-400 focus:text-gold-400 focus:border-gold-400">
                        {{ __('Gudang Bahan') }}
                    </x-nav-link>

                    <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')"
                        class="text-velvet-100 hover:text-gold-400 hover:border-gold-400 focus:text-gold-400 focus:border-gold-400">
                        {{ __('Katalog Produk') }}
                    </x-nav-link>

                    <x-nav-link :href="route('production.index')" :active="request()->routeIs('production.*')"
                        class="text-velvet-100 hover:text-gold-400 hover:border-gold-400 focus:text-gold-400 focus:border-gold-400">
                        {{ __('Produksi') }}
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-velvet-100 bg-velvet-800 hover:text-white hover:bg-velvet-700 focus:outline-none transition ease-in-out duration-150 shadow-sm border-velvet-700">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="hover:bg-velvet-50 hover:text-velvet-800">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();" class="text-red-600 hover:bg-red-50 hover:text-red-800">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-velvet-200 hover:text-white hover:bg-velvet-700 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-velvet-900 border-t border-velvet-800">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                class="text-velvet-100 hover:bg-velvet-800 hover:text-gold-400 border-l-4 border-transparent hover:border-gold-400">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('materials.index')" :active="request()->routeIs('materials.*')"
                class="text-velvet-100 hover:bg-velvet-800 hover:text-gold-400 border-l-4 border-transparent hover:border-gold-400">
                {{ __('Gudang Bahan') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')"
                class="text-velvet-100 hover:bg-velvet-800 hover:text-gold-400 border-l-4 border-transparent hover:border-gold-400">
                {{ __('Katalog Produk') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('production.index')" :active="request()->routeIs('production.*')"
                class="text-velvet-100 hover:bg-velvet-800 hover:text-gold-400 border-l-4 border-transparent hover:border-gold-400">
                {{ __('Produksi') }}
            </x-responsive-nav-link>
        </div>
        <div class="pt-4 pb-1 border-t border-velvet-800 bg-velvet-900">
            <div class="px-4">
                <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-velvet-300">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-velvet-200 hover:text-white hover:bg-velvet-800">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();" class="text-red-400 hover:text-red-300 hover:bg-velvet-800">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
