<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de Bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Total Products Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-rose-100">
                    <div class="p-6 bg-white">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-rose-100 text-rose-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">Produits en Stock</h3>
                                <p class="text-2xl font-semibold text-rose-600">{{ App\Models\Product::count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Today Sales Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-rose-100">
                    <div class="p-6 bg-white">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-rose-100 text-rose-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">Ventes Aujourd'hui</h3>
                                <p class="text-2xl font-semibold text-rose-600">
                                    {{ number_format(App\Models\Sale::whereDate('created_at', today())->sum('total_amount'), 2) }} FCFA
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Low Stock Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-rose-100">
                    <div class="p-6 bg-white">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-rose-100 text-rose-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">Produits en Rupture</h3>
                                <p class="text-2xl font-semibold text-rose-600">
                                    {{ App\Models\Product::where('quantity', '<', 5)->count() }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Sales -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8 border border-rose-100">
                <div class="p-6 bg-white">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Dernières Ventes</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-rose-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-rose-800 uppercase tracking-wider">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-rose-800 uppercase tracking-wider">Heure</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-rose-800 uppercase tracking-wider">Montant</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-rose-800 uppercase tracking-wider">Paiement</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse(App\Models\Sale::with('user')->latest()->take(5)->get() as $sale)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">#{{ $sale->id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $sale->created_at->format('H:i') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ number_format($sale->total_amount, 2) }} FCFA</td>
                                    <td class="px-6 py-4 whitespace-nowrap capitalize">{{ $sale->payment_method }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">Aucune vente enregistrée</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Low Stock Products -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-rose-100">
                <div class="p-6 bg-white">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Produits en Rupture de Stock</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-rose-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-rose-800 uppercase tracking-wider">Produit</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-rose-800 uppercase tracking-wider">Catégorie</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-rose-800 uppercase tracking-wider">Stock</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse(App\Models\Product::with('category')->where('quantity', '<', 5)->get() as $product)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $product->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $product->category->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $product->quantity < 3 ? 'bg-red-100 text-red-800' : 'bg-rose-100 text-rose-800' }}">
                                            {{ $product->quantity }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-center text-gray-500">Tous les produits sont bien approvisionnés</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>