@php

header('Content-Type: application/force-download');
header('Cache-Control: no-cache, must-revalidate');
header('content-disposition: attachment;filename=rekap_data_penerima' . date('dmYHis') . '.xls');
@endphp
<center>
    REKAP DATA USULAN JOMBANG Desa Mantra PER PENERIMA</b></td>
</center>
<br>
<table border="1" width="100%">
    <tr>
        <th>No</th>
        <th>NIK</th>
        <th>Nama</th>
        <th>Lokasi/Alamat</th>
        <th>Isu</th>
        <th>Kamus</th>
        <th>Volume</th>
        <th>Usulan (Rp)</th>
        <th>SubTotal (Rp)</th>
        <th>Desa</th>
        <th>Kecamatan</th>
        <th>Bidang</th>
        <th>Status Aproval</th>
        <th>Catatan</th>
        <th>OPD</th>
    </tr>
    <?php 
        $total = 0;

     ?>
    
    @foreach ($data['usulan'] as $i => $p)
        <?php
        $status = 'diterima Bidang';
        if ($p->statuspenerima == 0) {
            $status = 'dibuat';
        }
        if ($p->statuspenerima == 1) {
            $status = 'diterima Kecamatan';
        }
        if ($p->statuspenerima == 2) {
            $status = 'catatan Kecamatan';
        }
        if ($p->statuspenerima == 3) {
            $status = 'diterima OPD';
        }
        if ($p->statuspenerima == 4) {
            $status = 'catatan OPD';
        }
        if ($p->statuspenerima == 5) {
            $status = 'diterima Bidang';
        }
        
        if ($p->statuspenerima == 6) {
            $status = 'catatan Bidang';
        }
        if ($p->statuspenerima == 8) {
            $status = 'ditolak Kecamatan';
        }
        
        if ($p->statuspenerima == 10) {
            $status = 'ditolak Opd';
        }
        
        if ($p->statuspenerima == 12) {
            $status = 'ditolak Bidang';
        }
        $vol =($p->penerima_volume )? $p->penerima_volume : 1;
        if($p->kamus_id==22 || $p->kamus_id==27 ){
            $stotal = $p->penerima_rab* str_replace(',','.',$vol);
        }else{
            $stotal = $p->penerima_rab;
        }
       
        $total = $total +  $stotal;
        ?>
        <tr>
            <td>{{ ++$i }}</td>
            <td>'{{ $p->penerima_nik }}</td>
            <td>{{ $p->penerima_nama }}</td>
            <td>{{ $p->penerima_lokasi }}</td>
            <td>{{ $p->isu_nama }}</td>
            <td>{{ $p->kamus_nama }}</td>
            <td align="center">{{ $vol }}</td>
            <td align="right">{{ $p->penerima_rab }}</td>
            <td align="right">{{ $stotal }}</td>
            <td>{{ $p->desa_nama }}</td>
            <td>{{ $p->kecamatan_nama }}</td>
            <td>{{ $p->bidang_nama }}</td>
            <td align="center">{{ $status }}</td>
            <td>{{ $p->catatan }}</td>
            <td>{{ $p->skpd_nama }}</td>
        </tr>
    @endforeach
    <tfoot>
        <tr>
            <td align="center" colspan="7"><b>Total</b></td>
            <td align="center" colspan="5"><b>{{ $total }}</b></td>
        </tr>
    </tfoot>
</table>
