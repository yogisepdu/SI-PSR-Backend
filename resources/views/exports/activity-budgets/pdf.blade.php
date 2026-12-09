<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rencana Anggaran Biaya</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 22px 25px;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 9px;
            color: #222;
        }

        .header {
            text-align: center;
            line-height: 1.5;
            margin-bottom: 18px;
        }

        .header h2 {
            font-size: 15px;
            margin: 0;
            font-weight: bold;
        }

        .header h3 {
            font-size: 12px;
            margin: 2px 0;
        }

        .header p {
            font-size: 10px;
            margin: 3px 0;
        }

        .info {
            margin-bottom: 12px;
            width: 100%;
        }

        .info td {
            padding: 3px 5px;
        }

        table.rab {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .rab th,
        .rab td {
            border: 1px solid #333;
            padding: 5px 4px;
            vertical-align: middle;
        }

        .rab th {
            background: #e5e1d3;
            text-align: center;
            font-weight: bold;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .stage-row td {
            background: #f1f1f1;
            font-weight: bold;
        }

        .work-row td {
            background: #dedede;
            font-weight: bold;
        }

        .subtotal td {
            background: #f1f1f1;
            font-weight: bold;
        }

        .total td {
            background: #e5e1d3;
            font-weight: bold;
            font-size: 10px;
        }

        .footer {
            margin-top: 12px;
            font-size: 8px;
            text-align: right;
        }

        .amount {
            white-space: nowrap;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>RENCANA ANGGARAN BIAYA</h2>
        <h3>PEREMAJAAN SAWIT RAKYAT (PSR)</h3>
        <h3>{{ strtoupper($budget->farmerGroup->name) }}</h3>
        <p>
            {{ strtoupper($budget->activityStage->name) }}
            ({{ $budget->activityStage->code }})
        </p>
    </div>

    <table class="info">
        <tr>
            <td width="15%"><strong>Kelompok Tani</strong></td>
            <td width="45%">: {{ $budget->farmerGroup->name }}</td>
            <td width="18%"><strong>Luas Areal</strong></td>
            <td>: {{ number_format($area, 4, ',', '.') }} Ha</td>
        </tr>
        <tr>
            <td><strong>Tahapan</strong></td>
            <td>: {{ $budget->activityStage->code }} - {{ $budget->activityStage->name }}</td>
            <td><strong>Jumlah Kegiatan</strong></td>
            <td>: {{ $budget->items->count() }} Kegiatan</td>
        </tr>
    </table>

    <table class="rab">
        <thead>
            <tr>
                <th rowspan="2" width="5%">Kode</th>
                <th rowspan="2" width="28%">Keterangan</th>
                <th rowspan="2" width="17%">Norma</th>
                <th colspan="3">Rincian Perhitungan</th>
                <th rowspan="2" width="16%">Jumlah (Rp)</th>
            </tr>
            <tr>
                <th width="11%">Volume</th>
                <th width="8%">Satuan</th>
                <th width="15%">Harga Satuan</th>
            </tr>
            <tr>
                <th>1</th>
                <th>2</th>
                <th>3</th>
                <th>4</th>
                <th>5</th>
                <th>6</th>
                <th>7 = (4 x 6)</th>
            </tr>
        </thead>

        <tbody>
            <tr class="stage-row">
                <td colspan="3">
                    {{ $budget->activityStage->code }}
                    - {{ strtoupper($budget->activityStage->name) }}
                </td>
                <td class="right" colspan="3">
                    PELAKSANAAN PEKERJAAN LAPANGAN
                </td>
                <td class="right">
                    {{ number_format($area, 4, ',', '.') }} Ha
                </td>
            </tr>

            @foreach ($categories as $category)
                <tr class="work-row">
                    <td class="center">{{ $category['code'] }}</td>
                    <td colspan="5">{{ strtoupper($category['name']) }}</td>
                    <td class="right amount">
                        {{ number_format($category['subtotal'], 0, ',', '.') }}
                    </td>
                </tr>

                @foreach ($category['items'] as $item)
                    <tr>
                        <td class="center">{{ $item->activity->code }}</td>
                        <td>{{ $item->activity->name }}</td>
                        <td class="center">{{ $item->norm ?: '-' }}</td>
                        <td class="right">
                            {{ rtrim(rtrim(number_format((float) $item->volume, 4, ',', '.'), '0'), ',') }}
                        </td>
                        <td class="center">{{ $item->unit ?: '-' }}</td>
                        <td class="right amount">
                            {{ number_format((float) $item->unit_price, 0, ',', '.') }}
                        </td>
                        <td class="right amount">
                            {{ number_format((float) $item->amount, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            @endforeach

            <tr class="total">
                <td colspan="6">TOTAL ANGGARAN</td>
                <td class="right amount">
                    {{ number_format($total, 0, ',', '.') }}
                </td>
            </tr>

            <tr class="total">
                <td colspan="6">BIAYA PER HEKTAR</td>
                <td class="right amount">
                    {{ number_format($costPerHa, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ now()->format('d-m-Y H:i') }}
    </div>

</body>

</html>
