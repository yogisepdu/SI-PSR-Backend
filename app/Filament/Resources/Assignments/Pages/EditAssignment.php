<?php

namespace App\Filament\Resources\Assignments\Pages;

use App\Filament\Resources\Assignments\AssignmentResource;
use App\Models\Assignment;
use App\Models\Farmer;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EditAssignment extends EditRecord
{
    protected static string $resource = AssignmentResource::class;

    protected function handleRecordUpdate($record, array $data): Assignment
    {
        return DB::transaction(function () use ($record, $data): Assignment {
            Farmer::query()
                ->whereKey($data['farmer_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $hasOtherActiveAssignment = Assignment::query()
                ->where('farmer_id', $data['farmer_id'])
                ->where('is_active', true)
                ->whereKeyNot($record->id)
                ->exists();

            if ($hasOtherActiveAssignment) {
                throw ValidationException::withMessages([
                    'data.farmer_id' => 'Petani ini sudah memiliki penugasan aktif kepada petugas lain.',
                ]);
            }

            $data['assigned_by'] = $record->assigned_by;
            $data['is_active'] = $record->is_active;

            $record->update($data);

            return $record->refresh();
        });
    }
}
