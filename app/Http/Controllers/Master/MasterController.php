<?php

namespace App\Http\Controllers\Master;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Libraries\Activitys;
use App\Models\Bidang;
use App\Models\Desa;
use App\Models\Dtks;
use App\Models\Skpd;
use App\Models\Isu;
use App\Models\Kamus;
use App\Models\Kecamatan;
use App\Models\TahunAktif;
use App\Models\Usulan;
use Auth, Redirect, Validator, DB;
use Barryvdh\DomPDF\Facade as PDF;

class MasterController extends Controller
{
    private $menuActive = "master";

    public function bidangmain(Request $request)
    {
        $this->data['title'] = 'Master Bidang';
        $this->data['mn_active'] = $this->menuActive;
        $this->data['submn_active'] = 'master bidang';
        $this->data['smallTitle'] = "";

        return view('master' . '.' . 'bidang' . '.main')->with('data', $this->data);
    }

    public function bidangdatagrid(Request $request)
    {
        $data = Bidang::getJson($request);
        return response()->json($data);
    }


    public function bidangform(Request $request)
    {
        $data['data'] = (!empty($request->id)) ? Bidang::find($request->id) : "";
        $data['smallTitle'] = "Bidang";
        $content = view('master' . '.' . 'bidang' . '.form', $data)->render();
        return ['status' => 'success', 'content' => $content];
    }

    public function bidangsave(Request $request)
    {
        // return  $request->all();
        $rules = array(
            'bidang_nama'         => 'required',
        );
        $messages = array(
            'required'  => 'Kolom Harus Diisi',
        );

        $validator  = Validator::make($request->all(), $rules, $messages);
        if (!$validator->fails()) {

            $dtBidang               = (!empty($request->id)) ? Bidang::find($request->id) : new Bidang;
            $dtBidang->bidang_nama     = $request->bidang_nama;
            $dtBidang->save();

            $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
            $requestActivity = [
                'action_type'   =>  $act . ' data',
                'message'       =>  $act . ' Data Bidang ' . $request->bidang_nama,
            ];

            Activitys::add($requestActivity);


            if ($dtBidang) {
                $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
            } else {
                $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
            }

            return response()->json($return);
        } else {

            return $validator->messages();
        }
    }


    public function skpdmain(Request $request)
    {
        $this->data['title'] = 'Master Opd';
        $this->data['mn_active'] = $this->menuActive;
        $this->data['submn_active'] = 'master opd';
        $this->data['smallTitle'] = "";

        return view('master' . '.' . 'skpd' . '.main')->with('data', $this->data);
    }

    public function skpddatagrid(Request $request)
    {
        $data = Skpd::getJson($request);
        return response()->json($data);
    }


    public function skpdform(Request $request)
    {
        $data['data'] = (!empty($request->id)) ? Skpd::find($request->id) : "";
        $data['smallTitle'] = "OPD";
        $content = view('master' . '.' . 'skpd' . '.form', $data)->render();
        return ['status' => 'success', 'content' => $content];
    }

    public function skpdsave(Request $request)
    {
        // return  $request->all();
        $rules = array(
            'skpd_nama'         => 'required',
        );
        $messages = array(
            'required'  => 'Kolom Harus Diisi',
        );

        $validator  = Validator::make($request->all(), $rules, $messages);
        if (!$validator->fails()) {

            $dtskpd               = (!empty($request->id)) ? Skpd::find($request->id) : new Skpd;
            $dtskpd->skpd_nama     = $request->skpd_nama;
            $dtskpd->save();

            $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
            $requestActivity = [
                'action_type'   =>  $act . ' data',
                'message'       =>  $act . ' Data opd ' . $request->skpd_nama,
            ];

            Activitys::add($requestActivity);


            if ($dtskpd) {
                $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
            } else {
                $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
            }

            return response()->json($return);
        } else {

            return $validator->messages();
        }
    }


    public function isumain(Request $request)
    {
        $this->data['title'] = 'Master Isu';
        $this->data['mn_active'] = $this->menuActive;
        $this->data['submn_active'] = 'master isu';
        $this->data['smallTitle'] = "";

        return view('master' . '.' . 'isu' . '.main')->with('data', $this->data);
    }

    public function isudatagrid(Request $request)
    {
        $data = Isu::getJson($request);
        return response()->json($data);
    }


    public function isuform(Request $request)
    {
        $data['data'] = (!empty($request->id)) ? Isu::find($request->id) : "";
        $data['bidang'] = Bidang::all();
        $data['smallTitle'] = "Isu";
        $content = view('master' . '.' . 'isu' . '.form', $data)->render();
        return ['status' => 'success', 'content' => $content];
    }

    public function isusave(Request $request)
    {
        // return  $request->all();
        $rules = array(
            'isu_nama'         => 'required',
            'isu_tahun'         => 'required',
            'bidang_id'         => 'required',
        );
        $messages = array(
            'required'  => 'Kolom Harus Diisi',
        );

        $validator  = Validator::make($request->all(), $rules, $messages);
        if (!$validator->fails()) {

            $dtisu               = (!empty($request->id)) ? Isu::find($request->id) : new Isu;
            $dtisu->isu_nama     = $request->isu_nama;
            $dtisu->isu_tahun     = $request->isu_tahun;
            $dtisu->bidang_id     = $request->bidang_id;
            $dtisu->isu_kunci     = 0;
            $dtisu->is_wajib     = ($request->is_wajib) ? $request->is_wajib : 0;
            $dtisu->save();

            $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
            $requestActivity = [
                'action_type'   =>  $act . ' data',
                'message'       =>  $act . ' Data Isu ' . $request->isu_nama,
            ];

            Activitys::add($requestActivity);


            if ($dtisu) {
                $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
            } else {
                $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
            }

            return response()->json($return);
        } else {

            return $validator->messages();
        }
    }

    public function kamusmain(Request $request)
    {



        if (Auth::getUser()->level_user == 1) {

            $this->data['title'] = 'Master kamus';
            $this->data['mn_active'] = $this->menuActive;
            $this->data['submn_active'] = 'master kamus';
            $this->data['smallTitle'] = "";
        } elseif (Auth::getUser()->level_user == 6) {

            $this->data['title'] =  'kamus usulan';
            $this->data['mn_active'] = $this->menuActive;
            $this->data['submn_active'] = 'kamus Usulan';
            $this->data['smallTitle'] = "";
        }

        return view('master' . '.' . 'kamus' . '.main')->with('data', $this->data);
    }

    public function kamusdatagrid(Request $request)
    {
        $data = Kamus::getJson($request);
        return response()->json($data);
    }


    public function kamusform(Request $request)
    {
        $data['data'] = (!empty($request->id)) ? Kamus::join('reff_isu', 'reff_isu.isu_id', '=', 'reff_kamus.isu_id')->find($request->id) : "";
        $data['bidang'] = Bidang::all();
        $data['skpd'] = Skpd::all();
        if (!empty($request->id)) {
            $data['isu'] = Isu::where('bidang_id', $data['data']->bidang_id)->get();
        }
        $data['smallTitle'] = "kamus";
        $content = view('master' . '.' . 'kamus' . '.form', $data)->render();
        return ['status' => 'success', 'content' => $content];
    }

    public function kamussave(Request $request)
    {
        // return  $request->all();
        $rules = array(
            'kamus_nama'         => 'required',
            'isu_id'         => 'required',
            'kamus_harga'         => 'required',
            'kamus_satuan'         => 'required',
            'skpd_id'         => 'required',
            'kamus_batasan_min'         => 'required',
            'kamus_batasan_max'         => 'required',
            'deskripsi'         => 'required',
        );
        $messages = array(
            'required'  => 'Kolom Harus Diisi',
        );

        $validator  = Validator::make($request->all(), $rules, $messages);
        if (!$validator->fails()) {

            $dtkamus               = (!empty($request->id)) ? Kamus::find($request->id) : new Kamus;
            $dtkamus->kamus_nama     = $request->kamus_nama;
            $dtkamus->kamus_harga     = str_replace('.', '', $request->kamus_harga);
            $dtkamus->kamus_satuan     = $request->kamus_satuan;
            $dtkamus->skpd_id     = $request->skpd_id;
            $dtkamus->isu_id     = $request->isu_id;
            $dtkamus->kamus_batasan_min     = $request->kamus_batasan_min;
            $dtkamus->kamus_batasan_max     = $request->kamus_batasan_max;
            $dtkamus->kamus_kunci     = 0;
            $dtkamus->deskripsi     = $request->deskripsi;
            $dtkamus->is_wajib     = ($request->is_wajib) ? $request->is_wajib : 0;
            $dtkamus->save();

            $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
            $requestActivity = [
                'action_type'   =>  $act . ' data',
                'message'       =>  $act . ' Data Kamus ' . $request->kamus_nama,
            ];

            Activitys::add($requestActivity);


            if ($dtkamus) {
                $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
            } else {
                $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
            }

            return response()->json($return);
        } else {

            return $validator->messages();
        }
    }

    public function kamusdelete(Request $request)
    {
        $cek = Usulan::where('kamus_id', $request->id)->get();
        if (count($cek)) {
            $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
        } else {
            $dtkamus = Kamus::find($request->id);
            if ($dtkamus) {
                $dtkamus->delete();
                $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
            } else {
                $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
            }
        }
        return response()->json($return);
    }

    public function isudelete(Request $request)
    {
        $cek = Usulan::where('isu_id', $request->id)->get();
        if (count($cek)) {
            $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
        } else {
            $dtisu = Isu::find($request->id);
            if ($dtisu) {
                $dtisu->delete();
                $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
            } else {
                $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
            }
        }
        return response()->json($return);
    }


    public function getmapping(Request $request)
    {
        $tahunAktif = TahunAktif::where('is_aktif', '1')->first()->tahun;

        $this->data['title'] = 'Mapping Desa Mantra & Siskeudes ' . $tahunAktif;
        $this->data['mn_active'] = $this->menuActive;
        $this->data['submn_active'] = 'mapping';
        $this->data['smallTitle'] = "";

        $getUsulan = Usulan::selectRaw('isu_nama, (SUM(subtotal)::numeric)::text as anggaran, siskeudes')->join('reff_isu', 'reff_isu.isu_id', '=', 'data_usulan.isu_id')
            ->where('user_created', Auth::getUser()->id)
            ->where('usulan_tahun', $tahunAktif)
            ->where('usulan_deleted', 0)
            ->groupBy('data_usulan.isu_id', 'isu_nama', 'siskeudes')
            ->get();
        $total = 0;
        foreach ($getUsulan as $gu) {
            $total = $total + $gu->anggaran;
        }
        $this->data['total'] = $total;
        return view('master' . '.' . 'mapping' . '.main')->with('data', $this->data);
    }

    public function getmappingdatagrid(Request $request)
    {
        $data = Isu::getMappingJson($request);
        return response()->json($data);
    }


    public function cetakmapping(Request $request)
    {

        $tahunAktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
        $data['desa'] = Desa::where('id', Auth::getUser()->desa_id)->first()->desa_nama;
        $data['kecamatan'] = Kecamatan::where('id', Auth::getUser()->kecamatan_id)->first()->kecamatan_nama;
        $data['data_mapping'] = DB::select(DB::raw("select ri.isu_id,ri.isu_nama as Desa Mantra,ri.siskeudes as siskeudes,
        sum(du.subtotal) as anggaran from data_usulan du join reff_isu ri
         on ri.isu_id=du.isu_id where usulan_tahun='" . $tahunAktif . "' AND user_created='" . Auth::getUser()->id . "' AND usulan_deleted='0' group by ri.isu_id"));

        $pdf = PDF::loadview('master.mapping.cetak', $data);
        $pdf->setPaper([0, 0, 609.449, 935.433], 'portrait');
        return $pdf->stream();
    }


    public function getdtks(Request $request)
    {

        $this->data['title'] = 'Data DTKS ';
        $this->data['mn_active'] = $this->menuActive;
        $this->data['submn_active'] = 'dtks';
        $this->data['smallTitle'] = "";
        return view('master' . '.' . 'dtks' . '.main')->with('data', $this->data);
    }

    public function getdtksdatagrid(Request $request)
    {
        $data = Dtks::getJson($request);
        return response()->json($data);
    }

    public function tahapanmain(Request $request)
    {
        $this->data['title'] = 'Master tahapan';
        $this->data['mn_active'] = $this->menuActive;
        $this->data['submn_active'] = 'master tahapan';
        $this->data['smallTitle'] = "";

        return view('master' . '.' . 'tahapan' . '.main')->with('data', $this->data);
    }

    public function tahapandatagrid(Request $request)
    {
        $data = Tahapan::getJson($request);
        return response()->json($data);
    }


    public function tahapanform(Request $request)
    {
        $data['data'] = (!empty($request->id)) ? tahapan::join('reff_isu', 'reff_isu.isu_id', '=', 'tahapan.isu_id')->find($request->id) : "";
        $data['bidang'] = Bidang::all();
        $data['skpd'] = Skpd::all();
        if (!empty($request->id)) {
            $data['reff_isu'] = Isu::where('bidang_id', $data['data']->bidang_id)->get();
        }
        $data['smallTitle'] = "tahapan";
        $content = view('master' . '.' . 'tahapan' . '.form', $data)->render();
        return ['status' => 'success', 'content' => $content];
    }

    public function tahapansave(Request $request)
    {
        // return  $request->all();
        $rules = array(
            'tahapan_nama'         => 'required',
            'isu_id'         => 'required',
            'tahapan_harga'         => 'required',
            'tahapan_satuan'         => 'required',
            'skpd_id'         => 'required',
        );
        $messages = array(
            'required'  => 'Kolom Harus Diisi',
        );

        $validator  = Validator::make($request->all(), $rules, $messages);
        if (!$validator->fails()) {

            $dttahapan               = (!empty($request->id)) ? tahapan::find($request->id) : new tahapan;
            $dttahapan->tahapan_nama     = $request->tahapan_nama;
            $dttahapan->tahapan_harga     = str_replace('.', '', $request->tahapan_harga);
            $dttahapan->tahapan_satuan     = $request->tahapan_satuan;
            $dttahapan->skpd_id     = $request->skpd_id;
            $dttahapan->isu_id     = $request->isu_id;
            $dttahapan->tahapan_kunci     = 0;
            $dttahapan->is_wajib     = ($request->is_wajib) ? $request->is_wajib : 0;
            $dttahapan->save();

            $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
            $requestActivity = [
                'action_type'   =>  $act . ' data',
                'message'       =>  $act . ' Data tahapan ' . $request->tahapan_nama,
            ];

            Activitys::add($requestActivity);


            if ($dttahapan) {
                $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
            } else {
                $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
            }

            return response()->json($return);
        } else {

            return $validator->messages();
        }
    }
}
