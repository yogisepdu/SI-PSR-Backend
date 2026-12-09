<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Data Petani PSR</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 8mm 15mm 8mm;
        }

        body {
            font-family: "Times New Roman", serif;
            font-size: 12px;
            color: #000;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .header h3 {
            font-size: 14px;
            margin: 0 0 4px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .header p {
            font-size: 12px;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px 5px;
            vertical-align: middle;
            overflow-wrap: break-word;
        }

        th {
            text-align: center;
            font-weight: bold;
            font-size: 12px;
            line-height: 1.2;
        }

        td {
            font-size: 12px;
            line-height: 1.25;
        }

        .no-column {
            width: 1%;
            white-space: nowrap;
            text-align: center;
            padding-left: 4px;
            padding-right: 4px;
        }

        .name-column {
            width: 14%;
        }

        .farmer-address-column {
            width: 17%;
        }

        .land-address-column {
            width: 18%;
        }

        .nik-column {
            width: 19%;
        }

        .kk-column {
            width: 19%;
        }

        .area-column {
            width: 10%;
        }

        .center {
            text-align: center;
        }

        .left {
            text-align: left;
        }

        .number {
            text-align: right;
            white-space: nowrap;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }

        tfoot {
            display: table-row-group;
            font-weight: bold;
        }

        .total-label {
            text-align: center;
        }

        .footer {
            position: fixed;
            bottom: -8mm;
            left: 0;
            right: 0;
            text-align: right;
            font-size: 10px;
        }

        .page-number:after {
            content: counter(page);
        }
    </style>
</head>

<body>

    <div class="header">
        <h3>Daftar Data Petani</h3>
        <p>Program Peremajaan Sawit Rakyat (PSR)</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="no-column">NO</th>
                <th class="name-column">NAMA</th>
                <th class="farmer-address-column">ALAMAT PEKEBUN</th>
                <th class="land-address-column">ALAMAT LAHAN PEKEBUN</th>
                <th class="nik-column">NOMOR INDUK KEPENDUDUKAN</th>
                <th class="kk-column">NOMOR KK</th>
                <th class="area-column">LUAS LAHAN (Ha)</th>
            </tr>

            <tr>
                @for ($i = 1; $i <= 7; $i++)
                    <th class="center">{{ $i }}</th>
                @endfor
            </tr>
        </thead>

        <tbody>
            @forelse ($rows as $index => $row)
                <tr>
                    <td class="no-column">
                        {{ $index + 1 }}
                    </td>

                    <td class="left">
                        {{ $row['name'] }}
                    </td>

                    <td class="center">
                        {{ $row['farmer_address'] ?: '-' }}
                    </td>

                    <td class="center">
                        {{ $row['land_address'] ?: '-' }}
                    </td>

                    <td class="center">
                        {{ $row['nik'] ?: '-' }}
                    </td>

                    <td class="center">
                        {{ $row['family_card_number'] ?: '-' }}
                    </td>

                    <td class="number">
                        {{ number_format($row['area'], 4, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="center" colspan="7">
                        Belum ada data petani dan lahan.
                    </td>
                </tr>
            @endforelse
        </tbody>

        <tfoot>
            <tr>
                <td class="total-label" colspan="6">
                    TOTAL
                </td>

                <td class="number">
                    {{ number_format($totalArea, 4, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Dicetak: {{ $printedAt->format('d-m-Y H:i') }}
        &nbsp; | &nbsp;
        Halaman <span class="page-number"></span>
    </div>

</body>

</html>
