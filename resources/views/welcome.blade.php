<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>POSystem - Gestion de Stock & Caisse</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            .bg-rose-fonce {
                background-color: #9d174d;
            }
            .bg-rose-clair {
                background-color: #fbcfe8;
            }
            .text-rose-fonce {
                color: #9d174d;
            }
            .border-rose-fonce {
                border-color: #9d174d;
            }
            .hover\:bg-rose-700:hover {
                background-color: #831843;
            }
            .btn-primary {
                background-color: #9d174d;
                color: white;
                transition: all 0.3s ease;
            }
            .btn-primary:hover {
                background-color: #831843;
                transform: translateY(-2px);
            }
            .feature-card {
                transition: all 0.3s ease;
                border: 1px solid #fbcfe8;
            }
            .feature-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-rose-50">
        <div class="min-h-screen flex flex-col">
            <!-- Navigation -->
            <nav class="bg-rose-fonce text-white shadow-lg">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16 items-center">
                        <div class="flex items-center">
                            <div class="text-xl font-bold">POSystem</div>
                        </div>
                        <div class="hidden sm:flex space-x-4">
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-rose-700">
                                        Tableau de bord
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-rose-700">
                                        Connexion
                                    </a>

                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="px-3 py-2 rounded-md text-sm font-medium bg-white text-rose-fonce hover:bg-gray-100">
                                            Inscription
                                        </a>
                                    @endif
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Hero Section -->
            <header class="bg-white shadow-sm">
                <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row items-center">
                    <div class="lg:w-1/2 mb-8 lg:mb-0">
                        <h1 class="text-4xl font-bold text-gray-900 mb-4">
                            Système de Gestion de Stock & Caisse
                        </h1>
                        <p class="text-xl text-gray-600 mb-6">
                            Solution complète pour gérer votre inventaire, vos ventes et vos rapports en temps réel.
                        </p>
                        <div class="flex space-x-4">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn-primary px-6 py-3 rounded-md text-lg font-medium">
                                    Accéder au Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn-primary px-6 py-3 rounded-md text-lg font-medium">
                                    Commencer maintenant
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-6 py-3 rounded-md text-lg font-medium border border-rose-fonce text-rose-fonce hover:bg-rose-50">
                                        Créer un compte
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                    <div class="lg:w-1/2 lg:pl-12">
                        <img src="https://images.unsplash.com/photo-1556740738-b6a63e27c4df?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" 
                             alt="POS System" 
                             class="rounded-lg shadow-xl w-full h-auto">
                    </div>
                </div>
            </header>

            <!-- Features Section -->
            <section class="py-16 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">
                        Fonctionnalités Principales
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <!-- Feature 1 -->
                        <div class="feature-card bg-white p-6 rounded-lg">
                            <div class="text-rose-fonce mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold mb-2">Gestion de Stock</h3>
                            <p class="text-gray-600">
                                Suivez vos produits en temps réel, gérez les niveaux de stock et recevez des alertes pour les réapprovisionnements.
                            </p>
                        </div>
                        
                        <!-- Feature 2 -->
                        <div class="feature-card bg-white p-6 rounded-lg">
                            <div class="text-rose-fonce mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold mb-2">Point de Vente</h3>
                            <p class="text-gray-600">
                                Système de caisse intuitif avec gestion des transactions, reçus et différents modes de paiement.
                            </p>
                        </div>
                        
                        <!-- Feature 3 -->
                        <div class="feature-card bg-white p-6 rounded-lg">
                            <div class="text-rose-fonce mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold mb-2">Rapports & Analytics</h3>
                            <p class="text-gray-600">
                                Générez des rapports détaillés sur les ventes, les profits et les tendances pour une meilleure prise de décision.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Testimonials -->
            <section class="py-16 bg-rose-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">
                        Ce que nos clients disent
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Testimonial 1 -->
                        <div class="bg-white p-6 rounded-lg shadow">
                            <div class="flex items-center mb-4">
                                <div class="h-12 w-12 rounded-full bg-rose-100 flex items-center justify-center text-rose-600 font-bold mr-4">
                                    JD
                                </div>
                                <div>
                                    <h4 class="font-semibold">Jean Dupont</h4>
                                    <p class="text-gray-600 text-sm">Magasin de vêtements</p>
                                </div>
                            </div>
                            <p class="text-gray-700">
                                "POSystem a révolutionné la gestion de mon magasin. Je peux maintenant suivre mes stocks en temps réel et mes ventes ont augmenté de 20%."
                            </p>
                        </div>
                        
                        <!-- Testimonial 2 -->
                        <div class="bg-white p-6 rounded-lg shadow">
                            <div class="flex items-center mb-4">
                                <div class="h-12 w-12 rounded-full bg-rose-100 flex items-center justify-center text-rose-600 font-bold mr-4">
                                    MS
                                </div>
                                <div>
                                    <h4 class="font-semibold">Marie Simon</h4>
                                    <p class="text-gray-600 text-sm">Épicerie fine</p>
                                </div>
                            </div>
                            <p class="text-gray-700">
                                "La simplicité d'utilisation et les rapports détaillés m'ont permis de mieux gérer mon inventaire et réduire le gaspillage."
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA Section -->
            <section class="py-16 bg-rose-fonce text-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h2 class="text-3xl font-bold mb-6">Prêt à transformer votre commerce ?</h2>
                    <p class="text-xl mb-8 max-w-3xl mx-auto">
                        Essayez POSystem gratuitement pendant 14 jours et découvrez comment nous pouvons simplifier votre gestion commerciale.
                    </p>
                    <a href="{{ route('register') }}" class="inline-block px-8 py-3 bg-white text-rose-fonce rounded-lg text-lg font-semibold hover:bg-gray-100">
                        Commencer l'essai gratuit
                    </a>
                </div>
            </section>

            <!-- Footer -->
            <footer class="bg-gray-900 text-white py-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col md:flex-row justify-between items-center">
                        <div class="mb-4 md:mb-0">
                            <div class="text-xl font-bold">POSystem</div>
                            <p class="text-gray-400 mt-2">Solution complète de gestion commerciale</p>
                        </div>
                        <div class="flex space-x-6">
                            <a href="#" class="text-gray-400 hover:text-white">
                                Conditions d'utilisation
                            </a>
                            <a href="#" class="text-gray-400 hover:text-white">
                                Politique de confidentialité
                            </a>
                            <a href="#" class="text-gray-400 hover:text-white">
                                Contact
                            </a>
                        </div>
                    </div>
                    <div class="mt-8 pt-8 border-t border-gray-800 text-center text-gray-400 text-sm">
                        &copy; 2023 POSystem. Tous droits réservés.
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>