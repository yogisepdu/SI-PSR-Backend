<?php

namespace Database\Seeders;

use App\Models\Farmer;
use App\Models\Land;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LandAddressSeeder extends Seeder
{
    public function run(): void
    {
        $records = [
            ['name' => 'ABDUL GANI', 'address' => 'DUSUN AIR HITAM RT 002/RW 001'],
            ['name' => 'ALI AMRA', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'ALMIZON', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'AMROATI SOLEHA', 'address' => 'DUSUN GEMILANG I RT 004/RW 003'],
            ['name' => 'AZIZAH', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'BUNYAMIN', 'address' => 'DUSUN AIR HITAM RT 002/RW 001'],
            ['name' => 'DARMEDI', 'address' => 'DUSUN AIR HITAM RT 002/RW 001'],
            ['name' => 'DODI YUWANSYAH', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'EKO SUTISWO', 'address' => 'DUSUN AIR HITAM RT 001/RW 001'],
            ['name' => 'FAUZAN', 'address' => 'DUSUN GEMILANG I RT 006/RW 002'],
            ['name' => 'FERI USMAN RAHAYU', 'address' => 'DUSUN GEMILANG II RT 007/RW 003'],
            ['name' => 'GIMAN', 'address' => 'DUSUN RESPEN BERTUAH'],
            ['name' => 'GUSDIANTO', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'HARJUNISMAN', 'address' => 'DUSUN AIR HITAM RT 002/RW 001'],
            ['name' => 'HELMIWATI', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'HENDRI GUSMAN', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'HERMAN', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'HUZAINIAH', 'address' => 'DUSUN GEMILANG I RT 004/RW 002'],
            ['name' => 'ISMA WIRA AGUSTI', 'address' => 'DUSUN RESPEN BERTUAH'],
            ['name' => 'JURMADI', 'address' => 'DUSUN GEMILANG I RT 004/RW 002'],
            ['name' => 'KARTIKA APRILLIANI', 'address' => 'DUSUN AIR HITAM RT 001/RW 001'],
            ['name' => 'KUSMONO', 'address' => 'DUSUN GEMILANG I RT 004/RW 002'],
            ['name' => 'M. NURDIN', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'MANSUR. AZ', 'address' => 'DUSUN AIR HITAM RT 002/RW 001'],
            ['name' => 'MARDIANA', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'MARNO', 'address' => 'DUSUN AIR HITAM RT 001/RW 001'],
            ['name' => 'MELLY SUGIANTY', 'address' => 'DUSUN AIR HITAM RT 001/RW 001'],
            ['name' => 'MHD.HADI', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'MISKON', 'address' => 'DUSUN AIR HITAM RT 001/RW 001'],
            ['name' => 'MIS RAN NAWAWI', 'address' => 'DUSUN AIR HITAM RT 002/RW 001'],
            ['name' => 'MUH. SYAIFUDIN', 'address' => 'DUSUN RESPEN BERTUAH'],
            ['name' => 'MUHAMMAD FAUZI', 'address' => 'DUSUN GEMILANG I RT 006/RW 002'],
            ['name' => 'MUJI IRAWAN', 'address' => 'DUSUN AIR HITAM RT 001/RW 001'],
            ['name' => 'MUNDAKIR', 'address' => 'DUSUN AIR HITAM RT 001/RW 001'],
            ['name' => 'MUTAKIM SAMA AMIN', 'address' => 'DUSUN RESPEN BERTUAH'],
            ['name' => 'NANDA HESTIKA WULAN', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'NURJANNAH', 'address' => 'DUSUN GEMILANG I RT 004/RW 002'],
            ['name' => 'PONIJAN', 'address' => 'DUSUN AIR HITAM RT 002/RW 001'],
            ['name' => 'PONIRAH', 'address' => 'DUSUN AIR HITAM RT 002/RW 001'],
            ['name' => 'PUJI RAHAYU', 'address' => 'DUSUN AIR HITAM RT 002/RW 001'],
            ['name' => 'R. HASMAWATI', 'address' => 'DUSUN GEMILANG II RT 007/RW 003'],
            ['name' => 'R. SYAHRIAL EFENDI', 'address' => 'DUSUN AIR HITAM RT 001/RW 001'],
            ['name' => 'RAHMAT SIDIK', 'address' => 'DUSUN AIR HITAM RT 001/RW 001'],
            ['name' => 'ROIDAH', 'address' => 'DUSUN AIR HITAM RT 001/RW 001'],
            ['name' => 'ROSMINI', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'RUMIAH', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'RUSTAM EFENDI', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'SAIDI', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'SATIMAN', 'address' => 'DUSUN RESPEN BERTUAH'],
            ['name' => 'SINAR YAFLI', 'address' => 'DUSUN GEMILANG I RT 004/RW 002'],
            ['name' => 'SITI AISAH', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'SUHERMAN', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'SUKARDI', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'SUKIRMAN', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'SUMARYANTO', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'SUPARI', 'address' => 'DUSUN GEMILANG II RT 007/RW 003'],
            ['name' => 'SUPIAN HADI', 'address' => 'DUSUN AIR HITAM RT 002/RW 001'],
            ['name' => 'SUPRIADI', 'address' => 'DUSUN RESPEN BERTUAH'],
            ['name' => 'SURYONO', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'SUSANTO', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'SYAHRIL SYAHBUDIN', 'address' => 'DUSUN AIR HITAM RT 002/RW 001'],
            ['name' => 'TOMI PURWANTO', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'TOPO SUPRIHADI', 'address' => 'DUSUN RESPEN BERTUAH'],
            ['name' => 'WARSITO', 'address' => 'DUSUN GEMILANG II RT 007/RW 003'],
            ['name' => 'YUDHA SYAHPUTRA', 'address' => 'DUSUN AIR HITAM RT 001/RW 001'],
            ['name' => 'YUNI AFRIANI', 'address' => 'DUSUN GEMILANG I RT 004/RW 002'],
            ['name' => 'ZAHRO ALFATMI', 'address' => 'DUSUN AIR HITAM RT 003/RW 001'],
            ['name' => 'ZULKIFLI', 'address' => 'DUSUN AIR HITAM RT 002/RW 001'],
            ['name' => 'ZULKIFLI', 'address' => 'DUSUN GEMILANG II RT 006/RW 002']
        ];

        $updated = 0;
        $notFound = [];
        $ambiguous = [];

        DB::transaction(function () use ($records, &$updated, &$notFound, &$ambiguous) {
            foreach ($records as $record) {
                // Nama dinormalisasi agar perbedaan kapitalisasi/spasi tidak menghalangi pencocokan.
                $normalizedName = Str::upper(trim(preg_replace('/\s+/', ' ', $record['name'])));

                $farmers = Farmer::query()
                    ->whereRaw("UPPER(TRIM(name)) = ?", [$normalizedName])
                    ->get();

                if ($farmers->isEmpty()) {
                    $notFound[] = $record['name'];
                    continue;
                }

                // Jika nama pemilik muncul lebih dari sekali, jangan menebak lahan yang benar.
                if ($farmers->count() > 1) {
                    $ambiguous[] = $record['name'];
                    continue;
                }

                $farmer = $farmers->first();

                // Update semua lahan aktif milik petani yang cocok.
                // Dataset sumber ini memuat satu alamat lahan per nama pemilik.
                $lands = Land::query()
                    ->where('farmer_id', $farmer->id)
                    ->get();

                if ($lands->isEmpty()) {
                    $notFound[] = $record['name'] . ' (data lahan tidak ditemukan)';
                    continue;
                }

                if ($lands->count() > 1) {
                    $ambiguous[] = $record['name'] . ' (memiliki lebih dari satu bidang lahan)';
                    continue;
                }

                $lands->first()->update([
                    'address' => $record['address'],
                ]);

                $updated++;
            }
        });

        $this->command->info("Alamat lahan berhasil diperbarui: {$updated} data.");

        if (!empty($notFound)) {
            $this->command->warn('Data petani/lahan tidak ditemukan:');
            foreach (array_unique($notFound) as $name) {
                $this->command->line("- {$name}");
            }
        }

        if (!empty($ambiguous)) {
            $this->command->warn('Data dilewati karena pencocokan tidak unik:');
            foreach (array_unique($ambiguous) as $name) {
                $this->command->line("- {$name}");
            }
        }
    }
}
