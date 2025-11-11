<?php

// app/Http/Controllers/ReportController.php
namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function daily(Request $request)
    {
        // Get the date from request or use today
        $date = $request->has('date') ? Carbon::parse($request->date) : Carbon::today();
        
        // Get sales for the specified date
        $sales = Sale::whereDate('created_at', $date)
            ->with(['items.product', 'user'])
            ->get();
            
        $totalSales = $sales->sum('total_amount');
        
        $paymentMethods = $sales->groupBy('payment_method')
            ->map(function ($group) {
                return $group->sum('total_amount');
            });
            
        $topProducts = SaleItem::whereHas('sale', function($query) use ($date) {
                $query->whereDate('created_at', $date);
            })
            ->select('product_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('product_id')
            ->orderByDesc('total_quantity')
            ->with('product')
            ->take(5)
            ->get();

        // Handle export requests
        if ($request->has('export')) {
            switch ($request->export) {
                case 'pdf':
                    return $this->exportPDF($date, $sales, $totalSales, $paymentMethods, $topProducts);
                case 'word':
                    return $this->exportWord($date, $sales, $totalSales, $paymentMethods, $topProducts);
            }
        }

        return view('reports.daily', compact('sales', 'totalSales', 'paymentMethods', 'topProducts', 'date'));
    }

    private function exportPDF($date, $sales, $totalSales, $paymentMethods, $topProducts)
    {
        // Générer la vue HTML pour le PDF
        $html = view('reports.export.pdf', compact('date', 'sales', 'totalSales', 'paymentMethods', 'topProducts'))->render();

        // Créer le PDF
        $pdf = app()->make('dompdf.wrapper');
        $pdf->loadHTML($html);
        
        // Retourner le PDF en téléchargement
        return $pdf->download('rapport-' . $date->format('Y-m-d') . '.pdf');
    }

    private function exportWord($date, $sales, $totalSales, $paymentMethods, $topProducts)
    {
        // Créer un nouveau document Word
        $phpWord = new \PhpOffice\PhpWord\PhpWord();
        
        // Ajouter une section
        $section = $phpWord->addSection();
        
        // Ajouter le titre
        $section->addText('Rapport journalier - ' . $date->format('d/m/Y'), ['bold' => true, 'size' => 16]);
        $section->addTextBreak();
        
        // Ajouter les statistiques
        $section->addText('Total des ventes: ' . number_format($totalSales, 2) . ' FCFA');
        $section->addText('Nombre de ventes: ' . $sales->count());
        $section->addTextBreak();
        
        // Ajouter un tableau des ventes
        $table = $section->addTable();
        $table->addRow();
        $table->addCell(1500)->addText('Heure');
        $table->addCell(2000)->addText('Caissier');
        $table->addCell(2000)->addText('Montant');
        $table->addCell(2000)->addText('Paiement');
        
        foreach ($sales as $sale) {
            $table->addRow();
            $table->addCell(1500)->addText($sale->created_at->format('H:i'));
            $table->addCell(2000)->addText($sale->user->name);
            $table->addCell(2000)->addText(number_format($sale->total_amount, 2) . ' FCFA');
            $table->addCell(2000)->addText($sale->payment_method);
        }
        
        // Créer le fichier Word
        $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $filename = 'rapport-' . $date->format('Y-m-d') . '.docx';
        $tempFile = storage_path('app/public/' . $filename);
        $writer->save($tempFile);
        
        return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
    }
}
