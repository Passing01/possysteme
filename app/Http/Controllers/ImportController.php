<?php

// app/Http/Controllers/ImportController.php

use App\Models\Product;
use App\Models\Category;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use PDF;

class ImportController extends Controller
{
    public function showImportForm()
    {
        return view('products.import');
    }
    
    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);
        
        Excel::import(new class {
            public function model(array $row)
            {
                // Trouver ou créer la catégorie
                $category = Category::firstOrCreate([
                    'name' => $row['categorie'] ?? 'Divers'
                ]);
                
                // Créer le produit
                Product::updateOrCreate(
                    ['barcode' => $row['code_barres']],
                    [
                        'name' => $row['nom'],
                        'price' => $row['prix'],
                        'quantity' => $row['quantite'] ?? 0,
                        'category_id' => $category->id,
                        'status' => ($row['actif'] ?? true) ? 1 : 0
                    ]
                );
            }
        }, $request->file('file'));
        
        return back()->with('success', 'Produits importés avec succès!');
    }
    
    public function importPdf(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:pdf'
        ]);
        
        // Lire le PDF et extraire le texte
        $pdfText = shell_exec("pdftotext -layout ".$request->file('file')->path()." -");
        
        // Traiter le texte (adaptez selon votre format PDF)
        $lines = explode("\n", $pdfText);
        $imported = 0;
        
        foreach ($lines as $line) {
            if (preg_match('/(\d{13})\s+(.+?)\s+(\d+)\s+(\d+)/', $line, $matches)) {
                Product::updateOrCreate(
                    ['barcode' => $matches[1]],
                    [
                        'name' => trim($matches[2]),
                        'price' => $matches[3],
                        'quantity' => $matches[4],
                        'category_id' => 1 // Catégorie par défaut
                    ]
                );
                $imported++;
            }
        }
        
        return back()->with('success', "$imported produits importés depuis le PDF!");
    }
}
