@php use Illuminate\Support\Str; @endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-orange-600 leading-tight">
            {{ __('Gestion des Produits') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-orange-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-xl p-6">
                <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                    <h3 class="text-xl font-bold text-gray-700">📦 Liste des Produits</h3>
                    <a href="{{ route('products.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-lg shadow transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4v16m8-8H4"/>
                        </svg>
                        Ajouter un Produit
                    </a>
                </div>

                <div class="mb-4">
                    <input type="text" id="productSearch"
                           placeholder="🔍 Rechercher un produit..."
                           class="w-full px-4 py-2 border border-orange-200 rounded-lg shadow-sm focus:ring-orange-400 focus:border-orange-400">
                </div>

                <div class="overflow-x-auto rounded-xl">
                    <table class="min-w-full divide-y divide-orange-200 bg-white text-sm">
                        <thead class="bg-orange-100 text-orange-700 text-xs uppercase font-semibold">
                            <tr>
                                @foreach(['Code-barres', 'Nom', 'Prix', 'Stock', 'Catégorie', 'Statut', 'Actions'] as $col)
                                    <th class="px-4 py-3 text-left">{{ $col }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody id="productTableBody" class="divide-y divide-gray-100 text-gray-700">
                            @foreach($products as $product)
                                <tr class="product-row hover:bg-orange-50 transition duration-200">
                                    <td class="px-4 py-3">{{ $product->barcode }}</td>
                                    <td class="px-4 py-3">{{ Str::limit($product->name, 30) }}</td>
                                    <td class="px-4 py-3">{{ number_format($product->price, 2) }} FCFA</td>
                                    <td class="px-4 py-3">{{ $product->quantity }}</td>
                                    <td class="px-4 py-3">{{ $product->category->name }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                            {{ $product->status ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ $product->status ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('products.show', $product) }}"
                                               class="text-orange-600 hover:text-orange-800 transition" title="Voir">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                     stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                            <a href="{{ route('products.edit', $product) }}"
                                               class="text-blue-600 hover:text-blue-800 transition" title="Modifier">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                     stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M11 5h4M3 20h18M16.293 3.293a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-10 10H6v-4l10.293-10.293z"/>
                                                </svg>
                                            </a>
                                            <form action="{{ route('products.destroy', $product) }}" method="POST"
                                                  class="inline" onsubmit="return confirm('Supprimer ce produit ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 transition" title="Supprimer">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                         stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('productSearch');
            const productRows = document.querySelectorAll('.product-row');

            searchInput.addEventListener('input', function () {
                const term = this.value.toLowerCase();
                productRows.forEach(row => {
                    const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                    const code = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
                    row.style.display = name.includes(term) || code.includes(term) ? '' : 'none';
                });
            });
        });
    </script>
    @endpush
</x-app-layout>
