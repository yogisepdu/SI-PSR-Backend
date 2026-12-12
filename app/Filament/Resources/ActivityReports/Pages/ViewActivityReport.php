<?php

namespace App\Filament\Resources\ActivityReports\Pages;

use App\Filament\Resources\ActivityReports\ActivityReportResource;
use App\Models\ActivityReport;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

use App\Services\ActivityBudgetService;

class ViewActivityReport extends ViewRecord
{
    protected static string $resource = ActivityReportResource::class;

    /*
    |--------------------------------------------------------------------------
    | HEADER ACTIONS
    |--------------------------------------------------------------------------
    */

    protected function getHeaderActions(): array
    {
        return [
            Action::make('approve')
                ->label('Setujui Laporan')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->size('lg')
                ->visible(
                    fn(): bool =>
                    auth()->user()?->hasAnyRole(['super_admin', 'admin'])
                        && $this->record->status === 'submitted'
                )
                ->requiresConfirmation()
                ->modalWidth('lg')
                ->modalHeading('Persetujuan Laporan Kegiatan')
                ->modalDescription(
                    'Pastikan seluruh informasi, rincian aktivitas, dan dokumentasi sudah diperiksa sebelum menyetujui laporan.'
                )
                ->modalSubmitActionLabel('Ya, Setujui Laporan')
                ->modalCancelActionLabel('Periksa Kembali')
                ->action(function (): void {
                    app(ActivityBudgetService::class)->approveReport(
                        $this->record,
                        (int) Auth::id()
                    );

                    Notification::make()
                        ->title('Laporan berhasil disetujui')
                        ->body('Laporan telah menjadi realisasi resmi kegiatan.')
                        ->success()
                        ->send();

                    $this->redirect(
                        static::getResource()::getUrl('view', [
                            'record' => $this->record,
                        ])
                    );
                }),

            Action::make('reject')
                ->label('Tolak Laporan')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->size('lg')
                ->visible(
                    fn(): bool =>
                    auth()->user()?->hasAnyRole(['super_admin', 'admin'])
                        && $this->record->status === 'submitted'
                )
                ->schema([
                    Textarea::make('review_notes')
                        ->label('Alasan Penolakan')
                        ->placeholder(
                            'Tuliskan alasan penolakan secara jelas...'
                        )
                        ->required()
                        ->rows(5)
                        ->maxLength(5000)
                        ->helperText(
                            'Alasan ini akan menjadi informasi bagi Petugas untuk memperbaiki laporan.'
                        ),
                ])
                ->modalWidth('lg')
                ->modalHeading('Penolakan Laporan Kegiatan')
                ->modalDescription(
                    'Tuliskan alasan penolakan agar Petugas mengetahui bagian yang harus diperbaiki.'
                )
                ->modalSubmitActionLabel('Ya, Tolak Laporan')
                ->modalCancelActionLabel('Batal')
                ->action(function (array $data): void {
                    app(ActivityBudgetService::class)->rejectReport(
                        $this->record,
                        (int) Auth::id(),
                        $data['review_notes']
                    );

                    Notification::make()
                        ->title('Laporan berhasil ditolak')
                        ->body('Volume laporan telah dikembalikan ke ketersediaan anggaran.')
                        ->success()
                        ->send();

                    $this->redirect(
                        static::getResource()::getUrl('view', [
                            'record' => $this->record,
                        ])
                    );
                }),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL LAPORAN
    |--------------------------------------------------------------------------
    */

    public function infolist(Schema $schema): Schema
    {
        return $schema->components([

            /*
            |--------------------------------------------------------------------------
            | BARIS 1 - INFORMASI LAPORAN
            |--------------------------------------------------------------------------
            */

            Section::make('Informasi Laporan')
                ->icon('heroicon-o-document-text')
                ->columnSpan(1)
                ->columns([
                    'default' => 1,
                    'md' => 2,
                    'xl' => 3,
                ])
                ->compact()
                ->schema([
                    TextEntry::make('uuid')
                        ->label('ID Laporan')
                        ->copyable()
                        ->columnSpan(2),

                    TextEntry::make('status')
                        ->label('Status')
                        ->badge()
                        ->formatStateUsing(fn(?string $state): string => match ($state) {
                            'draft' => 'Draft',
                            'submitted' => 'Menunggu Pemeriksaan',
                            'approved' => 'Disetujui',
                            'rejected' => 'Ditolak',
                            default => ucfirst($state ?? '-'),
                        })
                        ->color(fn(?string $state): string => match ($state) {
                            'draft' => 'gray',
                            'submitted' => 'warning',
                            'approved' => 'success',
                            'rejected' => 'danger',
                            default => 'gray',
                        }),

                    TextEntry::make('report_date')
                        ->label('Tanggal Kegiatan')
                        ->date('d F Y'),

                    TextEntry::make('submitted_at')
                        ->label('Tanggal Pengiriman')
                        ->dateTime('d/m/Y H:i')
                        ->placeholder('-'),

                    TextEntry::make('created_at')
                        ->label('Dibuat Pada')
                        ->dateTime('d/m/Y H:i')
                        ->placeholder('-'),
                ]),

            /*
            |--------------------------------------------------------------------------
            | BARIS 1 - INFORMASI PETUGAS DAN PETANI
            |--------------------------------------------------------------------------
            */

            Section::make('Informasi Petugas dan Petani')
                ->icon('heroicon-o-users')
                ->columnSpan(1)
                ->columns([
                    'default' => 1,
                    'md' => 2,
                ])
                ->compact()
                ->schema([
                    TextEntry::make('user.name')
                        ->label('Nama Petugas'),

                    TextEntry::make('assignment.farmer.name')
                        ->label('Nama Petani'),

                    TextEntry::make('assignment.farmer.nik')
                        ->label('NIK Petani')
                        ->placeholder('-'),

                    TextEntry::make('assignment.farmer.farmerGroup.name')
                        ->label('Kelompok Tani'),

                    TextEntry::make('assignment.farmer.address')
                        ->label('Alamat Petani')
                        ->columnSpanFull()
                        ->placeholder('-'),
                ]),

            /*
            |--------------------------------------------------------------------------
            | BARIS 2 - INFORMASI LAHAN DAN TAHAPAN
            |--------------------------------------------------------------------------
            */

            Section::make('Informasi Lahan dan Tahapan')
                ->icon('heroicon-o-map')
                ->columnSpan(1)
                ->columns([
                    'default' => 1,
                    'md' => 2,
                    'xl' => 3,
                ])
                ->compact()
                ->schema([
                    TextEntry::make('land.field_number')
                        ->label('Nomor Bidang'),

                    TextEntry::make('land.area')
                        ->label('Luas Lahan')
                        ->suffix(' Ha'),

                    TextEntry::make('land.document_number')
                        ->label('Nomor Surat')
                        ->placeholder('-'),

                    TextEntry::make('land.shm_number')
                        ->label('Nomor SHM')
                        ->placeholder('-'),

                    TextEntry::make('activityStage.code')
                        ->label('Kode Tahapan'),

                    TextEntry::make('activityStage.name')
                        ->label('Nama Tahapan'),
                ]),

            /*
            |--------------------------------------------------------------------------
            | BARIS 2 - CATATAN DAN PEMERIKSAAN
            |--------------------------------------------------------------------------
            */

            Section::make('Catatan dan Pemeriksaan')
                ->icon('heroicon-o-chat-bubble-left-right')
                ->columnSpan(1)
                ->columns(2)
                ->compact()
                ->schema([
                    TextEntry::make('notes')
                        ->label('Catatan Petugas')
                        ->placeholder('Tidak ada catatan.')
                        ->columnSpanFull(),

                    TextEntry::make('review_notes')
                        ->label('Catatan Pemeriksa / Alasan Penolakan')
                        ->placeholder('Belum ada catatan pemeriksaan.')
                        ->columnSpanFull(),

                    TextEntry::make('reviewer.name')
                        ->label('Diperiksa Oleh')
                        ->placeholder('Belum diperiksa')
                        ->visible(
                            fn(ActivityReport $record): bool =>
                            in_array($record->status, ['approved', 'rejected'])
                        ),

                    TextEntry::make('reviewed_at')
                        ->label('Waktu Pemeriksaan')
                        ->dateTime('d/m/Y H:i')
                        ->placeholder('-')
                        ->visible(
                            fn(ActivityReport $record): bool =>
                            in_array($record->status, ['approved', 'rejected'])
                        ),
                ]),

            /*
            |--------------------------------------------------------------------------
            | BARIS 3 - RINCIAN KEGIATAN DAN DOKUMENTASI
            |--------------------------------------------------------------------------
            */

            Section::make('Rincian Kegiatan dan Dokumentasi')
                ->icon('heroicon-o-clipboard-document-list')
                ->columnSpanFull()
                ->compact()
                ->schema([
                    RepeatableEntry::make('items')
                        ->label('')
                        ->contained(true)
                        ->columns(1)
                        ->schema([
                            TextEntry::make('activity.name')
                                ->label('Nama Aktivitas')
                                ->weight('bold')
                                ->columnSpanFull(),

                            TextEntry::make('activity.code')
                                ->label('Kode Aktivitas'),

                            TextEntry::make('volume')
                                ->label('Volume')
                                ->suffix(fn($record) => ' ' . ($record->unit ?? '')),

                            TextEntry::make('notes')
                                ->label('Catatan Aktivitas')
                                ->placeholder('Tidak ada catatan')
                                ->columnSpanFull(),

                            RepeatableEntry::make('photos')
                                ->label('Dokumentasi Lapangan')
                                ->contained(false)
                                ->columns([
                                    'default' => 2,
                                    'md' => 3,
                                    'xl' => 4,
                                ])
                                ->schema([
                                    TextEntry::make('file_path')
                                        ->label('')
                                        ->formatStateUsing(function ($state): string {
                                            if (! $state) {
                                                return 'Foto tidak tersedia.';
                                            }

                                            $url = '/storage/' . ltrim($state, '/');

                                            return '
                                                <a
                                                    href="' . e($url) . '"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    style="display:block;"
                                                >
                                                    <img
                                                        src="' . e($url) . '"
                                                        alt="Dokumentasi kegiatan"
                                                        style="
                                                            display:block;
                                                            width:100%;
                                                            height:220px;
                                                            object-fit:cover;
                                                            border-radius:12px;
                                                            border:1px solid #e5e7eb;
                                                            background:#f8fafc;
                                                        "
                                                    />
                                                </a>
                                            ';
                                        })
                                        ->html()
                                        ->columnSpanFull(),

                                    TextEntry::make('caption')
                                        ->label('Keterangan')
                                        ->placeholder('-')
                                        ->limit(55),

                                    TextEntry::make('taken_at')
                                        ->label('Waktu Pengambilan')
                                        ->dateTime('d/m/Y H:i')
                                        ->placeholder('-'),

                                    TextEntry::make('latitude')
                                        ->label('Latitude')
                                        ->placeholder('-'),

                                    TextEntry::make('longitude')
                                        ->label('Longitude')
                                        ->placeholder('-'),

                                    TextEntry::make('latitude')
                                        ->label('Lokasi GPS')
                                        ->formatStateUsing(function ($state, $record): string {
                                            $latitude = $record->latitude;
                                            $longitude = $record->longitude;

                                            $valid = is_numeric($latitude)
                                                && is_numeric($longitude)
                                                && (float) $latitude >= -90
                                                && (float) $latitude <= 90
                                                && (float) $longitude >= -180
                                                && (float) $longitude <= 180;

                                            if (! $valid) {
                                                return 'GPS tidak tersedia';
                                            }

                                            $url = 'https://www.google.com/maps?q='
                                                . (float) $latitude . ','
                                                . (float) $longitude;

                                            return '
                                                <a
                                                    href="' . e($url) . '"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    style="
                                                        color:#2563eb;
                                                        font-weight:600;
                                                        text-decoration:none;
                                                    "
                                                >
                                                    📍 Buka Google Maps
                                                </a>
                                            ';
                                        })
                                        ->html(),
                                ])
                                ->columnSpanFull(),
                        ]),
                ]),
        ]);
    }
}
