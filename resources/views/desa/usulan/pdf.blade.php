@foreach ($usulan as $rk)

<html><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>Laporan Kertas Kerja Desa {{ ucwords(strtolower($desa->desa_nama))}} Tahun {{$rk->penerima_tahun}} </title>

<link rel="icon" type="image/png" href="{{ asset('jombang.png') }}"/>    
</head><body>
        <div >
            <table width="100%" border="0" cellspacing="0" cellpadding="1">
                <tbody>
                    <tr>
                        <td rowspan="4" width="15%">
                           
                            <img src="{!!$usulan[0]->usulan_qr!!}" srcset="{!!$usulan[0]->usulan_qr!!}" width="70px" height="70px">
                            &nbsp;
                        </td>
                    <td style="font-size: 12px"><center><b>KERTAS KERJA USULAN KEGIATAN</b>   </center></td>
                        <td rowspan="2" width="20%" >
                            {{-- <table width="100%" border="1" cellspacing="0" cellpadding="1">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px; padding-top:8px;"><center>Untuk Bappeda <br> &nbsp; </center></td>
                                    </tr>
                                   
                                </tbody>
                            </table> --}}
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 24px"><center><b>DESA MANTRA TAHUN {{$usulan[0]->usulan_tahun}}</b>   </center></td>
                    </tr>
                  
                    <tr>
                        <td style="font-size: 12px"><center><b>DESA {{$desa->desa_nama}} KECAMATAN {{$kec->kecamatan_nama}}</b>   </center></td>
                        <td>
                            <table width="100%" border="1" cellspacing="0" cellpadding="1">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px"><center>No. : {{str_pad($usulan[0]->usulan_id,4,"0",STR_PAD_LEFT) }}</center></td>
                                    </tr>
                                </tbody>
                            </table></td>
                    </tr>
                </tbody>
            </table>
            <table width="100%" border="1" cellspacing="0" cellpadding="1">
                <tbody>
                    <tr>
                        <td colspan="5" style="font-size: 12px; background:#e6e8ed"><center><b>
                            DIISI OLEH DESA
                        </b>   </center></td>
                    </tr>

                    <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="1">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top">  &nbsp;<b>1</b> &nbsp; </td>
                                        <td style="font-size: 12px"><b>Jenis</b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px"><b>Kegiatan</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    <td colspan="3" style="font-size: 12px" valign="top">

                        <table width="100%" border="0" cellspacing="0" cellpadding="1">
                            <tbody>
                                <tr>
                                    <td style="font-size: 12px" valign="top" > &nbsp;<b>{{$nama_bidang}}</b> </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 12px" valign="top" > &nbsp;{{$urut.") ".$isu_nama}}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 12px; padding-left:15px;" valign="top">- {{$kamus->kamus_nama}} </td>
                                </tr>
                               
                                <tr>
                                    <td style="padding-left: 10px;padding-bottom:5px;">
                                            {!!$kamus->deskripsi!!}
                                    </td>
                                </tr>


                            </tbody>
                        </table>
                    </td>
                    <td style="font-size: 12px " valign="top" width="20%">

                        <table width="100%" border="0" cellspacing="0" cellpadding="1">
                            <tbody>
                                <tr>
                                    <td style="font-size: 12px" valign="top" colspan="3" align="center"> &nbsp;<b>Verifikasi Data</b> </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 12px" valign="top" colspan="3"> &nbsp;{{$usulan[0]->kamus->skpd->SKPD_NAMA}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </td>

                    </tr>

                    <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="1">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>2</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Lokasi Keg</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td colspan="4" style="font-size: 12px; padding:10px;">
                             @foreach($penerima as $key => $v)
                            {{$v->penerima_lokasi}}; &nbsp;
                       @endforeach
                           
                        </td>
                    </tr>
                    {{-- <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="1">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>3</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Latitud,Longitude</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td colspan="4" style="font-size: 12px; padding:10px;">
                             @foreach($penerima as $key => $v)
                            {{$v->penerima_lat}},{{$v->penerima_long}}; &nbsp;
                       @endforeach
                           
                        </td>
                    </tr> --}}
                    <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="1">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>3</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Keluaran / </b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px"> &nbsp;<b>Volume</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    <td colspan="4" style="font-size: 12px" valign="top">  &nbsp;
                        @if ($kamus->isu_id == 35)
                             @foreach($penerima as $key => $v)
                                {{$v->penerima_rab/$kamus->kamus_harga}} {{$kamus->kamus_satuan}}; &nbsp;
                            @endforeach
                            
                        @elseif ($kamus->isu_id == 6)
                          {{$jml*2}} {{$kamus->kamus_satuan}}
                        @elseif ($kamus->isu_id == 5)
                             @foreach($penerima as $key => $v)
                                {{$v->penerima_rab/$kamus->kamus_harga}} {{$kamus->kamus_satuan}}; &nbsp;
                            @endforeach 
                        @else
                            {{$jml}} {{$kamus->kamus_satuan}}
                        @endif
                    </td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="1">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>4</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Penerima</b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px"> &nbsp;<b>Manfaat</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    <td colspan="4" style="font-size: 12px; padding:10px;" valign="top">
                       @foreach($penerima as $key => $v)
                            {{$v->penerima_nama}}; &nbsp;
                       @endforeach
                 
                    </td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="1">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>5</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Manfaat </b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px"> &nbsp;<b>Kegiatan</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    <td colspan="4" style="font-size: 12px" valign="top">  &nbsp; {{$usulan[0]->manfaat}}</td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px"  width="10%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="1">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>6</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Usulan </b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px"> &nbsp;<b>Anggaran</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="font-size: 12px" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="1">
                                
                                <tbody>
                                    <tr>
                                    <td style="font-size: 12px" width="35%">  &nbsp;Rp {{ number_format($rk->subtotal,0,',','.') }}</td>
                                    </tr>
                                   
                                  
                                  
                                </tbody>
                            </table>
                        </td>
                        <td style="font-size: 12px" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="1">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" width="35%"><center>Kepala Desa {{ucwords(strtolower($desa->desa_nama))}}</center></td>
                                    </tr>
                                    {{-- @if($usulan[0]->user->kelurahan->TTD<>null)
                                    <tr>
                                        <td style="font-size: 12px" width="35%">
                                            <center><img src="{{ url('/').$usulan[0]->user->kelurahan->TTD }}" width="70px" height="70px"></center>
                                        </td>
                                    </tr>
                                    @else --}}
                                    <tr>
                                        <td style="font-size: 12px" width="35%"> &nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="35%"> &nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="35%"> &nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    {{-- @endif --}}
                                    <tr>
                                        <td style="font-size: 12px;padding-bottom:10px;" width="35%"><center>
                                                @if (!empty($desa->desa_lurah))
                                                ({{ucwords(strtolower($desa->desa_lurah))}})
                                                @else
                                                (................................................)
                                                @endif

                                        </center></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="font-size: 12px"  valign="top" colspan="2">
                            <table width="100%" border="0" cellspacing="0" cellpadding="1">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" width="30%"><center>Kepala/Ketua*......................................</center></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%"> &nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%"> &nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px;padding-bottom:10px;" width="30%"><center>(................................................)</center></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" style="font-size: 12px; background:#e6e8ed"><center><b>
                            DIISI OLEH KECAMATAN
                        </b>   </center></td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px"  width="12%" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="1">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" rowspan="2" valign="top"> &nbsp;<b>7</b></td>
                                        <td style="font-size: 12px"> &nbsp;<b>Catatan</b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px"> &nbsp;<b>Kecamatan</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="font-size: 12px" colspan="2" valign="top">
                            <table width="100%" border="0" cellspacing="0" cellpadding="1">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" width="35%"></td>
                                        <td style="font-size: 12px" width="30%"></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="35%"></td>
                                        <td style="font-size: 12px" width="30%"></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="35%"> </td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="35%"> &nbsp;
                                        {{-- <img src="{{public_path('/')}}assets/img/kotak.png" srcset="{{public_path('/')}}assets/img/kotak.png" width="10px" height="10px">&nbsp;Surat Proposal Per Desa --}}
                                        </td>
                                        <td style="font-size: 12px" width="30%"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="font-size: 12px" valign="top" colspan="2">

                            <table width="100%" border="0" cellspacing="0" cellpadding="1">
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px" width="30%"><center>Camat {{ucwords(strtolower($kec->kecamatan_nama))}}</center></td>
                                    </tr>
                                   
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px" width="30%">&nbsp; &nbsp; &nbsp;</td>
                                    </tr>
                                   
                                    <tr>
                                        <td style="font-size: 12px;padding-bottom:10px;" width="30%"><center>
                                            @if (!empty($kec->kecamatan_camat))
                                            ({{ucwords(strtolower($kec->kecamatan_camat))}})
                                            @else
                                            (................................................)
                                            @endif

                                        </center></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
            <br>
       <small> Catatan : <br>
       * &nbsp; Ketua Poktan/Gapoktan/Kelompok Lumbung<br>
       ** Hasil Kertas Kerja disepakati dan dituangkan dalam berita acara forum perangkat daerah<br>
        </small>
         </div>
{{--         
            <div  style="page-break-after: always;" ></div>
             --}}

    </body></html>
    @endforeach
