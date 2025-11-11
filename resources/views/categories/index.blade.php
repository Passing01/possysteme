<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-orange-600 leading-tight">
            {{ __('Gestion des Catégories') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-orange-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-xl p-6">
                <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                    <h3 class="text-xl font-bold text-gray-700">📁 Liste des Catégories</h3>
                    <a href="{{ route('categories.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-lg shadow transition">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4v16m8-8H4"/>
                        </svg>
                        Ajouter une Catégorie
                    </a>
                </div>

                <div class="overflow-x-auto rounded-lg">
                    <table class="min-w-full divide-y divide-orange-200 bg-white text-sm">
                        <thead class="bg-orange-100 text-orange-700 text-xs uppercase font-semibold">
                            <tr>
                                @foreach(['Nom', 'Description', 'Nb Produits', 'Actions'] as $col)
                                    <th class="px-4 py-3 text-left">{{ $col }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-gray-700">
                            @foreach($categories as $category)
                                <tr class="hover:bg-orange-50 transition duration-200">
                                    <td class="px-4 py-3 font-medium">{{ $category->name }}</td>
                                    <td class="px-4 py-3 text-gray-600">
                                        {{ $category->description ?? '—' }}
                                    </td>
                                    <td class="px-4 py-3">{{ $category->products->count() }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex space-x-3">
                                            <a href="{{ route('categories.edit', $category) }}"
                                               class="text-blue-600 hover:text-blue-800 transition" title="Modifier">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                     stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M11 5h4M3 20h18M16.293 3.293a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-10 10H6v-4l10.293-10.293z"/>
                                                </svg>
                                            </a>
                                            @if($category->products->count() === 0)
                                                <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="text-red-600 hover:text-red-800 transition"
                                                            title="Supprimer">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                             class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                             stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-gray-400 flex items-center gap-1" title="Contient des produits">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                         viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M18.364 5.636L5.636 18.364M5.636 5.636l12.728 12.728"/>
                                                    </svg>
                                                    Suppression impossible
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            @if($categories->isEmpty())
                                <tr>
                                    <td colspan="4" class="text-center py-6 text-gray-500">
                                        Aucune catégorie enregistrée.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $categories->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
