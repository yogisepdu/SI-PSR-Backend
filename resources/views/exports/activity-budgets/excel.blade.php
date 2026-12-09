<table>
    <tr>
        <td colspan="7" style="text-align:center;font-weight:bold;font-size:16px;">
            RENCANA ANGGARAN BIAYA
        </td>
    </tr>
    <tr>
        <td colspan="7" style="text-align:center;font-weight:bold;">
            PEREMAJAAN SAWIT RAKYAT (PSR)
        </td>
    </tr>
    <tr>
        <td colspan="7" style="text-align:center;font-weight:bold;">
            {{ strtoupper($budget->farmerGroup->name) }}
        </td>
    </tr>
    <tr>
        <td colspan="7" style="text-align:center;font-weight:bold;">
            {{ strtoupper($budget->activityStage->name) }}
            ({{ $budget->activityStage->code }})
        </td>
    </tr>
    <tr>
        <td colspan="7"></td>
    </tr>

    <tr>
        <td rowspan="2" style="background-color:#E5E1D3;font-weight:bold;text-align:center;">Kode</td>
        <td rowspan="2" style="background-color:#E5E1D3;font-weight:bold;text-align:center;">Keterangan</td>
        <td rowspan="2" style="background-color:#E5E1D3;font-weight:bold;text-align:center;">Norma</td>
        <td colspan="3" style="background-color:#E5E1D3;font-weight:bold;text-align:center;">Rincian Perhitungan</td>
        <td rowspan="2" style="background-color:#E5E1D3;font-weight:bold;text-align:center;">Jumlah (Rp)</td>
    </tr>
    <tr>
        <td style="background-color:#E5E1D3;font-weight:bold;text-align:center;">Volume</td>
        <td style="background-color:#E5E1D3;font-weight:bold;text-align:center;">Satuan</td>
        <td style="background-color:#E5E1D3;font-weight:bold;text-align:center;">Harga Satuan</td>
    </tr>
    <tr>
        @foreach (['1', '2', '3', '4', '5', '6', '7 = (4 x 6)'] as $heading)
            <td style="background-color:#E5E1D3;font-weight:bold;text-align:center;">
                {{ $heading }}
            </td>
        @endforeach
    </tr>

    <tr>
        <td colspan="3" style="font-weight:bold;">
            {{ $budget->activityStage->code }} -
            {{ strtoupper($budget->activityStage->name) }}
        </td>
        <td colspan="3" style="font-weight:bold;">
            PELAKSANAAN PEKERJAAN LAPANGAN
        </td>
        <td style="font-weight:bold;text-align:right;">
            {{ number_format($area, 4, ',', '.') }} Ha
        </td>
    </tr>

    @foreach ($categories as $category)
        <tr>
            <td style="font-weight:bold;background-color:#D9D9D9;">
                {{ $category['code'] }}
            </td>
            <td colspan="5" style="font-weight:bold;background-color:#D9D9D9;">
                {{ strtoupper($category['name']) }}
            </td>
            <td style="font-weight:bold;background-color:#D9D9D9;text-align:right;">
                {{ $category['subtotal'] }}
            </td>
        </tr>

        @foreach ($category['items'] as $item)
            <tr>
                <td>{{ $item->activity->code }}</td>
                <td>{{ $item->activity->name }}</td>
                <td>{{ $item->norm }}</td>
                <td>{{ (float) $item->volume }}</td>
                <td>{{ $item->unit }}</td>
                <td>{{ (float) $item->unit_price }}</td>
                <td>{{ (float) $item->amount }}</td>
            </tr>
        @endforeach
    @endforeach

    <tr>
        <td colspan="6" style="font-weight:bold;background-color:#E5E1D3;">
            TOTAL ANGGARAN
        </td>
        <td style="font-weight:bold;background-color:#E5E1D3;">
            {{ $total }}
        </td>
    </tr>
    <tr>
        <td colspan="6" style="font-weight:bold;background-color:#E5E1D3;">
            BIAYA PER HEKTAR
        </td>
        <td style="font-weight:bold;background-color:#E5E1D3;">
            {{ $costPerHa }}
        </td>
    </tr>
</table>
