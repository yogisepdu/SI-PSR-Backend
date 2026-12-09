<?php

namespace App\Http\Controllers;

use App\Models\Land;
use Barryvdh\DomPDF\Facade\Pdf;

class LandExportController extends Controller
{
    public function pdf()
    {
        $lands = Land::query()
            ->with('farmer')
            ->orderBy('field_number')
            ->get();

        $totalLands = $lands->count();

        $totalArea = $lands->sum('area');

        $pdf = Pdf::loadView('exports.lands.pdf', [
            'lands' => $lands,
            'totalLands' => $totalLands,
            'totalArea' => $totalArea,
            'printedAt' => now(),
        ])
            ->setPaper('a4', 'landscape');

        return $pdf->download('Data-Lahan.pdf');
    }
}
