<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rapport journalier - {{ $date->format('d/m/Y') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 20px;
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .stats {
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        .payment-methods, .top-products {
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <h1>Rapport journalier - {{ $date->format('d/m/Y') }}</h1>

    <div class="stats">
        <p><strong>Total des ventes:</strong> {{ number_format($totalSales, 2) }} FCFA</p>
        <p><strong>Nombre de ventes:</strong> {{ $sales->count() }}</p>
    </div>

    <h2>Détail des ventes</h2>
    <table>
        <thead>
            <tr>
                <th>Heure</th>
                <th>Caissier</th>
                <th>Montant</th>
                <th>Paiement</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
            <tr>
                <td>{{ $sale->created_at->format('H:i') }}</td>
                <td>{{ $sale->user->name }}</td>
                <td>{{ number_format($sale->total_amount, 2) }} FCFA</td>
                <td>{{ $sale->payment_method }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="payment-methods">
        <h2>Méthodes de paiement</h2>
        <table>
            <thead>
                <tr>
                    <th>Méthode</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($paymentMethods as $method => $total)
                <tr>
                    <td>{{ $method }}</td>
                    <td>{{ number_format($total, 2) }} FCFA</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="top-products">
        <h2>Produits les plus vendus</h2>
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Quantité vendue</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topProducts as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->quantity }}</td>
                    <td>{{ number_format($product->total, 2) }} FCFA</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>