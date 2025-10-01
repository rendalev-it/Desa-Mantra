@php

header('Content-type: application/vnd-ms-excel');
header('Cache-Control: no-cache, must-revalidate');
header('content-disposition: attachment;filename=realisasi_kegiatan' . $kecamatan->kecamatan_nama . '.xls');
@endphp
<th>Realisasi @if ($kecamatan_id != null)
        Kecamatan {{ $kecamatan->kecamatan_nama }}
    @else
    @endif tahun {{ app('request')->tahun }} </th>
<table border="1" cellspacing="0" cellpadding="0" width="100%">
    <thead>
        <tr>
            <th>No</th>
            <th>Kecamatan</th>
            <th>Desa</th>
            <th>Sub Bidang</th>
            <th>Kegiatan</th>
            <th>Anggaran</th>
            <th>Realisasi</th>
            <th>%</th>
        </tr>

    </thead>
    <tbody>
        @foreach ($desa as $item)
            @if (Auth::getUser()->level_user == 6 and App\Models\Desa::where('id', Auth::getUser()->desa_id)->first()->desa_nama == $item->kel_nama)
                <tr>
                    <td valign="top">{{ $no++ }}</td>
                    <td valign="top">{{ $item->nama_kec }}</td>
                    <td valign="top">{{ $item->nama_desa }}</td>
                    <td valign="top">{{ $item->nama_sub }}</td>
                    <td valign="top">{{ $item->nama_keg }}</td>
                    <td valign="top">{{ 'Rp. ' . number_format($item->anggaran, 0, ',', '.') }}</td>
                    <td valign="top">
                        @foreach ($realisasi as $r)
                            @if ($r->nama_desa == $item->nama_desa and $r->nama_subbidang == $item->nama_sub)
                                {{ 'Rp. ' . number_format($r->nilai, 0, ',', '.') }}
                            @endif
                        @endforeach
                    </td>
                    <td valign="top">
                        @if ($item->anggaran != 0)
                            {{ number_format(0, 0, ',', '.') . ' %' }}
                        @else
                            {{ number_format(0, 0, ',', '.') . ' %' }}
                        @endif
                    </td>
                </tr>
            @elseif(Auth::getUser()->level_user != 6)
                <tr>
                    <td valign="top">{{ $no++ }}</td>
                    <td valign="top">{{ $item->nama_kec }}</td>
                    <td valign="top">{{ $item->nama_desa }}</td>
                    <td valign="top">{{ $item->nama_sub }}</td>
                    <td valign="top">{{ $item->nama_keg }}</td>
                    <td valign="top">{{ 'Rp. ' . number_format($item->nilai, 0, ',', '.') }}</td>
                    <td valign="top">

                        @foreach ($realisasi as $r)
                            @if ($r->nama_desa == $item->nama_desa and $item->nama_sub == $r->nama_subbidang and $item->nama_keg == $r->nama_keg)
                                {{ 'Rp. ' . number_format($r->nilai, 0, ',', '.') }}
                            @endif
                        @endforeach
                    </td>
                    <td valign="top">
                        @if ($item->nilai != 0)
                            @foreach ($realisasi as $r)
                                @if ($r->nama_desa == $item->nama_desa and $item->nama_sub == $r->nama_subbidang and $item->nama_keg == $r->nama_keg)
                                    {{ number_format(($r->nilai / $item->nilai) * 100, 0, ',', '.') . ' %' }}
                                @endif
                            @endforeach
                        @else
                            {{ number_format(0, 0, ',', '.') . ' %' }}
                        @endif
                    </td>
                </tr>
            @endif
        @endforeach
    </tbody>
</table>
