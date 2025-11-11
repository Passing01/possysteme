<nav class="fixed inset-y-0 left-0 bg-rose-800 text-white w-40 flex flex-col z-30 transform transition-transform duration-300 lg:translate-x-0 shadow-xl" 
    :class="{'translate-x-0': mobileMenuOpen, '-translate-x-full': !mobileMenuOpen}">
    <!-- Mobile Menu Button -->
    <button @click="mobileMenu = !mobileMenu" class="lg:hidden fixed top-4 left-4 z-50 p-2 rounded-md bg-rose-800 text-white hover:bg-rose-700 focus:outline-none">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path x-show="!mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            <path x-show="mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>

    <!-- Logo -->
    <div class="p-3 border-b border-rose-700 bg-rose-900">
        <a href="{{ route('dashboard') }}" class="flex items-center justify-center">
            <div class="flex flex-col items-center">
                <span class="text-lg font-bold tracking-wider">POSystem</span>
                @if(Auth::check() && Auth::user()->company)
                    <small class="text-xs mt-1 opacity-80">{{ Auth::user()->company->name }}</small> <small class="text-xs mt-1 opacity-80">{{ Auth::user()->role }}</small>
                @endif
            </div>
        </a>
    </div>

    <!-- Navigation Links -->
    <div class="flex-1 py-4 space-y-1 overflow-y-auto" style="scrollbar-width: thin;">
        <div class="px-2 space-y-1">
        <x-nav-link
            :href="route('dashboard')"
            :active="request()->routeIs('dashboard')"
            class="flex items-center px-4 py-2 text-sm hover:bg-rose-700 transition-colors duration-200 {{ request()->routeIs('dashboard') ? 'bg-rose-700' : '' }}"
        >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span>{{ __('Dashboard') }}</span>
        </x-nav-link>

        <x-nav-link
            :href="route('products.index')"
            :active="request()->routeIs('products.*')"
            class="flex items-center px-4 py-2 text-sm hover:bg-rose-700 transition-colors duration-200 {{ request()->routeIs('products.*') ? 'bg-rose-700' : '' }}"
        >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <span>{{ __('Produits') }}</span>
        </x-nav-link>

        <x-nav-link
            :href="route('categories.index')"
            :active="request()->routeIs('categories.*')"
            class="flex items-center px-4 py-2 text-sm hover:bg-rose-700 transition-colors duration-200 {{ request()->routeIs('categories.*') ? 'bg-rose-700' : '' }}"
        >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            <span>{{ __('Catégories') }}</span>
        </x-nav-link>

        <x-nav-link
            :href="route('sales.index')"
            :active="request()->routeIs('sales.*')"
            class="flex items-center px-4 py-2 text-sm hover:bg-rose-700 transition-colors duration-200 {{ request()->routeIs('sales.*') ? 'bg-rose-700' : '' }}"
        >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            <span>{{ __('Ventes') }}</span>
        </x-nav-link>

        <x-nav-link
            :href="route('reports.daily')"
            :active="request()->routeIs('reports.*')"
            class="flex items-center px-4 py-2 text-sm hover:bg-rose-700 transition-colors duration-200 {{ request()->routeIs('reports.*') ? 'bg-rose-700' : '' }}"
        >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span>{{ __('Rapports') }}</span>
        </x-nav-link>

        @if(Auth::check() && (Auth::user()->isManager() || Auth::user()->isOwner()))
            <x-nav-link
                :href="route('users.index')"
                :active="request()->routeIs('users.*')"
                class="flex items-center px-4 py-2 text-sm hover:bg-rose-700 transition-colors duration-200 {{ request()->routeIs('users.*') ? 'bg-rose-700' : '' }}"
            >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 10-8 0v4M5 20h14a2 2 0 002-2v-5a2 2 0 00-2-2H5a2 2 0 00-2 2v5a2 2 0 002 2z" />
                </svg>
                <span>{{ __('Personnel') }}</span>
            </x-nav-link>
        @endif
    </div>

    <!-- User Settings -->
    <div class="border-t border-rose-700 sticky bottom-0 bg-rose-800">
        <x-dropdown align="right" width="48">
            <x-slot name="trigger">
                <button class="flex items-center w-full text-left px-4 py-2 text-sm hover:bg-rose-700 transition-colors duration-200">
                    <div class="w-6 h-6 rounded-full bg-rose-600 flex items-center justify-center mr-2 text-xs">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="flex-1 truncate max-w-[6rem]">{{ Auth::user()->name }}</div>
                    <svg class="flex-shrink-0 h-4 w-4 ml-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </x-slot>

            <x-slot name="content">
                <div class="py-1">
                    <x-dropdown-link :href="route('profile.edit')" class="text-sm text-gray-700 hover:bg-gray-100 flex items-center px-4 py-2">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        {{ __('Profile') }}
                    </x-dropdown-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link
                            :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                            class="text-sm text-red-600 hover:bg-red-50 flex items-center px-4 py-2"
                        >
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </div>
            </x-slot>
        </x-dropdown>
    </div>
</nav>