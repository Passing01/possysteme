<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>POSystem - {{ $title ?? 'Tableau de bord' }}</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Styles -->
    @stack('styles')
</head>
<body class="font-sans antialiased">
    <div x-data="{ mobileMenuOpen: false }" class="min-h-screen bg-gray-100">
        <!-- Barre de navigation latérale fixe -->
        @include('layouts.navigation')

        <!-- Profile dropdown fixe -->
        @include('layouts.sidebar')

        <!-- Overlay mobile -->
        <div x-show="mobileMenuOpen" 
             class="fixed inset-0 z-20 bg-black bg-opacity-50 lg:hidden"
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileMenuOpen = false">
        </div>

        <!-- Contenu principal -->
        <div class="lg:pl-40">
            <!-- Bouton menu mobile -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" 
                    class="fixed top-4 left-4 z-50 p-2 rounded-md bg-rose-800 text-white hover:bg-rose-700 focus:outline-none lg:hidden">
                <svg class="h-6 w-6" x-show="!mobileMenuOpen" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg class="h-6 w-6" x-show="mobileMenuOpen" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <!-- En-tête fixe -->
            @if (isset($header))
                <header class="fixed right-0 left-0 lg:left-40 top-0 z-10 bg-white shadow-sm">
                    <div class="mx-auto py-4 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Contenu scrollable -->
            <main class="@if(isset($header)) pt-16 @endif">
                <div class="py-6">
                    <div class="mx-auto px-4 sm:px-6 lg:px-8">
                        @if(isset($slot))
                            {{ $slot }}
                        @else
                            @yield('content')
                        @endif
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Scripts -->
    @stack('scripts')
</body>
</html>