<html><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>Surat Proposal </title>
<link rel="icon" type="image/png" href="{{ asset('jombang.png') }}"/>
    </head><body>
            <style>
                    @font-face {
                      font-family: 'Bookman Old Style';
                      font-weight: normal;
                      font-style: normal;
                      font-variant: normal;
                      /* src: url("fonts/bookman.ttf"); */
                    }
                    * {
                      font-family: "Bookman Old Style" !important;
                    }
                    </style>
<style type="text/css">
    @page teacher {
      size: A4 portrait;
      margin: 0cm;
    }

    .teacherPage {
       page: teacher;
       /**/
    }

    .a {
      font-size: 10px;
    }


    .border_bottom{
      border-bottom:solid;
      border-color:  #c1c1c1;
      /*border-style: dotted;*/
    }

    </style>
    
        <div class="teacherPage">
            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tbody>
                    <tr>
                        <td rowspan="4" width="5%"><img width="120px" style="margin-top:-30px;" src="{{public_path('/')}}jombang.png" srcset="{{ url('/') }}/assets/img/jombang.png" ></td>
                        <td style="font-size: 18px;text-align:center;"><b>PEMERINTAH KABUPATEN JOMBANG</b>  </td>
                    </tr>
                    <tr>
                        <td  style="font-size: 30px;text-align:center;"><b>KECAMATAN {{$kecamatan}}</b>  </td>
                    </tr>
                    <tr>
                        <td  style="font-size: 25px;text-align:center;"><b>DESA {{$desa}} </b>  </td>
                    </tr>
                </tbody>
            </table>
            <hr style="margin-top:-20px;">
            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tbody>
                        <tr>
                            <td></td>
                            <td></td>
                        <td style="font-size: 14px;padding-left:80px;">{{ucwords(strtolower($desa))}} , {{$now}}</td>
                        </tr>
                    <tr>
                        <td style="font-size: 14px">Nomor</td>
                        <td style="font-size: 14px">:</td>
                        <td style="font-size: 14px;padding-left:80px;"> Kepada</td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px">Sifat</td>
                        <td style="font-size: 14px">: Penting</td>
                        <td style="font-size: 14px;padding-left:80px;">Yth. Bupati Jombang</td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px">Lampiran</td>
                        <td style="font-size: 14px">: 1 (satu) Berkas</td>
                        <td style="font-size: 14px;padding-left:80px;">di</td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px">Perihal</td>
                    <td style="font-size: 14px">: Usulan Kegiatan Desa Mantra Tahun 2027</td>
                        <td style="font-size: 14px;padding-left:80px;">&nbsp;&nbsp;&nbsp;&nbsp;Jombang</td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px"></td>
                        <td style="font-size: 14px"> &nbsp;&nbsp;Desa {{ucwords(strtolower($desa))}}</td>
                        <td style="font-size: 14px">&nbsp;&nbsp;&nbsp;&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px"></td>
                        <td style="font-size: 14px"><br>&nbsp;&nbsp;Dengan Hormat</td>
                        <td style="font-size: 14px">&nbsp;&nbsp;&nbsp;&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px"></td>
                        <td style="font-size: 14px"></td>
                        <td style="font-size: 14px">&nbsp;&nbsp;&nbsp;&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px"></td>
                        <td style="font-size: 14px; padding-left:8px;text-indent: 30px;text-align: justify !important;" colspan="2">Bersama ini kami sampaikan usulan rencana kegiatan program DESA MANTRA sesuai Berita Acara Musyawarah Desa, sebagai berikut:                            </td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px"></td>
                        <td colspan="2" style="font-size: 14px;padding-left:8px;">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tr>
                                    <th align="center" width="5%">No</th>
                                    <th>Nama Kegiatan</th>
                                    <th align="center" width="7%">Volume</th>
                                    <th align="center" width="15%">Satuan</th>
                                    <th align="center" width="15%">Anggaran</th>
                                </tr>
                                @php
                                    $no=1;
                                    $jml=0;
                                    $a=0;
                                @endphp
                                @foreach ($u as $rk)
                                @php
                                    $a=$rk->subtotal;
                                    $jml +=$a;
                                @endphp
                                <tr>
                                    <td align="center" widtd="5%">{{$no++}}</td>
                                    <td>{{$rk->kamus_nama}}</td>
                                    <td align="center">
                                    @if($rk->isu_id==35 || $rk->isu_id==5)
                                        {{$rk->subtotal/$rk->kamus_harga}}
                                    @elseif ($rk->isu_id==6)
                                        {{$rk->usulan_volume*2}}
                                    @else
                                        {{$rk->usulan_volume}}
                                    @endif
                                    </td>
                                    <td align="center">
                                        
                                        {{$rk->kamus_satuan}}

                                    </td>
                                    <td align="right">{{number_format($rk->subtotal,0,',','.')}}</td>
                                </tr>

                                @endforeach
                                <tr>
                                    <th colspan="3" align="center"></th>
                                    <th  align="center" style=" border-top: 3px solid black;">Jumlah</th>
                                <th align="right" style=" border-top: 3px solid black;">Rp {{number_format($jml,0,',','.')}}</th>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td  style="font-size: 14px">&nbsp;</td>
                        <td colspan="2" style="line-height: 1.3; font-size: 14px;text-align: justify !important; margin-top:5px;padding-left:8px;">
                                Usulan tersebut telah dilengkapi dengan kertas kerja dan persyaratan sebagaimana terlampir, untuk dapatnya dialokasikan melalui Anggaran Pendapatan dan Belanja Daerah (APBD) Kabupaten Jombang Tahun Anggaran {{$tahun}}. Usulan kegiatan dimaksud kami ajukan untuk selanjutnya dilakukan proses verifikasi sesuai dengan mekanisme yang ditentukan. </td>
                    </tr>
                    <tr>
                        <td  style="font-size: 14px">&nbsp;</td>
                        <td colspan="2" style="line-height: 1.3;text-indent: 30px; font-size: 14px;text-align: justify !important; margin-top:5px;padding-left:8px;">
                               Demikian permohonan kami sampaikan, atas perhatiannya disampaikan terima kasih.</td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px"></td>
                        <td  style="font-size: 14px"></td>
                        <td style="font-size: 14px"><br><br><br></td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px"></td>
                        <td  style="font-size: 14px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Ketua BPD</td>
                        <td style="font-size: 14px"><center>Kepala Desa</center></td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px">&nbsp;</td>
                        <td  style="font-size: 14px">&nbsp;</td>
                        <td style="font-size: 14px">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px">&nbsp;</td>
                        <td  style="font-size: 14px">&nbsp;</td>
                        <td style="font-size: 14px">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px">&nbsp;</td>
                        <td  style="font-size: 14px">&nbsp;</td>
                        <td style="font-size: 14px">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px"></td>
                        <td  style="font-size: 14px">.......................................</td>
                        <td style="font-size: 14px"><center>
                            @if (!empty($desa_lurah))
                            {{ucwords(strtoupper($desa_lurah))}}
                            @else --}}
                            .......................................
                            @endif
                            </center></td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px">&nbsp;</td>
                        <td  style="font-size: 14px">&nbsp;</td>
                        <td style="font-size: 14px">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px"></td>
                        <td colspan="2" style="font-size: 14px"  align="center">Mengetahui,</td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px">&nbsp;</td>
                        <td  style="font-size: 14px">&nbsp;</td>
                        <td style="font-size: 14px">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px">&nbsp;</td>
                        <td  style="font-size: 14px">&nbsp;</td>
                        <td style="font-size: 14px">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px">&nbsp;</td>
                        <td  style="font-size: 14px">&nbsp;</td>
                        <td style="font-size: 14px">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px">&nbsp;</td>
                        <td colspan="2" style="font-size: 14px" align="center">
                        {!!($nama_camat)?ucwords(strtoupper($nama_camat)).' <br><b> NIP:'.$nip.'<b>':'...................................'!!}
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px">&nbsp;</td>
                        <td  style="font-size: 14px">&nbsp;</td>
                        <td style="font-size: 14px">&nbsp;</td>
                    </tr>
                    <tr>
                            <td  style="font-size: 14px">&nbsp;</td>
                        <td style="font-size: 14px">Tembusan disampaikan kepada Yth:</td>
                        <td style="font-size: 14px">&nbsp;</td>
                    </tr>
                    <tr>
                            <td  style="font-size: 14px">&nbsp;</td>
                        <td style="font-size: 14px">1. Kepala Bapperida Kabupaten Jombang </td>
                        <td  style="font-size: 14px">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
         </div>


    </body></html>