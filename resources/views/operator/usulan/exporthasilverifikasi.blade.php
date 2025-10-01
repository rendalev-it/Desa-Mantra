@php

header('Content-Type: application/force-download');
header('Cache-Control: no-cache, must-revalidate');
header('content-disposition: attachment;filename=rekap_usulan_hasil_verifikasi' . date('dmYHis') . '.xls');
@endphp
<center>
    REKAP DATA USULAN JOMBANG Desa Mantra HASIL VERIFIKASI</b></td>
</center>
<br>
<table border="1" width="100%">
    <thead>
        <tr>
            <th>No</th>
            <th>Isu</th>
            <th>Kamus</th>
            <th>Kecamatan</th>
            <th>Desa</th>
            <th>Vol</th>
            <th>RAB</th>
            <th>OPD</th>
        </tr>
    </thead>
    <tbody>
        <?php
       error_reporting(0);
        foreach ($data as $i => $value) {
            $getPenerimaverif = App\Models\Penerima::selectRaw('penerima_volume,penerima_rab')
                ->where('usulan_id', $value->usulan_id)
                ->whereIn('usulan_status', [1, 3, 5])
                ->get();
      $rab = 0;
      $vol = 0;
      foreach ($getPenerimaverif as $key => $val) {

        $v = (floatval(str_replace(',', '.', $val->penerima_volume))) ? floatval(str_replace(',', '.', $val->penerima_volume)) : 1;
        $vol = $vol + $v;
        $vl =  (floatval(str_replace(',', '.', $val->penerima_volume))) ? floatval(str_replace(',', '.', $val->penerima_volume)) : 1;
        $srab = ($value->kamus_id != 24) ? ($vl * $val->penerima_rab) : $val->penerima_rab;
        $rab = $rab + $srab;
      }

      // $rab = $getPenerimaverif->rab;

      //RAB (penerima_rab X penerima_volume Kecuali Kamus BOKASI)
      // if ($value->kamus_id != 24) {
      //   $rab = $vol * $rab;
      // }
        ?>
        <tr>
            <td>{{ ++$i }}</td>
            <td>{{ $value->isu_nama }}</td>
            <td>{{ $value->kamus_nama }}</td>
            <td>{{ $value->kecamatan_nama }}</td>
            <td>{{ $value->desa_nama }}</td>
            <td>{{ $vol }}</td>
            <td>{{ $rab }}</td>
            <td>{{ $value->skpd_nama }}</td>
        </tr>
        <?php }?>
    </tbody>

</table>
