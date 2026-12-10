<?php

namespace App\Filament\Resources\Assignments\Pages;

use App\Filament\Resources\Assignments\AssignmentResource;
use App\Models\Assignment;
use App\Models\Farmer;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateAssignment extends CreateRecord
{
    protected static string $resource = AssignmentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['assigned_by'] = auth()->id();
        $data['assigned_at'] = $data['assigned_at'] ?? now();
        $data['is_active'] = true;

        return $data;
    }

    protected function handleRecordCreation(array $data): Assignment
    {
        return DB::transaction(function () use ($data): Assignment {
            $farmerIds = array_values(array_unique(
                array_map('intval', $data['farmer_ids'] ?? [])
            ));

            if (empty($farmerIds)) {
                throw ValidationException::withMessages([
                    'data.farmer_ids' => 'Pilih minimal satu petani.',
                ]);
            }

            // Pastikan akun yang dipilih benar-benar petugas aktif.
            $petugas = User::query()
                ->whereKey($data['user_id'])
                ->where('is_active', true)
                ->whereHas(
                    'roles',
                    fn($query) =>
                    $query->where('name', 'petugas')
                )
                ->exists();

            if (! $petugas) {
                throw ValidationException::withMessages([
                    'data.user_id' => 'Akun yang dipilih bukan petugas aktif.',
                ]);
            }

            // Kunci baris petani agar tidak ditugaskan bersamaan
            // oleh Admin lain dalam transaksi yang berbeda.
            $farmers = Farmer::query()
                ->whereIn('id', $farmerIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($farmers->count() !== count($farmerIds)) {
                throw ValidationException::withMessages([
                    'data.farmer_ids' => 'Terdapat petani yang tidak ditemukan.',
                ]);
            }

            // Periksa seluruh petani sebelum membuat penugasan.
            $alreadyAssigned = Assignment::query()
                ->whereIn('farmer_id', $farmerIds)
                ->where('is_active', true)
                ->exists();

            if ($alreadyAssigned) {
                throw ValidationException::withMessages([
                    'data.farmer_ids' => 'Salah satu atau beberapa petani sudah memiliki penugasan aktif. Periksa kembali pilihan petani.',
                ]);
            }

            unset($data['farmer_ids']);

            $firstAssignment = null;

            foreach ($farmerIds as $farmerId) {
                $assignment = Assignment::create([
                    ...$data,
                    'farmer_id' => $farmerId,
                ]);

                $firstAssignment ??= $assignment;
            }

            return $firstAssignment;
        });
    }

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
