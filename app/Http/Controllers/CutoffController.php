<?php

namespace App\Http\Controllers;


use Validator, Auth;
use Illuminate\Http\Request;
use App\Http\Libraries\Activitys;
use App\Models\Cutoff;
use App\Models\Desa;
use App\Models\DesaPengecualian;
use App\Models\File;
use App\Models\Isu;
use App\Models\Kamus;
use App\Models\Kecamatan;
use App\Models\Penerima;
use App\Models\Setting;
use App\Models\TahunAktif;
use App\Models\Usulan;
use Illuminate\Support\Facades\DB;

class CutoffController extends Controller
{
    private $title = "Tahapan";
    private $menuActive = "setting";
    private $submnActive = "pagu";



    public function cutoffmain(Request $request)
    {
        $this->data['title'] = 'Setting Cutoff Aktif';
        $this->data['mn_active'] = $this->menuActive;
        $this->data['submn_active'] = 'cutoff';
        $this->data['smallTitle'] = "";

        return view($this->menuActive . '.' . 'cutoff' . '.main')->with('data', $this->data);
    }

    public function cutoffdatagrid(Request $request)
    {
        $data = Cutoff::getJson($request);
        return $data;
    }

    public function cutoffform(Request $request)
    {
        $tahunAktif = TahunAktif::where('is_aktif', 1)->first()->tahun;
        $tahapan = $request->id;
        $getUsulan = Usulan::where('usulan_tahun', $tahunAktif)->get();
        $getPenerima = Penerima::where('penerima_tahun', $tahunAktif)->get();
        foreach ($getUsulan as $gu) {
            $data1[] = [
                'usulan_id' => $gu->usulan_id,
                'usulan_tahun' => $gu->usulan_tahun,
                'bidang_id' =>  $gu->bidang_id,
                'isu_id' =>  $gu->isu_id,
                'kamus_id' =>  $gu->kamus_id,
                'usulan_status' =>  $gu->usulan_status,
                'manfaat' =>  $gu->manfaat,
                'usulan_volume' =>  $gu->usulan_volume,
                'usulan_tahun' =>  $gu->usulan_tahun,
                'subtotal' =>  $gu->subtotal,
                'satuan' =>  $gu->satuan,
                'usulan_deleted' =>  $gu->usulan_deleted,
                'desa_id' =>  $gu->desa_id,
                'created_at' =>  $gu->created_at,
                'skpd_id' =>  $gu->skpd_id,
                'ip_updated' =>  $gu->ip_updated,
                'user_updated' =>  $gu->user_updated,
                'ip_created' =>  $gu->ip_created,
                'updated_at' =>  $gu->updated_at,
                'user_created' =>  $gu->user_created,
                'status_cutoff' =>  $tahapan,
            ];
        }

        DB::table('data_usulan_' . $tahapan)->insert($data1);

        foreach ($getPenerima as $gp) {

            $data2[] = [
                'penerima_id' => $gp->penerima_id,
                'penerima_nama' => $gp->penerima_nama,
                'penerima_nik' => $gp->penerima_nik,
                'penerima_rab' => $gp->penerima_rab,
                'penerima_sk' => $gp->penerima_sk,
                'usulan_id' => $gp->usulan_id,
                'kamus_id' => $gp->kamus_id,
                'penerima_manfaat' => $gp->penerima_manfaat,
                'penerima_ketua' => $gp->penerima_ketua,
                'penerima_volume' => $gp->penerima_volume,
                'penerima_lat' => $gp->penerima_lat,
                'penerima_long' => $gp->penerima_long,
                'penerima_lokasi' => $gp->penerima_lokasi,
                'penerima_jenis' => $gp->penerima_jenis,
                'is_dtks' =>  $gp->is_dtks,
                'penerima_tahun' => $gp->penerima_tahun,
                'usulan_status' =>  $gp->usulan_status,
                'status_cutoff' => $tahapan,
            ];
        }
        DB::table('data_penerima_' . $tahapan)->insert($data2);
    }
}
