<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Picqer\Barcode\BarcodeGeneratorHTML;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->paginate(10);;
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Validate request (barcode will be generated automatically)
        $validated = $request->validate([
            'name' => 'required|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'status' => 'boolean',
        ]);

        // Generate a unique barcode and merge into validated data
        $validated['barcode'] = $this->generateUniqueBarcode();

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Produit ajouté avec succès.');
    }

    /**
     * Generate a unique numeric barcode string.
     * Attempts a few times to avoid collisions, then falls back to timestamp-based value.
     *
     * @return string
     */
    private function generateUniqueBarcode()
    {
        // Try to produce a 12-digit numeric barcode (typical for EAN-12-like codes)
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $barcode = str_pad((string) mt_rand(0, 999999999999), 12, '0', STR_PAD_LEFT);
            if (!Product::where('barcode', $barcode)->exists()) {
                return $barcode;
            }
        }

        // Fallback: use timestamp + random suffix (ensures uniqueness)
        $fallback = time() . mt_rand(100, 999);
        // Trim or pad to 12-18 chars depending on your DB column size — here we keep it as string
        return substr($fallback, 0, 18);
    }

    public function show(Product $product)
    {
        $generator = new BarcodeGeneratorHTML();
        $barcode = $generator->getBarcode($product->barcode, $generator::TYPE_CODE_128);
        
        return view('products.show', compact('product', 'barcode'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'barcode' => 'required|unique:products,barcode,'.$product->id,
            'name' => 'required|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'status' => 'boolean',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Produit mis à jour avec succès.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produit supprimé avec succès.');
    }

    public function searchByBarcode(Request $request)
    {
        $product = Product::where('barcode', $request->barcode)->first();
        
        if ($product) {
            return response()->json($product);
        }
        
        return response()->json(['error' => 'Produit non trouvé'], 404);
    }

    public function printBarcode(Product $product)
    {
        $generator = new BarcodeGeneratorHTML();
        $barcode = $generator->getBarcode($product->barcode, $generator::TYPE_CODE_128);
        
        return view('products.barcode-print', compact('product', 'barcode'));
    }
}
