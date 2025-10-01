<html><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>Form Serah Terima </title>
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
                    body {
                      font-family: "Bookman Old Style";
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
                        <td style="font-size: 14px"><center><b>TANDA TERIMA DOKUMEN USULAN JOMBANG Desa Mantra<br>
                            TAHUN ANGGARAN 2023
                            </b>   </center></td>
                    </tr>
                   
                </tbody>
            </table>
            <hr>
            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tbody>
                       
                    <tr>
                        <td style="font-size: 12px" width="100">Desa</td>
                        <td style="font-size: 12px">: {{strtolower(ucwords($desa))}}</td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px">Kecamatan</td>
                        <td style="font-size: 12px">: {{strtolower(ucwords($kecamatan))}}</td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px">OPD</td>
                        <td style="font-size: 12px">: {{strtolower(ucwords($opd))}}</td>
                    </tr>
                </tbody>
            </table>
<br>
            <table  border="1" style="border-collapse: collapse;"  width="100%" >
                <thead>
                  <tr>
                    <th style="font-size: 12px" align="center" rowspan="2">NO</th>
                    <th style="font-size: 12px" align="center" rowspan="2" >USULAN</th>
                    <th style="font-size: 12px" align="center" rowspan="2">PENERIMA</th>
                    <th style="font-size: 12px" align="center"rowspan="2">PERSYARATAN</th>
                    <th style="font-size: 12px" align="center" colspan="2">KECAMATAN</th>
                    <th style="font-size: 12px" align="center" colspan="2">PERANGKAT DAERAH</th>
                    <th style="font-size: 12px" align="center" colspan="2">BAPPEDA</th>
                  </tr>
                  <tr>
                    <th style="font-size: 12px" align="center">Ceklist</th>
                    <th style="font-size: 12px" align="center">Keterangan</th>
                    <th style="font-size: 12px" align="center">Ceklist</th>
                    <th style="font-size: 12px" align="center">Keterangan</th>
                    <th style="font-size: 12px" align="center">Ceklist</th>
                    <th style="font-size: 12px" align="center">Keterangan</th>
                </tr>
                </thead>
                <tbody>
                  
                  @foreach ($usulan as $i=>$u)
                        <?php
                        $i++;
                          $penerima = App\Models\Penerima::where('usulan_id',$u->usulan_id)->get();
                        ?>
                        @foreach ($penerima as $i2=>$p)
                          <?php
                           $i3=0;
                            $persyaratan = App\Models\Persyaratan::where('isu_id',$u->isu_id)->get();
                          ?>
                          @foreach ( $persyaratan as $per)
                          <?php 
                          $i3++;
                          ?>

                          <tr>
                            <td style="font-size: 12px" >{{(++$i2==1)?$i:''}}</td>
                            <td style="font-size: 12px">{{($i2==1)?$u->kamus_nama:''}}</td>
                            <td style="font-size: 12px">{{($i3==1)?$p->penerima_nama:''}}</td>
                            <td style="font-size: 12px"> {{$per->persyaratan_nama}} </td>
                            <td style="font-size: 12px"></td>
                            <td style="font-size: 12px"></td>
                            <td style="font-size: 12px"></td>
                            <td style="font-size: 12px"></td>
                            <td style="font-size: 12px"></td>
                            <td style="font-size: 12px"></td>
                          </tr>
                      @endforeach
                    @endforeach
                  @endforeach
                </tbody>
               
              </table>
              <div style="page-break-after: always"></div>
              <br>
              <table width="100%" border="1" style="border-collapse: collapse;">
                <thead>
                <tr>
                  <th style="font-size: 12px" align="center" >DESA</th>
                  <th style="font-size: 12px" align="center" colspan="2">KECAMATAN</th>
                  <th style="font-size: 12px" align="center">PERANGKAT DAERAH</th>
                  <th style="font-size: 12px" align="center">BAPPEDA</th>
              </tr>
              <tr>
                <th style="font-size: 12px" align="center">Pengirim</th>
                <th style="font-size: 12px" align="center">Penerima</th>
                <th style="font-size: 12px" align="center">Pengirim Ke PD</th>
                <th style="font-size: 12px" align="center">Penerima</th>
                <th style="font-size: 12px" align="center">Penerima</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>&nbsp; <br><br></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
              </tr>
            </tbody>
              </table>
              <small> Catatan : ……………………………………….</small>
              <table>
                  <tr>
                      <td style="font-size: 10px">
                        Keterangan :
                      </td>
                      <td style="font-size: 10px">&nbsp;</td>
                  </tr>
                  <tr>
                      <td style="font-size: 10px">Desa</td>
                      <td style="font-size: 10px">:	Nama Desa</td>
                  </tr>
                  <tr>
                      <td style="font-size: 10px">Kecamatan</td>
                      <td style="font-size: 10px">:	Nama Kecamatan</td>
                  </tr>
                  <tr>
                      <td style="font-size: 10px">OPD</td>
                      <td style="font-size: 10px">:	Nama OPD Verifikator</td>
                  </tr>
                  <tr>
                      <td style="font-size: 10px">No</td>
                      <td style="font-size: 10px">:	Nomor Urut</td>
                  </tr>
                  <tr>
                      <td style="font-size: 10px">Usulan </td>
                      <td style="font-size: 10px">:	Nama Usulan Desa</td>
                  </tr>
                  <tr>
                      <td style="font-size: 10px">Checklist  </td>
                      <td style="font-size: 10px">:	Kelengkapan Usulan, sudah sesuai (ok) dan belum lengkap (x)</td>
                  </tr>
                  <tr>
                      <td style="font-size: 10px">Keterangan   </td>
                      <td style="font-size: 10px">:	Catatan atas kelengkapan dokumen</td>
                  </tr>
              </table>
         </div>


    </body></html>