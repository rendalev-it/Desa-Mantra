<html><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>Cetak Mapping </title>
<link rel="icon" type="image/png" href="{{ asset('jombang.png') }}"/>
    </head><body>
            <style>
                    @font-face {
                      font-family: 'Bookman Old Style';
                      font-weight: normal;
                      font-style: normal;
                      font-variant: normal;
                      src: url("{{ storage_path('fonts\BOOKOS.TTF')  }}");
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
                        <td rowspan="4" width="5%"><img width="70px" src="{{ public_path('/') }}jombang.png" srcset="{{ url('/') }}/assets/img/jombang.png" ></td>
                        <td style="font-size: 14px"><center><b>PEMERINTAH KABUPATEN JOMBANG</b>   </center></td>
                    </tr>
                    <tr>
                        <td  style="font-size: 14px"><center><b>KECAMATAN {{$kecamatan}}</b>   </center></td>
                    </tr>
                    <tr>
                        <td  style="font-size: 16px"><center><b>DESA {{$desa}} </b>   </center></td>
                    </tr>
                </tbody>
            </table>
            <hr>
           <table width="100%" style="border-collapse: collapse;" border="1">
               <thead>
                   <tr>
                       <th>No</th>
                       <th>Desa Mantra</th>
                       <th>Siskeudes</th>
                       <th>Anggaran</th>
                   </tr>
               </thead>
               <tbody>
                   <?php
                    $total=0;
                   ?>
                   @foreach ($data_mapping as $i=>$dm)
                   <?php 
                    $total = $total+$dm->anggaran;
                   ?>
                   <tr>
                       <td>{{++$i}}</td>
                       <td>{{$dm->Desa Mantra}}</td>
                       <td>{{$dm->siskeudes}}</td>
                       <td align="right">{{number_format($dm->anggaran, 0, ',', '.')}}</td>
                   </tr>
                   @endforeach
                   <tr>
                       <td colspan="3" align="center">Total</td>
                       <td>{{number_format($total, 0, ',', '.')}}</td>
                   </tr>
               </tbody>
           </table>
         </div>


    </body></html>