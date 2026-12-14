<?php

namespace App\Http\Controllers\Api\Assignments;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    /**
     * Menampilkan daftar penugasan aktif milik Petugas.
     * Mendukung pagination dan pencarian.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        // Validasi akses Petugas.
        if (! $user->is_active || ! $user->hasRole('petugas')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses sebagai Petugas.',
            ], 403);
        }

        // Validasi parameter pencarian dan pagination.
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $search = $validated['search'] ?? null;
        $perPage = (int) ($validated['per_page'] ?? 10);

        // Query penugasan aktif milik Petugas yang login.
        $query = Assignment::query()
            ->where('user_id', $user->id)
            ->where('is_active', true)
            ->with([
                'farmer.farmerGroup',
                'farmer.lands',
            ]);

        // Pencarian berdasarkan nama, NIK, atau nomor bidang.
        if ($search !== null && trim($search) !== '') {
            $search = trim($search);

            $query->whereHas('farmer', function ($farmerQuery) use ($search) {
                $farmerQuery
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhereHas('lands', function ($landQuery) use ($search) {
                        $landQuery->where(
                            'field_number',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        // Pagination.
        $assignments = $query
            ->orderByDesc('assigned_at')
            ->orderByDesc('id')
            ->paginate($perPage);

        // Format data tanpa menghilangkan informasi pagination.
        $assignments->through(function ($assignment) {
            return $this->formatAssignment($assignment);
        });

        return response()->json([
            'success' => true,
            'message' => 'Daftar penugasan berhasil diambil.',
            'data' => $assignments->items(),
            'pagination' => [
                'current_page' => $assignments->currentPage(),
                'per_page' => $assignments->perPage(),
                'total' => $assignments->total(),
                'last_page' => $assignments->lastPage(),
                'from' => $assignments->firstItem(),
                'to' => $assignments->lastItem(),
                'has_more_pages' => $assignments->hasMorePages(),
            ],
        ]);
    }

    /**
     * Menampilkan detail penugasan aktif milik Petugas.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        if (! $user->is_active || ! $user->hasRole('petugas')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses sebagai Petugas.',
            ], 403);
        }

        $assignment = Assignment::query()
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->where('is_active', true)
            ->with([
                'farmer.farmerGroup',
                'farmer.lands',
            ])
            ->first();

        if (! $assignment) {
            return response()->json([
                'success' => false,
                'message' => 'Penugasan tidak ditemukan atau sudah tidak aktif.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail penugasan berhasil diambil.',
            'data' => $this->formatAssignment($assignment),
        ]);
    }

    /**
     * Format data penugasan, petani, dan ringkasan lahan.
     */
    private function formatAssignment(Assignment $assignment): array
    {
        $farmer = $assignment->farmer;

        if (! $farmer) {
            return [
                'id' => $assignment->id,
                'assigned_at' => $assignment->assigned_at,
                'farmer' => null,
            ];
        }

        $lands = $farmer->lands;

        return [
            'id' => $assignment->id,
            'assigned_at' => $assignment->assigned_at,

            'farmer' => [
                'id' => $farmer->id,
                'name' => $farmer->name,
                'nik' => $farmer->nik,
                'address' => $farmer->address,

                'farmer_group' => $farmer->farmerGroup ? [
                    'id' => $farmer->farmerGroup->id,
                    'name' => $farmer->farmerGroup->name,
                ] : null,

                'land_summary' => [
                    'total_lands' => $lands->count(),
                    'total_area' => round(
                        (float) $lands->sum(
                            fn($land) => (float) $land->area
                        ),
                        2
                    ),
                    'area_unit' => 'Ha',
                ],

                'lands' => $lands->map(function ($land) {
                    return [
                        'id' => $land->id,
                        'field_number' => $land->field_number,
                        'address' => $land->address,
                        'area' => $land->area,

                        'coordinates' => [
                            'x' => $land->x,
                            'y' => $land->y,
                            'x_1' => $land->x_1,
                            'y_1' => $land->y_1,
                        ],
                    ];
                })->values(),
            ],
        ];
    }
}
