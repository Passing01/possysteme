@extends('layouts.app')

@section('content')
<div class="flex h-screen overflow-hidden bg-gray-100">
    <!-- Navigation latérale -->
    @include('layouts.navigation')
    
    <!-- Contenu principal -->
    <div class="flex-1 overflow-auto">
        <div class="relative min-h-screen lg:ml-40">
            <!-- Header fixe -->
            @if (isset($header))
                <header class="sticky top-0 z-30 bg-white shadow-sm">
                    <div class="px-4 py-4 mx-auto sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Contenu défilable -->
            <main class="relative">
                <div class="px-4 py-6 mx-auto sm:px-6 lg:px-8">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    <!-- User profile (sur desktop) -->
    @include('layouts.sidebar')
</div>

<!-- Mobile overlay -->
@include('components.mobile-overlay')

@stack('scripts')
@endsection