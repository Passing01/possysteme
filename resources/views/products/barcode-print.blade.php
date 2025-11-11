<!DOCTYPE html>
<html>
<head>
    <title>Code-barres - {{ $product->name }}</title>
    <style>
        @page { size: auto; margin: 0mm; }
        body { 
            font-family: Arial, sans-serif; 
            margin: 0;
            padding: 0;
        }
        .barcode-label {
            width: 50mm;
            height: 25mm;
            padding: 2mm;
            text-align: center;
            display: inline-block;
            margin: 2mm;
            border: 1px dashed #ccc;
            page-break-after: always;
        }
        .barcode { 
            margin: 0 auto;
            transform: scale(0.8);
        }
        .product-name {
            font-size: 8pt;
            font-weight: bold;
            margin-bottom: 1mm;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .product-price {
            font-size: 9pt;
            margin-top: 1mm;
        }
        .product-barcode {
            font-size: 7pt;
            font-family: 'Lucida Console', Monaco, monospace;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    @for($i = 0; $i < 10; $i++)
    <div class="barcode-label">
        <div class="product-name">{{ Str::limit($product->name, 20) }}</div>
        <div class="barcode">{!! $barcode !!}</div>
        <div class="product-price">{{ number_format($product->price, 2) }} FCFA</div>
        <div class="product-barcode">{{ $product->barcode }}</div>
    </div>
    @endfor

    <script>
        window.onload = function() {
            window.print();
            setTimeout(function() {
                window.close();
            }, 500);
        }
    </script>
</body>
</html>