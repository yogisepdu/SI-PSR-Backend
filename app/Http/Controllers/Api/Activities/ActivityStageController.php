<?php

namespace App\Http\Controllers\Api\Activities;

use App\Http\Controllers\Controller;
use App\Models\ActivityStage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityStageController extends Controller
{
    /**
     * Menampilkan tahapan, kategori pekerjaan,
     * dan jenis kegiatan yang aktif.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user || ! $user->is_active || ! $user->hasRole('petugas')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk mengambil data kegiatan.',
            ], 403);
        }

        $stages = ActivityStage::query()
            ->where('is_active', true)
            ->with([
                'workCategories' => function ($query) {
                    $query
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('id');
                },
                'workCategories.activities' => function ($query) {
                    $query
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('id');
                },
            ])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $data = $stages->map(function ($stage) {
            return [
                'id' => $stage->id,
                'stage_number' => $stage->stage_number,
                'code' => $stage->code,
                'name' => $stage->name,
                'description' => $stage->description,
                'sort_order' => $stage->sort_order,

                'work_categories' => $stage->workCategories->map(
                    function ($category) {
                        return [
                            'id' => $category->id,
                            'code' => $category->code,
                            'name' => $category->name,
                            'description' => $category->description,
                            'sort_order' => $category->sort_order,

                            'activities' => $category->activities->map(
                                function ($activity) {
                                    return [
                                        'id' => $activity->id,
                                        'code' => $activity->code,
                                        'name' => $activity->name,
                                        'description' => $activity->description,
                                        'sort_order' => $activity->sort_order,
                                    ];
                                }
                            )->values(),
                        ];
                    }
                )->values(),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'message' => 'Data tahapan kegiatan berhasil diambil.',
            'data' => $data,
        ]);
    }
}
