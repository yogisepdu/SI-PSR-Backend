<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\ActivityStage;
use App\Models\WorkCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PsrActivityMasterSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $data = [

                /*
                |--------------------------------------------------------------------------
                | P-0: PERSIAPAN LAHAN
                |--------------------------------------------------------------------------
                */

                [
                    'stage_number' => 1,
                    'code' => 'P-0',
                    'name' => 'Persiapan Lahan',
                    'categories' => [
                        [
                            'code' => 'A',
                            'name' => 'Tumbang dan Persiapan Lahan',
                            'activities' => [
                                ['code' => 'A.01', 'name' => 'Patok Batas'],
                                ['code' => 'A.02', 'name' => 'Upah Memasang Patok Batas'],
                                ['code' => 'A.03', 'name' => 'Tiang Pancang Rumpuk'],
                                ['code' => 'A.04', 'name' => 'Upah Memancang Rumpukan'],
                                ['code' => 'A.05', 'name' => 'Upah Pembersihan Lahan (LC)'],
                            ],
                        ],
                        [
                            'code' => 'B',
                            'name' => 'Pembelian Bibit dan Sisipan',
                            'activities' => [
                                ['code' => 'B.01', 'name' => 'Pengadaan Bibit Kelapa Sawit Siap Tanam'],
                                ['code' => 'B.02', 'name' => 'Upah Sortir Bibit'],
                                ['code' => 'B.03', 'name' => 'Upah Muat Bibit Kelapa Sawit'],
                                ['code' => 'B.04', 'name' => 'Upah Angkutan Bibit Kelapa Sawit'],
                                ['code' => 'B.05', 'name' => 'Upah Bongkar Bibit Kelapa Sawit'],
                            ],
                        ],
                        [
                            'code' => 'C',
                            'name' => 'Tanam',
                            'activities' => [
                                ['code' => 'C.01', 'name' => 'Upah Langsir Bibit Kelapa Sawit'],
                                ['code' => 'C.02', 'name' => 'Tiang Pancang Tanam'],
                                ['code' => 'C.03', 'name' => 'Upah Memancang Tanam'],
                                ['code' => 'C.04', 'name' => 'Upah Melubang Tanam Manual'],
                                ['code' => 'C.05', 'name' => 'Upah Ecer dan Tanam Bibit Kelapa Sawit'],
                            ],
                        ],
                        [
                            'code' => 'D',
                            'name' => 'Pemeliharaan',
                            'activities' => [
                                ['code' => 'D.01', 'name' => 'Pupuk Dolomit'],
                                ['code' => 'D.02', 'name' => 'Upah Langsir Pupuk Dolomit'],
                                ['code' => 'D.03', 'name' => 'Aplikasi Pupuk Dolomit'],
                            ],
                        ],
                        [
                            'code' => 'E',
                            'name' => 'Infrastruktur',
                            'activities' => [
                                ['code' => 'E.01', 'name' => 'Pembuatan Parit (1,5 x 1 M)'],
                            ],
                        ],
                        [
                            'code' => 'F',
                            'name' => 'Pengawasan',
                            'activities' => [
                                ['code' => 'F.01', 'name' => 'Upah Pengawasan'],
                            ],
                        ],
                    ],
                ],

                /*
                |--------------------------------------------------------------------------
                | P-1: PERAWATAN TAHUN 1
                |--------------------------------------------------------------------------
                */

                [
                    'stage_number' => 2,
                    'code' => 'P-1',
                    'name' => 'Perawatan Tahun 1',
                    'categories' => [
                        [
                            'code' => 'A',
                            'name' => 'Pembelian Bibit dan Sisipan',
                            'activities' => [
                                ['code' => 'A.01', 'name' => 'Pengadaan Bibit Kelapa Sawit Siap Tanam untuk Sisipan TBM 1'],
                                ['code' => 'A.02', 'name' => 'Sortir, Muat, Bongkar dan Angkutan Bibit Kelapa Sawit'],
                            ],
                        ],
                        [
                            'code' => 'B',
                            'name' => 'Tanam',
                            'activities' => [
                                ['code' => 'B.01', 'name' => 'Upah Langsir, Encer dan Tanam Bibit Kelapa Sawit Sisipan'],
                            ],
                        ],
                        [
                            'code' => 'C',
                            'name' => 'Pemeliharaan',
                            'activities' => [
                                ['code' => 'C.01', 'name' => 'Pengendalian Hama dan Penyakit'],
                                ['code' => 'C.02', 'name' => 'Konsolidasi Tanaman'],
                                ['code' => 'C.03', 'name' => 'Upah Piringan Manual'],
                                ['code' => 'C.04', 'name' => 'Herbisida'],
                                ['code' => 'C.05', 'name' => 'Upah Nyemprot Herbisida'],
                                ['code' => 'C.06', 'name' => 'Pupuk NKCL'],
                                ['code' => 'C.07', 'name' => 'Pupuk ZA'],
                                ['code' => 'C.08', 'name' => 'Pupuk Starphos'],
                                ['code' => 'C.09', 'name' => 'Pupuk Mikrocare'],
                                ['code' => 'C.10', 'name' => 'Upah Langsir Pupuk'],
                                ['code' => 'C.11', 'name' => 'Upah Memupuk NKCL, ZA, Starphos dan Mikrocare'],
                            ],
                        ],
                        [
                            'code' => 'D',
                            'name' => 'Tumpang Sari',
                            'activities' => [
                                ['code' => 'D.01', 'name' => 'Pengadaan Bibit Padi Gogo'],
                                ['code' => 'D.02', 'name' => 'Upah Muat, Angkutan dan Bongkar Benih Padi Gogo'],
                                ['code' => 'D.03', 'name' => 'Pemeliharaan Padi Gogo'],
                            ],
                        ],
                        [
                            'code' => 'E',
                            'name' => 'Pengawasan',
                            'activities' => [
                                ['code' => 'E.01', 'name' => 'Upah Pengawasan'],
                            ],
                        ],
                    ],
                ],

                /*
                |--------------------------------------------------------------------------
                | P-2: PERAWATAN TAHUN 2
                |--------------------------------------------------------------------------
                */

                [
                    'stage_number' => 3,
                    'code' => 'P-2',
                    'name' => 'Perawatan Tahun 2',
                    'categories' => [
                        [
                            'code' => 'A',
                            'name' => 'Pemeliharaan',
                            'activities' => [
                                ['code' => 'A.01', 'name' => 'Pengendalian Hama dan Penyakit'],
                                ['code' => 'A.02', 'name' => 'Konsolidasi Tanaman'],
                                ['code' => 'A.03', 'name' => 'Kastrasi'],
                                ['code' => 'A.04', 'name' => 'Upah Piringan Manual'],
                                ['code' => 'A.05', 'name' => 'Herbisida'],
                                ['code' => 'A.06', 'name' => 'Upah Nyemprot Herbisida'],
                                ['code' => 'A.07', 'name' => 'Pupuk NKCL'],
                                ['code' => 'A.08', 'name' => 'Pupuk ZA'],
                                ['code' => 'A.09', 'name' => 'Pupuk Starphos'],
                                ['code' => 'A.10', 'name' => 'Pupuk Mikrocare'],
                                ['code' => 'A.11', 'name' => 'Upah Langsir Pupuk'],
                                ['code' => 'A.12', 'name' => 'Upah Memupuk NKCL, ZA, Starphos dan Mikrocare'],
                            ],
                        ],
                        [
                            'code' => 'B',
                            'name' => 'Pengawasan',
                            'activities' => [
                                ['code' => 'B.01', 'name' => 'Upah Pengawasan'],
                            ],
                        ],
                    ],
                ],

                /*
                |--------------------------------------------------------------------------
                | P-3: PERAWATAN KEBUN TAHUN 3
                |--------------------------------------------------------------------------
                */

                [
                    'stage_number' => 4,
                    'code' => 'P-3',
                    'name' => 'Perawatan Kebun Tahun 3',
                    'categories' => [
                        [
                            'code' => 'A',
                            'name' => 'Pemeliharaan',
                            'activities' => [
                                ['code' => 'A.01', 'name' => 'Pengendalian Hama dan Penyakit'],
                                ['code' => 'A.02', 'name' => 'Konsolidasi Tanaman'],
                                ['code' => 'A.03', 'name' => 'Kastrasi'],
                                ['code' => 'A.04', 'name' => 'Upah Piringan Manual'],
                                ['code' => 'A.05', 'name' => 'Herbisida'],
                                ['code' => 'A.06', 'name' => 'Upah Nyemprot Herbisida'],
                                ['code' => 'A.07', 'name' => 'Pupuk NKCL'],
                                ['code' => 'A.08', 'name' => 'Pupuk ZA'],
                                ['code' => 'A.09', 'name' => 'Pupuk Starphos'],
                                ['code' => 'A.10', 'name' => 'Pupuk Mikrocare'],
                                ['code' => 'A.11', 'name' => 'Upah Langsir Pupuk'],
                                ['code' => 'A.12', 'name' => 'Upah Memupuk NKCL, ZA, Starphos dan Mikrocare'],
                            ],
                        ],
                        [
                            'code' => 'B',
                            'name' => 'Pengawasan',
                            'activities' => [
                                ['code' => 'B.01', 'name' => 'Upah Pengawasan'],
                            ],
                        ],
                    ],
                ],
            ];

            foreach ($data as $stageData) {
                $categories = $stageData['categories'];

                unset($stageData['categories']);

                $stage = ActivityStage::updateOrCreate(
                    ['code' => $stageData['code']],
                    [
                        'stage_number' => $stageData['stage_number'],
                        'name' => $stageData['name'],
                        'description' => null,
                        'sort_order' => $stageData['stage_number'],
                        'is_active' => true,
                    ]
                );

                foreach ($categories as $categoryData) {
                    $activities = $categoryData['activities'];

                    unset($categoryData['activities']);

                    $category = WorkCategory::updateOrCreate(
                        [
                            'activity_stage_id' => $stage->id,
                            'code' => $categoryData['code'],
                        ],
                        [
                            'name' => $categoryData['name'],
                            'description' => null,
                            'sort_order' => ord($categoryData['code']) - 64,
                            'is_active' => true,
                        ]
                    );

                    foreach ($activities as $index => $activityData) {
                        Activity::updateOrCreate(
                            [
                                'work_category_id' => $category->id,
                                'code' => $activityData['code'],
                            ],
                            [
                                'name' => $activityData['name'],
                                'description' => null,
                                'sort_order' => $index + 1,
                                'is_active' => true,
                            ]
                        );
                    }
                }
            }
        });
    }
}
