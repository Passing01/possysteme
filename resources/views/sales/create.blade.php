<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nouvelle Vente') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form id="saleForm" method="POST" action="{{ route('sales.store') }}">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="md:col-span-2">
                                <!-- Section Scanner et Recherche Manuelle -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <!-- Scanner Code-barres -->
                                    <div>
                                        <label for="barcodeScanner" class="block text-sm font-medium text-gray-700">Scanner code-barres</label>
                                        <input type="text" id="barcodeScanner" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500" placeholder="Scannez un produit" autofocus>
                                    </div>
                                    
                                    <!-- Recherche Manuelle -->
                                    <div>
                                        <label for="productSearch" class="block text-sm font-medium text-gray-700">Recherche manuelle</label>
                                        <div class="flex">
                                            <select id="productSearch" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500">
                                                <option value="">Sélectionnez un produit</option>
                                                @foreach($products as $product)
                                                    <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-stock="{{ $product->quantity }}">
                                                        {{ $product->name }} ({{ $product->barcode }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="button" id="addProductBtn" class="ml-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow-sm transition duration-150">
                                                Ajouter
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Liste des Produits -->
                                <div class="bg-gray-50 p-4 rounded-lg shadow-inner">
                                    <h3 class="text-lg font-medium mb-4">Produits à vendre</h3>
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full divide-y divide-gray-200">
                                            <thead class="bg-gray-100">
                                                <tr>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prix</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantité</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="saleItems" class="bg-white divide-y divide-gray-200">
                                                <!-- Rempli dynamiquement -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Résumé de la Vente -->
                            <div>
                                <div class="bg-gray-50 p-4 rounded-lg shadow-inner">
                                    <h3 class="text-lg font-medium mb-4">Résumé de la vente</h3>

                                    <div class="space-y-4">
                                        <div>
                                            <label for="payment_method" class="block text-sm font-medium text-gray-700">Méthode de paiement *</label>
                                            <select id="payment_method" name="payment_method" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500" required>
                                                <option value="">Sélectionnez...</option>
                                                <option value="cash">Espèces</option>
                                                <option value="mobile_money">Mobile Money</option>
                                                <option value="card">Carte</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label for="amount_paid" class="block text-sm font-medium text-gray-700">Montant payé (FCFA) *</label>
                                            <input type="number" id="amount_paid" name="amount_paid" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500" required>
                                        </div>

                                        <div>
                                            <label for="note" class="block text-sm font-medium text-gray-700">Note (optionnel)</label>
                                            <textarea id="note" name="note" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500"></textarea>
                                        </div>

                                        <div class="space-y-2">
                                            <div class="flex justify-between text-sm text-gray-700">
                                                <span>Total:</span>
                                                <span id="totalAmount" class="font-semibold">0 FCFA</span>
                                            </div>
                                            <div class="flex justify-between text-sm text-gray-700">
                                                <span>Montant payé:</span>
                                                <span id="displayAmountPaid" class="font-semibold">0 FCFA</span>
                                            </div>
                                            <div class="flex justify-between text-sm text-gray-700">
                                                <span>Monnaie rendue:</span>
                                                <span id="changeAmount" class="font-semibold">0 FCFA</span>
                                            </div>
                                        </div>

                                        <input type="hidden" id="productsInput" name="products">

                                        <button type="submit" class="w-full py-2 px-4 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md shadow-sm transition duration-150">
                                            Enregistrer la vente
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Éléments du DOM
        const barcodeScanner = document.getElementById('barcodeScanner');
        const productSearch = document.getElementById('productSearch');
        const addProductBtn = document.getElementById('addProductBtn');
        const saleItems = document.getElementById('saleItems');
        const totalAmount = document.getElementById('totalAmount');
        const displayAmountPaid = document.getElementById('displayAmountPaid');
        const changeAmount = document.getElementById('changeAmount');
        const amountPaid = document.getElementById('amount_paid');
        const productsInput = document.getElementById('productsInput');
        const paymentMethod = document.getElementById('payment_method');
        const saleForm = document.getElementById('saleForm');
        
        // Données des produits en vente
        let saleProducts = [];
        
        // Focus automatique sur le scanner
        barcodeScanner.focus();

        // Écouteur pour le scanner de code-barres
        barcodeScanner.addEventListener('change', function() {
            const barcode = this.value.trim();
            if (barcode) {
                fetchProductByBarcode(barcode);
                this.value = '';
            }
        });

        // Écouteur pour la recherche manuelle
        addProductBtn.addEventListener('click', function() {
            const selectedOption = productSearch.options[productSearch.selectedIndex];
            if (productSearch.value) {
                addProductToSale({
                    id: productSearch.value,
                    name: selectedOption.text.split(' (')[0],
                    price: parseFloat(selectedOption.dataset.price),
                    quantity: 1,
                    stock: parseInt(selectedOption.dataset.stock)
                });
                productSearch.value = '';
            }
        });

        // Calcul du changement
        amountPaid.addEventListener('input', updatePaymentSummary);

        // Fonction pour chercher un produit par code-barres
        function fetchProductByBarcode(barcode) {
            fetch(`/products/search-barcode?barcode=${encodeURIComponent(barcode)}`)
                .then(response => {
                    if (!response.ok) throw new Error('Produit non trouvé');
                    return response.json();
                })
                .then(product => {
                    if (product.error) {
                        alert(product.error);
                    } else {
                        addProductToSale({
                            id: product.id,
                            name: product.name,
                            price: product.price,
                            quantity: 1,
                            stock: product.quantity
                        });
                    }
                })
                .catch(error => {
                    alert('Erreur: ' + error.message);
                });
        }

        // Fonction pour ajouter un produit à la vente
        function addProductToSale(product) {
            const existingIndex = saleProducts.findIndex(p => p.id == product.id);
            
            if (existingIndex >= 0) {
                // Augmenter la quantité si le produit existe déjà
                const newQuantity = saleProducts[existingIndex].quantity + 1;
                if (newQuantity > saleProducts[existingIndex].stock) {
                    alert('Stock insuffisant pour ce produit');
                    return;
                }
                saleProducts[existingIndex].quantity = newQuantity;
            } else {
                // Nouveau produit
                if (product.stock < 1) {
                    alert('Stock insuffisant pour ce produit');
                    return;
                }
                saleProducts.push(product);
            }
            
            renderSaleItems();
            updatePaymentSummary();
        }

        // Fonction pour afficher les éléments de vente
        function renderSaleItems() {
            saleItems.innerHTML = '';
            
            saleProducts.forEach((product, index) => {
                const row = document.createElement('tr');
                row.dataset.index = index;
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap">${product.name}</td>
                    <td class="px-6 py-4 whitespace-nowrap">${product.price.toFixed(2)} FCFA</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <input type="number" min="1" max="${product.stock}" value="${product.quantity}" 
                            class="quantity-input w-20 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            data-index="${index}">
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">${(product.price * product.quantity).toFixed(2)} FCFA</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button type="button" class="remove-product text-red-600 hover:text-red-900" data-index="${index}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </td>
                `;
                saleItems.appendChild(row);
            });
            
            // Écouteurs pour les changements de quantité
            document.querySelectorAll('.quantity-input').forEach(input => {
                input.addEventListener('change', function() {
                    const index = this.dataset.index;
                    const newQuantity = parseInt(this.value);
                    
                    if (newQuantity > 0 && newQuantity <= saleProducts[index].stock) {
                        saleProducts[index].quantity = newQuantity;
                        updatePaymentSummary();
                    } else {
                        alert('Quantité invalide ou stock insuffisant');
                        this.value = saleProducts[index].quantity;
                    }
                });
            });
            
            // Écouteurs pour les boutons de suppression
            document.querySelectorAll('.remove-product').forEach(button => {
                button.addEventListener('click', function() {
                    const index = this.dataset.index;
                    saleProducts.splice(index, 1);
                    renderSaleItems();
                    updatePaymentSummary();
                });
            });
        }

        // Fonction pour mettre à jour le résumé de paiement
        function updatePaymentSummary() {
            const total = saleProducts.reduce((sum, product) => sum + (product.price * product.quantity), 0);
            totalAmount.textContent = total.toFixed(2) + ' FCFA';
            
            const paid = parseFloat(amountPaid.value) || 0;
            const change = paid - total;
            
            displayAmountPaid.textContent = paid.toFixed(2) + ' FCFA';
            changeAmount.textContent = change.toFixed(2) + ' FCFA';
            
            // Mettre à jour l'input hidden des produits
            productsInput.value = JSON.stringify(
                saleProducts.map(product => ({
                    id: product.id,
                    quantity: product.quantity
                }))
            );
        }

        // Soumission du formulaire via AJAX
        saleForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Validation basique
            if (saleProducts.length === 0) {
                alert('Veuillez ajouter au moins un produit à la vente.');
                return;
            }

            const paid = parseFloat(amountPaid.value) || 0;
            const total = saleProducts.reduce((sum, product) => sum + (product.price * product.quantity), 0);
            
            if (paid < total) {
                alert('Le montant payé est inférieur au total.');
                return;
            }
            
            if (!paymentMethod.value) {
                alert('Veuillez sélectionner une méthode de paiement.');
                return;
            }

            // Afficher un indicateur de chargement
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Enregistrement...
            `;

            try {
                // Préparer les données
                const formData = new FormData(saleForm);
                formData.set('products', JSON.stringify(
                    saleProducts.map(product => ({
                        id: product.id,
                        quantity: product.quantity
                    }))
                ));

                // Envoyer la requête
                const response = await fetch(saleForm.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    // Rediriger vers le reçu après succès
                    window.location.href = data.redirect;
                } else {
                    throw new Error(data.message || 'Erreur lors de l\'enregistrement');
                }
            } catch (error) {
                console.error('Error:', error);
                alert(error.message);
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Enregistrer la vente';
            }
        });
    });
</script>
@endpush
</x-app-layout>