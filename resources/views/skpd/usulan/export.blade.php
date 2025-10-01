@php

    header("Content-Type: application/force-download");
    header("Cache-Control: no-cache, must-revalidate");
    header("content-disposition: attachment;filename=rekap_data_penerima".date('dmYHis').".xls");
@endphp
Rekap Data Penerima Jombang Desa Mantra
<table border="1" width="100%">
    <tr align="center">
        <td>No</td>
        <td>Penerima</td>
        <td>Alamat</td>
        <td>Isu</td>
        <td>Usulan</td>
        <td >Rab</td>
    </tr>
    @foreach ($data['penerima'] as $i=>$p)
    <tr>
        <td>{{++$i}}</td>
        <td>{{$p->penerima_nama}}</td>
        <td>{{$p->penerima_lokasi}}</td>
        <td>{{$p->isu_nama}}</td>
        <td>{{$p->kamus_nama}}</td>
        <td align="right">{{number_format($p->penerima_rab)}}</td>
    </tr>
    @endforeach
</table>