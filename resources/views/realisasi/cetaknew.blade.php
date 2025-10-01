@php

   header("Content-Type: application/force-download");
   header("Cache-Control: no-cache, must-revalidate");
   header("content-disposition: attachment;filename=realisasi".date('dmYHis').".xls");
@endphp
<th>Realisasi @if (!app('request')->kec)
    Semua Kecamatan
@else Kecamatan {{ucwords(strtolower(App\Models\Kecamatan::find(app('request')->kec)->kecamatan_nama))}} @endif Tahun {{app('request')->tahun}}</th>
 <?php
 error_reporting(0);
        function rp($numb)
        {
            return number_format($numb, 0, ',', '.');
        }

        $dt = App\Models\Desa::selectRaw('sum(subtotal) as jumlah_usulan, kecamatan_nama, desa_nama,desa_id,desa_kode,data_usulan.user_created')
            ->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'reff_desa.kecamatan_id')
            ->join('data_usulan', 'data_usulan.desa_id', '=', 'reff_desa.id');
        if (app('request')->kec) {
            $dt->where('kecamatan_id', app('request')->kec);
        }
        $desa = $dt->whereNotIn('reff_desa.id', [1000])
            ->groupby('desa_id', 'kecamatan_nama', 'desa_nama', 'desa_kode', 'user_created')
            ->orderby('kecamatan_nama')
            ->where('usulan_deleted', 0)
            ->where('usulan_tahun', $tahun)
            ->get();

        //Pendapatan
        $pndptn = App\Models\SiskeudesRincianApbdes::selectRaw('kd_desa,sum(anggaran) as anggaran')
            ->where('tahun', $tahun)
            ->where('kd_sumberdana', 'PBK')
            // ->where('kd_akun', '5.')
            ->where('nama_akun', 'PENDAPATAN')
            ->where('delete_sync', 'N')
            ->groupby('kd_desa', 'tahun')
            ->get();

        $rblnj = App\Models\SiskeudesRealisasiBelanjaRinci::selectRaw('kd_desa,sum(nilai) as nilai')
            ->where('nama_rinci', 'LIKE', '%Belanja%')
            ->where('kd_sumberdana', 'PBK')
            ->where('tahun', $tahun)
            ->groupby('kd_sumberdana', 'kd_desa')
            ->get();

?>
        <table border="1" width="100%" style="font-size: 12px; border-collapse:collapse">
            <thead>
                <tr>
                    <th rowspan="2" style="text-align: center;">No</th>
                    <th rowspan="2" style="text-align: center;">Kecamatan</th>
                    <th rowspan="2" style="text-align: center;">Desa</th>
                    <th rowspan="2" style="text-align: center;">Usulan (Rp)</th>
                    <th rowspan="2" style="text-align: center;">Realisasi Pendapatan (Rp)
                    </th>
                    <th rowspan="2" style="text-align: center;">Realisasi Belanja (Rp)</th>
                    <th colspan="2" style="text-align: center;">Progres Pendapatan</th>
                    <th colspan="2" style="text-align: center;">Progres Belanja</th>
                    <th rowspan="2" style="text-align: center;">Selisih Pendapatan dg
                        Belanja</th>
                </tr>
                <tr>
                    <th style="text-align: center;">Selisih (Rp)</th>
                    <th style="text-align: center;">Progres %</th>
                    <th style="text-align: center;">Selisih (Rp)</th>
                    <th style="text-align: center;">Progres</th>
                </tr>

            </thead>
            <tbody>
                <?php foreach ($desa as $i => $d) {
                    if ($d->jumlah_usulan) {
                        // {{-- Realisasi Belanja --}}

                        $r_belanja = 0;
                        foreach ($rblnj as $k1) {
                            if ($k1->kd_desa == $d->desa_kode) {
                                $r_belanja = $k1->nilai;
                            }
                        }

                        // {{-- Realisasi Pendapatan --}}

                        $r_pendapatan = 0;
                        foreach ($pndptn as $k2) {
                            if ($k2->kd_desa == $d->desa_kode) {
                                $r_pendapatan = $k2->anggaran;
                            }
                        }
                ?>

                        <tr>
                            <td><?= ++$i ?></td>
                            <td><?= $d->kecamatan_nama ?></td>
                            <td><?= $d->desa_nama ?></td>
                            <td align="right">
                                 <?= rp($d->jumlah_usulan) ?>
                               
                            </td>
                            <td align="right">
                                <?php if ($r_pendapatan) { ?>
                                    <?= rp($r_pendapatan) ?>
                                    
                                <?php } else {
                                    echo "0";
                                } ?>
                            </td>

                            <td align="right">
                                <?php if ($r_belanja) { ?>
                                     <?= rp($r_belanja) ?>
                                 
                                <?php } else {
                                    echo "0";
                                } ?>
                            </td>
                            <td align="right">
                                <?= rp($d->jumlah_usulan - $r_pendapatan) ?>
                            </td>
                            <td align="right">
                                <?= $r_pendapatan ? round(($r_pendapatan / $d->jumlah_usulan) * 100, 2) : 0 ?>
                            </td>
                            <td align="right">
                                <?= rp($d->jumlah_usulan - $r_belanja) ?>
                            </td>
                            <td align="right">
                                <?= $r_belanja ? round(($r_belanja / $d->jumlah_usulan) * 100, 2) : 0 ?>
                            </td>
                            <td align="right">
                                <?= rp($r_pendapatan - $r_belanja) ?>
                            </td>
                        </tr>
                <?php
                    }
                }
                ?>
            </tbody>
        </table>
