<!DOCTYPE html>
<html>
<head>
    <title>Reçu de Vente #{{ $sale->id }}</title>
    <style>
        @page { size: 80mm auto; margin: 0; }
        body { 
            font-family: Arial, sans-serif; 
            width: 80mm;
            margin: 0;
            padding: 5mm;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 5mm;
        }
        .shop-name {
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 2mm;
        }
        .receipt-title {
            font-size: 14px;
            margin-bottom: 5mm;
        }
        .info {
            margin-bottom: 3mm;
        }
        .info span {
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 5mm 0;
        }
        th {
            text-align: left;
            border-bottom: 1px dashed #000;
            padding: 2mm 0;
        }
        td {
            padding: 1mm 0;
        }
        .text-right {
            text-align: right;
        }
        .total {
            font-weight: bold;
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 2mm 0;
        }
        .footer {
            margin-top: 5mm;
            text-align: center;
            font-size: 10px;
        }
        .item-row td {
            padding: 2mm 0;
            border-bottom: 1px dotted #eee;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="shop-name">BOUTIQUE FATIM SHOP</div>
        <div>123 Rue du Commerce</div>
        <div>Tél: 01 23 45 67 89</div>
        <div class="receipt-title">REÇU DE VENTE</div>
    </div>

    <div class="info">
        <div>N°: <span>#{{ $sale->id }}</span></div>
        <div>Date: <span>{{ $sale->created_at->format('d/m/Y H:i') }}</span></div>
        <div>Caissier: <span>{{ $sale->user->name }}</span></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th class="text-right">P.U</th>
                <th class="text-right">Qté</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $item)
            <tr class="item-row">
                <td>{{ Str::limit($item->product->name, 15) }}</td>
                <td class="text-right">{{ number_format($item->unit_price, 0) }}</td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right">{{ number_format($item->total_price, 0) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        <div class="flex justify-between">
            <span>Total:</span>
            <span>{{ number_format($sale->total_amount, 0) }} FCFA</span>
        </div>
        <div class="flex justify-between">
            <span>Montant payé:</span>
            <span>{{ number_format($sale->amount_paid, 0) }} FCFA</span>
        </div>
        <div class="flex justify-between">
            <span>Monnaie rendue:</span>
            <span>{{ number_format($sale->change, 0) }} FCFA</span>
        </div>
    </div>

    <div class="info" style="margin-top: 5mm;">
        <div>Paiement: <span class="capitalize">{{ $sale->payment_method }}</span></div>
    </div>

    <div class="footer">
        <div>Merci pour votre achat !</div>
        <div>Article défectueux? Retour sous 7 jours avec ce reçu</div>
    </div>

    <script>
    window.onload = function() {
        // Tentative d'impression automatique
        setTimeout(function() {
            window.print();
            
            // Après impression, soit fermer la fenêtre soit revenir
            setTimeout(function() {
                if(window.opener) {
                    window.close();
                } else {
                    // Rediriger vers la page de vente si la fenêtre n'a pas été ouverte via window.open()
                    window.location.href = "{{ route('sales.create') }}";
                }
            }, 500);
        }, 200);
    }
    
    // Gestion du bouton d'impression manuel
    document.addEventListener('keydown', function(e) {
        if (e.key === 'p' && (e.ctrlKey || e.metaKey)) {
            e.preventDefault();
            window.print();
        }
    });
</script>
</body>
</html>