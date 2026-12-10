<?php

namespace App\Filament\Resources\Assignments\Schemas;

use App\Models\Assignment;
use App\Models\Farmer;
use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class AssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Penugasan')
                    ->description('Pilih petugas dan satu atau beberapa petani yang menjadi tanggung jawabnya.')
                    ->schema([
                        Select::make('user_id')
                            ->label('Petugas')
                            ->options(
                                fn(): array => User::query()
                                    ->where('is_active', true)
                                    ->whereHas(
                                        'roles',
                                        fn(Builder $query) =>
                                        $query->where('name', 'petugas')
                                    )
                                    ->orderBy('name')
                                    ->pluck('name', 'id')
                                    ->all()
                            )
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false)
                            ->placeholder('Pilih Petugas')
                            ->columnSpanFull(),

                        // Digunakan ketika membuat penugasan baru.
                        Select::make('farmer_ids')
                            ->label('Pilih Petani')
                            ->multiple()
                            ->options(
                                fn(): array => Farmer::query()
                                    ->whereDoesntHave(
                                        'assignments',
                                        fn(Builder $query) =>
                                        $query->where('is_active', true)
                                    )
                                    ->with('farmerGroup')
                                    ->orderBy('name')
                                    ->get()
                                    ->mapWithKeys(fn(Farmer $farmer) => [
                                        $farmer->id => $farmer->name
                                            . ' — '
                                            . ($farmer->farmerGroup?->name ?? 'Tanpa Kelompok Tani'),
                                    ])
                                    ->all()
                            )
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false)
                            ->visibleOn('create')
                            ->placeholder('Pilih satu atau beberapa petani')
                            ->helperText('Kamu dapat memilih lebih dari satu petani sekaligus. Petani yang sudah memiliki penugasan aktif tidak ditampilkan.')
                            ->columnSpanFull(),

                        // Digunakan ketika mengubah penugasan yang sudah ada.
                        Select::make('farmer_id')
                            ->label('Petani')
                            ->options(function (?Assignment $record): array {
                                return Farmer::query()
                                    ->where(function (Builder $query) use ($record) {
                                        $query->whereDoesntHave(
                                            'assignments',
                                            fn(Builder $assignmentQuery) =>
                                            $assignmentQuery->where('is_active', true)
                                        );

                                        if ($record) {
                                            $query->orWhereKey($record->farmer_id);
                                        }
                                    })
                                    ->with('farmerGroup')
                                    ->orderBy('name')
                                    ->get()
                                    ->mapWithKeys(fn(Farmer $farmer) => [
                                        $farmer->id => $farmer->name
                                            . ' — '
                                            . ($farmer->farmerGroup?->name ?? 'Tanpa Kelompok Tani'),
                                    ])
                                    ->all();
                            })
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false)
                            ->visibleOn('edit')
                            ->placeholder('Pilih Petani')
                            ->columnSpanFull(),

                        DateTimePicker::make('assigned_at')
                            ->label('Tanggal Penugasan')
                            ->default(now())
                            ->required()
                            ->seconds(false)
                            ->native(false),

                        Textarea::make('notes')
                            ->label('Catatan Penugasan')
                            ->placeholder('Masukkan catatan jika diperlukan...')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columnspanFull(),
            ]);
    }
}
