<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ActivityReportReviewController extends Controller
{
    /**
     * Memastikan pengguna adalah Admin atau Super Admin aktif.
     */
    private function authorizeReviewer(Request $request): ?JsonResponse
    {
        $user = $request->user();

        if (
            ! $user ||
            ! $user->is_active ||
            ! $user->hasAnyRole(['admin', 'super_admin'])
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk memeriksa laporan.',
            ], 403);
        }

        return null;
    }

    /**
     * Daftar laporan masuk.
     */
    public function index(Request $request): JsonResponse
    {
        if ($response = $this->authorizeReviewer($request)) {
            return $response;
        }

        $validated = $request->validate([
            'status' => [
                'nullable',
                'string',
                Rule::in(['submitted', 'approved', 'rejected']),
            ],
            'search' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $status = $validated['status'] ?? 'submitted';
        $search = $validated['search'] ?? null;
        $perPage = $validated['per_page'] ?? 10;

        $reports = ActivityReport::query()
            ->with([
                'assignment.farmer.farmerGroup',
                'user',
                'land',
                'activityStage',
            ])
            ->withCount('items')
            ->where('status', $status)
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('uuid', 'like', "%{$search}%")
                        ->orWhereHas('assignment.farmer', function ($farmerQuery) use ($search) {
                            $farmerQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('nik', 'like', "%{$search}%");
                        })
                        ->orWhereHas('assignment.farmer.farmerGroup', function ($groupQuery) use ($search) {
                            $groupQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('land', function ($landQuery) use ($search) {
                            $landQuery->where('field_number', 'like', "%{$search}%");
                        });
                });
            })
            ->orderByDesc('submitted_at')
            ->orderByDesc('id')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Daftar laporan berhasil diambil.',
            'data' => $reports->getCollection()->map(function ($report) {
                $farmer = $report->assignment?->farmer;

                return [
                    'id' => $report->id,
                    'uuid' => $report->uuid,
                    'status' => $report->status,
                    'report_date' => $report->report_date?->format('Y-m-d'),
                    'submitted_at' => $report->submitted_at,
                    'notes' => $report->notes,

                    'petugas' => [
                        'id' => $report->user?->id,
                        'name' => $report->user?->name,
                    ],

                    'farmer' => [
                        'id' => $farmer?->id,
                        'name' => $farmer?->name,
                        'farmer_group' => [
                            'id' => $farmer?->farmerGroup?->id,
                            'name' => $farmer?->farmerGroup?->name,
                        ],
                    ],

                    'land' => [
                        'id' => $report->land?->id,
                        'field_number' => $report->land?->field_number,
                        'area' => $report->land?->area,
                    ],

                    'activity_stage' => [
                        'id' => $report->activityStage?->id,
                        'code' => $report->activityStage?->code,
                        'name' => $report->activityStage?->name,
                    ],

                    'total_items' => $report->items_count,
                ];
            })->values(),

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
     * Detail laporan untuk pemeriksaan Admin.
     */
    public function show(Request $request, string $uuid): JsonResponse
    {
        if ($response = $this->authorizeReviewer($request)) {
            return $response;
        }

        $report = ActivityReport::query()
            ->with([
                'assignment.farmer.farmerGroup',
                'assignment.user',
                'user',
                'land',
                'activityStage',
                'items.activity',
                'items.photos',
                'reviewer',
            ])
            ->where('uuid', $uuid)
            ->whereIn('status', ['submitted', 'approved', 'rejected'])
            ->first();

        if (! $report) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan.',
            ], 404);
        }

        $farmer = $report->assignment?->farmer;

        return response()->json([
            'success' => true,
            'message' => 'Detail laporan berhasil diambil.',
            'data' => [
                'id' => $report->id,
                'uuid' => $report->uuid,
                'status' => $report->status,
                'report_date' => $report->report_date?->format('Y-m-d'),
                'notes' => $report->notes,
                'submitted_at' => $report->submitted_at,

                'petugas' => [
                    'id' => $report->user?->id,
                    'name' => $report->user?->name,
                    'email' => $report->user?->email,
                ],

                'farmer' => [
                    'id' => $farmer?->id,
                    'name' => $farmer?->name,
                    'nik' => $farmer?->nik,
                    'address' => $farmer?->address,
                    'farmer_group' => [
                        'id' => $farmer?->farmerGroup?->id,
                        'name' => $farmer?->farmerGroup?->name,
                    ],
                ],

                'land' => [
                    'id' => $report->land?->id,
                    'field_number' => $report->land?->field_number,
                    'address' => $report->land?->address,
                    'area' => $report->land?->area,
                    'coordinates' => [
                        'x' => $report->land?->x,
                        'y' => $report->land?->y,
                        'x_1' => $report->land?->x_1,
                        'y_1' => $report->land?->y_1,
                    ],
                ],

                'activity_stage' => [
                    'id' => $report->activityStage?->id,
                    'stage_number' => $report->activityStage?->stage_number,
                    'code' => $report->activityStage?->code,
                    'name' => $report->activityStage?->name,
                ],

                'items' => $report->items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'activity_id' => $item->activity_id,
                        'activity' => [
                            'code' => $item->activity?->code,
                            'name' => $item->activity?->name,
                        ],
                        'volume' => $item->volume,
                        'unit' => $item->unit,
                        'notes' => $item->notes,

                        'photos' => $item->photos->map(function ($photo) {
                            return [
                                'id' => $photo->id,
                                'file_path' => $photo->file_path,
                                'url' => Storage::disk('public')->url($photo->file_path),
                                'original_name' => $photo->original_name,
                                'mime_type' => $photo->mime_type,
                                'file_size' => $photo->file_size,
                                'caption' => $photo->caption,
                                'taken_at' => $photo->taken_at,
                                'latitude' => $photo->latitude,
                                'longitude' => $photo->longitude,
                                'sort_order' => $photo->sort_order,
                            ];
                        })->values(),
                    ];
                })->values(),

                'review' => [
                    'reviewed_by' => $report->reviewed_by,
                    'reviewer_name' => $report->reviewer?->name,
                    'reviewed_at' => $report->reviewed_at,
                    'review_notes' => $report->review_notes,
                ],
            ],
        ]);
    }
}
