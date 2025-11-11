<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Importation de Produits') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Import Excel -->
                        <div class="border rounded-lg p-6">
                            <h3 class="text-lg font-medium mb-4">Importation Excel/CSV</h3>
                            <form action="{{ route('products.import.excel') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Fichier Excel (.xlsx, .csv)
                                    </label>
                                    <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                </div>
                                <div class="text-sm text-gray-500 mb-4">
                                    <p>Format attendu:</p>
                                    <ul class="list-disc pl-5 mt-1">
                                        <li>Colonnes: code_barres, nom, prix, quantite, categorie</li>
                                        <li>Première ligne: en-têtes</li>
                                    </ul>
                                    <a href="/templates/products_template.xlsx" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">
                                        Télécharger le modèle
                                    </a>
                                </div>
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-800 focus:outline-none focus:border-green-900 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    Importer Excel
                                </button>
                            </form>
                        </div>
                        
                        <!-- Import PDF -->
                        <div class="border rounded-lg p-6">
                            <h3 class="text-lg font-medium mb-4">Importation PDF</h3>
                            <form action="{{ route('products.import.pdf') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Fichier PDF
                                    </label>
                                    <input type="file" name="file" accept=".pdf" required
                                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                </div>
                                <div class="text-sm text-gray-500 mb-4">
                                    <p>Le PDF doit contenir des données tabulaires avec:</p>
                                    <ul class="list-disc pl-5 mt-1">
                                        <li>Code-barres (13 chiffres)</li>
                                        <li>Nom du produit</li>
                                        <li>Prix et quantité</li>
                                    </ul>
                                </div>
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-purple-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-700 active:bg-purple-800 focus:outline-none focus:border-purple-900 focus:ring ring-purple-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    Importer PDF
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="mt-8">
                        <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-gray-400 active:bg-gray-500 focus:outline-none focus:border-gray-500 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                            Retour à la liste des produits
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>