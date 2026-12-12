<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\ActivityReport;
use App\Models\ActivityReportItem;
use App\Models\ActivityReportPhoto;
use App\Models\ActivityStage;
use App\Models\Assignment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ActivityReportSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Ambil Data Petugas dan Penugasan
        |--------------------------------------------------------------------------
        */

        $assignments = Assignment::query()
            ->with([
                'user',
                'farmer.farmerGroup',
                'farmer.lands',
            ])
            ->where('is_active', true)
            ->whereHas('user.roles', function ($query) {
                $query->where('name', 'petugas');
            })
            ->whereHas('farmer.lands')
            ->get();

        if ($assignments->isEmpty()) {
            throw new RuntimeException(
                'Seeder laporan tidak dapat dijalankan. Pastikan sudah tersedia penugasan Petugas yang aktif dan Petani memiliki lahan.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Ambil Tahapan dan Aktivitas
        |--------------------------------------------------------------------------
        */

        $stages = ActivityStage::query()
            ->where('is_active', true)
            ->with([
                'workCategories' => function ($query) {
                    $query->where('is_active', true);
                },
                'workCategories.activities' => function ($query) {
                    $query->where('is_active', true);
                },
            ])
            ->get();

        $stage = $stages->first(function ($stage) {
            return $stage->workCategories
                ->flatMap(fn($category) => $category->activities)
                ->isNotEmpty();
        });

        if (! $stage) {
            throw new RuntimeException(
                'Tidak ditemukan tahapan aktif yang memiliki aktivitas aktif.'
            );
        }

        $activities = $stage->workCategories
            ->flatMap(fn($category) => $category->activities)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 3. Ambil Admin / Super Admin sebagai Pemeriksa
        |--------------------------------------------------------------------------
        */

        $reviewer = User::query()
            ->whereHas('roles', function ($query) {
                $query->whereIn('name', ['super_admin', 'admin']);
            })
            ->first();

        /*
        |--------------------------------------------------------------------------
        | 4. Siapkan Data Simulasi Laporan
        |--------------------------------------------------------------------------
        */

        $sampleReports = [
            [
                'uuid' => 'a1000000-0000-4000-8000-000000000001',
                'status' => 'submitted',
                'days_ago' => 1,
                'notes' => 'Kegiatan lapangan telah dilaksanakan sesuai tahapan pekerjaan. Dokumentasi dilampirkan untuk pemeriksaan.',
                'review_notes' => null,
            ],
            [
                'uuid' => 'a1000000-0000-4000-8000-000000000002',
                'status' => 'approved',
                'days_ago' => 4,
                'notes' => 'Pekerjaan telah selesai dilaksanakan dan kondisi lapangan sesuai dengan dokumentasi.',
                'review_notes' => null,
            ],
            [
                'uuid' => 'a1000000-0000-4000-8000-000000000003',
                'status' => 'rejected',
                'days_ago' => 2,
                'notes' => 'Laporan kegiatan telah dikirimkan untuk proses pemeriksaan.',
                'review_notes' => 'Dokumentasi kegiatan belum memperlihatkan hasil pekerjaan secara keseluruhan. Mohon lengkapi foto dokumentasi dan kirimkan kembali laporan.',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | 5. Simpan Laporan dan Detailnya
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $assignments,
            $activities,
            $stage,
            $reviewer,
            $sampleReports
        ) {
            foreach ($sampleReports as $index => $sample) {
                $assignment = $assignments[$index % $assignments->count()];

                $land = $assignment->farmer->lands->first();

                if (! $land) {
                    continue;
                }

                $reportDate = Carbon::today()
                    ->subDays($sample['days_ago']);

                $submittedAt = $reportDate->copy()
                    ->setTime(15, 30);

                $reviewedAt = in_array(
                    $sample['status'],
                    ['approved', 'rejected']
                )
                    ? $submittedAt->copy()->addHours(3)
                    : null;

                /*
                |--------------------------------------------------------------------------
                | Buat / Perbarui Header Laporan
                |--------------------------------------------------------------------------
                */

                $report = ActivityReport::updateOrCreate(
                    [
                        'uuid' => $sample['uuid'],
                    ],
                    [
                        'assignment_id' => $assignment->id,
                        'user_id' => $assignment->user_id,
                        'land_id' => $land->id,
                        'activity_stage_id' => $stage->id,
                        'report_date' => $reportDate->toDateString(),
                        'status' => $sample['status'],
                        'notes' => $sample['notes'],
                        'submitted_at' => $submittedAt,
                        'reviewed_by' => $reviewedAt ? $reviewer?->id : null,
                        'reviewed_at' => $reviewedAt,
                        'review_notes' => $sample['review_notes'],
                    ]
                );

                /*
                |--------------------------------------------------------------------------
                | Hapus Detail Lama Agar Seeder Aman Dijalankan Ulang
                |--------------------------------------------------------------------------
                */

                foreach ($report->items()->with('photos')->get() as $oldItem) {
                    foreach ($oldItem->photos as $oldPhoto) {
                        Storage::disk('public')->delete(
                            $oldPhoto->file_path
                        );
                    }

                    $oldItem->photos()->delete();
                }

                $report->items()->delete();

                /*
                |--------------------------------------------------------------------------
                | Buat Item Kegiatan
                |--------------------------------------------------------------------------
                */

                $activityCount = min(2, $activities->count());

                for ($itemIndex = 0; $itemIndex < $activityCount; $itemIndex++) {
                    $activity = $activities[($index + $itemIndex) % $activities->count()];

                    $item = ActivityReportItem::create([
                        'activity_report_id' => $report->id,
                        'activity_id' => $activity->id,
                        'volume' => 10 + ($index * 5) + ($itemIndex * 3),
                        'unit' => 'titik',
                        'notes' => 'Kegiatan telah dilaksanakan di lokasi lahan sesuai arahan Petugas.',
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | Buat Foto Dokumentasi Simulasi
                    |--------------------------------------------------------------------------
                    */

                    $photoPath = sprintf(
                        'activity-reports/demo/report-%d-item-%d.svg',
                        $index + 1,
                        $itemIndex + 1
                    );

                    $photoCaption = 'Dokumentasi kegiatan: ' . $activity->name;

                    $svg = $this->makeDemoImage(
                        $activity->name,
                        $photoCaption
                    );

                    Storage::disk('public')->put($photoPath, $svg);

                    /*
                    |--------------------------------------------------------------------------
                    | Validasi Koordinat GPS
                    |--------------------------------------------------------------------------
                    | Latitude  : -90 sampai 90
                    | Longitude : -180 sampai 180
                    |
                    | Koordinat hasil pengukuran peta yang menggunakan sistem proyeksi
                    | tidak boleh langsung dianggap sebagai koordinat GPS.
                    */

                    $latitude = is_numeric($land->y)
                        && (float) $land->y >= -90
                        && (float) $land->y <= 90
                        ? (float) $land->y
                        : null;

                    $longitude = is_numeric($land->x)
                        && (float) $land->x >= -180
                        && (float) $land->x <= 180
                        ? (float) $land->x
                        : null;

                    ActivityReportPhoto::create([
                        'activity_report_item_id' => $item->id,
                        'file_path' => $photoPath,
                        'original_name' => 'dokumentasi-' . Str::slug($activity->name) . '.svg',
                        'mime_type' => 'image/svg+xml',
                        'file_size' => strlen($svg),
                        'caption' => $photoCaption,
                        'taken_at' => $submittedAt->copy()
                            ->subMinutes(10 + $itemIndex),
                        'latitude' => $latitude,
                        'longitude' => $longitude,
                        'sort_order' => $itemIndex + 1,
                    ]);
                }
            }
        });

        $this->command->info(
            'Seeder laporan kegiatan PSR berhasil dijalankan.'
        );
    }

    /**
     * Membuat gambar placeholder untuk simulasi dokumentasi.
     */
    private function makeDemoImage(string $activityName, string $caption): string
    {
        $activityName = htmlspecialchars(
            Str::limit($activityName, 45),
            ENT_QUOTES,
            'UTF-8'
        );

        $caption = htmlspecialchars(
            Str::limit($caption, 60),
            ENT_QUOTES,
            'UTF-8'
        );

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1000" height="650" viewBox="0 0 1000 650">
    <rect width="1000" height="650" fill="#e8efe5"/>
    <rect x="35" y="35" width="930" height="580" rx="24" fill="#ffffff" stroke="#b7c8b1" stroke-width="3"/>
    <rect x="70" y="70" width="860" height="360" rx="16" fill="#dce9d5"/>
    <path d="M70 360 L300 200 L470 330 L650 170 L930 370 L930 430 L70 430 Z" fill="#91ad83"/>
    <circle cx="780" cy="150" r="45" fill="#f3d58b"/>
    <text x="500" y="490" text-anchor="middle" font-family="Arial" font-size="35" font-weight="bold" fill="#31543a">DOKUMENTASI SIMULASI</text>
    <text x="500" y="540" text-anchor="middle" font-family="Arial" font-size="25" fill="#415b45">{$activityName}</text>
    <text x="500" y="580" text-anchor="middle" font-family="Arial" font-size="19" fill="#667766">{$caption}</text>
</svg>
SVG;
    }
}
