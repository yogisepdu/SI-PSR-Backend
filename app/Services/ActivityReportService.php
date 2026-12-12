<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\ActivityReport;
use App\Models\Assignment;
use App\Models\Farmer;
use App\Models\Land;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ActivityReportService
{
    /**
     * Memastikan petugas memiliki akses kepada petani dan lahan.
     */
    public function validateAssignment(
        int $userId,
        int $assignmentId,
        int $landId
    ): Assignment {
        $assignment = Assignment::query()
            ->whereKey($assignmentId)
            ->where('user_id', $userId)
            ->where('is_active', true)
            ->first();

        if (! $assignment) {
            throw ValidationException::withMessages([
                'assignment_id' => 'Penugasan tidak ditemukan atau sudah tidak aktif.',
            ]);
        }

        $land = Land::query()
            ->whereKey($landId)
            ->where('farmer_id', $assignment->farmer_id)
            ->first();

        if (! $land) {
            throw ValidationException::withMessages([
                'land_id' => 'Bidang lahan tidak termasuk dalam petani yang ditugaskan.',
            ]);
        }

        return $assignment;
    }

    /**
     * Memastikan seluruh kegiatan berasal dari tahapan yang dipilih.
     */
    public function validateActivities(
        int $activityStageId,
        array $activityIds
    ): void {
        if (empty($activityIds)) {
            throw ValidationException::withMessages([
                'items' => 'Laporan harus memiliki minimal satu kegiatan.',
            ]);
        }

        $activities = Activity::query()
            ->whereIn('id', array_unique($activityIds))
            ->where('is_active', true)
            ->whereHas(
                'workCategory',
                fn($query) => $query
                    ->where('activity_stage_id', $activityStageId)
                    ->where('is_active', true)
            )
            ->count();

        if ($activities !== count(array_unique($activityIds))) {
            throw ValidationException::withMessages([
                'items' => 'Terdapat kegiatan yang tidak aktif atau tidak sesuai dengan tahapan yang dipilih.',
            ]);
        }
    }
}
