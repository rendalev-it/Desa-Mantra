<?php

namespace App\Http\Controllers;

use App\Models\ActivitySystems;
use App\Models\Desa;
use App\Models\Isu;
use App\Models\Kecamatan;
use App\Models\Penerima;
use App\Models\Usulan;
use Illuminate\Http\Request;

class Api extends Controller
{
    public function counter(Request $request)
    {
        $test = ActivitySystems::counter(app('request')->ip);
        if ($test) {
            return 'ok';
        }
    }

    public function penerimanol()
    {
        echo "exit";
        exit();
        // $usulan = Usulan::selectRaw('usulan_id,kecamatan_nama,desa_nama')
        //     ->join('reff_desa', 'reff_desa.id', 'data_usulan.desa_id')
        //     ->join('reff_kecamatan', 'reff_kecamatan.id', 'reff_desa.kecamatan_id')
        //     ->where('usulan_deleted', 0)->where('usulan_tahun', 2023)->get();
        // $penerimanol[] = '';
        // foreach ($usulan as $key => $value) {
        //     $cek = Penerima::where('usulan_id', $value->usulan_id)->get();
        //     // if (count($cek) == 0) {
        //     $penerimanol[] = ['usulan_id' => $value->usulan_id, 'kecamatan_nama' => $value->kecamatan_nama, 'desa_nama' => $value->desa_nama];
        //     // }
        // }
        // return $penerimanol;
        $usulan = Usulan::selectRaw('usulan_id,kecamatan_nama,desa_nama')
            ->join('reff_desa', 'reff_desa.id', 'data_usulan.desa_id')
            ->join('reff_kecamatan', 'reff_kecamatan.id', 'reff_desa.kecamatan_id')
            ->wherein('usulan_status', ['4'])
            // ->where('bidang_id', '2')
            ->where('usulan_deleted', 0)->where('usulan_tahun', 2023)->get();
        foreach ($usulan as $key => $value) {
            $cek = Penerima::where('usulan_id', $value->usulan_id)->get();
            foreach ($cek as $v) {
                $changePenerimaTolak = Penerima::find($v->penerima_id);
                $changePenerimaTolak->usulan_status = 10;
                $changePenerimaTolak->save();
            }

            $changeTolak = Usulan::find($value->usulan_id);
            $changeTolak->usulan_status = 10;
            $changeTolak->save();
            // if (count($cek) == 0) {
            $penerimanol[] = ['usulan_id' => $value->usulan_id, 'kecamatan_nama' => $value->kecamatan_nama, 'desa_nama' => $value->desa_nama];
            // }
        }
        return  $penerimanol;
    }

    public function getip()
    {

        // persiapkan curl
        $ch = curl_init();

        // set url 
        curl_setopt($ch, CURLOPT_URL, "https://api.db-ip.com/v2/free/self");

        // return the transfer as a string 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        // $output contains the output string 
        $output = curl_exec($ch);

        // tutup curl 
        curl_close($ch);

        // menampilkan hasil curl
        return $output;
    }

    public function kec(Request $request)
    {
        $get = Kecamatan::select('kecamatan_nama', 'id')->get();
        $data['code'] = 200;
        $data['status'] = 'sukses';
        $data['messages'] = 'sukses';
        $data['data'] = $get;
        return response()->json($data);
    }

    public function des(Request $request)
    {
        $id = app('request')->segment(4);

        $get = Desa::select('desa_nama', 'id')->where('kecamatan_id', $id)->get();
        $data['code'] = 200;
        $data['messages'] = 'sukses';
        $data['status'] = 'sukses';
        $data['data'] = $get;

        return response()->json($data);
    }

    public function isu(Request $request)
    {
        $tahun = app('request')->segment(3);

        $get = Isu::select('isu_id', 'isu_nama', 'bidang_nama', 'isu_tahun', 'bidang_id')
            ->join('reff_bidang', 'reff_bidang.id', 'reff_isu.bidang_id')
            ->where('isu_tahun', $tahun)
            ->get();
        $data['code'] = 200;
        $data['messages'] = 'sukses';
        $data['status'] = 'sukses';
        $data['data'] = $get;
        return response()->json($data);
    }


    public function usulan(Request $request)
    {

        $tahun = app('request')->segment(3);
        $kecamatan_id = app('request')->segment(5);

        $get1 = Usulan::selectRaw('
        usulan_id,
        usulan_volume,
        usulan_tahun,
        isu_nama,
        reff_kamus.Kamus_nama,
        bidang_nama,
        subtotal,
        usulan_qty,
        usulan_volume,
        usulan_lat,
        usulan_long,
        reff_desa.desa_nama,
        desa_id,
        kecamatan_id,
        kecamatan_nama,
        skpd_nama,
        usulan_status
        ')
            ->join('reff_bidang', 'reff_bidang.id', 'data_usulan.bidang_id')
            ->join('reff_isu', 'reff_isu.isu_id', 'data_usulan.isu_id')
            ->join('reff_kamus', 'reff_kamus.kamus_id', 'data_usulan.kamus_id')
            ->join('reff_desa', 'reff_desa.id', 'data_usulan.desa_id')
            ->join('reff_kecamatan', 'reff_kecamatan.id', 'reff_desa.kecamatan_id')
            ->join('reff_skpd', 'reff_skpd.id', 'data_usulan.skpd_id')
            ->where('usulan_deleted', 0)
            ->where('usulan_tahun', $tahun)
            // ->where('bidang_nama', $bidang)
            ->where('reff_kecamatan.id', $kecamatan_id)
            ->get();
        $get = [];
        foreach ($get1 as $key) {
            $getpenerima = Penerima::where('usulan_id', $key->usulan_id)->get();
            $status = [
                'membuat usulan',
                'diterima kecamatan',
                'di tolak kecamatan',
                'diterima bappeda',
                'ditolak bappeda',
                'diterima pd',
                'ditolak pd'
            ];
            $penerimaarr = [];
            foreach ($getpenerima as $gp) {
                $penerimaarr[] = [
                    'penerima_id' => $gp->penerima_id,
                    'penerima_nama' => $gp->penerima_nama,
                    'usulan_id' => $gp->usulan_id,
                    'penerima_lokasi' => $gp->penerima_lokasi,
                    'penerima_nik' => $gp->penerima_nik,
                    'penerima_rab' => $gp->penerima_rab,
                    'penerima_ketua' => $gp->penerima_ketua,
                    'penerima_sk' => $gp->penerima_sk,
                    'penerima_volume' => $gp->penerima_volume,
                    'penerima_jenis' => $gp->penerima_jenis,
                    'penerima_alamat' => $gp->penerima_alamat,
                    'penerima_manfaat' => $gp->penerima_manfaat,
                    'is_dtks' => $gp->is_dtks,
                    'penerima_lokasi_detail' => $gp->penerima_lokasi_detail,
                    'usulan_status' =>  $status[$gp->usulan_status],
                    'penerima_tahun' => $gp->penerima_tahun,
                    'kamus_id' => $gp->kamus_id,
                    'created_by' => $gp->created_by,
                    'usulan_tujuan' => $gp->usulan_tujuan,
                    'updated_at' => $gp->updated_at,
                    'penerima_lat' => $gp->penerima_lat,
                    'penerima_long' => $gp->penerima_long,
                    'created_at' => $gp->created_at,
                ];
            }

            $get[] = [

                "usulan_id" => $key->usulan_id,
                "usulan_tahun" => $key->usulan_tahun,
                "isu_nama" => $key->isu_nama,
                "kamus_nama" => $key->kamus_nama,
                "bidang_nama" => $key->bidang_nama,
                "skpd_nama" => $key->skpd_nama,
                "subtotal" => $key->subtotal,
                "usulan_qty" => $key->usulan_qty,
                "usulan_volume" => $key->usulan_volume,
                "desa_nama" => $key->desa_nama,
                "desa_id" => $key->desa_id,
                "kecamatan_nama" => $key->kecamatan_nama,
                "kecamatan_id" => $key->kecamatan_id,
                "usulan_lat" => $key->usulan_lat,
                "usulan_long" => $key->usulan_long,
                "usulan_status" =>  $status[$key->usulan_status],
                "penerima_jumlah" => count($penerimaarr),
                "penerima" => $penerimaarr
            ];
        }
        $data['code'] = 200;
        $data['messages'] = 'sukses';
        $data['status'] = 'sukses';
        $data['data'] = $get;
        return response()->json($data);
    }
}
