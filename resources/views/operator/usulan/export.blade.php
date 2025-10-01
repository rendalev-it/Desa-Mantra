@php

header('Content-Type: application/force-download');
header('Cache-Control: no-cache, must-revalidate');
header('content-disposition: attachment;filename=rekap_data_usulan' . date('dmYHis') . '.xls');
@endphp
<center>
    REKAP DATA USULAN JOMBANG Desa Mantra PER USULAN</b>
</center>
<br>
<table border="1" width="100%">
    <tr>
        <th align="center">No</th>
        <th align="center">Kecamatan</th>
        <th align="center">Desa</th>
        <th align="center">No</th>
        <th align="center">Isu</th>
        <th align="center">Kamus</th>
        <th align="center">Volume</th>
        <th align="center">Usulan (Rp)</th>
        <th align="center">Status Approval</th>
        <th align="center">Catatan</th>
        <th align="center">Bidang</th>
        <th align="center">OPD</th>
    </tr>
    <?php $total = 0; ?>
    @foreach ($data['usulan'] as $i => $p)
        <?php
        $status = 'Dibuat';
        if ($p->usulan_status == 1) {
            $status = 'diterima Kecamatan';
        }
        if ($p->usulan_status == 2) {
            $status = 'catatan Kecamatan';
        }
        if ($p->usulan_status == 3) {
            $status = 'diterima OPD';
        }
        if ($p->usulan_status == 4) {
            $status = 'catatan OPD';
        }
        if ($p->usulan_status == 5) {
            $status = 'diterima Bidang';
        }
        
        if ($p->usulan_status == 6) {
            $status = 'catatan Bidang';
        }
        if ($p->usulan_status == 8) {
            $status = 'ditolak Kecamatan';
        }
        
        if ($p->usulan_status == 10) {
            $status = 'ditolak Opd';
        }
        
        if ($p->usulan_status == 12) {
            $status = 'ditolak Bidang';
        }
        $total = $total + $p->subtotal;
        ?>
        <tr>
            <td>{{ ++$i }}</td>
            <td>{{ $p->kecamatan_nama }}</td>
            <td>{{ $p->desa_nama }}</td>
            <td>{{ $p->usulan_id }}</td>
            <td>{{ $p->isu_nama }}</td>
            <td>{{ $p->kamus_nama }}</td>
            <td align="center">{{ $p->usulan_volume }}</td>
            <td align="right">{{ $p->subtotal }}</td>
            <td align="center">{{ $status }}</td>
            <td>{{ $p->catatan }}</td>
            <td>{{ $p->bidang_nama }}</td>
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
