@php

    header("Content-Type: application/force-download");
    header("Cache-Control: no-cache, must-revalidate");
    header("content-disposition: attachment;filename=realisasi_kegiatan".date('dmYHis').".xls");
@endphp
<th>Realisasi @if($kecamatan_id<>null )Kecamatan {{$kecamatan->kecamatan_nama}} @else @endif tahun {{Session::get('TahunAktif')}}</th>
<table border="1" cellspacing="0" cellpadding="0" width="100%">
    <thead>
        <tr>
            <th >No</th>
            <th >Kecamatan</th>
            <th >Desa</th>
            <th >Kegiatan</th>
            <th >Sub Kegiatan</th>
            <th >Anggaran</th>
            <th >Realisasi</th>
            <th >%</th>
        </tr>

    </thead>
    <tbody>
        @foreach ($desa as $item)
        @if(Auth::getUser()->level_user==6 AND App\Models\Desa::where('id',Auth::getUser()->desa_id)->first()->desa_nama==$item->kel_nama)
          
        <tr>
            <td valign="top">{{$no++}}</td>
            <td valign="top">{{$item->kec_nama}}</td>
            <td valign="top">{{$item->kel_nama}}</td>
            <td valign="top">{{$item->nama_subbidang}}</td>
            <td valign="top">{{$item->nama_kegiatan}}</td>
            <td valign="top">{{"Rp. ".number_format($item->anggaran,2,',','.')}}</td>
            <td valign="top">{{"Rp. ".number_format($item->realisasi,2,',','.')}}</td>
            <td valign="top">
                @if($item->anggaran!=0)
                {{number_format($item->realisasi/$item->anggaran*100,2,',','.')." %"}}
                @else
                {{number_format(0,2,',','.')." %"}}
                @endif
            </td>
        </tr>
        @elseif(Auth::getUser()->level_user!=6) 
        <tr>
            <td valign="top">{{$no++}}</td>
            <td valign="top">{{$item->kec_nama}}</td>
            <td valign="top">{{$item->kel_nama}}</td>
            <td valign="top">{{$item->nama_subbidang}}</td>
            <td valign="top">{{$item->nama_kegiatan}}</td>
            <td valign="top">{{"Rp. ".number_format($item->anggaran,2,',','.')}}</td>
            <td valign="top">{{"Rp. ".number_format($item->realisasi,2,',','.')}}</td>
            <td valign="top">
                @if($item->anggaran!=0)
                {{number_format($item->realisasi/$item->anggaran*100,2,',','.')." %"}}
                @else
                {{number_format(0,2,',','.')." %"}}
                @endif
            </td>
        </tr>
        @endif
        @endforeach
    </tbody>
</table>
