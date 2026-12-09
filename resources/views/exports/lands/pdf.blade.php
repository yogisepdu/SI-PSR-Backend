<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Data Lahan</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 12mm 10mm;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 8px;
            color: #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px 3px;
            vertical-align: middle;
        }

        th {
            background: #e5e1d3;
            text-align: center;
            font-weight: bold;
        }

        td.center {
            text-align: center;
        }

        td.right {
            text-align: right;
        }

        td.coordinate {
            text-align: center;
            font-size: 7px;
        }

        td.owner {
            font-weight: bold;
            text-transform: uppercase;
        }

        .footer {
            margin-top: 10px;
            font-size: 8px;
        }

        .summary {
            margin-bottom: 10px;
            border: none;
        }

        .summary td {
            border: none;
            padding: 3px;
        }
    </style>
</head>

<body>

    <table class="summary">
        <tr>
            <td width="18%"><strong>LAPORAN DATA LAHAN</strong></td>
            <td width="32%">Peremajaan Sawit Rakyat (PSR)</td>
            <td width="18%"><strong>Jumlah Bidang</strong></td>
            <td>{{ $totalLands }} Bidang</td>
        </tr>
        <tr>
            <td><strong>Total Luas</strong></td>
            <td>{{ number_format((float) $totalArea, 2, ',', '.') }} Ha</td>
            <td><strong>Tanggal Cetak</strong></td>
            <td>{{ $printedAt->format('d-m-Y H:i') }}</td>
        </tr>
    </table>

    <table>
        <colgroup>
            <col style="width: 6%">
            <col style="width: 14%">
            <col style="width: 7%">
            <col style="width: 16%">
            <col style="width: 12%">
            <col style="width: 6%">
            <col style="width: 9%">
            <col style="width: 9%">
            <col style="width: 10%">
            <col style="width: 11%">
        </colgroup>

        <thead>
            <tr>
                <th>No Bidang</th>
                <th>Pemilik</th>
                <th>Luas (Ha)</th>
                <th>No Surat</th>
                <th>No SHM</th>
                <th>KET</th>
                <th>X</th>
                <th>Y</th>
                <th>X_1</th>
                <th>Y_1</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($lands as $land)
                <tr>
                    <td class="center">
                        {{ $land->field_number }}
                    </td>

                    <td class="owner">
                        {{ $land->farmer?->name ?? '-' }}
                    </td>

                    <td class="right">
                        {{ number_format((float) $land->area, 2, ',', '.') }}
                    </td>

                    <td>
                        {{ $land->document_number ?: '-' }}
                    </td>

                    <td>
                        {{ $land->shm_number ?: '-' }}
                    </td>

                    <td class="center">
                        {{ $land->description ?: '-' }}
                    </td>

                    <td class="coordinate">
                        {{ $land->x ?? '-' }}
                    </td>

                    <td class="coordinate">
                        {{ $land->y ?? '-' }}
                    </td>

                    <td class="coordinate">
                        {{ $land->x_1 ?? '-' }}
                    </td>

                    <td class="coordinate">
                        {{ $land->y_1 ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="center" colspan="10">
                        Belum ada data lahan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak melalui Sistem Informasi Monitoring PSR.
    </div>

</body>

</html>
