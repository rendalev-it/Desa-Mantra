@php

//header("Content-Type: application/force-download");
//header("Cache-Control: no-cache, must-revalidate");
//header("content-disposition: attachment;filename=usulan_kegiatan".date('dmYHis').".xls");
@endphp
<th>Usulan Musrenbang @if ($kecamatan != null)
        Kecamatan {{ $kecamatan->kecamatan_nama }}
    @else
    @endif tahun {{ Session::get('TahunAktif') }}</th>
<table border="1" cellspacing="0" cellpadding="0" width="100%">
    <thead>
        <tr>
            <th>No</th>
            <th>Kecamatan</th>
            <th>Desa</th>
            <th>Kegiatan</th>
            <th>Sub Kegiatan</th>
            <th>Total</th>
        </tr>

    </thead>
    <tbody>
        @foreach ($desa as $item)
            @if (Auth::getUser()->level_user == 6 and App\Models\Desa::where('id', Auth::getUser()->desa_id)->first()->desa_nama == $item->desa_nama)
                <tr>
                    <td valign="top">{{ $no++ }}</td>
                    <td valign="top">{{ $item->kecamatan_nama }}</td>
                    <td valign="top">{{ $item->desa_nama }}</td>
                    <td valign="top">{{ $item->kamus->isu->isu_nama }}</td>
                    <td valign="top">{{ $item->kamus->kamus_nama }}</td>
                    <td valign="top">{{ 'Rp. ' . number_format($item->getSumPenerima(), 2, ',', '.') }}</td>
                </tr>
            @elseif(Auth::getUser()->level_user != 6)
                <tr>
                    <td valign="top">{{ $no++ }}</td>
                    <td valign="top">{{ $item->kecamatan_nama }}</td>
                    <td valign="top">{{ $item->desa_nama }}</td>
                    <td valign="top">{{ $item->kamus->isu->isu_nama }}</td>
                    <td valign="top">{{ $item->kamus->kamus_nama }}</td>
                    <td valign="top">{{ 'Rp. ' . number_format($item->getSumPenerima(), 2, ',', '.') }}</td>
                </tr>
            @endif
        @endforeach
    </tbody>
</table>
