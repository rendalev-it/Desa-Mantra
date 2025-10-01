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
use App\Models\Setting;
use App\Models\TahunAktif;
use App\Models\Usulan;
use App\Models\Skpd;
use Illuminate\Support\Facades\DB;
use Pdf as PDF;

class SettingController extends Controller
{
    private $title = "Tahapan";
    private $menuActive = "setting";
    private $submnActive = "pagu";

    public function settingpagumain(Request $request)
    {
        $this->data['title'] = 'Setting Pagu';
        $this->data['mn_active'] = $this->menuActive;
        $this->data['submn_active'] = $this->submnActive;
        $this->data['smallTitle'] = "";

        return view($this->menuActive . '.' . $this->submnActive . '.main')->with('data', $this->data);
    }

    public function settingpagudatagrid(Request $request)
    {
        $data = Setting::getJson($request);
        return response()->json($data);
    }


    public function settingpaguform(Request $request)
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

    public function settingpagusave(Request $request)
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



    public function desapengecualianmain(Request $request)
    {
        $this->data['title'] = 'Setting Desa Pengecualian';
        $this->data['mn_active'] = $this->menuActive;
        $this->data['submn_active'] = 'pengecualian';
        $this->data['smallTitle'] = "";

        return view($this->menuActive . '.' . 'pengecualian' . '.main')->with('data', $this->data);
    }

    public function desapengecualiandatagrid(Request $request)
    {
        $data = DesaPengecualian::getJson($request);
        return response()->json($data);
    }


    public function desapengecualianform(Request $request)
    {

        $tahunAktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
        $data['data'] = (!empty($request->id)) ? DesaPengecualian::find($request->id) : "";
        $data['smallTitle'] = "Desa Pengecualian";
        $data['kecamatan'] = Kecamatan::orderby('kecamatan_nama', 'asc')->get();
        $data['isu'] = Isu::where('isu_tahun', $tahunAktif)->get();

        if (!empty($request->id)) {
            $datakamus = Kamus::where('kamus_id', $data['data']->kamus_id)->first();
            $data['desa'] = Desa::where('kecamatan_id', $data['data']->kecamatan_id)->get();
            $data['kamus'] = Kamus::where('kamus_tahun', $tahunAktif)->where('isu_id', $datakamus->isu_id)->get();
            $data['isu_id'] =  $datakamus->isu_id;
        }

        $content = view($this->menuActive . '.' . 'pengecualian' . '.form', $data)->render();
        return ['status' => 'success', 'content' => $content];
    }

    public function desapengecualiansave(Request $request)
    {

        $rules = array(
            'desa_id'         => 'required',
            'kecamatan_id'         => 'required',
            'isu_id'         => 'required',
            'kamus_id'         => 'required',
            'jenis'         => 'required',
            // 'pengecualian_jumlah_min'         => 'required',
            // 'pengecualian_jumlah_max'         => 'required',
        );
        $messages = array(
            'required'  => 'Kolom Harus Diisi',
        );
        $tahunAktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
        $validator  = Validator::make($request->all(), $rules, $messages);
        if (!$validator->fails()) {
            $dataDesa = Desa::find($request->desa_id);
            $dtDesaPengecualian               = (!empty($request->id)) ? DesaPengecualian::find($request->id) : new DesaPengecualian;
            $dtDesaPengecualian->desa_id     = $request->desa_id;
            $dtDesaPengecualian->kecamatan_id     = $request->kecamatan_id;
            $dtDesaPengecualian->tahun     = $tahunAktif;
            $dtDesaPengecualian->isu_id     = $request->isu_id;
            $dtDesaPengecualian->kamus_id     = $request->kamus_id;
            $dtDesaPengecualian->is_wajib     = ($request->jenis == 'wajib') ? 1 : 0;
            $dtDesaPengecualian->is_tidak_boleh     = ($request->jenis == 'tidak_boleh') ? 1 : 0;
            $dtDesaPengecualian->save();

            $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
            $requestActivity = [
                'action_type'   =>  $act . ' data',
                'message'       =>  $act . ' Data Setting Desa Pengecualian ' .  $dataDesa->desa_nama,
                'created_name'       =>  Auth::getUser()->username,
            ];
            Activitys::add($requestActivity);


            if ($dtDesaPengecualian) {
                $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
            } else {
                $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
            }

            return response()->json($return);
        } else {

            return $validator->messages();
        }
    }


    public function tahunmain(Request $request)
    {
        $this->data['title'] = 'Setting Tahun Aktif';
        $this->data['mn_active'] = $this->menuActive;
        $this->data['submn_active'] = 'tahun';
        $this->data['smallTitle'] = "";

        return view($this->menuActive . '.' . 'tahun' . '.main')->with('data', $this->data);
    }




    public function tahundatagrid(Request $request)
    {
        $data = TahunAktif::getJson($request);
        return response()->json($data);
    }


    public function tahunform(Request $request)
    {
        $data['data'] = (!empty($request->id)) ? TahunAktif::find($request->id) : "";
        if ($data['data']) {

            $dtTahun =  TahunAktif::find($request->id);
            $dtTahun->is_aktif = '1';
            $dtTahun->save();

            DB::table('tahun_aktif')
                ->where('id', '!=', $request->id)
                ->update(['is_aktif' => '0']);
        } else {
            $dtTahun = new TahunAktif;
            $dtTahun->tahun = TahunAktif::selectRaw('max(tahun) as tahun')->first()->tahun + 1;
            $dtTahun->is_aktif = '0';
            $dtTahun->save();
        }
        // return ['status' => 'success'];
    }


    public function tahunsave(Request $request)
    {

        $rules = array(
            'tahun'         => 'required',
            'is_aktif'         => 'required',
        );
        $messages = array(
            'required'  => 'Kolom Harus Diisi',
        );
        $validator  = Validator::make($request->all(), $rules, $messages);
        if (!$validator->fails()) {
            $dtTahun               = (!empty($request->id)) ? TahunAktif::find($request->id) : new TahunAktif;
            $dtTahun->tahun     = $request->tahun;
            $dtTahun->is_aktif     = $request->is_aktif;
            $dtTahun->save();

            $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
            $requestActivity = [
                'action_type'   =>  $act . ' data',
                'message'       =>  $act . ' Data Setting Setting Tahun ' .   $request->tahun,
                'created_name'       =>  Auth::getUser()->username,
            ];
            Activitys::add($requestActivity);


            if ($dtTahun) {
                $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
            } else {
                $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
            }

            return response()->json($return);
        } else {

            return $validator->messages();
        }
    }


    public function filemain(Request $request)
    {
        $this->data['title'] = 'Upload File';
        $this->data['mn_active'] = $this->menuActive;
        $this->data['submn_active'] = 'file';
        $this->data['smallTitle'] = "";

        return view('file' . '.main')->with('data', $this->data);
    }

    public function filedatagrid(Request $request)
    {
        $data = File::getJson($request);
        return response()->json($data);
    }


    public function fileform(Request $request)
    {
        $data['data'] = (!empty($request->id)) ? File::find($request->id) : "";

        $content = view('file' . '.form', $data)->render();
        return ['status' => 'success', 'content' => $content];
    }

    public function filesave(Request $request)
    {
        if (empty($request->id)) {
            $rules = array(
                'tahun'         => 'required',
                'nama_file'         => 'required',
                'file'         => 'required',
            );
        } else {
            $rules = array(
                'tahun'         => 'required',
                'nama_file'         => 'required',
            );
        }
        $messages = array(
            'required'  => 'Kolom Harus Diisi',
        );
        $validator  = Validator::make($request->all(), $rules, $messages);
        if (!$validator->fails()) {
            $dtFile               = (!empty($request->id)) ? File::find($request->id) : new File;
            $dtFile->tahun     = $request->tahun;
            $dtFile->nama_file     = $request->nama_file;

            if (!empty($request->file)) {
                $file = $request->file('file');
                $ext_foto = $request->file->getClientOriginalExtension();
                $nameFile = md5(date('YmdHis')) . str_replace(' ', '_', $request->nama_file) . '.' . $ext_foto;
                $FileUploadPath = public_path() . '/uploads/file/';
                $file->move($FileUploadPath, $nameFile);
                $dtFile->file = $nameFile;
            }

            $dtFile->save();
            $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
            $requestActivity = [
                'action_type'   =>  $act . ' data',
                'message'       =>  $act . ' Data File ' .   $request->nama_file,
                'created_name'       =>  Auth::getUser()->username,
            ];
            Activitys::add($requestActivity);


            if ($dtFile) {
                $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
            } else {
                $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
            }

            return response()->json($return);
        } else {

            return $validator->messages();
        }
    }


    public function deletepengecualian(Request $request)
    {

        $dtDesaPengecualian = DesaPengecualian::find($request->id);

        if ($dtDesaPengecualian) {
            $dtDesaPengecualian->delete();
            $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil DiHapus !!'];
        } else {
            $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal DiHapus !!'];
        }

        return response()->json($return);
    }
    public function serahterima(Request $request)
    {

        $this->data['title'] = 'Form Serah Terima Berkas';
        $this->data['mn_active'] = 'serah-terima';
        $this->data['submn_active'] = 'serah-terima';
        $this->data['smallTitle'] = "";
        $tahunAktif = TahunAktif::where('is_aktif', '1')->first()->tahun;

        $data['skpd'] = Usulan::select('reff_skpd.skpd_nama', 'reff_kamus.skpd_id')
            ->join('reff_kamus', 'reff_kamus.kamus_id', 'data_usulan.kamus_id')
            ->join('reff_skpd', 'reff_skpd.id', 'reff_kamus.skpd_id')
            ->groupBy('reff_kamus.skpd_id', 'reff_skpd.skpd_nama')
            ->where('desa_id', Auth::getUser()->desa_id)
            ->where('usulan_deleted', 0)
            ->where('usulan_tahun', $tahunAktif)
            ->get();

        $data['usulan'] = Usulan::join('reff_kamus', 'reff_kamus.kamus_id', 'data_usulan.kamus_id')
            ->where('desa_id', Auth::getUser()->desa_id)
            ->where('usulan_deleted', 0)
            ->where("data_usulan.skpd_id", app("request")->pd)
            ->where('usulan_tahun', $tahunAktif)->paginate(5)->appends(request()->except('page'));
        return view('desa' . '.' . 'serahterima' . '.main', $data)->with('data', $this->data);
    }
    public function cetakserahterima(Request $request)
    {

        $this->data['title'] = 'Form Serah Terima Berkas';
        $this->data['mn_active'] = 'serah-terima';
        $this->data['submn_active'] = 'serah-terima';
        $this->data['smallTitle'] = "";
        $tahunAktif = TahunAktif::where('is_aktif', '1')->first()->tahun;

        $data['skpd'] = Usulan::select('reff_skpd.skpd_nama', 'reff_kamus.skpd_id')
            ->join('reff_kamus', 'reff_kamus.kamus_id', 'data_usulan.kamus_id')
            ->join('reff_skpd', 'reff_skpd.id', 'reff_kamus.skpd_id')
            ->groupBy('reff_kamus.skpd_id', 'reff_skpd.skpd_nama')
            ->where('desa_id', Auth::getUser()->desa_id)
            ->where('usulan_deleted', 0)
            ->where('usulan_tahun', $tahunAktif)
            ->get();

        $data['usulan'] = Usulan::join('reff_kamus', 'reff_kamus.kamus_id', 'data_usulan.kamus_id')
            ->where('desa_id', Auth::getUser()->desa_id)
            ->where('usulan_deleted', 0)
            ->where("data_usulan.skpd_id", app("request")->pd)
            ->where('usulan_tahun', $tahunAktif)->get();

        $getDesa = DB::table('reff_desa')->where('id', Auth::getUser()->desa_id)->first();
        $data['desa'] = $getDesa->desa_nama;
        $kecamatan = Kecamatan::where('id', $getDesa->kecamatan_id)->first();
        $data['kecamatan'] = $kecamatan->kecamatan_nama;
        $data['opd'] = Skpd::find(app('request')->pd)->skpd_nama;

        $pdf = PDF::loadview('desa.serahterima.cetak', $data);
        $pdf->setPaper([0, 0, 609.449, 935.433], 'landscape');
        return $pdf->stream();
        // return view('desa' . '.' . 'serahterima' . '.cetak', $data)->with('data', $this->data);
    }
}
