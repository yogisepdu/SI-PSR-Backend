<?php

namespace Database\Seeders;

use App\Models\Farmer;
use App\Models\Land;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LandSeeder extends Seeder
{
    public function run(): void
    {
        $lands = [
            ['field_number' => '28', 'farmer_name' => 'ABDUL GANI', 'area' => '0.27', 'document_number' => '65/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '13', 'farmer_name' => 'AGUS SUHERMAN', 'area' => '1.80', 'document_number' => '152/KEC-KPS/2007', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '12', 'farmer_name' => 'AGUS SUHERMAN', 'area' => '1.81', 'document_number' => '154/KEC-KPS/2007', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '70', 'farmer_name' => 'ALI AMPRA', 'area' => '1.02', 'document_number' => '75/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '94', 'farmer_name' => 'ALMIZON', 'area' => '1.25', 'document_number' => '14/PEM-KPS/I/2024', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '43', 'farmer_name' => 'ALMIZON', 'area' => '1.05', 'document_number' => '09/SKT-KLJ/IV/2021/593.2', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '79', 'farmer_name' => 'ALMIZON', 'area' => '1.51', 'document_number' => '117/PEM-KPS/VIII/2023', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '77', 'farmer_name' => 'AMROATI SOLEHAH', 'area' => '0.92', 'document_number' => '31/SKT-KLJ/III/2024/593.2', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '46', 'farmer_name' => 'AZIZAH', 'area' => '2.00', 'document_number' => '12/SKT-KLJ/II/2024/593.2', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '47', 'farmer_name' => 'AZIZAH', 'area' => '2.00', 'document_number' => '15/SKT-KLJ/II/2024/593.2', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '35', 'farmer_name' => 'BUNYAMIN', 'area' => '1.41', 'document_number' => '1167/PEM-KPS/IX/2020', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '48', 'farmer_name' => 'BUNYAMIN', 'area' => '2.00', 'document_number' => '17/SKT-KLJ/II/2024/593.2', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '33', 'farmer_name' => 'DARMEDI', 'area' => '1.00', 'document_number' => '76/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '54', 'farmer_name' => 'DODI YUANSYAH', 'area' => '1.00', 'document_number' => '23/SKT-KLJ/III/2024/593.2', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '23', 'farmer_name' => 'EKO SUTISWO', 'area' => '2.00', 'document_number' => null, 'shm_number' => '05.04.18.09.1.00054', 'description' => 'OK'],
            ['field_number' => '16', 'farmer_name' => 'EKO SUTISWO', 'area' => '2.00', 'document_number' => null, 'shm_number' => '05.04.18.09.1.00060', 'description' => 'OK'],
            ['field_number' => '80', 'farmer_name' => 'FAUZAN', 'area' => '1.30', 'document_number' => '11/PEM-KLJ/II/2024', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '81', 'farmer_name' => 'FAUZAN', 'area' => '1.95', 'document_number' => '10/PEM-KLJ/II/2024', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '89', 'farmer_name' => 'FERI USMAN RAHAYU', 'area' => '1.73', 'document_number' => '47/PEM-KPS/II/2024', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '8', 'farmer_name' => 'GIMAN', 'area' => '0.73', 'document_number' => '35/PEM-KPS/II/2024', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '9', 'farmer_name' => 'GIMAN', 'area' => '1.25', 'document_number' => null, 'shm_number' => '05.04.18.09.1.00103', 'description' => 'OK'],
            ['field_number' => '71', 'farmer_name' => 'GUSDIANTO', 'area' => '0.61', 'document_number' => '62/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '30', 'farmer_name' => 'HARJUNISMAN', 'area' => '0.50', 'document_number' => '66/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '60', 'farmer_name' => 'HELMIWATI', 'area' => '1.99', 'document_number' => '55/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '63', 'farmer_name' => 'HENDRI GUSMAN', 'area' => '2.00', 'document_number' => '59/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '61', 'farmer_name' => 'HERMAN', 'area' => '2.00', 'document_number' => '56/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '74', 'farmer_name' => 'HUZAJIYAH', 'area' => '1.90', 'document_number' => null, 'shm_number' => '05.04.18.09.1.00027', 'description' => 'OK'],
            ['field_number' => '11', 'farmer_name' => 'ISMA WIRA AGUSTI', 'area' => '0.69', 'document_number' => '72/SKKT-DPT/III/2024', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '93', 'farmer_name' => 'JURMADI', 'area' => '1.87', 'document_number' => '32/PEM-KLJ/III/2024', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '92', 'farmer_name' => 'JURMADI', 'area' => '1.13', 'document_number' => '3OPEM-KLJ/III/2024', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '22', 'farmer_name' => 'KARTIKA APRILIANI', 'area' => '1.01', 'document_number' => null, 'shm_number' => '05.04.18.09.1.00055', 'description' => 'OK'],
            ['field_number' => '18', 'farmer_name' => 'KARTIKA APRILIANI', 'area' => '2.00', 'document_number' => null, 'shm_number' => '05.04.18.09.1.00058', 'description' => 'OK'],
            ['field_number' => '91', 'farmer_name' => 'KUSMONO', 'area' => '0.80', 'document_number' => '198/PEM-KPS/IX/2016', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '69', 'farmer_name' => 'M NURDIN', 'area' => '0.62', 'document_number' => '05/PEM-KPS/I/2013', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '45', 'farmer_name' => 'M NURDIN', 'area' => '1.00', 'document_number' => '1429/PEM-KPS/XII/2020', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '1', 'farmer_name' => 'MANSUR AZ', 'area' => '0.55', 'document_number' => '05/SKT-DPT/I/2024/593.2', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '83', 'farmer_name' => 'MANSUR AZ', 'area' => '1.04', 'document_number' => '389/PEM-KPS/X/2012', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '31', 'farmer_name' => 'MANSUR AZ', 'area' => '0.83', 'document_number' => '393/PEM-KPS/XII/2015', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '64', 'farmer_name' => 'MARDIANA', 'area' => '1.99', 'document_number' => '72/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '19', 'farmer_name' => 'MARNO', 'area' => '1.33', 'document_number' => '1416/PEM-KPS/XII/2020', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '20', 'farmer_name' => 'MELLY SUGIANTI', 'area' => '1.99', 'document_number' => null, 'shm_number' => '05.04.18.09.1.00057', 'description' => 'OK'],
            ['field_number' => '17', 'farmer_name' => 'MELLY SUGIANTI', 'area' => '2.00', 'document_number' => null, 'shm_number' => '05.04.18.09.1.00059', 'description' => 'OK'],
            ['field_number' => '62', 'farmer_name' => 'MHD HADI', 'area' => '1.99', 'document_number' => '58/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '15', 'farmer_name' => 'MISKON', 'area' => '0.66', 'document_number' => '36/SKT-KLJ/III/2024/593.2', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '36', 'farmer_name' => 'MISRAN NAWAWI', 'area' => '0.98', 'document_number' => '311/PEM-KPS/IX/2013', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '5', 'farmer_name' => 'MUH SYAIFUDIN', 'area' => '1.89', 'document_number' => '303/PEM-KPS/IX/2022', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '82', 'farmer_name' => 'MUHAMAD FAUZI', 'area' => '1.22', 'document_number' => '18/PEM-KLJ/II/2024', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '24', 'farmer_name' => 'MUJI IRAWAN', 'area' => '0.87', 'document_number' => null, 'shm_number' => '05.04.18.09.1.00108', 'description' => 'REV'],
            ['field_number' => '7', 'farmer_name' => 'MUNDAKIR', 'area' => '1.36', 'document_number' => '02/SKKT-DPT/II/2024', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '73', 'farmer_name' => 'MUNDAKIR', 'area' => '1.06', 'document_number' => '164/PEM-KPS/X1/2019', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '6', 'farmer_name' => 'MUTAKIM SAMA AMIN', 'area' => '1.38', 'document_number' => '01/SKKT-DPT/III/2024', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '58', 'farmer_name' => 'NANDA HESTIKA WULAN', 'area' => '1.46', 'document_number' => '13/SKT-KLJ/II/2024/593.2', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '78', 'farmer_name' => 'NURJANNAH', 'area' => '1.89', 'document_number' => '29/SKT-KLJ/III/2024/593.2', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '37', 'farmer_name' => 'PONIJAN', 'area' => '1.00', 'document_number' => '200/PEM-KPS/VIII/2017', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '29', 'farmer_name' => 'PONIRAH', 'area' => '0.76', 'document_number' => '264/PEM-KPS/X/2021', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '34', 'farmer_name' => 'PONIRAH', 'area' => '0.99', 'document_number' => '16/SKT-KLJ/II/2024/593.2', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '38', 'farmer_name' => 'PUJI RAHAYU', 'area' => '1.53', 'document_number' => '01/PEM-KPS/I/2013', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '86', 'farmer_name' => 'R HASNAWATI', 'area' => '0.40', 'document_number' => '501/KEC-KPS/2009', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '27', 'farmer_name' => 'R. SYAHRIL EFENDI', 'area' => '0.89', 'document_number' => '73/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '14', 'farmer_name' => 'ROIDAH', 'area' => '1.80', 'document_number' => '76/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '52', 'farmer_name' => 'ROSMINI', 'area' => '1.00', 'document_number' => '25/SKT-KLJ/III/2024/593.2', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '67', 'farmer_name' => 'RUMLAH', 'area' => '1.48', 'document_number' => '1424/PEM-KPS/XII/2020', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '65', 'farmer_name' => 'RUSTAM EFENDI', 'area' => '1.97', 'document_number' => '60/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '42', 'farmer_name' => 'SAIDI', 'area' => '1.50', 'document_number' => '91/PEM-KPS/V/2019', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '4', 'farmer_name' => 'SATIMAN', 'area' => '1.96', 'document_number' => '302/PEM-KPS/IX/2022', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '3', 'farmer_name' => 'SATIMAN', 'area' => '0.17', 'document_number' => '03/DKKT-DPT/III/2024', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '75', 'farmer_name' => 'SINAR YAFLI', 'area' => '2.00', 'document_number' => null, 'shm_number' => '05.04.18.09.1.00027', 'description' => 'OK'],
            ['field_number' => '72', 'farmer_name' => 'SITI AISAH', 'area' => '0.72', 'document_number' => '63/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '55', 'farmer_name' => 'SITI AISAH', 'area' => '0.52', 'document_number' => '64/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '49', 'farmer_name' => 'SUHERMAN', 'area' => '0.50', 'document_number' => '1432/PEM-KPS/XII/2020', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '59', 'farmer_name' => 'SUKARDI', 'area' => '1.47', 'document_number' => '14/SKT-KLJ/II/2024/593.2', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '57', 'farmer_name' => 'SUKIRMAN', 'area' => '0.90', 'document_number' => '61/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '50', 'farmer_name' => 'SUMARYANTO', 'area' => '1.96', 'document_number' => '33/SKT-KLJ/III/2024/593.2', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '53', 'farmer_name' => 'SUMARYANTO', 'area' => '1.00', 'document_number' => '52/PEM-KPS/III/2023', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '51', 'farmer_name' => 'SUMARYANTO', 'area' => '1.00', 'document_number' => '22/SKT-KLJ/III/2024/593.2', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '85', 'farmer_name' => 'SUPARI', 'area' => '0.23', 'document_number' => '192/M-KPS/IX/2016', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '88', 'farmer_name' => 'SUPARI', 'area' => '1.19', 'document_number' => '191/PEM-KPS/IX/2016', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '25', 'farmer_name' => 'SUPIAN HADI', 'area' => '0.16', 'document_number' => '19/SKT-KLJ/II/2024/593.2', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '44', 'farmer_name' => 'SUPIAN HADI', 'area' => '1.99', 'document_number' => '20/SKT-KLJ/II/2024/593.2', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '2', 'farmer_name' => 'SUPRIADI', 'area' => '0.28', 'document_number' => '10/SKKT-DPT/III/2024/593', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '66', 'farmer_name' => 'SURYONO', 'area' => '1.03', 'document_number' => '1134/PEM-KPS/XII/2020', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '68', 'farmer_name' => 'SURYONO', 'area' => '1.66', 'document_number' => '1425/PEM-KPS/XII/2020', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '56', 'farmer_name' => 'SUSANTO', 'area' => '1.98', 'document_number' => '71/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '32', 'farmer_name' => 'SYAHRIL SYAHBUDIN', 'area' => '1.55', 'document_number' => '68/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '40', 'farmer_name' => 'TOMI PURWANTO', 'area' => '2.00', 'document_number' => '950/PEM-KPS/IX/2020', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '10', 'farmer_name' => 'TOPO SUPRIHADI', 'area' => '0.90', 'document_number' => '791/KEC-KPS/2009', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '87', 'farmer_name' => 'WARSITO', 'area' => '0.41', 'document_number' => '44/PEM-KPS/II/2024', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '21', 'farmer_name' => 'YUDHA SAPUTRA', 'area' => '1.99', 'document_number' => null, 'shm_number' => '05.04.18.09.1.00056', 'description' => 'OK'],
            ['field_number' => '76', 'farmer_name' => 'YUNI AFRIANI', 'area' => '0.75', 'document_number' => '46/PEM-KLJ/V/2024', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '41', 'farmer_name' => 'ZAHRO ALFATMI', 'area' => '2.00', 'document_number' => '951/PEM-KPS/IX/2020', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '90', 'farmer_name' => 'ZULKIFLI', 'area' => '0.78', 'document_number' => '100/PEM-KPS/III/2015', 'shm_number' => null, 'description' => 'OK'],
            ['field_number' => '39', 'farmer_name' => 'ZULKIFLI', 'area' => '0.76', 'document_number' => '69/SKT-KLJ/IX/23/593.2', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '84', 'farmer_name' => 'FERI USMAN RAHAYU', 'area' => '0.94', 'document_number' => '43/PEM-KPS/II/2024', 'shm_number' => null, 'description' => 'REV'],
            ['field_number' => '26', 'farmer_name' => 'RAHMAT SIDIK', 'area' => '0.60', 'document_number' => '21/SKT-KLJ/II/2024/593.2', 'shm_number' => null, 'description' => 'OK']
        ];

        // Penyesuaian nama pada data lahan agar cocok dengan nama di FarmerSeeder.
        $farmerNameAliases = [
            'ALI AMPRA' => 'ALI AMRA',
            'AMROATI SOLEHAH' => 'AMROATI SOLEHA',
            'DODI YUANSYAH' => 'DODI YUWANSYAH',
            'HUZAJIYAH' => 'HUZAINIYAH',
            'KARTIKA APRILIANI' => 'KARTIKA APRILLIANI',
            'M NURDIN' => 'M. NURDIN',
            'MANSUR AZ' => 'MANSUR. AZ',
            'MELLY SUGIANTI' => 'MELLY SUGIANTY',
            'MHD HADI' => 'MHD. HADI',
            'MUH SYAIFUDIN' => 'MUH. SYAIFUDIN',
            'MUHAMAD FAUZI' => 'MUHAMMAD FAUZI',
            'R HASNAWATI' => 'R. HASMAWATI',
            'R. SYAHRIL EFENDI' => 'R. SYAHRIAL EFENDI',
            'YUDHA SAPUTRA' => 'YUDHA SYAHPUTRA',
        ];

        $missingFarmers = [];
        $insertedOrUpdated = 0;

        DB::transaction(function () use ($lands, $farmerNameAliases, &$missingFarmers, &$insertedOrUpdated): void {
            foreach ($lands as $data) {
                $lookupName = $farmerNameAliases[$data['farmer_name']] ?? $data['farmer_name'];

                $farmer = Farmer::query()
                    ->whereRaw('UPPER(TRIM(name)) = ?', [mb_strtoupper(trim($lookupName))])
                    ->first();

                if (! $farmer) {
                    $missingFarmers[] = $data['farmer_name'];
                    continue;
                }

                Land::updateOrCreate(
                    [
                        'farmer_id' => $farmer->id,
                        'field_number' => $data['field_number'],
                    ],
                    [
                        'area' => $data['area'],
                        'document_number' => $data['document_number'],
                        'shm_number' => $data['shm_number'],
                        'description' => $data['description'],
                        // Koordinat multi-titik akan dimasukkan melalui tabel land_coordinates.
                        'x' => null,
                        'y' => null,
                        'x_1' => null,
                        'y_1' => null,
                    ]
                );

                $insertedOrUpdated++;
            }
        });

        $this->command?->info("Data lahan berhasil diproses: {$insertedOrUpdated} baris.");

        if ($missingFarmers !== []) {
            $missingFarmers = array_values(array_unique($missingFarmers));

            $this->command?->warn(
                'Data lahan dilewati karena pemilik belum ada di tabel farmers: ' .
                    implode(', ', $missingFarmers)
            );
        }
    }
}
