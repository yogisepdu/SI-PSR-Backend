<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;

class FarmerExportController extends Controller
{
    public function export()
    {
        // Ambil petani yang memiliki lahan aktif.
        $farmers = Farmer::query()
            ->with([
                'lands' => function ($query) {
                    $query->orderBy('field_number');
                },
            ])
            ->whereHas('lands')
            ->orderBy('name')
            ->get();

        // Ubah data menjadi satu baris untuk setiap bidang lahan.
        $rows = $farmers->flatMap(function (Farmer $farmer) {
            return $farmer->lands->map(function ($land) use ($farmer) {
                return [
                    'name' => $farmer->name,
                    'farmer_address' => $farmer->address,
                    'land_address' => $land->address,
                    'nik' => $farmer->nik,
                    'family_card_number' => $farmer->family_card_number,
                    'area' => (float) $land->area,
                ];
            });
        })->values();

        $totalArea = $rows->sum('area');

        $pdf = Pdf::loadView('exports.farmers', [
            'rows' => $rows,
            'totalArea' => $totalArea,
            'printedAt' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('data-petani-psr.pdf');
    }
}
