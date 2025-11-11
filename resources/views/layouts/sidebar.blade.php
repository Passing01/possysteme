<div class="fixed top-0 right-0 mt-2 mr-2 z-40 hidden lg:block">
    <x-dropdown align="right" width="56">
        <x-slot name="trigger">
            <button class="flex items-center space-x-1 text-white bg-rose-700/50 hover:bg-rose-600 rounded-full px-2 py-1 text-sm transition-colors duration-150">
                <div class="w-6 h-6 rounded-full bg-rose-600 flex items-center justify-center">
                    <span class="text-xs font-medium">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </span>
                </div>
                <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                    <path fill="currentColor" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" />
                </svg>
            </button>
        </x-slot>

        <x-slot name="content">
            <div class="px-1 py-1 bg-white rounded-lg shadow-lg border border-gray-100">
                <!-- User Info -->
                <div class="px-4 py-2 border-b border-gray-100">
                    <div class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</div>
                </div>
                
                <!-- Menu Items -->
                <div class="py-1">
                    <x-dropdown-link :href="route('profile.edit')" 
                        class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors duration-150">
                        <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        {{ __('Profile') }}
                    </x-dropdown-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link
                            :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                            class="flex items-center px-4 py-2 text-sm text-rose-600 hover:bg-rose-50 transition-colors duration-150"
                        >
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </div>
            </div>
        </x-slot>
    </x-dropdown>
</div>