<?php

namespace App\Exports;

use App\Models\ActivityBudget;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ActivityBudgetExcelExport implements FromView, ShouldAutoSize, WithEvents
{
    public function __construct(
        protected ActivityBudget $budget
    ) {}

    public function view(): \Illuminate\Contracts\View\View
    {
        $budget = $this->budget->load([
            'farmerGroup',
            'activityStage',
            'items.activity.workCategory',
        ]);

        $items = $budget->items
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
        $area = (float) $budget->area_snapshot;

        return view('exports.activity-budgets.excel', [
            'budget' => $budget,
            'categories' => $categories,
            'total' => $total,
            'area' => $area,
            'costPerHa' => $area > 0 ? round($total / $area) : 0,
        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();

                $sheet->getStyle("A1:G{$lastRow}")->getFont()
                    ->setName('Arial')
                    ->setSize(10);

                $sheet->getPageSetup()
                    ->setOrientation(
                        \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
                    )
                    ->setPaperSize(
                        \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4
                    )
                    ->setFitToWidth(1)
                    ->setFitToHeight(0);

                $sheet->getPageSetup()->setFitToPage(true);

                $sheet->getPageMargins()
                    ->setTop(0.35)
                    ->setBottom(0.35)
                    ->setLeft(0.25)
                    ->setRight(0.25);

                $sheet->freezePane('A9');

                $sheet->getStyle('A6:G8')->getAlignment()
                    ->setHorizontal('center')
                    ->setVertical('center')
                    ->setWrapText(true);

                $sheet->getStyle('A6:G8')->getFont()->setBold(true);

                $sheet->getStyle('A6:G8')->getFill()
                    ->setFillType(
                        \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID
                    )
                    ->getStartColor()->setARGB('FFE5E1D3');

                $sheet->getStyle("A6:G{$lastRow}")->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(
                        \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                    );

                $sheet->getStyle("F10:G{$lastRow}")
                    ->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');

                $sheet->getStyle("D10:D{$lastRow}")
                    ->getNumberFormat()
                    ->setFormatCode('#,##0.####');

                $sheet->getStyle("A1:G{$lastRow}")->getAlignment()
                    ->setVertical('center');

                $sheet->getColumnDimension('A')->setWidth(10);
                $sheet->getColumnDimension('B')->setWidth(48);
                $sheet->getColumnDimension('C')->setWidth(25);
                $sheet->getColumnDimension('D')->setWidth(16);
                $sheet->getColumnDimension('E')->setWidth(12);
                $sheet->getColumnDimension('F')->setWidth(19);
                $sheet->getColumnDimension('G')->setWidth(22);
            },
        ];
    }
}
