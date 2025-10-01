<?php

namespace App\Http\Controllers;


use Validator, Auth;
use Illuminate\Http\Request;
use App\Http\Libraries\Activitys;
use App\Models\DesaMantra;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade as PDF;

class DesaMantraController extends Controller
{
    private $title = "Referensi Desa Mantra";
    private $menuActive = "setting";
    private $submnActive = "pagu";

    public function main(Request $request)
    {
        $this->data['title'] = 'Setting Pagu';
        $this->data['mn_active'] = $this->menuActive;
        $this->data['submn_active'] = $this->submnActive;
        $this->data['smallTitle'] = "";

        return view($this->menuActive . '.' . $this->submnActive . '.main')->with('data', $this->data);
    }

    public function datagrid(Request $request)
    {
        $data = Setting::getJson($request);
        return response()->json($data);
    }


    public function form(Request $request)
    {
        $data['data'] = (!empty($request->id)) ? Setting::find($request->id) : "";
        if(!empty($request->id)){
            $data['kecamatan']  =  Kecamatan::orderBy('kecamatan_nama', 'asc')->get();
            $data['desa']       =  Desa::where('kecamatan_id',$data['data']->kecamatan_id)->orderBy('desa_nama', 'asc')->get();
        }else{
            $data['kecamatan'] =  Kecamatan::orderBy('kecamatan_nama', 'asc')->get();
        }
        $data['smallTitle'] = "Setting Pagu";
        $content = view($this->menuActive . '.' . $this->submnActive . '.form', $data)->render();
        return ['status' => 'success', 'content' => $content];
    }

    public function save(Request $request)
    {

        $rules = array(
            'setting_tahun'         => 'required',
            'setting_batasan_pagu'         => 'required',
        );
        $messages = array(
            'required'  => 'Kolom Harus Diisi',
        );

        $validator  = Validator::make($request->all(), $rules, $messages);
        if (!$validator->fails()) {
            $dtSetting               = (!empty($request->id)) ? Setting::find($request->id) : new Setting;
            $dtSetting->setting_tahun     = $request->setting_tahun;
            $dtSetting->setting_batasan_pagu        = str_replace('.', '', $request->setting_batasan_pagu);
            $dtSetting->save();

            $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
            $requestActivity = [
                'action_type'   =>  $act . ' data',
                'message'       =>  $act . ' Data Setting Pagu Tahun ' . $request->setting_tahun,
                'created_name'       =>  Auth::getUser()->username,
            ];
            Activitys::add($requestActivity);


            if ($dtSetting) {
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
