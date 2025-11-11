<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-900 leading-tight">
            {{ __('Rapport Journalier') }} - {{ $date->format('d/m/Y') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl rounded-xl p-6 space-y-8">

                <!-- Statistiques et filtre -->
                <div class="flex flex-col md:flex-row md:justify-between md:items-center space-y-4 md:space-y-0">
                    <h3 class="text-xl font-semibold text-gray-800">Statistiques du jour</h3>
                    <form method="GET" action="{{ route('reports.daily') }}" class="flex items-center space-x-2">
                        <input type="date" name="date" value="{{ request('date', $date->format('Y-m-d')) }}"
                               class="rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded hover:bg-blue-700 transition">
                            Voir
                        </button>
                    </form>
                </div>

                <!-- Cartes statistiques -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <x-stat-card color="blue" title="Total des Ventes" :value="number_format($totalSales, 2) . ' FCFA'" />
                    <x-stat-card color="green" title="Nombre de Ventes" :value="$sales->count()" />
                    <x-stat-card color="purple" title="Moyenne par Vente" :value="($sales->count() > 0 ? number_format($totalSales / $sales->count(), 2) : 0) . ' FCFA'" />
                </div>

                <!-- Méthodes de paiement et Top produits -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Méthodes de paiement -->
                    <div class="bg-gray-50 p-4 rounded-lg shadow">
                        <h4 class="text-lg font-medium text-gray-800 mb-4">Méthodes de Paiement</h4>
                        <div class="space-y-3">
                            @foreach($paymentMethods as $method => $amount)
                            <div>
                                <div class="flex justify-between text-sm font-medium text-gray-700 mb-1">
                                    <span class="capitalize">{{ $method }}</span>
                                    <span>{{ number_format($amount, 2) }} FCFA ({{ $totalSales > 0 ? round($amount / $totalSales * 100, 2) : 0 }}%)</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-500 h-2 rounded-full" 
                                         style="width: {{ $totalSales > 0 ? ($amount / $totalSales * 100) : 0 }}%"></div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Top produits -->
                    <div class="bg-gray-50 p-4 rounded-lg shadow">
                        <h4 class="text-lg font-medium text-gray-800 mb-4">Top 5 des Produits</h4>
                        @if($topProducts->count() > 0)
                            <table class="min-w-full text-sm text-left text-gray-700">
                                <thead class="text-xs text-gray-500 uppercase bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2">Produit</th>
                                        <th class="px-4 py-2">Quantité</th>
                                        <th class="px-4 py-2">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topProducts as $item)
                                    <tr class="border-t">
                                        <td class="px-4 py-2">{{ $item->product->name }}</td>
                                        <td class="px-4 py-2">{{ $item->total_quantity }}</td>
                                        <td class="px-4 py-2">{{ number_format($item->total_quantity * $item->product->price, 2) }} FCFA</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-gray-500">Aucun produit vendu aujourd'hui.</p>
                        @endif
                    </div>
                </div>

                <!-- Détails des ventes -->
                <div class="mt-6">
                    <h4 class="text-lg font-medium text-gray-800 mb-4">Détail des Ventes</h4>
                    <div class="overflow-x-auto bg-white rounded-lg shadow">
                        <table class="min-w-full text-sm text-left text-gray-700 divide-y divide-gray-200">
                            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                                <tr>
                                    <th class="px-4 py-3">ID</th>
                                    <th class="px-4 py-3">Heure</th>
                                    <th class="px-4 py-3">Caissier</th>
                                    <th class="px-4 py-3">Total</th>
                                    <th class="px-4 py-3">Paiement</th>
                                    <th class="px-4 py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @foreach($sales as $sale)
                                <tr>
                                    <td class="px-4 py-2">#{{ $sale->id }}</td>
                                    <td class="px-4 py-2">{{ $sale->created_at->format('H:i') }}</td>
                                    <td class="px-4 py-2">{{ $sale->user->name }}</td>
                                    <td class="px-4 py-2">{{ number_format($sale->total_amount, 2) }} FCFA</td>
                                    <td class="px-4 py-2 capitalize">{{ $sale->payment_method }}</td>
                                    <td class="px-4 py-2 space-x-2">
                                        <a href="{{ route('sales.show', $sale) }}" class="text-blue-600 hover:underline">Voir</a>
                                        <a href="{{ route('sales.receipt', $sale) }}" target="_blank" class="text-green-600 hover:underline">Reçu</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Actions d'export -->
                <div class="flex justify-end mt-6 space-x-4">
                    <button onclick="window.print()"
                            class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-semibold rounded transition">
                        Imprimer le rapport
                    </button>
                    
                    <a href="{{ route('reports.daily', ['date' => request('date', $date->format('Y-m-d')), 'export' => 'pdf']) }}"
                       class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded transition">
                        Exporter en PDF
                    </a>
                    
                    <a href="{{ route('reports.daily', ['date' => request('date', $date->format('Y-m-d')), 'export' => 'word']) }}"
                       class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded transition">
                        Exporter en Word
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
