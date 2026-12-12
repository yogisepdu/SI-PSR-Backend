@php

    $formatVolume = function ($value) {
        $formatted = number_format((float) $value, 4, ',', '.');

        return preg_replace('/,?0+$/', '', $formatted);
    };

    $formatMoney = function ($value) {
        return 'Rp ' . number_format((float) $value, 0, ',', '.');
    };

    $totalInitialVolume = $items->sum('initial_volume');
    $totalApprovedVolume = $items->sum('approved_volume');
    $totalSubmittedVolume = $items->sum('submitted_volume');

    $stage = $record->activityStage;
    $farmerGroup = $record->farmerGroup;
@endphp

<style>
    .psr-progress {
        color: #1e293b;
        font-size: 13px;
    }

    .psr-progress * {
        box-sizing: border-box;
    }

    .psr-header {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        padding: 18px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 18px;
    }

    .psr-info {
        flex: 1 1 150px;
        min-width: 0;
    }

    .psr-info-label {
        color: #64748b;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .psr-info-value {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        overflow-wrap: anywhere;
    }

    .psr-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }

    .psr-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        background: #fff;
        min-width: 0;
    }

    .psr-card-label {
        font-size: 11px;
        color: #64748b;
        margin-bottom: 9px;
    }

    .psr-card-value {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        overflow-wrap: anywhere;
    }

    .psr-card-green {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .psr-card-blue {
        background: #eff6ff;
        border-color: #bfdbfe;
    }

    .psr-card-orange {
        background: #fff7ed;
        border-color: #fed7aa;
    }

    .psr-card-purple {
        background: #faf5ff;
        border-color: #e9d5ff;
    }

    .psr-progress-overview {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        padding: 17px;
        border-radius: 12px;
        margin-bottom: 22px;
    }

    .psr-progress-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
    }

    .psr-progress-title {
        font-weight: 700;
        color: #166534;
    }

    .psr-progress-percent {
        font-size: 24px;
        font-weight: 800;
        color: #15803d;
    }

    .psr-progress-track {
        height: 10px;
        width: 100%;
        border-radius: 20px;
        background: #dcfce7;
        overflow: hidden;
    }

    .psr-progress-fill {
        height: 100%;
        border-radius: 20px;
        background: #16a34a;
    }

    .psr-section-title {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 5px;
    }

    .psr-section-description {
        color: #64748b;
        font-size: 11px;
        margin-bottom: 14px;
    }

    .psr-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }

    .psr-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
        font-size: 12px;
        text-align: left;
    }

    .psr-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .04em;
        padding: 13px 11px;
        white-space: nowrap;
        border-bottom: 1px solid #e2e8f0;
    }

    .psr-table td {
        padding: 13px 11px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
        vertical-align: middle;
    }

    .psr-table tr:last-child td {
        border-bottom: none;
    }

    .psr-activity-name {
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 4px;
    }

    .psr-code {
        display: inline-block;
        color: #1d4ed8;
        background: #eff6ff;
        border-radius: 5px;
        padding: 3px 7px;
        font-size: 10px;
        font-weight: 700;
    }

    .psr-number {
        white-space: nowrap;
        font-weight: 600;
    }

    .psr-value-approved {
        color: #15803d;
        font-weight: 700;
    }

    .psr-value-pending {
        color: #b45309;
        font-weight: 700;
    }

    .psr-value-remaining {
        color: #1d4ed8;
        font-weight: 700;
    }

    .psr-mini-progress {
        min-width: 95px;
    }

    .psr-mini-progress-label {
        color: #15803d;
        font-weight: 700;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .psr-mini-track {
        width: 100%;
        height: 6px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
    }

    .psr-mini-fill {
        height: 100%;
        background: #16a34a;
        border-radius: 10px;
    }

    .psr-empty {
        text-align: center;
        padding: 30px;
        color: #64748b;
    }

    @media (max-width: 760px) {
        .psr-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 420px) {
        .psr-summary {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="psr-progress">

    {{-- INFORMASI KELOMPOK DAN TAHAPAN --}}
    <div class="psr-header">
        <div class="psr-info">
            <div class="psr-info-label">Kelompok Tani</div>
            <div class="psr-info-value">
                {{ $farmerGroup?->name ?? '-' }}
            </div>
        </div>

        <div class="psr-info">
            <div class="psr-info-label">Tahapan Kegiatan</div>
            <div class="psr-info-value">
                {{ $stage?->code ?? '-' }} - {{ $stage?->name ?? '-' }}
            </div>
        </div>

        <div class="psr-info">
            <div class="psr-info-label">Luas Areal</div>
            <div class="psr-info-value">
                {{ $formatVolume($record->area_snapshot) }} Ha
            </div>
        </div>

        <div class="psr-info">
            <div class="psr-info-label">Jumlah Kegiatan</div>
            <div class="psr-info-value">
                {{ $items->count() }} Kegiatan
            </div>
        </div>
    </div>

    {{-- KARTU RINGKASAN ANGGARAN --}}
    <div class="psr-summary">

        <div class="psr-card psr-card-blue">
            <div class="psr-card-label">Total Anggaran Awal</div>
            <div class="psr-card-value">
                {{ $formatMoney($totalInitialAmount) }}
            </div>
        </div>

        <div class="psr-card psr-card-green">
            <div class="psr-card-label">Nilai Disetujui</div>
            <div class="psr-card-value" style="color:#15803d">
                {{ $formatMoney($totalApprovedAmount) }}
            </div>
        </div>

        <div class="psr-card psr-card-orange">
            <div class="psr-card-label">Nilai Menunggu</div>
            <div class="psr-card-value" style="color:#c2410c">
                {{ $formatMoney($items->sum(fn($item) => $item['submitted_volume'] * $item['unit_price'])) }}
            </div>
        </div>

        <div class="psr-card psr-card-purple">
            <div class="psr-card-label">Nilai Anggaran Tersisa</div>
            <div class="psr-card-value" style="color:#7e22ce">
                {{ $formatMoney($totalRemainingAmount) }}
            </div>
        </div>

    </div>

    {{-- PROGRES KESELURUHAN --}}
    <div class="psr-progress-overview">
        <div class="psr-progress-top">
            <div>
                <div class="psr-progress-title">Progres Keseluruhan Tahapan</div>
                <div class="psr-info-label">
                    Berdasarkan nilai kegiatan yang telah disetujui.
                </div>
            </div>

            <div class="psr-progress-percent">
                {{ number_format($progress, 2, ',', '.') }}%
            </div>
        </div>

        <div class="psr-progress-track">
            <div class="psr-progress-fill" style="width: {{ $progress }}%"></div>
        </div>
    </div>

    {{-- TABEL RINCIAN KEGIATAN --}}
    <div>
        <div class="psr-section-title">Rincian Progres Setiap Kegiatan</div>
        <div class="psr-section-description">
            Informasi volume, realisasi, laporan menunggu, dan sisa anggaran.
        </div>

        <div class="psr-table-wrapper">
            <table class="psr-table">
                <thead>
                    <tr>
                        <th style="width:40px">No.</th>
                        <th>Kegiatan</th>
                        <th>Volume Awal</th>
                        <th>Disetujui</th>
                        <th>Menunggu</th>
                        <th>Sisa Volume</th>
                        <th>Progres</th>
                        <th>Nilai Anggaran</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($items as $index => $item)
                        @php
                            $itemProgress = min(100, max(0, (float) $item['progress_percentage']));
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <div class="psr-activity-name">
                                    {{ $item['activity_name'] ?? '-' }}
                                </div>
                                <span class="psr-code">
                                    {{ $item['activity_code'] ?? '-' }}
                                </span>
                            </td>

                            <td class="psr-number">
                                {{ $formatVolume($item['initial_volume']) }}
                                {{ $item['unit'] }}
                            </td>

                            <td class="psr-number psr-value-approved">
                                {{ $formatVolume($item['approved_volume']) }}
                                {{ $item['unit'] }}
                            </td>

                            <td class="psr-number psr-value-pending">
                                {{ $formatVolume($item['submitted_volume']) }}
                                {{ $item['unit'] }}
                            </td>

                            <td class="psr-number psr-value-remaining">
                                {{ $formatVolume($item['remaining_volume']) }}
                                {{ $item['unit'] }}
                            </td>

                            <td>
                                <div class="psr-mini-progress">
                                    <div class="psr-mini-progress-label">
                                        {{ number_format($itemProgress, 2, ',', '.') }}%
                                    </div>

                                    <div class="psr-mini-track">
                                        <div class="psr-mini-fill" style="width: {{ $itemProgress }}%"></div>
                                    </div>
                                </div>
                            </td>

                            <td class="psr-number">
                                {{ $formatMoney($item['initial_amount']) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="psr-empty" colspan="8">
                                Belum ada rincian kegiatan dalam anggaran ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
