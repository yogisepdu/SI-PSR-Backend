<?php

namespace App\Http\Controllers\Api\ActivityReports;

use App\Http\Controllers\Controller;
use App\Models\ActivityReport;
use App\Models\ActivityStage;
use App\Services\ActivityReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Services\ActivityBudgetService;
use RuntimeException;

class ActivityReportController extends Controller
{
    /**
     * Membuat laporan kegiatan dengan status Draft.
     */
    public function store(
        Request $request,
        ActivityReportService $activityReportService
    ): JsonResponse {
        $user = $request->user();

        // Pastikan akun aktif dan memiliki role Petugas.
        if (!$user->is_active || !$user->hasRole('petugas')) {
            return response()->json([
                'success' => false,
                'message' => 'Akun tidak memiliki akses untuk membuat laporan.',
            ], 403);
        }

        // Validasi input dari Android.
        $validated = $request->validate([
            'assignment_id' => ['required', 'integer'],
            'land_id' => ['required', 'integer'],
            'activity_stage_id' => ['required', 'integer'],
            'report_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        // Pastikan penugasan aktif milik Petugas dan lahan sesuai.
        $assignment = $activityReportService->validateAssignment(
            (int) $user->id,
            (int) $validated['assignment_id'],
            (int) $validated['land_id']
        );

        // Pastikan tahapan kegiatan tersedia dan masih aktif.
        $activityStage = ActivityStage::query()
            ->whereKey($validated['activity_stage_id'])
            ->where('is_active', true)
            ->first();

        if (!$activityStage) {
            return response()->json([
                'success' => false,
                'message' => 'Tahapan kegiatan tidak ditemukan atau sudah tidak aktif.',
            ], 404);
        }

        // Buat laporan Draft. Belum ada penggunaan anggaran pada tahap ini.
        $report = DB::transaction(function () use ($user, $assignment, $validated, $activityStage) {
            return ActivityReport::query()->create([
                'assignment_id' => $assignment->id,
                'user_id' => $user->id,
                'land_id' => $validated['land_id'],
                'activity_stage_id' => $activityStage->id,
                'report_date' => $validated['report_date'],
                'status' => 'draft',
                'notes' => $validated['notes'] ?? null,
                'submitted_at' => null,
                'reviewed_by' => null,
                'reviewed_at' => null,
                'review_notes' => null,
            ]);
        });

        $report->load([
            'assignment.farmer.farmerGroup',
            'land',
            'activityStage',
            'items',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Laporan Draft berhasil dibuat.',
            'data' => [
                'id' => $report->id,
                'uuid' => $report->uuid,
                'status' => $report->status,
                'report_date' => $report->report_date?->format('Y-m-d'),
                'notes' => $report->notes,
                'assignment' => [
                    'id' => $report->assignment->id,
                ],
                'farmer' => [
                    'id' => $report->assignment->farmer->id,
                    'name' => $report->assignment->farmer->name,
                    'farmer_group' => [
                        'id' => $report->assignment->farmer->farmerGroup->id,
                        'name' => $report->assignment->farmer->farmerGroup->name,
                    ],
                ],
                'land' => [
                    'id' => $report->land->id,
                    'field_number' => $report->land->field_number,
                    'area' => $report->land->area,
                ],
                'activity_stage' => [
                    'id' => $report->activityStage->id,
                    'code' => $report->activityStage->code,
                    'name' => $report->activityStage->name,
                ],
                'items' => [],
                'created_at' => $report->created_at,
            ],
        ], 201);
    }

    /**
     * Menampilkan daftar laporan milik Petugas yang sedang login.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user->is_active || ! $user->hasRole('petugas')) {
            return response()->json([
                'success' => false,
                'message' => 'Akun tidak memiliki akses untuk melihat laporan.',
            ], 403);
        }

        $validated = $request->validate([
            'status' => [
                'nullable',
                'in:draft,submitted,approved,rejected',
            ],
            'per_page' => [
                'nullable',
                'integer',
                'min:1',
                'max:50',
            ],
            'page' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ]);

        $query = ActivityReport::query()
            ->where('user_id', $user->id)
            ->with([
                'assignment.farmer.farmerGroup',
                'land',
                'activityStage',
            ])
            ->withCount('items');

        if (! empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        $reports = $query
            ->orderByDesc('report_date')
            ->orderByDesc('id')
            ->paginate($validated['per_page'] ?? 10);

        $data = $reports->getCollection()->map(function ($report) {
            return [
                'id' => $report->id,
                'uuid' => $report->uuid,
                'status' => $report->status,
                'report_date' => $report->report_date?->format('Y-m-d'),
                'notes' => $report->notes,

                'farmer' => [
                    'id' => $report->assignment->farmer->id,
                    'name' => $report->assignment->farmer->name,
                    'farmer_group' => [
                        'id' => $report->assignment->farmer->farmerGroup->id,
                        'name' => $report->assignment->farmer->farmerGroup->name,
                    ],
                ],

                'land' => [
                    'id' => $report->land->id,
                    'field_number' => $report->land->field_number,
                    'area' => $report->land->area,
                ],

                'activity_stage' => [
                    'id' => $report->activityStage->id,
                    'code' => $report->activityStage->code,
                    'name' => $report->activityStage->name,
                ],

                'total_items' => $report->items_count,
                'submitted_at' => $report->submitted_at,
                'created_at' => $report->created_at,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Daftar laporan berhasil diambil.',
            'data' => $data,
            'pagination' => [
                'current_page' => $reports->currentPage(),
                'per_page' => $reports->perPage(),
                'total' => $reports->total(),
                'last_page' => $reports->lastPage(),
                'from' => $reports->firstItem(),
                'to' => $reports->lastItem(),
                'has_more_pages' => $reports->hasMorePages(),
            ],
        ]);
    }

    /**
     * Menampilkan detail laporan beserta seluruh rincian kegiatannya.
     */
    public function show(
        Request $request,
        string $uuid
    ): JsonResponse {
        $user = $request->user();

        if (! $user->is_active || ! $user->hasRole('petugas')) {
            return response()->json([
                'success' => false,
                'message' => 'Akun tidak memiliki akses untuk melihat laporan.',
            ], 403);
        }

        $report = ActivityReport::query()
            ->where('uuid', $uuid)
            ->where('user_id', $user->id)
            ->with([
                'assignment.farmer.farmerGroup',
                'land',
                'activityStage',
                'items.activity',
            ])
            ->first();

        if (! $report) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail laporan berhasil diambil.',
            'data' => [
                'id' => $report->id,
                'uuid' => $report->uuid,
                'status' => $report->status,
                'report_date' => $report->report_date?->format('Y-m-d'),
                'notes' => $report->notes,

                'assignment' => [
                    'id' => $report->assignment->id,
                ],

                'farmer' => [
                    'id' => $report->assignment->farmer->id,
                    'name' => $report->assignment->farmer->name,
                    'farmer_group' => [
                        'id' => $report->assignment->farmer->farmerGroup->id,
                        'name' => $report->assignment->farmer->farmerGroup->name,
                    ],
                ],

                'land' => [
                    'id' => $report->land->id,
                    'field_number' => $report->land->field_number,
                    'area' => $report->land->area,
                ],

                'activity_stage' => [
                    'id' => $report->activityStage->id,
                    'code' => $report->activityStage->code,
                    'name' => $report->activityStage->name,
                ],

                'items' => $report->items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'activity_id' => $item->activity_id,
                        'activity' => [
                            'code' => $item->activity->code,
                            'name' => $item->activity->name,
                        ],
                        'volume' => $item->volume,
                        'unit' => $item->unit,
                        'notes' => $item->notes,
                    ];
                })->values(),

                'submitted_at' => $report->submitted_at,
                'reviewed_at' => $report->reviewed_at,
                'review_notes' => $report->review_notes,
                'created_at' => $report->created_at,
                'updated_at' => $report->updated_at,
            ],
        ]);
    }


    /**
     * Mengirim laporan untuk proses pemeriksaan.
     */
    public function submit(
        Request $request,
        string $uuid,
        ActivityBudgetService $activityBudgetService,
        ActivityReportService $activityReportService
    ): JsonResponse {
        $user = $request->user();

        // Pastikan akun aktif dan memiliki role Petugas.
        if (! $user->is_active || ! $user->hasRole('petugas')) {
            return response()->json([
                'success' => false,
                'message' => 'Akun tidak memiliki akses untuk mengirim laporan.',
            ], 403);
        }

        // Ambil laporan berdasarkan UUID dan pemiliknya.
        $report = ActivityReport::query()
            ->where('uuid', $uuid)
            ->where('user_id', $user->id)
            ->with('items')
            ->first();

        if (! $report) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan.',
            ], 404);
        }

        // Validasi ulang kegiatan sebelum proses Submit.
        // Ini mencegah kegiatan yang sudah dinonaktifkan atau
        // tidak lagi sesuai tahapan ikut dikirim.
        $activityReportService->validateActivities(
            (int) $report->activity_stage_id,
            $report->items->pluck('activity_id')->map(
                fn($id) => (int) $id
            )->unique()->values()->all()
        );

        try {
            // Validasi anggaran dan perubahan status dilakukan
            // oleh ActivityBudgetService dalam transaksi database.
            $submittedReport = $activityBudgetService->submitReport($report);
        } catch (RuntimeException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 409);
        }

        $submittedReport->load([
            'assignment.farmer.farmerGroup',
            'land',
            'activityStage',
            'items.activity',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Laporan berhasil dikirim untuk pemeriksaan.',
            'data' => [
                'id' => $submittedReport->id,
                'uuid' => $submittedReport->uuid,
                'status' => $submittedReport->status,
                'report_date' => $submittedReport->report_date?->format('Y-m-d'),
                'notes' => $submittedReport->notes,

                'farmer' => [
                    'id' => $submittedReport->assignment->farmer->id,
                    'name' => $submittedReport->assignment->farmer->name,
                    'farmer_group' => [
                        'id' => $submittedReport->assignment->farmer->farmerGroup->id,
                        'name' => $submittedReport->assignment->farmer->farmerGroup->name,
                    ],
                ],

                'land' => [
                    'id' => $submittedReport->land->id,
                    'field_number' => $submittedReport->land->field_number,
                    'area' => $submittedReport->land->area,
                ],

                'activity_stage' => [
                    'id' => $submittedReport->activityStage->id,
                    'code' => $submittedReport->activityStage->code,
                    'name' => $submittedReport->activityStage->name,
                ],

                'items' => $submittedReport->items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'activity_id' => $item->activity_id,
                        'activity' => [
                            'code' => $item->activity->code,
                            'name' => $item->activity->name,
                        ],
                        'volume' => $item->volume,
                        'unit' => $item->unit,
                        'notes' => $item->notes,
                    ];
                })->values(),

                'submitted_at' => $submittedReport->submitted_at,
            ],
        ]);
    }
}
