<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use App\Models\Tahapan;
use App\Models\Tahapandesa;
use Validator, Auth;
use Illuminate\Http\Request;
use App\Http\Libraries\Activitys;
use App\Models\Desa;
use App\Models\TahunAktif;

class TahapanController extends Controller
{
    private $title = "Tahapan";
    private $menuActive = "tahapan";
    private $submnActive = "tahapan";

    public function tahapanmain(Request $request)
    {
        $this->data['title'] = 'Tahapan Per Kecamatan';
        $this->data['mn_active'] = $this->menuActive;
        $this->data['submn_active'] = $this->submnActive;
        $this->data['smallTitle'] = "";

        return view($this->menuActive . '.' . $this->submnActive . '.main')->with('data', $this->data);
    }


    public function tahapandatagrid(Request $request)
    {
        $data = Tahapan::getJson($request);
        return response()->json($data);
    }


    public function tahapanform(Request $request)
    {
        $data['data'] = (!empty($request->id)) ? Tahapan::find($request->id) : "";
        $data['smallTitle'] = "Tahapan";
        $data['kecamatan'] =  Kecamatan::orderBy('kecamatan_nama', 'asc')->get();
        $content = view($this->menuActive . '.' . $this->submnActive . '.form', $data)->render();
        return ['status' => 'success', 'content' => $content];
    }

    public function tahapansave(Request $request)
    {


        $rules = array(
            'kecamatan_id'         => 'required',
            'tgl_awal'      => 'required',
            'tgl_akhir'          => 'required',
            'tahapan_jenis'          => 'required',
        );
        $messages = array(
            'required'  => 'Kolom Harus Diisi',
        );

        $validator  = Validator::make($request->all(), $rules, $messages);
        if (!$validator->fails()) {

            $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;

            $dtKecamatan = Kecamatan::find($request->kecamatan_id);
            // $cek = Tahapan::where('kecamatan_id', $request->kecamatan_id)->where('tahapan_jenis', $request->tahapan_jenis)->count();
            // if ($cek && empty($request->id)) {
            //     return  ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
            // }
            $dtTahapan               = (!empty($request->id)) ? Tahapan::find($request->id) : new Tahapan;
            $dtTahapan->kecamatan_id     = $request->kecamatan_id;
            $dtTahapan->tgl_awal        = $request->tgl_awal;
            $dtTahapan->tgl_akhir        = $request->tgl_akhir;
            $dtTahapan->tahapan_jenis        = $request->tahapan_jenis;
            $dtTahapan->tahun        = $tahunaktif;
            $dtTahapan->tahapan_kunci        = 0;

            $dtTahapan->save();
            // return $request->all();

            $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
            $requestActivity = [
                'action_type'   =>  $act . ' data',
                'message'       =>  $act . ' Data Tahapan Kecamatan ' . $dtKecamatan->kecamatan_nama,
                'created_name'       =>  Auth::getUser()->username,
            ];
            Activitys::add($requestActivity);


            if ($dtTahapan) {
                $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
            } else {
                $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
            }

            return response()->json($return);
        } else {

            return $validator->messages();
        }
    }

    public function tahapandesamain(Request $request)
    {
        $this->data['title'] = 'Tahapan Per Desa';
        $this->data['mn_active'] = $this->menuActive;
        $this->data['submn_active'] = 'desa';
        $this->data['smallTitle'] = "";

        return view($this->menuActive . '.' . 'desa' . '.main')->with('data', $this->data);
    }

    public function tahapandesadatagrid(Request $request)
    {
        $data = Tahapandesa::getJson($request);
        return response()->json($data);
    }


    public function tahapandesaform(Request $request)
    {
        $data['data'] = (!empty($request->id)) ? Tahapandesa::find($request->id) : "";
        $data['smallTitle'] = "Tahapan";
        $data['kecamatan'] = Kecamatan::orderBy('kecamatan_nama', 'asc')->get();
        if (!empty($request->id)) {
            $data['desa'] = Desa::where('kecamatan_id', $data['data']->kecamatan_id)->get();
        }
        $content = view($this->menuActive . '.' . 'desa' . '.form', $data)->render();
        return ['status' => 'success', 'content' => $content];
    }

    public function tahapandesasave(Request $request)
    {

        $rules = array(
            'kecamatan_id'         => 'required',
            'desa_id'         => 'required',
            'tgl_awal'      => 'required',
            'tgl_akhir'          => 'required',
        );
        $messages = array(
            'required'  => 'Kolom Harus Diisi',
        );

        $validator  = Validator::make($request->all(), $rules, $messages);
        if (!$validator->fails()) {
            $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
            $dtDesa = Desa::find($request->desa_id);
            $cek = Tahapandesa::where('desa_id', $request->desa_id)->count();
            if ($cek && empty($request->id)) {
                return  ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
            }
            $dtTahapan               = (!empty($request->id)) ? Tahapandesa::find($request->id) : new Tahapandesa;
            $dtTahapan->kecamatan_id     = $request->kecamatan_id;
            $dtTahapan->desa_id        = $request->desa_id;
            $dtTahapan->tgl_awal       = $request->tgl_awal;
            $dtTahapan->tgl_akhir        = $request->tgl_akhir;
            $dtTahapan->tahun        = $tahunaktif;
            $dtTahapan->save();

            $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
            $requestActivity = [
                'action_type'   =>  $act . ' data',
                'message'       =>  $act . ' Data Tahapan Desa ' . $dtDesa->desa_nama,
                'created_name'       =>  Auth::getUser()->username,
            ];
            Activitys::add($requestActivity);


            if ($dtTahapan) {
                $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
            } else {
                $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
            }

            return response()->json($return);
        } else {

            return $validator->messages();
        }
    }

    public function deleteTahapandesa(Request $request)
    {
        $dtTahapan = Tahapandesa::find($request->id);
        if ($dtTahapan) {
            $dtTahapan->delete();
            $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
        } else {
            $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
        }
        return response()->json($return);
    }

    public function deleteTahapan(Request $request)
    {
        $dtTahapan = Tahapan::find($request->id);
        if ($dtTahapan) {
            $dtTahapan->delete();
            $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
        } else {
            $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
        }
        return response()->json($return);
    }

    public function ubahstatusTahapan(Request $request)
    {
        $dtTahapan = Tahapan::find($request->id);
        $dtTahapan->tahapan_kunci = $request->tkunci;
        if ($dtTahapan) {
            $dtTahapan->save();
            $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
        } else {
            $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
        }
        return response()->json($return);
    }
}
