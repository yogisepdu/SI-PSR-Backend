<?php

namespace App\Services;

use App\Models\ActivityBudget;
use App\Models\ActivityBudgetItem;
use App\Models\ActivityReport;
use App\Models\ActivityReportItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ActivityBudgetService
{
    /**
     * Mengambil anggaran berdasarkan Kelompok Tani dan Tahapan Kegiatan.
     */
    public function getBudget(
        int $farmerGroupId,
        int $activityStageId
    ): ActivityBudget {
        $budgets = ActivityBudget::query()
            ->with(['farmerGroup', 'activityStage', 'items.activity'])
            ->where('farmer_group_id', $farmerGroupId)
            ->where('activity_stage_id', $activityStageId)
            ->get();

        if ($budgets->isEmpty()) {
            throw ValidationException::withMessages([
                'budget' => 'Anggaran untuk Kelompok Tani dan tahapan kegiatan ini belum tersedia.',
            ]);
        }

        if ($budgets->count() > 1) {
            throw new RuntimeException(
                'Ditemukan lebih dari satu paket anggaran untuk Kelompok Tani dan tahapan yang sama.'
            );
        }

        return $budgets->first();
    }

    /**
     * Menghitung realisasi dan sisa volume seluruh rincian anggaran.
     *
     * Status submitted dan approved menggunakan anggaran.
     * Status draft dan rejected tidak menggunakan anggaran.
     */

    public function getBudgetSummary(
        int $farmerGroupId,
        int $activityStageId
    ): Collection {
        $budget = $this->getBudget(
            $farmerGroupId,
            $activityStageId
        );

        $usage = $this->getUsageByActivity(
            $farmerGroupId,
            $activityStageId
        );

        return $budget->items->map(function (ActivityBudgetItem $item) use ($usage) {
            $activityUsage = $usage->get($item->activity_id, [
                'approved' => 0,
                'submitted' => 0,
            ]);

            $initialVolume = round((float) $item->volume, 4);
            $approvedVolume = round((float) $activityUsage['approved'], 4);
            $submittedVolume = round((float) $activityUsage['submitted'], 4);

            $remainingVolume = max(
                0,
                round(
                    $initialVolume - $approvedVolume - $submittedVolume,
                    4
                )
            );

            $unitPrice = round((float) $item->unit_price, 2);

            // Semua nilai anggaran dihitung dari volume x harga satuan.
            $initialAmount = round($initialVolume * $unitPrice, 2);

            $approvedAmount = round(
                $approvedVolume * $unitPrice,
                2
            );

            $remainingAmount = round(
                $remainingVolume * $unitPrice,
                2
            );

            $progress = $initialVolume > 0
                ? round(($approvedVolume / $initialVolume) * 100, 2)
                : 0;

            return [
                'activity_budget_item_id' => $item->id,
                'activity_id' => $item->activity_id,
                'activity_code' => $item->activity?->code,
                'activity_name' => $item->activity?->name,
                'unit' => $item->unit,

                'initial_volume' => $initialVolume,
                'approved_volume' => $approvedVolume,
                'submitted_volume' => $submittedVolume,
                'remaining_volume' => $remainingVolume,

                'progress_percentage' => min(100, $progress),

                'unit_price' => $unitPrice,
                'initial_amount' => $initialAmount,
                'approved_amount' => $approvedAmount,
                'remaining_amount' => $remainingAmount,
            ];
        });
    }

    /**
     * Mengirim laporan dan memvalidasi ketersediaan anggaran.
     *
     * Seluruh proses menggunakan transaksi dan mengunci paket anggaran
     * agar beberapa Petugas tidak menggunakan sisa volume yang sama.
     */
    public function submitReport(ActivityReport $report): ActivityReport
    {
        return DB::transaction(function () use ($report) {
            $report = ActivityReport::query()
                ->with(['assignment.farmer', 'items'])
                ->lockForUpdate()
                ->findOrFail($report->id);

            if (! in_array($report->status, ['draft', 'rejected'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Hanya laporan Draft atau Ditolak yang dapat dikirim.',
                ]);
            }

            if (! $report->assignment || ! $report->assignment->farmer) {
                throw ValidationException::withMessages([
                    'assignment_id' => 'Data penugasan atau petani tidak ditemukan.',
                ]);
            }

            if ($report->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'items' => 'Laporan harus memiliki minimal satu rincian kegiatan.',
                ]);
            }

            $farmerGroupId = (int) $report->assignment->farmer->farmer_group_id;
            $activityStageId = (int) $report->activity_stage_id;

            // Kunci paket anggaran sebagai pengaman pengiriman bersamaan.
            $budgets = ActivityBudget::query()
                ->where('farmer_group_id', $farmerGroupId)
                ->where('activity_stage_id', $activityStageId)
                ->lockForUpdate()
                ->get();

            if ($budgets->isEmpty()) {
                throw ValidationException::withMessages([
                    'budget' => 'Anggaran untuk Kelompok Tani dan tahapan ini belum tersedia.',
                ]);
            }

            if ($budgets->count() > 1) {
                throw new RuntimeException(
                    'Terdapat paket anggaran ganda untuk Kelompok Tani dan tahapan yang sama.'
                );
            }

            $budget = $budgets->first();

            $budgetItems = ActivityBudgetItem::query()
                ->where('activity_budget_id', $budget->id)
                ->get()
                ->keyBy('activity_id');

            // Gabungkan volume apabila satu kegiatan muncul lebih dari sekali.
            $requestedVolumes = $report->items
                ->groupBy('activity_id')
                ->map(fn(Collection $items) => round(
                    (float) $items->sum('volume'),
                    4
                ));

            // Hitung penggunaan dari laporan lain yang sudah submitted/approved.
            $existingUsage = $this->getUsageByActivity(
                $farmerGroupId,
                $activityStageId,
                $report->id
            );

            foreach ($requestedVolumes as $activityId => $requestedVolume) {
                $budgetItem = $budgetItems->get($activityId);

                if (! $budgetItem) {
                    throw ValidationException::withMessages([
                        'items' => 'Terdapat jenis kegiatan yang tidak terdaftar dalam anggaran Kelompok Tani ini.',
                    ]);
                }

                $initialVolume = round((float) $budgetItem->volume, 4);

                $usage = $existingUsage->get($activityId, [
                    'approved' => 0,
                    'submitted' => 0,
                ]);

                $usedVolume = round(
                    (float) $usage['approved'] + (float) $usage['submitted'],
                    4
                );

                $remainingVolume = round(
                    $initialVolume - $usedVolume,
                    4
                );

                if ($requestedVolume <= 0) {
                    throw ValidationException::withMessages([
                        'items' => 'Volume kegiatan harus lebih besar dari nol.',
                    ]);
                }

                if (round($requestedVolume + $usedVolume, 4) > $initialVolume) {
                    $activityName = $budgetItem->activity?->name
                        ?? 'Kegiatan #' . $activityId;

                    throw ValidationException::withMessages([
                        'items' => sprintf(
                            'Anggaran kegiatan "%s" tidak mencukupi. Sisa volume tersedia: %s %s. Volume yang dikirim: %s %s.',
                            $activityName,
                            number_format($remainingVolume, 4, ',', '.'),
                            $budgetItem->unit ?? '',
                            number_format($requestedVolume, 4, ',', '.'),
                            $budgetItem->unit ?? ''
                        ),
                    ]);
                }
            }

            $report->update([
                'status' => 'submitted',
                'submitted_at' => now(),
                'reviewed_by' => null,
                'reviewed_at' => null,
                'review_notes' => null,
            ]);

            return $report->fresh([
                'assignment.farmer',
                'items.activity',
            ]);
        }, 5);
    }

    /**
     * Menyetujui laporan yang sudah dikirim.
     *
     * Perpindahan submitted menjadi approved tidak menambah penggunaan
     * anggaran karena volumenya hanya berpindah kategori.
     */
    public function approveReport(
        ActivityReport $report,
        int $reviewerId
    ): ActivityReport {
        return DB::transaction(function () use ($report, $reviewerId) {
            $report = ActivityReport::query()
                ->with('assignment.farmer')
                ->lockForUpdate()
                ->findOrFail($report->id);

            if ($report->status !== 'submitted') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya laporan yang menunggu pemeriksaan yang dapat disetujui.',
                ]);
            }

            $this->lockReportBudget($report);

            $report->update([
                'status' => 'approved',
                'reviewed_by' => $reviewerId,
                'reviewed_at' => now(),
                'review_notes' => null,
            ]);

            return $report->fresh();
        }, 5);
    }

    /**
     * Menolak laporan yang sudah dikirim.
     *
     * Setelah ditolak, volumenya tidak lagi mengurangi sisa anggaran.
     */
    public function rejectReport(
        ActivityReport $report,
        int $reviewerId,
        string $reason
    ): ActivityReport {
        $reason = trim($reason);

        if ($reason === '') {
            throw ValidationException::withMessages([
                'review_notes' => 'Alasan penolakan wajib diisi.',
            ]);
        }

        return DB::transaction(function () use ($report, $reviewerId, $reason) {
            $report = ActivityReport::query()
                ->with('assignment.farmer')
                ->lockForUpdate()
                ->findOrFail($report->id);

            if ($report->status !== 'submitted') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya laporan yang menunggu pemeriksaan yang dapat ditolak.',
                ]);
            }

            $this->lockReportBudget($report);

            $report->update([
                'status' => 'rejected',
                'reviewed_by' => $reviewerId,
                'reviewed_at' => now(),
                'review_notes' => $reason,
            ]);

            return $report->fresh();
        }, 5);
    }

    /**
     * Mengunci paket anggaran milik laporan.
     *
     * Semua proses pengiriman, persetujuan, dan penolakan harus
     * mengunci baris anggaran yang sama.
     */
    private function lockReportBudget(ActivityReport $report): ActivityBudget
    {
        $farmerGroupId = $report->assignment?->farmer?->farmer_group_id;

        if (! $farmerGroupId) {
            throw ValidationException::withMessages([
                'assignment_id' => 'Kelompok Tani dari laporan tidak ditemukan.',
            ]);
        }

        $budgets = ActivityBudget::query()
            ->where('farmer_group_id', $farmerGroupId)
            ->where('activity_stage_id', $report->activity_stage_id)
            ->lockForUpdate()
            ->get();

        if ($budgets->count() !== 1) {
            throw ValidationException::withMessages([
                'budget' => 'Paket anggaran tidak ditemukan atau terdapat data anggaran ganda.',
            ]);
        }

        return $budgets->first();
    }


    /**
     * Mengambil total volume berdasarkan jenis kegiatan dan status laporan.
     *
     * Laporan dengan ID yang sedang diproses dapat dikecualikan.
     */
    private function getUsageByActivity(
        int $farmerGroupId,
        int $activityStageId,
        ?int $excludeReportId = null
    ): Collection {
        $query = ActivityReportItem::query()
            ->join(
                'activity_reports',
                'activity_reports.id',
                '=',
                'activity_report_items.activity_report_id'
            )
            ->join(
                'assignments',
                'assignments.id',
                '=',
                'activity_reports.assignment_id'
            )
            ->join(
                'farmers',
                'farmers.id',
                '=',
                'assignments.farmer_id'
            )
            ->where('farmers.farmer_group_id', $farmerGroupId)
            ->where('activity_reports.activity_stage_id', $activityStageId)
            ->whereIn('activity_reports.status', ['submitted', 'approved']);

        if ($excludeReportId !== null) {
            $query->where('activity_reports.id', '!=', $excludeReportId);
        }

        $rows = $query
            ->selectRaw('
            activity_report_items.activity_id,
            activity_reports.status,
            SUM(activity_report_items.volume) AS total_volume
        ')
            ->groupBy(
                'activity_report_items.activity_id',
                'activity_reports.status'
            )
            ->get();

        $usage = collect();

        foreach ($rows as $row) {
            $activityId = (int) $row->activity_id;

            // Ambil data penggunaan yang sudah ada.
            $activityUsage = $usage->get($activityId, [
                'approved' => 0,
                'submitted' => 0,
            ]);

            // Perbarui volume berdasarkan status laporan.
            $activityUsage[$row->status] = round(
                (float) $row->total_volume,
                4
            );

            // Simpan kembali ke Collection.
            $usage->put($activityId, $activityUsage);
        }

        return $usage;
    }
}
