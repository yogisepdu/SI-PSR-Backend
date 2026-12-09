<?php

namespace App\Http\Controllers;

use App\Models\ActivityBudget;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ActivityBudgetExcelExport;

class ActivityBudgetExportController extends Controller
{
    /**
     * Mengambil data anggaran beserta rincian kegiatan.
     */
    private function getBudgetData(ActivityBudget $activityBudget): array
    {
        $activityBudget->load([
            'farmerGroup',
            'activityStage',
            'items.activity.workCategory',
        ]);

        $items = $activityBudget->items
            ->sortBy(
                fn($item) =>
                sprintf(
                    '%05d-%05d-%05d',
                    $item->activity->workCategory->sort_order ?? 0,
                    $item->activity->sort_order ?? 0,
                    $item->id
                )
            )
            ->values();

        $categories = $items
            ->groupBy(fn($item) => $item->activity->work_category_id)
            ->map(function (Collection $categoryItems) {
                $category = $categoryItems->first()->activity->workCategory;

                return [
                    'code' => $category->code,
                    'name' => $category->name,
                    'items' => $categoryItems,
                    'subtotal' => $categoryItems->sum('amount'),
                ];
            })
            ->values();

        $total = $items->sum('amount');
        $area = (float) $activityBudget->area_snapshot;

        return [
            'budget' => $activityBudget,
            'categories' => $categories,
            'total' => $total,
            'area' => $area,
            'costPerHa' => $area > 0 ? round($total / $area) : 0,
            'itemCount' => $items->count(),
        ];
    }

    /**
     * Download RAB dalam format PDF.
     */
    public function pdf(ActivityBudget $activityBudget)
    {
        $data = $this->getBudgetData($activityBudget);

        $stageCode = $activityBudget->activityStage->code;

        $pdf = Pdf::loadView(
            'exports.activity-budgets.pdf',
            $data
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'RAB-' . $stageCode . '.pdf'
        );
    }

    /**
     * Download RAB dalam format Excel.
     */
    public function excel(ActivityBudget $activityBudget)
    {
        return Excel::download(
            new ActivityBudgetExcelExport($activityBudget),
            'RAB-' . $activityBudget->activityStage->code . '.xlsx'
        );
    }
}
