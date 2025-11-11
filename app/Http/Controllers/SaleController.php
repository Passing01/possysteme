<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['user', 'items.product'])->latest()->paginate(10);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::where('status', true)->get();
        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
{
    $request->validate([
        'products' => 'required|json',
        'amount_paid' => 'required|numeric|min:0',
        'payment_method' => 'required|in:cash,mobile_money,card',
    ]);

    $products = json_decode($request->products, true);

    DB::beginTransaction();

    try {
        // Créer la vente avec une valeur par défaut pour change
        $sale = new Sale();
        $sale->user_id = Auth::id();
        $sale->total_amount = 0;
        $sale->amount_paid = $request->amount_paid;
        $sale->payment_method = $request->payment_method;
        $sale->change = 0; // Valeur par défaut
        $sale->save();

        $total = 0;

        foreach ($products as $item) {
            $product = Product::find($item['id']);
            $quantity = $item['quantity'];

            if ($product->quantity < $quantity) {
                throw new \Exception("Stock insuffisant pour {$product->name}");
            }

            $subtotal = $product->price * $quantity;
            $total += $subtotal;

            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $product->price,
                'total_price' => $subtotal,
            ]);

            $product->decrement('quantity', $quantity);
        }

        // Mettre à jour le total et le change
        $sale->total_amount = $total;
        $sale->change = $request->amount_paid - $total;
        $sale->save();

        DB::commit();

        return response()->json([
            'success' => true,
            'redirect' => route('sales.receipt', $sale),
            'message' => 'Vente enregistrée avec succès!'
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Erreur: '.$e->getMessage()
        ], 500);
    }
}

    public function show(Sale $sale)
    {
        $sale->load(['user', 'items.product']);
        return view('sales.show', compact('sale'));
    }

    public function printReceipt(Sale $sale)
    {
        $sale->load(['user', 'items.product']);
        return view('sales.receipt', compact('sale'));
    }
}