<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-orange-600 leading-tight">
            {{ __('Détails du Produit') }} : <span class="text-gray-800">{{ $product->name }}</span>
        </h2>
    </x-slot>

    <div class="py-12 bg-orange-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-2xl p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <!-- Colonne 1 : Infos produit -->
                    <div>
                        <h3 class="text-xl font-semibold text-orange-600 mb-4">Informations de base</h3>
                        <div class="space-y-3">
                            <div><span class="font-medium text-gray-500">Code-barres :</span> <span class="ml-2 text-gray-800">{{ $product->barcode }}</span></div>
                            <div><span class="font-medium text-gray-500">Nom :</span> <span class="ml-2 text-gray-800">{{ $product->name }}</span></div>
                            <div><span class="font-medium text-gray-500">Prix :</span> <span class="ml-2 text-gray-800">{{ number_format($product->price, 2) }} FCFA</span></div>
                            <div><span class="font-medium text-gray-500">Stock :</span> <span class="ml-2 text-gray-800">{{ $product->quantity }}</span></div>
                            <div><span class="font-medium text-gray-500">Catégorie :</span> <span class="ml-2 text-gray-800">{{ $product->category->name }}</span></div>
                            <div>
                                <span class="font-medium text-gray-500">Statut :</span>
                                <span class="ml-2 px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $product->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $product->status ? 'Actif' : 'Inactif' }}
                                </span>
                            </div>
                        </div>

                        <div class="mt-6">
                            <a href="{{ route('products.barcode.print', $product) }}" target="_blank"
                               class="inline-flex items-center px-5 py-2 bg-orange-500 text-white rounded-full shadow hover:bg-orange-600 transition">
                                Imprimer le code-barres
                            </a>
                        </div>
                    </div>

                    <!-- Colonne 2 : Code-barres et historique -->
                    <div>
                        <h3 class="text-xl font-semibold text-orange-600 mb-4">Code-barres</h3>
                        <div class="bg-orange-100 p-4 rounded-lg border border-orange-200 text-center">
                            {!! $barcode !!}
                            <div class="mt-2 text-sm font-semibold text-gray-700">{{ $product->barcode }}</div>
                        </div>

                        <div class="mt-8">
                            <h3 class="text-xl font-semibold text-orange-600 mb-4">Historique des ventes</h3>
                            @if($product->saleItems->count() > 0)
                                <div class="overflow-x-auto bg-white rounded-lg shadow border border-gray-200">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-orange-100">
                                            <tr>
                                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Date</th>
                                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Quantité</th>
                                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Prix</th>
                                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($product->saleItems->sortByDesc('created_at')->take(5) as $item)
                                            <tr class="hover:bg-orange-50">
                                                <td class="px-6 py-4 whitespace-nowrap">{{ $item->created_at->format('d/m/Y') }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap">{{ $item->quantity }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap">{{ number_format($item->unit_price, 2) }} FCFA</td>
                                                <td class="px-6 py-4 whitespace-nowrap">{{ number_format($item->total_price, 2) }} FCFA</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-gray-500 italic">Ce produit n'a pas encore été vendu.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Boutons -->
                <div class="flex flex-wrap gap-4 mt-10">
                    <a href="{{ route('products.edit', $product) }}"
                       class="inline-flex items-center px-5 py-2 bg-orange-600 text-white rounded-full shadow hover:bg-orange-700 transition">
                        ✏️ Modifier
                    </a>
                    <a href="{{ route('products.index') }}"
                       class="inline-flex items-center px-5 py-2 bg-gray-200 text-gray-800 rounded-full shadow hover:bg-gray-300 transition">
                        ← Retour à la liste
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
