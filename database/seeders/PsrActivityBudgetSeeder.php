<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\ActivityBudget;
use App\Models\ActivityStage;
use App\Models\FarmerGroup;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PsrActivityBudgetSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $group = FarmerGroup::where('name', 'KELOMPOK TANI SAWIT RESPEN SAKTI')->first();

            if (! $group) {
                throw new RuntimeException(
                    'Kelompok tani KELOMPOK TANI SAWIT RESPEN SAKTI belum ada. Buat data kelompok tani tersebut terlebih dahulu.'
                );
            }

            // Format setiap rincian: kode kegiatan, norma, volume, satuan, harga satuan, jumlah dari PDF.
            $data = [
                'P-0' => [
                    'area' => 115.7211,
                    'notes' => 'RAB Persiapan Lahan (P-0), berdasarkan PDF.',
                    'items' => [
                        ['A.01', '4 Btg/Per Ha', 463, 'Btg', 15000, 6943266],
                        ['A.02', '4 Btg/Ha', 463, 'Btg', 15000, 6943266],
                        ['A.03', '30 Btg/Ha', 2474, 'Btg', 1500, 3711000],
                        ['A.04', 'Ls/Ha', 115.7211, 'Ha', 250000, 28930275],
                        ['A.05', null, 115.7211, 'Ha', 7200000, 833191920],
                        ['B.01', '136 Btg/Ha', 15738, 'Btg', 50000, 786900000],
                        ['B.02', '136 Btg/Ha', 15738, 'Btg', 1000, 15738000],
                        ['B.03', '136 Btg/Ha', 15738, 'Btg', 2000, 31476000],
                        ['B.04', '136 Btg/Ha', 15738, 'Btg', 8000, 125904000],
                        ['B.05', '136 Btg/Ha', 15738, 'Btg', 2000, 31476000],
                        ['C.01', '136 Btg/Ha', 15738, 'Btg', 6000, 94428000],
                        ['C.02', '136 Btg/Ha', 15738, 'Btg', 1000, 15738000],
                        ['C.03', '136 Btg/Ha', 115.721, 'Ha', 300000, 34716330],
                        ['C.04', '136 Btg/Ha', 15738, 'Btg', 5000, 78690000],
                        ['C.05', '136/Btg/Ha', 15738, 'Btg', 7000, 110166000],
                        ['D.01', '0,5 Kg/Btg', 7869, 'Kg', 1500, 11803500],
                        ['D.02', 'Kg', 7869, 'Kg', 500, 3932352],
                        ['D.03', '1Hk/Ha', 116, 'Hk', 110000, 12729321],
                        ['E.01', '600 Meter/Ha', 69433, "M'", 17000, 1180355220],
                        ['F.01', 'Rp/Ha', 115.7211, 'Ha', 500000, 57860550],
                    ],
                ],
                'P-1' => [
                    'area' => 115.7211,
                    'notes' => 'RAB Perawatan Tahun 1 (P-1), berdasarkan PDF.',
                    'items' => [
                        ['A.01', '5% dari jumlah tanaman', 787, 'Btg', 50000, 39345174],
                        ['A.02', '5% dari jumlah tanaman', 787, 'Btg', 20000, 15738070],
                        ['B.01', '5% dari jumlah tanaman', 787, 'Btg', 18000, 14164263],
                        ['C.01', 'Ls/Ha', 115.7211, 'Ha', 950000, 109935045],
                        ['C.02', '2 Hk/Ha', 232.00, 'Hk', 130000, 30160000],
                        ['C.03', '136 Btg/Ha x 4 Rotasi', 62952, 'Btg', 3000, 188856835],
                        ['C.04', '2 Ltr/Ha 3X Rotasi', 694, 'Liter', 95000, 65961027],
                        ['C.05', '2 Hk/Ha 3X Rotasi', 694, 'Hk', 130000, 90262458],
                        ['C.06', '0,7 Kg/Btg/Thn', 11017, 'Kg', 11000, 121183136],
                        ['C.07', '0,3 Kg/Btg/Thn', 4721, 'Kg', 6000, 28328525],
                        ['C.08', '0,8 Kg/Btg/Thn', 12590, 'Kg', 7000, 88133190],
                        ['C.09', '0,2 Kg/Btg/Thn', 3148, 'Kg', 35000, 110166487],
                        ['C.10', 'Volume Pupuk', 31476, 'Kg', 561, 17649867],
                        ['C.11', '3 Hk/Ha x 3 Rotasi', 1041, 'Hk', 130000, 135393687],
                        ['D.01', '20 Kg/Ha', 2314, 'Kg', 30000, 69432660],
                        ['D.02', '20/Ha x 1 Rotasi', 2314, 'Kg', 11000, 25458642],
                        ['D.03', '1 Paket', 115.7211, 'Ha', 350000, 40502385],
                        ['E.01', 'Rp/Ha', 115.7211, 'Ha', 750000, 86790825],
                    ],
                ],
                'P-2' => [
                    'area' => 115.7211,
                    'notes' => 'RAB Perawatan Tahun 2 (P-2), berdasarkan PDF.',
                    'items' => [
                        ['A.01', 'Ls/Ha', 115.7211, 'Ha', 950000, 109935045],
                        ['A.02', '2 Hk/Ha', 231, 'Hk', 130000, 30087486],
                        ['A.03', '1 Hk/Ha x 3 Rotasi', 347, 'Hk', 130000, 45131229],
                        ['A.04', '136 Btg/Ha x 4 Rotasi', 62952, 'Batang', 3000, 188856835],
                        ['A.05', '2 Ltr/Ha x 4 Rotasi', 926, 'Liter', 95000, 87948036],
                        ['A.06', '2 Hk/Ha x 4 Rotasi', 926, 'Hk', 130000, 120349944],
                        ['A.07', '1,05Kg/Btg/Thn', 16525, 'Kg', 11000, 181774704],
                        ['A.08', '0,45Kg/Btg/Thn', 7082, 'Kg', 6000, 42492788],
                        ['A.09', '1,2 Kg/Btg/Thn', 18886, 'Kg', 7000, 132199785],
                        ['A.10', '0,3 Kg/Btg/Thn', 4721, 'Kg', 35000, 165249731],
                        ['A.11', 'Volume Pupuk', 47214, 'Hk', 600, 28328525],
                        ['A.12', '2 Hk/Ha x 3 Rotasi', 694.33, 'Hk', 135000, 93734091],
                        ['B.01', 'Rp/Ha', 115.7211, 'Ha', 750000, 86790825],
                    ],
                ],
                'P-3' => [
                    'area' => 115.7211,
                    'notes' => 'RAB Perawatan Kebun Tahun 3 (P-3), berdasarkan PDF.',
                    'items' => [
                        ['A.01', 'Ls/Ha', 115.7211, 'Ha', 850000, 98362935],
                        ['A.02', '1Hk / Ha', 115.7211, 'Hk', 130000, 15043743],
                        ['A.03', '1 Hk/Ha x 1 Rotasi', 115.7211, 'Hk', 130000, 15043743],
                        ['A.04', '136 Btg/Ha x 3 Rotasi', 47214, 'Batang', 3000, 141642626],
                        ['A.05', '3 Ltr/Ha x 3 Rotasi', 1041, 'Liter', 95000, 98941541],
                        ['A.06', '2 Hk/Ha x 3 Rotasi', 694, 'Hk', 130000, 90262458],
                        ['A.07', '1,6 Kg/Btg/Thn', 25181, 'Kg', 11000, 276990025],
                        ['A.08', '0,4 Kg/Btg/Thn', 6295, 'Kg', 6000, 37771367],
                        ['A.09', '1,6 Kg/Btg/Thn', 25181, 'Kg', 7000, 176266380],
                        ['A.10', '0,4 Kg/Btg/Thn', 6295, 'Kg', 35000, 220332974],
                        ['A.11', 'Volume Pupuk', 62952, 'Hk', 600, 37771367],
                        ['A.12', '2 Hk/Ha x 3 Rotasi', 694, 'Hk', 130000, 90262458],
                        ['B.01', 'Rp/Ha', 115.7211, 'Ha', 750000, 86790825],
                    ],
                ],
            ];

            foreach ($data as $stageCode => $stageData) {
                $stage = ActivityStage::where('code', $stageCode)->first();

                if (! $stage) {
                    throw new RuntimeException("Tahapan {$stageCode} tidak ditemukan. Jalankan PsrActivityMasterSeeder terlebih dahulu.");
                }

                $budget = ActivityBudget::updateOrCreate(
                    [
                        'farmer_group_id' => $group->id,
                        'activity_stage_id' => $stage->id,
                    ],
                    [
                        'area_snapshot' => $stageData['area'],
                        'notes' => $stageData['notes'],
                    ]
                );

                foreach ($stageData['items'] as [$activityCode, $norm, $volume, $unit, $unitPrice, $amount]) {
                    $categoryCode = explode('.', $activityCode)[0];

                    $activity = Activity::where('code', $activityCode)
                        ->whereHas('workCategory', function ($query) use ($stage, $categoryCode) {
                            $query->where('activity_stage_id', $stage->id)
                                ->where('code', $categoryCode);
                        })
                        ->first();

                    if (! $activity) {
                        throw new RuntimeException("Kegiatan {$stageCode} / {$activityCode} tidak ditemukan pada master jenis kegiatan.");
                    }

                    // Simpan nilai jumlah persis dari PDF, tanpa dihitung ulang oleh event model.
                    $key = [
                        'activity_budget_id' => $budget->id,
                        'activity_id' => $activity->id,
                    ];

                    DB::table('activity_budget_items')->updateOrInsert(
                        $key,
                        [
                            'norm' => $norm,
                            'volume' => $volume,
                            'unit' => $unit,
                            'unit_price' => $unitPrice,
                            'amount' => $amount,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
                }
            }
        });

        $this->command?->info('Anggaran PSR P-0 sampai P-3 untuk KELOMPOK TANI SAWIT RESPEN SAKTI berhasil di-seed.');
    }
}
