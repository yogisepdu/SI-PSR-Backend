<?php

namespace App\Http\Controllers\Api\Budgets;

use App\Http\Controllers\Controller;
use App\Models\ActivityStage;
use App\Models\Assignment;
use App\Services\ActivityBudgetService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class ActivityBudgetController extends Controller
{
    public function show(
        Request $request,
        int $assignmentId,
        int $activityStageId,
        ActivityBudgetService $budgetService
    ): JsonResponse {
        $user = $request->user();

        // Pastikan akun adalah Petugas yang aktif.
        if (! $user || ! $user->is_active || ! $user->hasRole('petugas')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk melihat anggaran.',
            ], 403);
        }

        // Ambil penugasan milik Petugas yang sedang login.
        $assignment = Assignment::query()
            ->with('farmer.farmerGroup')
            ->where('id', $assignmentId)
            ->where('user_id', $user->id)
            ->where('is_active', true)
            ->first();

        if (! $assignment || ! $assignment->farmer) {
            return response()->json([
                'success' => false,
                'message' => 'Penugasan tidak ditemukan atau sudah tidak aktif.',
            ], 404);
        }

        $farmerGroup = $assignment->farmer->farmerGroup;

        if (! $farmerGroup) {
            return response()->json([
                'success' => false,
                'message' => 'Kelompok Tani dari petani tidak ditemukan.',
            ], 404);
        }

        // Pastikan tahapan kegiatan masih aktif.
        $activityStage = ActivityStage::query()
            ->where('id', $activityStageId)
            ->where('is_active', true)
            ->first();

        if (! $activityStage) {
            return response()->json([
                'success' => false,
                'message' => 'Tahapan kegiatan tidak ditemukan atau tidak aktif.',
            ], 404);
        }

        try {
            // Ambil paket anggaran berdasarkan kelompok tani dan tahapan.
            $budget = $budgetService->getBudget(
                (int) $farmerGroup->id,
                (int) $activityStage->id
            );

            // Hitung penggunaan, realisasi, dan sisa anggaran.
            $items = $budgetService->getBudgetSummary(
                (int) $farmerGroup->id,
                (int) $activityStage->id
            );

            return response()->json([
                'success' => true,
                'message' => 'Data anggaran kegiatan berhasil diambil.',
                'data' => [
                    'farmer_group' => [
                        'id' => $farmerGroup->id,
                        'name' => $farmerGroup->name,
                    ],
                    'activity_stage' => [
                        'id' => $activityStage->id,
                        'stage_number' => $activityStage->stage_number,
                        'code' => $activityStage->code,
                        'name' => $activityStage->name,
                    ],
                    'budget' => [
                        'id' => $budget->id,
                        'area_snapshot' => (float) $budget->area_snapshot,
                        'notes' => $budget->notes,
                    ],
                    'items' => $items->values(),
                ],
            ]);
        } catch (RuntimeException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 409);
        }
    }
}
