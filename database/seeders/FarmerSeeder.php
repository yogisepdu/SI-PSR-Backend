<?php

namespace Database\Seeders;

use App\Models\Farmer;
use App\Models\FarmerGroup;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class FarmerSeeder extends Seeder
{
    public function run(): void
    {
        // Seluruh data pada dokumen dimasukkan ke Kelompok Tani ID 1.
        $farmerGroupId = 1;

        if (! FarmerGroup::query()->whereKey($farmerGroupId)->exists()) {
            throw new RuntimeException(
                "Kelompok Tani dengan ID {$farmerGroupId} tidak ditemukan. Buat data Kelompok Tani terlebih dahulu."
            );
        }

        $farmers = [
            ['name' => 'ABDUL GANI', 'address' => 'DUSUN AIR HITAM RT 002/RW 001', 'nik' => '1404191002870003', 'family_card_number' => '1404191607130002'],
            ['name' => 'ALI AMRA', 'address' => 'JL. RAYA PROPINSI RT 004/RW 002', 'nik' => '1404191410630001', 'family_card_number' => '1404192004070001'],
            ['name' => 'ALMIZON', 'address' => 'GEMILANG II RT 007/RW 003', 'nik' => '1404192805780001', 'family_card_number' => '1404191504080002'],
            ['name' => 'AMROATI SOLEHA', 'address' => 'JL. LINTAS TIMUR RT 002/RW 001', 'nik' => '1402024505760004', 'family_card_number' => '1402022006110004'],
            ['name' => 'AZIZAH', 'address' => 'DUSUN AIR HITAM RT 001/RW 001', 'nik' => '1404193112550003', 'family_card_number' => '1404192409070004'],
            ['name' => 'BUNYAMIN', 'address' => 'DUSUN AIR HITAM RT 001/RW 001', 'nik' => '1404192010800002', 'family_card_number' => '1404192409070004'],
            ['name' => 'DARMEDI', 'address' => 'KEMPAS JAYA RT 006/RW 011', 'nik' => '1404191704840004', 'family_card_number' => '1404190508100002'],
            ['name' => 'DODI YUWANSYAH', 'address' => 'DUSUN GEMILANG II RT 007/RW 003', 'nik' => '1404191910930001', 'family_card_number' => '1404192606180001'],
            ['name' => 'EKO SUTISWO', 'address' => 'JL. DUSUN SUKA JAYA RT 006/RW 002', 'nik' => '1407050512740004', 'family_card_number' => '1407053012071892'],
            ['name' => 'FAUZAN', 'address' => 'DUSUN TUA SAKTI RT 007/RW 004', 'nik' => '1404192410980001', 'family_card_number' => '1404191609210001'],
            ['name' => 'FERI USMAN RAHAYU', 'address' => 'GEMILANG II RT 005/RW 002', 'nik' => '1404195203820004', 'family_card_number' => '1404191712100004'],
            ['name' => 'GIMAN', 'address' => 'DUSUN AIR HITAM RT 001/RW 001', 'nik' => '1404193112610048', 'family_card_number' => '1404191505120010'],
            ['name' => 'GUSDIANTO', 'address' => 'DUSUN KELAPA GADING RT 003/RW 002', 'nik' => '1404190107760015', 'family_card_number' => '1404192905080009'],
            ['name' => 'HARJUNISMAN', 'address' => 'DUSUN AIR HITAM RT 001/RW 001', 'nik' => '1404191606950001', 'family_card_number' => '1404190205120019'],
            ['name' => 'HELMIWATI', 'address' => 'DUSUN AIR HITAM RT 001/RW 001', 'nik' => '1404194612680001', 'family_card_number' => '1404190205120019'],
            ['name' => 'HENDRI GUSMAN', 'address' => 'DUSUN AIR HITAM RT 001/RW 001', 'nik' => '1404190808880001', 'family_card_number' => '1404191408180004'],
            ['name' => 'HERMAN', 'address' => 'DUSUN AIR HITAM RT 001/RW 001', 'nik' => '1404193112620001', 'family_card_number' => '1404190205120019'],
            ['name' => 'HUZAINIYAH', 'address' => 'DUSUN TUA SAKTI RT 007/RW 004', 'nik' => '1404195802740001', 'family_card_number' => '1404192709120037'],
            ['name' => 'ISMA WIRA AGUSTI', 'address' => 'DUSUN SUMBER HARAPAN RT 010/RW 005', 'nik' => '1404191708050001', 'family_card_number' => '1404191309220001'],
            ['name' => 'JURMADI', 'address' => 'DUSUN TUA SAKTI RT 008/RW 004', 'nik' => '1404190907680001', 'family_card_number' => '1404190101070001'],
            ['name' => 'KARTIKA APRILLIANI', 'address' => 'JL. DUSUN SUKAJAYA RT 006/RW 002', 'nik' => '1407056004020005', 'family_card_number' => '1407053012071892'],
            ['name' => 'KUSMONO', 'address' => 'GEMILANG I RT 006/RW 001', 'nik' => '1404190708740004', 'family_card_number' => '1404192912100004'],
            ['name' => 'M. NURDIN', 'address' => 'DUSUN AIR HITAM RT 001/RW 001', 'nik' => '1404193108680001', 'family_card_number' => '1404191702090005'],
            ['name' => 'MANSUR. AZ', 'address' => 'DUSUN AIR HITAM RT 001/RW 001', 'nik' => '1404192811770003', 'family_card_number' => '1404191505120015'],
            ['name' => 'MARDIANA', 'address' => 'DUSUN AIR HITAM RT 003/RW 001', 'nik' => '1404194207730001', 'family_card_number' => '1404191403090020'],
            ['name' => 'MARNO', 'address' => 'PEKAN TUA RT 004/RW 002', 'nik' => '1404190107740004', 'family_card_number' => '1404192311070031'],
            ['name' => 'MELLY SUGIANTY', 'address' => 'JL. DUSUN SUKAJAYA RT 006/RW 002', 'nik' => '1407054504780001', 'family_card_number' => '1407053012071892'],
            ['name' => 'MHD. HADI', 'address' => 'KULIM JAYA RT 002/RW 001', 'nik' => '1410030102910003', 'family_card_number' => '1404191403190005'],
            ['name' => 'MISKON', 'address' => 'DUSUN SRI GEMILANG RT 005/RW 002', 'nik' => '1404190607700001', 'family_card_number' => '1404192405080064'],
            ['name' => 'MISRAN NAWAWI', 'address' => 'DUSUN SRI GEMILANG RT 001/RW 001', 'nik' => '1404190105750004', 'family_card_number' => '1404192910120006'],
            ['name' => 'MUH. SYAIFUDIN', 'address' => 'KULIM JAYA RT 005/RW 002', 'nik' => '1401102404880006', 'family_card_number' => '1404190112160002'],
            ['name' => 'MUHAMMAD FAUZI', 'address' => 'DUSUN TUA SAKTI RT 007/RW 004', 'nik' => '1404193009010001', 'family_card_number' => '1404192709120037'],
            ['name' => 'MUJI IRAWAN', 'address' => 'DUSUN AIR HITAM RT 001/RW 001', 'nik' => '1404190607760001', 'family_card_number' => '1404192311070029'],
            ['name' => 'MUNDAKIR', 'address' => 'DUSUN AIR HITAM RT 001/RW 001', 'nik' => '1404191406860001', 'family_card_number' => '1404192409120006'],
            ['name' => 'MUTAKIM SAMA AMIN', 'address' => 'DUSUN AIR HITAM RT 002/RW 001', 'nik' => '1404190910900001', 'family_card_number' => '1404191202150004'],
            ['name' => 'NANDA HESTIKA WULAN', 'address' => 'KEMPAS JAYA RT 004/RW 011', 'nik' => '1404194809990003', 'family_card_number' => '1404191002160001'],
            ['name' => 'NURJANNAH', 'address' => 'JL. AZKI ARIS NO 05 RT 030/RW 009', 'nik' => '1402014412750005', 'family_card_number' => '1402012105210002'],
            ['name' => 'PONIJAN', 'address' => 'KEMPAS JAYA RT 001/RW 012', 'nik' => '1404193112660022', 'family_card_number' => '1404190806090002'],
            ['name' => 'PONIRAH', 'address' => 'DUSUN AIR HITAM RT 003/RW 001', 'nik' => '1404194909830001', 'family_card_number' => '1404192409070004'],
            ['name' => 'PUJI RAHAYU', 'address' => 'DSN TALUN RT 007/RW 003', 'nik' => '3503137103850001', 'family_card_number' => '3503130806090015'],
            ['name' => 'R. HASMAWATI', 'address' => 'JL. MANGGIS GG MANGGIS RT 003 RW 004', 'nik' => '1402016903710002', 'family_card_number' => '1402010607088725'],
            ['name' => 'R. SYAHRIAL EFENDI', 'address' => 'DUSUN TUA SAKTI RT 007/RW 004', 'nik' => '1404193112530023', 'family_card_number' => '1404190601110001'],
            ['name' => 'RAHMAT SIDIK', 'address' => 'DUSUN AIR HITAM RT 001/RW 001', 'nik' => '1404190902000002', 'family_card_number' => '1404192703130002'],
            ['name' => 'ROIDAH', 'address' => 'DUSUN PASAR RT 014/RW 005', 'nik' => '1409095401660001', 'family_card_number' => '1409091101083593'],
            ['name' => 'ROSMINI', 'address' => 'GEMILANG II RT 007/RW 003', 'nik' => '1404196907870001', 'family_card_number' => '1404191504080002'],
            ['name' => 'RUMLAH', 'address' => 'PERUM DAMAI LANGGENG BLOK III/I NO. 14 RT 006/RW 007', 'nik' => '1471086206700122', 'family_card_number' => '1471081305090006'],
            ['name' => 'RUSTAM EFENDI', 'address' => 'AIR HITAM RT 003/RW 001', 'nik' => '1404190702680002', 'family_card_number' => '1404191403090020'],
            ['name' => 'SAIDI', 'address' => 'DUSUN AIR HITAM RT 001/RW 001', 'nik' => '1404190107890017', 'family_card_number' => '1404192710100006'],
            ['name' => 'SATIMAN', 'address' => 'DUSUN AIR HITAM RT 001/RW 001', 'nik' => '1404193112600023', 'family_card_number' => '1404191712070005'],
            ['name' => 'SINAR YAFLI', 'address' => 'DUSUN TUA SAKTI RT 007/RW 004', 'nik' => '1408073112710007', 'family_card_number' => '1404191511210004'],
            ['name' => 'SITI AISAH', 'address' => 'DUSUN AIR HITAM RT 003/RW 001', 'nik' => '1404197110650002', 'family_card_number' => '1404192910120009'],
            ['name' => 'SUHERMAN', 'address' => 'DUSUN TUA SAKTI RT 008/RW 007', 'nik' => '1404190606780004', 'family_card_number' => '1404192812100007'],
            ['name' => 'SUKARDI', 'address' => 'KEMPAS JAYA RT 004/RW 011', 'nik' => '1404190712770003', 'family_card_number' => '1404190406080023'],
            ['name' => 'SUKIRMAN', 'address' => 'KEMPAS JAYA RT 004/RW 012', 'nik' => '1404190804820003', 'family_card_number' => '1404192812110017'],
            ['name' => 'SUMARYANTO', 'address' => 'JL. AHMAD TAHAR RT 007/RW 002', 'nik' => '1471111208860021', 'family_card_number' => '1402023011150001'],
            ['name' => 'SUPARI', 'address' => 'DUSUN GEMILANG II RT 007/RW 003', 'nik' => '1404191712600002', 'family_card_number' => '1404191909120019'],
            ['name' => 'SUPIAN HADI', 'address' => 'DUSUN AIR HITAM RT 001/RW 001', 'nik' => '1404191505920004', 'family_card_number' => '1404192710100005'],
            ['name' => 'SUPRIADI', 'address' => 'BAYAS JAYA RT 007/RW 006', 'nik' => '1404190407780001', 'family_card_number' => '1404191111070014'],
            ['name' => 'SURYONO', 'address' => 'PERUM DAMAI LANGGENG BLOK III/I NO. 14 RT 006/RW 007', 'nik' => '1471080605630002', 'family_card_number' => '1471081305090006'],
            ['name' => 'SUSANTO', 'address' => 'DUSUN SRI GEMILANG RT 007/RW 003', 'nik' => '1404191506790001', 'family_card_number' => '1404191102080009'],
            ['name' => 'SYAHRIL SYAHBUDIN', 'address' => 'PEKAN TUA RT 007/RW 004', 'nik' => '1404191405820001', 'family_card_number' => '1404190810080005'],
            ['name' => 'TOMI PURWANTO', 'address' => 'KEMPAS JAYA RT 004/RW 012', 'nik' => '1404191010900014', 'family_card_number' => '1404191007180002'],
            ['name' => 'TOPO SUPRIHADI', 'address' => 'GAMPONG RANTAU SELAMAT', 'nik' => '1115081707840002', 'family_card_number' => '1115080107110034'],
            ['name' => 'WARSITO', 'address' => 'DUSUN GEMILANG II RT 007/RW 003', 'nik' => '1404190909760002', 'family_card_number' => '1404190211070029'],
            ['name' => 'YUDHA SYAHPUTRA', 'address' => 'JL. DUSUN SUKAJAYA RT 006/RW 004', 'nik' => '1407050411050001', 'family_card_number' => '1407053012071892'],
            ['name' => 'YUNI AFRIANI', 'address' => 'DUSUN AIR HITAM RT 003/RW 001', 'nik' => '1404195210890004', 'family_card_number' => '1404191403090022'],
            ['name' => 'ZAHRO ALFATMI', 'address' => 'KEMPAS JAYA RT 004/RW 012', 'nik' => '1807194106920003', 'family_card_number' => '1404191007180002'],
            ['name' => 'ZULKIFLI', 'address' => 'KULIM JAYA RT 001/RW 001', 'nik' => '1404081007820001', 'family_card_number' => '1404192606180004'],
            ['name' => 'ZULKIFLI', 'address' => 'PEKAN TUA RT 002/RW 001', 'nik' => '1404190910760001', 'family_card_number' => '1404191503090011']
        ];

        DB::transaction(function () use ($farmers, $farmerGroupId): void {
            foreach ($farmers as $data) {
                Farmer::updateOrCreate(
                    ['nik' => $data['nik']],
                    [
                        'farmer_group_id' => $farmerGroupId,
                        'name' => $data['name'],
                        'address' => $data['address'],
                        'family_card_number' => $data['family_card_number'],
                    ]
                );
            }
        });
    }
}
