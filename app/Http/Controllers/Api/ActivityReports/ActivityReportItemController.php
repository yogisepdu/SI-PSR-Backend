<?php

namespace App\Http\Controllers\Api\ActivityReports;

use App\Http\Controllers\Controller;
use App\Models\ActivityReport;
use App\Services\ActivityBudgetService;
use App\Services\ActivityReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ActivityReportItemController extends Controller
{
    /**
     * Menambahkan satu rincian kegiatan ke laporan Draft atau Rejected.
     */
    public function store(
        Request $request,
        string $uuid,
        ActivityReportService $activityReportService,
        ActivityBudgetService $activityBudgetService
    ): JsonResponse {
        $user = $request->user();

        if (! $user->is_active || ! $user->hasRole('petugas')) {
            return response()->json([
                'success' => false,
                'message' => 'Akun tidak memiliki akses untuk menambahkan rincian laporan.',
            ], 403);
        }

        $validated = $request->validate([
            'activity_id' => ['required', 'integer', 'exists:activities,id'],
            'volume' => ['required', 'numeric', 'gt:0', 'decimal:0,4'],
            'notes' => ['nullable', 'string'],
        ]);

        try {
            $item = DB::transaction(function () use (
                $uuid,
                $user,
                $validated,
                $activityReportService,
                $activityBudgetService
            ) {
                // Kunci laporan agar status tidak berubah saat rincian ditambahkan.
                $report = ActivityReport::query()
                    ->where('uuid', $uuid)
                    ->where('user_id', $user->id)
                    ->lockForUpdate()
                    ->first();

                if (! $report) {
                    throw ValidationException::withMessages([
                        'report' => 'Laporan tidak ditemukan atau bukan milik Petugas yang sedang login.',
                    ]);
                }

                // Rincian hanya boleh ditambahkan pada Draft atau Rejected.
                if (! in_array($report->status, ['draft', 'rejected'], true)) {
                    throw ValidationException::withMessages([
                        'status' => 'Rincian hanya dapat ditambahkan pada laporan berstatus Draft atau Rejected.',
                    ]);
                }

                // Pastikan kegiatan aktif dan berasal dari tahapan laporan.
                $activityReportService->validateActivities(
                    (int) $report->activity_stage_id,
                    [(int) $validated['activity_id']]
                );

                // Ambil kelompok tani dari petani pada penugasan laporan.
                $report->loadMissing('assignment.farmer.farmerGroup');

                $farmerGroupId = $report->assignment
                    ->farmer
                    ->farmer_group_id;

                // Ambil paket anggaran kelompok tani dan tahapan laporan.
                // Pemeriksaan kecukupan volume tetap dilakukan saat Submit.
                $budget = $activityBudgetService->getBudget(
                    (int) $farmerGroupId,
                    (int) $report->activity_stage_id
                );

                $budgetItem = $budget->items
                    ->firstWhere('activity_id', (int) $validated['activity_id']);

                if (! $budgetItem) {
                    throw ValidationException::withMessages([
                        'activity_id' => 'Kegiatan ini belum terdaftar dalam anggaran kelompok tani untuk tahapan tersebut.',
                    ]);
                }

                // Unit diambil dari anggaran agar konsisten dengan satuan anggaran.
                $item = $report->items()->create([
                    'activity_id' => $validated['activity_id'],
                    'volume' => $validated['volume'],
                    'unit' => $budgetItem->unit,
                    'notes' => $validated['notes'] ?? null,
                ]);

                return $item->load('activity');
            }, 5);
        } catch (RuntimeException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 409);
        }

        return response()->json([
            'success' => true,
            'message' => 'Rincian kegiatan berhasil ditambahkan.',
            'data' => [
                'id' => $item->id,
                'activity_id' => $item->activity_id,
                'activity' => [
                    'code' => $item->activity->code,
                    'name' => $item->activity->name,
                ],
                'volume' => $item->volume,
                'unit' => $item->unit,
                'notes' => $item->notes,
                'created_at' => $item->created_at,
            ],
        ], 201);
    }
}
