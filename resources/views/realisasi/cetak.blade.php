@php

    header("Content-Type: application/force-download");
    header("Cache-Control: no-cache, must-revalidate");
    header("content-disposition: attachment;filename=realisasi".date('dmYHis').".xls");
@endphp
<th>Realisasi @if($kecamatan_id<>null )Kecamatan {{$kecamatan->kecamatan_nama}} @else @endif tahun {{Session::get('TahunAktif')}}</th>
<table border="1" cellspacing="0" cellpadding="0" width="100%">
    <thead>
        <tr>
            <th rowspan="2">No</th>
            <th rowspan="2">Kecamatan</th>
            <th rowspan="2">Desa</th>
            <th rowspan="2">Usulan (Rp)</th>
            <th rowspan="2">Realisasi Pendapatan (Rp)</th>
            <th rowspan="2">Realisasi Belanja (Rp)</th>
            <th colspan="2">Progres Pendapatan</th>
            <th colspan="2">Progres Belanja</th>
            <th rowspan="2">Selisih Pendapatan dg Belanja</th>
        </tr>
        <tr>
            <th>Selisih (Rp)</th>
            <th>Progres</th>
            <th>Selisih (Rp)</th>
            <th>Progres</th>
        </tr>

    </thead>
    <tbody>
        @foreach ($desa as $item)
        @if(Auth::getUser()->level_user==6 AND App\Models\Desa::where('id',Auth::getUser()->desa_id)->first()->desa_nama==$item->desa_nama)
                                               
        <tr>
            <td>{{$no++}}</td>
            <td>{{$item->kecamatan_nama}}</td>
            <td>{{$item->desa_nama}}</td>
            <td>
                {{"Rp. ".number_format($item->rab,2,',','.')}}
            </td>
                <td>
                    @if($item->realisasi!=0)
                    {{"Rp. ".number_format($item->realisasi,2,',','.')}}
                    @else
                    {{"Rp. ".number_format(0,2,',','.')}}
                    @endif
                </td>

                @php
                    $tr = DB::select("SELECT
                        COALESCE ( SUM ( Nilai ), 0 ) realisasi
                    FROM s_Ta_SPPBukti
                    WHERE
                        s_Ta_SPPBukti.kd_desa= '$item->desa_kode'
                        AND s_Ta_SPPBukti.SumberDana= 'PBK'
                        AND s_Ta_SPPBukti.kd_rincian LIKE '5.%' ");
                    if($item->realisasi!=0){
                        $belanja=$tr[0]->realisasi;
                    } else {
                        $belanja=0;
                    }
                @endphp
                <td>
                    @if($item->realisasi!=0)
                    {{"Rp. ".number_format($belanja,2,',','.')}}
                    @else
                    {{"Rp. ".number_format(0,2,',','.')}}
                    @endif
                </td>
                <td>
                    {{"Rp. ".number_format($item->rab-$item->realisasi,2,',','.')}}
                </td>
                <td>
                    @if($item->realisasi!=0)
                    {{number_format($item->realisasi/$item->rab*100,2,',','.')}}
                    @else
                    {{number_format(0,2,',','.')}}
                    @endif
                </td>
                <td>
                    {{"Rp. ".number_format($item->rab-$belanja,2,',','.')}}
                </td>
                <td>
                    @if($item->realisasi!=0)
                    {{number_format($belanja/$item->rab*100,2,',','.')}}
                    @else
                    {{number_format(0,2,',','.')}}
                    @endif
                </td>
                <td>
                    {{"Rp. ".number_format($item->realisasi-$belanja,2,',','.')}}
                </td>
        </tr>

        @elseif(Auth::getUser()->level_user!=6) 
                                        
        <tr>
            <td>{{$no++}}</td>
            <td>{{$item->kecamatan_nama}}</td>
            <td>{{$item->desa_nama}}</td>
            <td>
                {{"Rp. ".number_format($item->rab,2,',','.')}}
            </td>
                <td>
                    @if($item->realisasi!=0)
                    {{"Rp. ".number_format($item->realisasi,2,',','.')}}
                    @else
                    {{"Rp. ".number_format(0,2,',','.')}}
                    @endif
                </td>

                @php
                    $tr = DB::select("SELECT
                        COALESCE ( SUM ( Nilai ), 0 ) realisasi
                    FROM s_Ta_SPPBukti
                    WHERE
                        s_Ta_SPPBukti.kd_desa= '$item->desa_kode'
                        AND s_Ta_SPPBukti.SumberDana= 'PBK'
                        AND s_Ta_SPPBukti.kd_rincian LIKE '5.%' ");
                    if($item->realisasi!=0){
                        $belanja=$tr[0]->realisasi;
                    } else {
                        $belanja=0;
                    }
                @endphp
                <td>
                    @if($item->realisasi!=0)
                    {{"Rp. ".number_format($belanja,2,',','.')}}
                    @else
                    {{"Rp. ".number_format(0,2,',','.')}}
                    @endif
                </td>
                <td>
                    {{"Rp. ".number_format($item->rab-$item->realisasi,2,',','.')}}
                </td>
                <td>
                    @if($item->realisasi!=0)
                    {{number_format($item->realisasi/$item->rab*100,2,',','.')}}
                    @else
                    {{number_format(0,2,',','.')}}
                    @endif
                </td>
                <td>
                    {{"Rp. ".number_format($item->rab-$belanja,2,',','.')}}
                </td>
                <td>
                    @if($item->realisasi!=0)
                    {{number_format($belanja/$item->rab*100,2,',','.')}}
                    @else
                    {{number_format(0,2,',','.')}}
                    @endif
                </td>
                <td>
                    {{"Rp. ".number_format($item->realisasi-$belanja,2,',','.')}}
                </td>
        </tr>

        @endif
        @endforeach
    </tbody>
</table>
