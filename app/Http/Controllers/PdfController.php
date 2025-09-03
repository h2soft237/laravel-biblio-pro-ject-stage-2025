<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Gate;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    public function generateReportPdf(Request $request)
    {
        Gate::authorize('manage reports');

        $reportType = $request->input('reportType');
        $startDate = $request->input('startDate');
        $endDate = $request->input('endDate');

        $query = Borrowing::query();

        if ($startDate) {
            $query->whereDate('borrowed_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('borrowed_at', '<=', $endDate);
        }

        $data = collect();
        $title = "Rapport de la bibliothèque";

        if ($reportType === 'borrowed') {
            $data = $query->with(['book', 'user'])
                ->orderBy('borrowed_at', 'desc')
                ->get();
            $title = "Rapport des livres empruntés";
        } elseif ($reportType === 'popular') {
            $data = $query->selectRaw('book_id, count(*) as total')
                ->groupBy('book_id')
                ->orderBy('total', 'desc')
                ->with('book')
                ->limit(10)
                ->get();
            $title = "Rapport des livres les plus populaires";
        } elseif ($reportType === 'overdue') {
            $data = $query->with(['book', 'user'])
                ->whereNull('returned_at')
                ->where('borrowed_at', '<', Carbon::now()->subDays(21))
                ->orderBy('borrowed_at', 'asc')
                ->get();
            $title = "Rapport des livres en retard";
        }

        $pdf = Pdf::loadView('reports.pdf', compact('data', 'reportType', 'title'));
        return $pdf->download('rapport_' . $reportType . '.pdf');
    }
    
}
