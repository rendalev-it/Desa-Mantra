<?php

namespace App\Http\Controllers;

date_default_timezone_set("Asia/Jakarta");

use App\Models\Kecamatan;
use App\Models\Tahapan;
use App\Models\Tahapandesa;
use Validator, Auth, DB;
use Illuminate\Http\Request;
use App\Http\Libraries\Activitys;
use App\Models\Bidang;
use App\Models\Desa;
use App\Models\Isu;
use App\Models\Kamus;
use App\Models\Penerima;
use App\Models\Penerimaditolak;
use App\Models\Setting;
use App\Models\Skpd;
use App\Models\TahunAktif;
use App\Models\Usulan;
use Carbon\Carbon;
use Users;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Crypt;
use Pdf as PDF;

class UsulanController extends Controller
{
    private $title = "Tahapan";
    private $menuActive = "desa";
    private $submnActive = "usulan";

    public function main(Request $request)
    {
        date_default_timezone_set("Asia/Jakarta");
        $tahunaktif =   TahunAktif::where('is_aktif', '1')->first()->tahun;
        if (app('request')->tahun) {
            $tahunaktif = app('request')->tahun;
        }
        $is_inputusulan = 0;
        $gettotalnominal = 0;
        if (Auth::getUser()->level_user == 6) {
            $getkecamatan_id = DB::table('reff_desa')->where('id', Auth::getUser()->desa_id)->first();
            $getkecamatan    = DB::table('reff_kecamatan')->where('id', $getkecamatan_id->kecamatan_id)->first();
            $tahapan         = DB::table('tahapan')->where('tahapan_jenis', 'input')->where('tahapan_kunci', 0)->where('kecamatan_id', $getkecamatan->id)->first();
            $jadwaldesa      = DB::table('jadwal_desa')->where('desa_id', Auth::getUser()->desa_id)->first();
            $now = date('Y-m-d H:i:s');
            if ($tahapan) {
                if ((strtotime($tahapan->tgl_awal) < strtotime($now)) and (strtotime($now) < strtotime($tahapan->tgl_akhir))) {
                    $is_inputusulan = 1;
                }
            }

            if ($jadwaldesa) {
                if ((strtotime($jadwaldesa->tgl_awal) < strtotime($now)) and (strtotime($now) < strtotime($jadwaldesa->tgl_akhir))) {
                    $is_inputusulan = 1;
                }
            }

            $gettotalnominal = Usulan::selectRaw('SUM(subtotal) as total')->where('usulan_deleted', 0)->where('usulan_tahun', $tahunaktif)->where('desa_id', Auth::getUser()->desa_id)->first()->total;
        }

        $this->data['title']          = 'Usulan';
        $this->data['mn_active']      = $this->menuActive;
        $this->data['submn_active']   = $this->submnActive;
        $this->data['smallTitle']     = "";
        $this->data['tahunAktif']     = $tahunaktif;
        $this->data['is_inputusulan'] = $is_inputusulan;
        $this->data['total_nominal']  = $gettotalnominal;
        $this->data['jml_draft']    = Usulan::whereIn('usulan_status', [100])->where('usulan_deleted', 0)->where('usulan_tahun', $tahunaktif)->where('user_created', Auth::getUser()->id)->count();
        $this->data['jml_pending']    = Usulan::whereIn('usulan_status', [0])->where('usulan_deleted', 0)->where('usulan_tahun', $tahunaktif)->where('user_created', Auth::getUser()->id)->count();
        $this->data['jml_diterima']   = Usulan::whereIn('usulan_status', [1, 3, 5])->where('usulan_deleted', 0)->where('usulan_tahun', $tahunaktif)->where('user_created', Auth::getUser()->id)->count();
        $this->data['jml_catatan']    = Usulan::whereIn('usulan_status', [2, 4, 6])->where('usulan_deleted', 0)->where('usulan_tahun', $tahunaktif)->where('user_created', Auth::getUser()->id)->count();
        $this->data['jml_tolak']      =  Usulan::whereIn('usulan_status', [8, 10, 12])->where('usulan_deleted', 0)->where('usulan_tahun', $tahunaktif)->where('user_created', Auth::getUser()->id)->count();

        return view($this->menuActive . '.' . $this->submnActive . '.main')->with('data', $this->data);
    }


    public function rekap(Request $request)
    {
        $tahunaktif =   TahunAktif::where('is_aktif', '1')->first()->tahun;
        if (app('request')->tahun) {
            $tahunaktif = app('request')->tahun;
        }


        $this->data['title']        = 'Rekap Desa Mantra ';
        $this->data['mn_active']    = $this->menuActive;
        $this->data['submn_active'] = 'rekap';
        $this->data['smallTitle']   = "";
        $this->data['tahunAktif']   = $tahunaktif;
        return view($this->menuActive . '.' . $this->submnActive . '.rekap')->with('data', $this->data);
    }


    public function mainPerKecamatan(Request $request)
    {

        $tahunAktif =   TahunAktif::where('is_aktif', '1')->first()->tahun;
        if ($request->tahun) {
            $tahunAktif = $request->tahun;
        }
        $desa = DB::table('reff_desa')->where('kecamatan_id', Auth::getUser()->kecamatan_id)->get();

        foreach ($desa as $d) {
            $desa_id[] = $d->id;
        }

        $draft = Usulan::where('usulan_status', '100')
            ->where('usulan_deleted', 0)
            ->where('usulan_tahun', $tahunAktif);

        $pending = Usulan::where('usulan_status', '0')
            ->where('usulan_deleted', 0)
            ->where('usulan_tahun', $tahunAktif);
        
        $terima = Usulan::whereIn('usulan_status', [1, 3, 5, 10, 12])
            ->where('usulan_deleted', 0)
            ->where('usulan_tahun', $tahunAktif);
        $catatan = Usulan::whereIn('usulan_status', [2, 4, 6])
            ->where('usulan_deleted', 0)
            ->where('usulan_tahun', $tahunAktif);
        $tolak = Usulan::whereIn('usulan_status', [8])
            ->where('usulan_deleted', 0)
            ->where('usulan_tahun', $tahunAktif);

        if (base64_decode($request->dsi)) {
            $desa_id = base64_decode($request->dsi);
            $pending->where('desa_id', $desa_id);
            $terima->where('desa_id', $desa_id);
            $catatan->where('desa_id', $desa_id);
            $tolak->where('desa_id', $desa_id);
            $draft->where('desa_id', $desa_id);
        } else {
            $pending->whereIn('desa_id', $desa_id);
            $terima->whereIn('desa_id', $desa_id);
            $catatan->whereIn('desa_id', $desa_id);
            $tolak->whereIn('desa_id', $desa_id);
            $draft->whereIn('desa_id', $desa_id);
        }
        $this->data['title']        = 'Usulan Desa Mantra';
        $this->data['mn_active']    = $this->menuActive;
        $this->data['submn_active'] = 'kecamatan';
        $this->data['smallTitle']   = "";
        $this->data['tahunAktif']   = $tahunAktif;
        $this->data['jml_draft']    = $draft->count();
        $this->data['jml_pending']  = $pending->count();
        $this->data['jml_diterima'] = $terima->count();
        $this->data['jml_catatan']  = $catatan->count();
        $this->data['jml_tolak']    = $tolak->count();
        $data['desa']               = $desa;

        return view('kecamatan' . '.' . $this->submnActive . '.main', $data)->with('data', $this->data);
    }

    public function mainRekapPerKecamatan(Request $request)
    {
        $desa = DB::table('reff_desa')->where('kecamatan_id', Auth::getUser()->kecamatan_id)->get();

        $this->data['title']        = 'Usulan Desa Mantra';
        $this->data['mn_active']    = $this->menuActive;
        $this->data['submn_active'] = 'rekap';
        $this->data['smallTitle']   = "";
        $data['desa']               = $desa;

        return view('kecamatan' . '.' . $this->submnActive . '.rekap', $data)->with('data', $this->data);
    }

    public function mainRekapPerKecamatanop(Request $request)
    {

        $tahunAktif =   TahunAktif::where('is_aktif', '1')->first()->tahun;
        if ($request->tahun) {
            $tahunAktif = $request->tahun;
        }
        $kecamatan = Kecamatan::orderby('kecamatan_nama', 'ASC')->get();
        if (base64_decode($request->kci)) {

            $desa = DB::table('reff_desa')->where('kecamatan_id', base64_decode($request->kci))->get();
        } else {

            $desa = Desa::get();
        }

        $this->data['title']        = 'Usulan Desa Mantra';
        $this->data['mn_active']    = $this->menuActive;
        $this->data['submn_active'] = 'rekap';
        $this->data['smallTitle']   = "";
        $data['kecamatan']          = $kecamatan;
        $data['desa']               = $desa;
        $desa_id[]                  = null;
        foreach ($desa as $d) {
            $desa_id[] = $d->id;
        }

        $pending = Usulan::selectRaw('SUM(subtotal) as subtotal, count(*) as jml ')->where('usulan_status', '0')
            ->where('usulan_deleted', 0)
            ->where('usulan_tahun', $tahunAktif);
        $terima = Usulan::selectRaw('SUM(subtotal) as subtotal, count(*) as jml ')->whereIn('usulan_status', [1, 3, 5, 12])
            ->where('usulan_deleted', 0)
            ->where('usulan_tahun', $tahunAktif);
        $catatan = Usulan::selectRaw('SUM(subtotal) as subtotal, count(*) as jml ')->whereIn('usulan_status', [2, 4, 6])
            ->where('usulan_deleted', 0)
            ->where('usulan_tahun', $tahunAktif);
        $tolak = Usulan::selectRaw('SUM(subtotal) as subtotal, count(*) as jml ')->whereIn('usulan_status', [8, 10, 12])
            ->where('usulan_deleted', 0)
            ->where('usulan_tahun', $tahunAktif);

        if (base64_decode($request->dsi)) {
            $desa_id = base64_decode($request->dsi);
            $pending->where('desa_id', $desa_id);
            $terima->where('desa_id', $desa_id);
            $catatan->where('desa_id', $desa_id);
            $tolak->where('desa_id', $desa_id);
        } else {
            $pending->whereIn('desa_id', $desa_id);
            $terima->whereIn('desa_id', $desa_id);
            $catatan->whereIn('desa_id', $desa_id);
            $tolak->whereIn('desa_id', $desa_id);
        }
        $this->data['tahunAktif'] = $tahunAktif;

        $this->data['jml_pending']  = $pending->first()->jml;
        $this->data['jml_diterima'] = $terima->first()->jml;
        $this->data['jml_catatan']  = $catatan->first()->jml;
        $this->data['jml_tolak']    = $tolak->first()->jml;
        $this->data['total_usulan'] = $pending->first()->subtotal + $terima->first()->subtotal + $catatan->first()->subtotal + $tolak->first()->subtotal;
        return view('operator' . '.' . $this->submnActive . '.rekap', $data)->with('data', $this->data);
    }

    public function usulankurang200(Request $request)
    {

        $kecamatan = Kecamatan::orderby('kecamatan_nama', 'asc')->get();
        if (base64_decode($request->kci)) {

            $desa = DB::table('reff_desa')->where('kecamatan_id', base64_decode($request->kci))->get();
        } else {

            $desa = [];
        }

        $this->data['title']        = 'Usulan Desa Mantra';
        $this->data['mn_active']    = $this->menuActive;
        $this->data['submn_active'] = 'kurang200';
        $this->data['smallTitle']   = "";
        $data['kecamatan']          = $kecamatan;
        $data['desa']               = $desa;

        return view('operator.belum200.rekap', $data)->with('data', $this->data);
    }


    public function mainPerBidang(Request $request)
    {

        if ($request->tahun) {
            $tahunAktif = $request->tahun;
        }
        $kecamatan = Kecamatan::orderby('kecamatan_nama', 'ASC')->get();
        if (base64_decode($request->kci)) {

            $desa =Desa::where('kecamatan_id', base64_decode($request->kci))->get();
        } else {

            $desa = Desa::get();
        }


        $tahunaktif                 = TahunAktif::where('is_aktif', '1')->first()->tahun;
        $this->data['title']        = 'Usulan Desa Mantra';
        $this->data['mn_active']    = $this->menuActive;
        $this->data['submn_active'] = 'bidang';
        $this->data['smallTitle']   = "";
        $this->data['kecamatan']   = $kecamatan;
        $this->data['desa']   = $desa;
        
        $query = Usulan::select('usulan_status')
            ->join("reff_desa", "reff_desa.id", "=", "data_usulan.desa_id")
            ->where('usulan_deleted', 0)
            ->where('usulan_tahun', $tahunaktif)
            ->where('bidang_id', Auth::getUser()->bidang_id)
            ->whereIn('usulan_status', [0, 1, 2, 3, 4, 5, 6, 8, 10, 12]);

        if ($request->dsi && base64_decode($request->dsi)) {
            $query->where("reff_desa.id", base64_decode($request->dsi));
        }

        if ($request->kci && base64_decode($request->kci)) {
            $query->where("reff_desa.kecamatan_id", base64_decode($request->kci));
        }

        $usulan = $query->get();

        // lalu hitung seperti biasa
        $this->data['jml_semua']    = $usulan->count();
        $this->data['jml_pending']  = $usulan->where('usulan_status', 3)->count();
        $this->data['jml_diterima'] = $usulan->where('usulan_status', 5)->count();
        $this->data['jml_catatan']  = $usulan->where('usulan_status', 6)->count();
        $this->data['jml_tolak']    = $usulan->where('usulan_status', 12)->count();
        
        return view('bidang' . '.' . $this->submnActive . '.main')->with('data', $this->data);
    }


    public function mainusulanPerOpd(Request $request)
    {

        $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;

        $kecamatan = Kecamatan::orderby('kecamatan_nama', 'asc')->get();
        if (base64_decode($request->kci)) {

            $desa = DB::table('reff_desa')->where('kecamatan_id', base64_decode($request->kci))->get();
        } else {

            $desa = [];
        }
        foreach ($desa as $d) {
            $desa_id[] = $d->id;
        }

        $this->data['title']        = 'Usulan Desa Mantra';
        $this->data['mn_active']    = $this->menuActive;
        $this->data['submn_active'] = 'opd';
        $this->data['smallTitle']   = "";

        $semua                      = Usulan::whereIn('usulan_status', [0, 1, 2, 3, 4, 5, 6, 8, 10, 12])->where('usulan_deleted', 0)->where('usulan_tahun', $tahunaktif)->where('skpd_id', Auth::getUser()->skpd_id)->count();
        $pending                    = Usulan::where('usulan_status', 1)->where('usulan_deleted', 0)->where('usulan_tahun', $tahunaktif)->where('skpd_id', Auth::getUser()->skpd_id);
        $terima                     = Usulan::whereIn('usulan_status',  [3, 5, 12])->where('usulan_deleted', 0)->where('usulan_tahun', $tahunaktif)->where('skpd_id', Auth::getUser()->skpd_id);
        $catatan                    = Usulan::where('usulan_status', 4)->where('usulan_deleted', 0)->where('usulan_tahun', $tahunaktif)->where('skpd_id', Auth::getUser()->skpd_id);
        $tolak                      = Usulan::where('usulan_status', 10)->where('usulan_deleted', 0)->where('usulan_tahun', $tahunaktif)->where('skpd_id', Auth::getUser()->skpd_id);

        if (base64_decode($request->kci) || base64_decode($request->dsi)) {
            if (base64_decode($request->dsi)) {
                $desa_id = base64_decode($request->dsi);
                $pending->where('desa_id', $desa_id);
                $terima->where('desa_id', $desa_id);
                $catatan->where('desa_id', $desa_id);
                $tolak->where('desa_id', $desa_id);
                // $semua->where('desa_id', $desa_id);
            } else {
                $pending->whereIn('desa_id', $desa_id);
                $terima->whereIn('desa_id', $desa_id);
                $catatan->whereIn('desa_id', $desa_id);
                $tolak->whereIn('desa_id', $desa_id);
                // $semua->whereIn('desa_id', $desa_id);
            }
        }


        $this->data['jml_semua']    = $semua;
        $this->data['jml_pending']  = $pending->count();
        $this->data['jml_diterima'] = $terima->count();
        $this->data['jml_catatan']  = $catatan->count();
        $this->data['jml_tolak']    = $tolak->count();

        $data['kecamatan']          = $kecamatan;
        $data['desa']               = $desa;
        return view('skpd' . '.' . $this->submnActive . '.main', $data)->with('data', $this->data);
    }

    public function lapusulanPerOpd(Request $request)
    {

        $tahunaktif                 = TahunAktif::where('is_aktif', '1')->first()->tahun;
        $this->data['title']        = 'Laporan Usulan Desa Mantra';
        $this->data['mn_active']    = 'laporan';
        $this->data['submn_active'] = 'lapusulan';
        $this->data['smallTitle']   = "";
        $this->data['jml_total']    = Usulan::whereIn('usulan_status', [0, 1, 2, 3, 4, 5, 6, 8, 10, 12])->where('usulan_deleted', 0)->where('usulan_tahun', $tahunaktif)->where('skpd_id', Auth::getUser()->skpd_id)->count();
        $this->data['jml_pending']  = Usulan::whereIn('usulan_status', [1])->where('usulan_deleted', 0)->where('usulan_tahun', $tahunaktif)->where('skpd_id', Auth::getUser()->skpd_id)->count();
        $this->data['jml_diterima'] = Usulan::whereIn('usulan_status', [3, 5])->where('usulan_deleted', 0)->where('usulan_tahun', $tahunaktif)->where('skpd_id', Auth::getUser()->skpd_id)->count();
        $this->data['jml_catatan']  = Usulan::where('usulan_status', 4)->where('usulan_deleted', 0)->where('usulan_tahun', $tahunaktif)->where('skpd_id', Auth::getUser()->skpd_id)->count();
        $this->data['jml_tolak']    = Usulan::where('usulan_status', 10)->where('usulan_deleted', 0)->where('usulan_tahun', $tahunaktif)->where('skpd_id', Auth::getUser()->skpd_id)->count();

        return view('skpd' . '.' . $this->submnActive . '.laporan')->with('data', $this->data);
    }

    public function exportusulanPerOpd(Request $request)
    {

        $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;

        $data['penerima'] = Penerima::join('data_usulan', 'data_usulan.usulan_id', '=', 'data_penerima.usulan_id')
            ->join('reff_isu', 'reff_isu.isu_id', '=', 'data_usulan.isu_id')
            ->join('reff_kamus', 'reff_kamus.kamus_id', '=', 'data_usulan.kamus_id')
            ->where('usulan_deleted', 0)
            ->where('usulan_tahun', $tahunaktif)
            ->where('data_usulan.skpd_id', Auth::getUser()->skpd_id)
            ->get();
        return view('skpd' . '.' . $this->submnActive . '.export')->with('data', $data);
    }

    public function exporthasilverifikasi(Request $request)
    {

        if (app('request')->tahun) {
            $tahunaktif = app('request')->tahun;
        } else {
            $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
        }

        $data = Usulan::join('reff_desa', 'reff_desa.id', '=', 'data_usulan.desa_id')
            ->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'reff_desa.kecamatan_id')
            ->join('reff_skpd', 'reff_skpd.id', '=', 'data_usulan.skpd_id')
            ->join('reff_bidang', 'reff_bidang.id', '=', 'data_usulan.bidang_id')
            ->join('reff_kamus', 'reff_kamus.kamus_id', '=', 'data_usulan.kamus_id')
            ->join('reff_isu', 'reff_isu.isu_id', '=', 'reff_kamus.isu_id')
            ->where('data_usulan.usulan_tahun', $tahunaktif)
            ->where('reff_kecamatan.id', '!=', '1000')
            ->where('usulan_deleted', 0);

        if (app('request')->sk) {
            $data->where('data_usulan.skpd_id', app('request')->sk);
        }

        if (app('request')->bid) {
            $data->where('data_usulan.bidang_id', app('request')->bid);
        }

        if (app('request')->kec) {
            $desa = Desa::where('kecamatan_id', app('request')->kec)->get();
            foreach ($desa as $des) {
                $desa_id[] = $des->id;
            }
        }

        if (app('request')->des) {
            $desa_id = [app('request')->des];
        }

        if (app('request')->kec || app('request')->des) {
            $data->whereIn('data_usulan.desa_id', $desa_id);
        }



        if (app('request')->sts) {
            if (app('request')->sts == 3) {
                $data->whereIn('data_usulan.usulan_status', [1, 3, 5]);
            } elseif (app('request')->sts == 4) {
                $data->whereIn('data_usulan.usulan_status', [2, 4, 6]);
            } elseif (app('request')->sts == 10) {
                $data->whereIn('data_usulan.usulan_status', [8, 10, 12]);
            }
        }



        return view('operator.usulan.exporthasilverifikasi')->with('data', $data->get());
    }

    public function lapusulanPerOp(Request $request)
    {
        $tahunaktif        = TahunAktif::where('is_aktif', '1')->first()->tahun;

        $data['kecamatan'] = Kecamatan::orderBy('kecamatan_nama', 'asc')->whereNotIn('id', [1000])->get();
        $desa = [];
        if (app('request')->kec) {
            $desa = Desa::orderBy('desa_nama', 'asc')->where('kecamatan_id', app('request')->kec)->get();
        }
        $data['desa'] = $desa;
        $data['skpd'] = Kamus::selectRaw('skpd_nama,id')->join('reff_skpd', 'reff_skpd.id', 'reff_kamus.skpd_id')->groupBy('skpd_nama', 'id')->get();
        $data['bidang'] = Bidang::orderBy('bidang_urut', 'asc')->get();

        $this->data['title']        = 'Laporan Usulan Desa Mantra';
        $this->data['mn_active']    = 'laporan';
        $this->data['submn_active'] = 'lapusulan';
        $this->data['smallTitle']   = "";

        return view('operator' . '.' . $this->submnActive . '.laporan', $data)->with('data', $this->data);
    }
    public function lappenerimaPerOp(Request $request)
    {
        $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;

        $data['kecamatan'] = Kecamatan::orderBy('kecamatan_nama', 'asc')->whereNotIn('id', [1000])->get();
        $desa = [];
        if (app('request')->kec) {
            $desa = Desa::orderBy('desa_nama', 'asc')->where('kecamatan_id', app('request')->kec)->get();
        }
        $data['desa']               = $desa;
        $data['skpd']               = Kamus::selectRaw('skpd_nama,id')->join('reff_skpd', 'reff_skpd.id', 'reff_kamus.skpd_id')->where('kamus_tahun', $tahunaktif)->groupBy('skpd_nama', 'id')->get();
        $data['bidang']             = Bidang::orderBy('bidang_urut', 'asc')->get();

        $this->data['title']        = 'Laporan Usulan Desa Mantra Per Penerima';
        $this->data['mn_active']    = 'laporan';
        $this->data['submn_active'] = 'lappenerima';
        $this->data['smallTitle'] = "";

        return view('operator' . '.' . $this->submnActive . '.laporanpenerima', $data)->with('data', $this->data);
    }

    public function laporantolak(Request $request)
    {
        $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;

        $data['kecamatan'] = Kecamatan::orderBy('kecamatan_nama', 'asc')->whereNotIn('id', [1000])->get();
        $desa = [];
        if (app('request')->kec) {
            $desa = Desa::orderBy('desa_nama', 'asc')->where('kecamatan_id', app('request')->kec)->get();
        }
        $data['desa']               = $desa;
        $data['skpd']               = Kamus::selectRaw('skpd_nama,id')->join('reff_skpd', 'reff_skpd.id', 'reff_kamus.skpd_id')->where('kamus_tahun', $tahunaktif)->groupBy('skpd_nama', 'id')->get();
        $data['bidang']             = Bidang::orderBy('bidang_urut', 'asc')->get();

        $this->data['title']        = 'Laporan Usulan Desa Mantra Tolak';
        $this->data['mn_active']    = 'laporan';
        $this->data['submn_active'] = 'laporantolak';
        $this->data['smallTitle'] = "";

        return view('operator' . '.' . $this->submnActive . '.laporantolak', $data)->with('data', $this->data);
    }

    public function hasilverifikasi(Request $request)
    {
        $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;

        $data['kecamatan'] = Kecamatan::orderBy('kecamatan_nama', 'asc')->whereNotIn('id', [1000])->get();
        $desa = [];
        if (app('request')->kec) {
            $desa = Desa::orderBy('desa_nama', 'asc')->where('kecamatan_id', app('request')->kec)->get();
        }
        $data['desa']               = $desa;
        $data['skpd']               = Kamus::selectRaw('skpd_nama,id')->join('reff_skpd', 'reff_skpd.id', 'reff_kamus.skpd_id')->where('kamus_tahun', $tahunaktif)->groupBy('skpd_nama', 'id')->get();
        $data['bidang']             = Bidang::orderBy('bidang_urut', 'asc')->get();

        $this->data['title']        = 'Laporan Hasil Verifikasi';
        $this->data['mn_active']    = 'laporan';
        $this->data['submn_active'] = 'hasilverifikasi';
        $this->data['smallTitle'] = "";

        return view('operator' . '.' . $this->submnActive . '.hasilverifikasi', $data)->with('data', $this->data);
    }

    public function uploadba(Request $request)
    {

        $this->data['title']        = 'Berita Acara Hasil Verifikasi';
        $this->data['mn_active']    = '';
        $this->data['submn_active'] = 'ba';
        $this->data['smallTitle'] = "";

        return view('skpd.ba.main')->with('data', $this->data);
    }
    
    
    public function beritaacara(Request $request)
    {
        $usulan = DB::select("
            SELECT e.penerima_nama,
            b.kamus_nama,
            a.manfaat,
            b.kamus_harga,
            COALESCE(NULLIF(replace(e.penerima_volume::text, ','::text, '.'::text)::numeric, NULL::numeric), 1::numeric) AS penerima_volume,
            b.kamus_harga * COALESCE(NULLIF(replace(e.penerima_volume::text, ','::text, '.'::text)::numeric, NULL::numeric), 1::numeric)::double precision AS penerima_rab,
            h.skpd_nama,
            e.penerima_lokasi,
            c.desa_nama,
            d.kecamatan_nama,
            a.usulan_tahun AS tahun
            -- Tambahkan kolom pembeda jenis usulan jika ada, misal: a.sifat_usulan
            FROM musrenbang.data_usulan a
            JOIN musrenbang.reff_kamus b ON b.kamus_id = a.kamus_id
            JOIN musrenbang.reff_desa c ON c.id = a.desa_id
            JOIN musrenbang.reff_kecamatan d ON d.id = c.kecamatan_id
            JOIN musrenbang.data_penerima e ON e.usulan_id = a.usulan_id
            JOIN musrenbang.reff_skpd h ON h.id = b.skpd_id
            WHERE a.usulan_deleted = 0 AND a.desa_id <> 10000
            ORDER BY d.kecamatan_nama, c.desa_nama
        ");

        $groupedData = [];

        foreach ($usulan as $row) {
            // Logika penentu Wajib/Pilihan (Sesuaikan dengan kolom database Anda)
            // Contoh dummy:
            $jenis = 'pilihan'; 
            if (in_array($row->kamus_nama,["Honor RT Rp.1.800.000/ tahun","Bantuan kegiatan Dasawisma Rp.1.000.000/ tahun/Dasawisma (Pengajuan per RT maksimal untuk 2 Dasawisma)",
            "Honor RW Rp.1.800.000/ tahun","Bantuan kegiatan RT Rp.3.200.000/ tahun"])) {
               $jenis = 'wajib'; 
           }

            // PERUBAHAN DISINI: Menambah key [$row->kamus_nama]
            $groupedData[$row->kecamatan_nama][$row->desa_nama][$jenis][$row->kamus_nama][] = $row;
        }
       
        return view('desa.usulan.beritaacara',compact('groupedData'));
    }

    public function exportusulanPerOp(Request $request)
    {

        if (app('request')->tahun) {
            $tahunaktif = app('request')->tahun;
        } else {
            $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
        }
        $du =   Usulan::selectRaw("data_usulan.usulan_status, bidang_nama, skpd_nama, kecamatan_nama, desa_nama, (data_usulan.subtotal::numeric)::text ,isu_nama,kamus_nama,
        concat(coalesce(usulan_catatan_kec2,'',usulan_catatan_kec2),' ',
         coalesce(usulan_catatan_kec,'',usulan_catatan_kec),' ', coalesce(usulan_catatan_bidang2,'',usulan_catatan_bidang2)
         ,' ', coalesce(usulan_catatan_bidang,'',usulan_catatan_bidang)
         ,' ', coalesce(usulan_catatan_opd2,'',usulan_catatan_opd2)
         ,' ', coalesce(usulan_catatan_opd,'',usulan_catatan_opd)
         ) as catatan")
            ->join('reff_bidang', 'reff_bidang.id', 'data_usulan.bidang_id')
            ->join('reff_skpd', 'reff_skpd.id', 'data_usulan.skpd_id')
            ->join('reff_isu', 'reff_isu.isu_id', 'data_usulan.isu_id')
            ->join('reff_desa', 'reff_desa.id', 'data_usulan.desa_id')
            ->join('reff_kecamatan', 'reff_kecamatan.id', 'reff_desa.kecamatan_id')
            ->join('reff_kamus', 'reff_kamus.kamus_id', 'data_usulan.kamus_id')
            ->where('usulan_tahun', $tahunaktif);

        if (app('request')->sts == 1) {
            $du->whereIn('usulan_status', [0]);
        }
        if (app('request')->sts == 3) {
            $du->whereIn('usulan_status', [1, 3, 5]);
        }
        if (app('request')->sts == 4) {
            $du->whereIn('usulan_status', [2, 4, 6]);
        }
        if (app('request')->sts == 10) {
            $du->whereIn('usulan_status', [8, 10, 12]);
        }
        if (app('request')->des) {
            $du->where('desa_id', app('request')->des);
        }
        if (app('request')->sk) {
            $du->where('data_usulan.skpd_id', app('request')->sk);
        }
        if (app('request')->bid) {
            $du->where('data_usulan.bidang_id', app('request')->bid);
        }
        if (app('request')->kec) {
            $desa = Desa::where('kecamatan_id', app('request')->kec)->get();
            foreach ($desa as $des) {
                $desa_id[] = $des->id;
            }
            $du->whereIn('desa_id', $desa_id);
        }

        $data['usulan'] = $du
            ->where('usulan_deleted', 0)
            ->orderBy('kecamatan_nama', 'ASC')
            ->get();
        return view('operator' . '.' . $this->submnActive . '.export')->with('data', $data);
    }

    public function exportlaporantolak(Request $request)
    {

        if (app('request')->tahun) {
            $tahunaktif = app('request')->tahun;
        } else {
            $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
        }

        $du =   Penerimaditolak::selectRaw("data_usulan.usulan_status,bidang_nama, skpd_nama,reff_kecamatan.kecamatan_nama,reff_desa.desa_nama,
        data_penerima_ditolak.penerima_nama as penerima_nama_ditolak, 
        data_penerima_ditolak.penerima_nik as penerima_nik_ditolak, 
        data_penerima.penerima_nik as penerima_nik_diperbarui, 
        data_penerima.penerima_nama as penerima_nama_diperbarui, 
        data_penerima.is_perbarui,
        data_penerima_ditolak.penerima_lokasi as penerima_lokasi_ditolak,
        data_penerima.penerima_lokasi	 as 	penerima_lokasi_diperbarui,
        data_penerima.penerima_manfaat	 as 	penerima_manfaat,
        data_penerima_ditolak.penerima_manfaat	 as 	penerima_manfaat_diperbarui,
        kamus_nama,
        data_penerima.penerima_rab,
        data_usulan.usulan_status,
        concat(coalesce(usulan_catatan_kec2,'',usulan_catatan_kec2),' ',
         coalesce(usulan_catatan_kec,'',usulan_catatan_kec),' ', coalesce(usulan_catatan_bidang2,'',usulan_catatan_bidang2)
         ,' ', coalesce(usulan_catatan_bidang,'',usulan_catatan_bidang)
         ,' ', coalesce(usulan_catatan_opd2,'',usulan_catatan_opd2)
         ,' ', coalesce(usulan_catatan_opd,'',usulan_catatan_opd)
         ) as catatan")
            ->join('data_penerima', 'data_penerima.penerima_id', '=', 'data_penerima_ditolak.penerima_id')
            ->join('data_usulan', 'data_usulan.usulan_id', 'data_penerima.usulan_id')
            ->join('reff_bidang', 'reff_bidang.id', 'data_usulan.bidang_id')
            ->join('reff_skpd', 'reff_skpd.id', 'data_usulan.skpd_id')
            ->join('reff_isu', 'reff_isu.isu_id', 'data_usulan.isu_id')
            ->join('reff_desa', 'reff_desa.id', 'data_usulan.desa_id')
            ->join('reff_kecamatan', 'reff_kecamatan.id', 'reff_desa.kecamatan_id')
            ->join('reff_kamus', 'reff_kamus.kamus_id', 'data_usulan.kamus_id')
            ->where('data_penerima.penerima_rab', '!=', '0')
            ->where('data_usulan.usulan_tahun', $tahunaktif);

        if (app('request')->sk) {
            $du->where('data_usulan.skpd_id', app('request')->sk);
        }
        if (app('request')->bid) {
            $du->where('data_usulan.bidang_id', app('request')->bid);
        }

        if (app('request')->kec) {
            $desa = Desa::where('kecamatan_id', app('request')->kec)->get();
            foreach ($desa as $des) {
                $desa_id[] = $des->id;
            }
        }

        if (app('request')->des) {
            $desa_id = [app('request')->des];
        }

        if (app('request')->kec || app('request')->des) {
            $du->whereIn('data_usulan.desa_id', $desa_id);
        }



        if (app('request')->sts) {
            if (app('request')->sts == 3) {
                $du->whereIn('data_usulan.usulan_status', [1, 3, 5]);
            } elseif (app('request')->sts == 4) {
                $du->whereIn('data_usulan.usulan_status', [2, 4, 6]);
            } elseif (app('request')->sts == 10) {
                $du->whereIn('data_usulan.usulan_status', [8, 10, 12]);
            }
        }


        $data['usulan'] = $du
            ->where('usulan_deleted', 0)
            ->orderBy('kecamatan_nama', 'ASC')
            ->get();
        return view('operator' . '.' . $this->submnActive . '.exportpenerimaditolak')->with('data', $data);
    }


    public function exportpenerimaPerOp(Request $request)
    {

        if (app('request')->tahun) {
            $tahunaktif = app('request')->tahun;
        } else {
            $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
        }

        $du =   Penerima::selectRaw("data_penerima.*, data_usulan.usulan_status as statuspenerima, kamus_harga,bidang_nama, skpd_nama, kecamatan_nama, desa_nama, (data_usulan.subtotal::numeric)::text ,isu_nama,kamus_nama,
        concat(coalesce(usulan_catatan_kec2,'',usulan_catatan_kec2),' ',
         coalesce(usulan_catatan_kec,'',usulan_catatan_kec),' ', coalesce(usulan_catatan_bidang2,'',usulan_catatan_bidang2)
         ,' ', coalesce(usulan_catatan_bidang,'',usulan_catatan_bidang)
         ,' ', coalesce(usulan_catatan_opd2,'',usulan_catatan_opd2)
         ,' ', coalesce(usulan_catatan_opd,'',usulan_catatan_opd)
         ) as catatan")
            ->join('data_usulan', 'data_usulan.usulan_id', 'data_penerima.usulan_id')
            ->join('reff_bidang', 'reff_bidang.id', 'data_usulan.bidang_id')
            ->join('reff_skpd', 'reff_skpd.id', 'data_usulan.skpd_id')
            ->join('reff_isu', 'reff_isu.isu_id', 'data_usulan.isu_id')
            ->join('reff_desa', 'reff_desa.id', 'data_usulan.desa_id')
            ->join('reff_kecamatan', 'reff_kecamatan.id', 'reff_desa.kecamatan_id')
            ->join('reff_kamus', 'reff_kamus.kamus_id', 'data_usulan.kamus_id')
            ->where('penerima_rab', '!=', '0')
            ->where('data_usulan.usulan_tahun', $tahunaktif);

        if (app('request')->sts == 1) {
            $du->whereIn('data_penerima.usulan_status', [0]);
        }
        if (app('request')->sts == 3) {
            $du->whereIn('data_penerima.usulan_status', [1, 3, 5]);
        }
        if (app('request')->sts == 4) {
            $du->whereIn('data_penerima.usulan_status', [2, 4, 6]);
        }
        if (app('request')->sts == 10) {
            $du->whereIn('data_penerima.usulan_status', [8, 10, 12]);
        }
        if (app('request')->des) {
            $du->where('desa_id', app('request')->des);
        }
        if (app('request')->sk) {
            $du->where('data_usulan.skpd_id', app('request')->sk);
        }
        if (app('request')->bid) {
            $du->where('data_usulan.bidang_id', app('request')->bid);
        }
        if (app('request')->kec) {
            $desa = Desa::where('kecamatan_id', app('request')->kec)->get();
            foreach ($desa as $des) {
                $desa_id[] = $des->id;
            }
            $du->whereIn('desa_id', $desa_id);
        }

        $data['usulan'] = $du
            ->where('usulan_deleted', 0)
            ->orderBy('kecamatan_nama', 'ASC')
            ->get();
        return view('operator' . '.' . $this->submnActive . '.exportpenerima')->with('data', $data);
    }

    public function hasilverifikasiDatagrid(Request $request)
    {
        $data = Usulan::hasilverifikasiDatagrid($request);
        return response()->json($data);
    }

    public function datagridba(Request $request)
    {
        $data = Kamus::datagridba($request);
        return response()->json($data);
    }

    public function getdetailpenerima(Request $request)
    {
        $data = Usulan::getdetailpenerima($request);
        return response()->json($data);
    }

    public function laporantolakDatagrid(Request $request)
    {
        $data = Usulan::laporantolakDatagrid($request);
        return response()->json($data);
    }

    public function usulanPerpenerimaDatagrid(Request $request)
    {
        $data = Usulan::usulanPerpenerimaDatagrid($request);
        return response()->json($data);
    }

    public function usulanPerpenerimaPivot(Request $request)
    {
        $data = Usulan::usulanPerpenerimaPivot($request);
        return response()->json($data);
    }

    public function usulanPerBidangDatagridop(Request $request)
    {
        $data = Usulan::usulanPerDesaSemuaDatagridop($request);
        return response()->json($data);
    }


    public function usulanPerBidangDatagrid(Request $request)
    {
        $data = Usulan::getJsonPerBidang($request);
        return response()->json($data);
    }

    public function usulandatagrid(Request $request)
    {
        date_default_timezone_set("Asia/Jakarta");

        if ($request->ajax()) {
            $tahunaktif = TahunAktif::where('is_aktif', '1')->value('tahun');
            $tahunaktif = app('request')->tahun ?? $tahunaktif;
            $desa_id = Auth::user()->desa_id;

            // Query utama
            $data = Usulan::selectRaw("
                usulan_volume,
                usulan_file,
                data_usulan.usulan_status,
                data_usulan.usulan_id, 
                (data_usulan.subtotal::numeric)::text AS subtotal_text,
                isu_nama, 
                kamus_nama,
                CASE 
                    WHEN LENGTH(string_agg(penerima_nama, ', ')) > 100 
                    THEN LEFT(string_agg(penerima_nama, ', '), 100) || '......'
                    ELSE string_agg(penerima_nama, ', ')
                END AS nama_penerima,
                nama, 
                CONCAT(
                    COALESCE(usulan_catatan_kec2, ''), ' | ',
                    COALESCE(usulan_catatan_kec, ''), ' ',
                    COALESCE(usulan_catatan_bidang2, ''), ' | ',
                    COALESCE(usulan_catatan_bidang, ''), ' | ',
                    COALESCE(usulan_catatan_opd2, ''), ' | ',
                    COALESCE(usulan_catatan_opd, '')
                ) AS catatan,
                reff_kamus.kamus_nama,
                reff_isu.bkk
            ")
                ->join('data_penerima', 'data_penerima.usulan_id', '=', 'data_usulan.usulan_id')
                ->join('data_users', 'data_users.id', '=', 'data_usulan.user_created')
                ->join('reff_kamus', 'reff_kamus.kamus_id', '=', 'data_usulan.kamus_id')
                ->join('reff_isu', 'reff_isu.isu_id', '=', 'data_usulan.isu_id')
                ->where('data_usulan.usulan_tahun', $tahunaktif)
                ->where('data_usulan.desa_id', $desa_id)
                ->where('usulan_deleted', 0);

            // Filter berdasarkan status
            if (isset($request->sts)) {
                $statusMap = [
                    0 => [0],
                    1 => [1, 3, 5],
                    2 => [2, 4, 6],
                    8 => [8, 10, 12],
                ];

                if (array_key_exists($request->sts, $statusMap)) {
                    $data->whereIn('data_usulan.usulan_status', $statusMap[$request->sts]);
                }
            }

            // Grup dan urutan data
            // $data->groupBy(
            //     'data_usulan.usulan_id',
            //     'isu_nama',
            //     'kamus_nama',
            //     'reff_isu.bkk',
            //     'nama'
            // )->orderBy('data_usulan.usulan_id', 'DESC');


            $data->groupby('data_usulan.usulan_id', 
                            'isu_nama', 
                            'usulan_file',
                            'kamus_nama', 
                            'reff_isu.bkk',
                            'data_usulan.usulan_status',
                            'data_usulan.usulan_tahun',
                            'data_usulan.kamus_id',
                            'data_usulan.subtotal',
                            'data_usulan.usulan_volume',
                            'data_usulan.usulan_catatan_kec2',
                            'data_usulan.usulan_catatan_kec',
                            'data_usulan.usulan_catatan_bidang2',
                            'data_usulan.usulan_catatan_bidang',
                            'data_usulan.usulan_catatan_opd',
                            'data_usulan.usulan_catatan_opd2',
                            'nama')->orderBy('data_usulan.usulan_id', 'DESC');

            return DataTables::of($data)
                ->addColumn('nominal', function ($row) {
                    return number_format($row->subtotal_text);
                })
                ->addColumn('kamus_nama', function ($row) {
                    $tag = ' <span class="badge badge-success">Kabupaten</span>';
                    if($row->bkk){
                        $tag = ' <span class="badge badge-info">Desa</span>';

                    }
                    return $row->kamus_nama.$tag;
                })
                ->addColumn('status', function ($row) {
                    $tag='';
                    if ($row->usulan_status == 100) {
                    $tag = '<span class="badge badge-secondary"><i class="fa fa-archive"></i> Draft</span>';
                    }
                    if ($row->usulan_status == 8) {
                        $tag .= '<span class="badge badge-danger"><i class="fa fa-times"></i> Kecamatan</span>';
                    }
                    if ($row->usulan_status == 10) {
                        $tag .= '<span class="badge badge-danger"><i class="fa fa-times"></i> OPD</span>';
                    }
                    if ($row->usulan_status == 12) {
                        $tag .= '<span class="badge badge-danger"><i class="fa fa-times"></i> Bidang</span>';
                    }

                    if ($row->usulan_status == 3) {
                        $tag .= '<span class="badge badge-warning"><i class="fa fa-spinner"></i> Bidang</span><br>';
                    } else if ($row->usulan_status == 5) {
                        $tag .= '<span class="badge badge-success"><i class="fa fa-check"></i> Bidang</span><br>';
                    } else if ($row->usulan_status == 6) {
                        $tag .= '<span class="badge badge-warning"><i class="fa fa-comment-alt"></i> Bidang</span><br>';
                    }


                    if ($row->usulan_status == 1) {
                        $tag .= '<span class="badge badge-warning"><i class="fa fa-spinner"></i> OPD</span><br>';
                    } else if ($row->usulan_status == 3  || $row->usulan_status == 5 || $row->usulan_status == 12) {
                        $tag .= '<span class="badge badge-success"><i class="fa fa-check"></i> OPD</span><br>';
                    } else if ($row->usulan_status == 4) {
                        $tag .= '<span class="badge badge-warning"><i class="fa fa-comment-alt"></i> OPD</span><br>';
                    }



                    if ($row->usulan_status == 0) {
                        $tag .= '<span class="badge badge-warning"><i class="fa fa-spinner"></i> Kecamatan</span>';
                    }
                    if ($row->usulan_status == 1 || $row->usulan_status == 3 || $row->usulan_status == 4 || $row->usulan_status == 5 || $row->usulan_status == 6 || $row->usulan_status == 10 || $row->usulan_status == 12) {
                        $tag .= '<span class="badge badge-success"><i class="fa fa-check"></i> Kecamatan</span>';
                    }
                    if ($row->usulan_status == 2) {
                        $tag .= '<span class="badge badge-danger"><i class="fa fa-comment-alt"></i> Kecamatan</span>';
                    }





                    return $tag;
                })
                ->addColumn('file', function ($row) {
                    $file = '';
                    if ($row->usulan_file) {
                        $file = "<a href='" . url('uploads/file') . '/' . $row->usulan_file . "' target='_blank'>Lihat File</a>";
                    } else {
                        $file = 'Belum ada';
                    }

                    return $file;
                })
                ->addColumn('menu', function ($row) {
                    $is_inputusulan = 0;
                    if (Auth::getUser()->level_user == 6) {
                        $getkecamatan_id = DB::table('reff_desa')->where('id', Auth::getUser()->desa_id)->first();
                        $getkecamatan = DB::table('reff_kecamatan')->where('id', $getkecamatan_id->kecamatan_id)->first();
                        $tahapan = DB::table('tahapan')->where('tahapan_jenis', 'input')->where('tahapan_kunci', 0)->where('kecamatan_id', $getkecamatan->id)->first();
                        $jadwaldesa = DB::table('jadwal_desa')->where('desa_id', Auth::getUser()->desa_id)->first();
                        $now = date('Y-m-d H:i:s');
                        if ($tahapan) {
                            if ((strtotime($tahapan->tgl_awal) < strtotime($now)) and (strtotime($now) < strtotime($tahapan->tgl_akhir))) {
                                $is_inputusulan = 1;
                            }
                        }

                        if ($jadwaldesa) {
                            if ((strtotime($jadwaldesa->tgl_awal) < strtotime($now)) and (strtotime($now) < strtotime($jadwaldesa->tgl_akhir))) {
                                $is_inputusulan = 2;
                            }
                        }
                    }
                    $menu = '<div class="btn-group"><a href="#"  class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-bars"></i></a>
                    <ul class="dropdown-menu " style="margin-left:24px;margin-top:-4px; position:relative;">
                    ';

                    $menu .= '<li style="margin-left:10px; margin-bottom:2px;" ><a onclick="cetak(' . "'" . $row->usulan_id . "'" . ')" href="javascript:void(0)"><i class="fa fa-print"></i> Cetak</a> &nbsp;';
                    
                    
                    if (!app('request')->rekap) {
                        if ($row->usulan_status == 100 ||$row->usulan_status == 1|| $row->usulan_status == 0 || $row->usulan_status == 2 || $row->usulan_status == 3 || $row->usulan_status == 4 || $row->usulan_status == 8 || $row->usulan_status == 10 || $row->usulan_status == 12) {
                            if ($row->usulan_file) {
                                $l = "Ganti File";
                            } else {
                                $l = 'Upload File';
                            }
                            $menu .= '<li style="margin-left:10px; margin-bottom:2px;" >
                            <a onclick="uploadfile(' . "'" . $row->usulan_id . "'" . ')"  data-toggle="modal" data-target="#form-upload" href="javascript:void(0)"><i class="fa fa-upload"></i> ' . $l . '</a> &nbsp</li>';
                      
                        }
                        
                        if ($is_inputusulan) {
                            if ($row->usulan_status == 100 ||$row->usulan_status == 1|| $row->usulan_status == 0 || $row->usulan_status == 2 || $row->usulan_status == 4 || $row->usulan_status == 8 || $row->usulan_status == 10 || $row->usulan_status == 12) {
                                
                                $menu .= '<li style="margin-left:10px; margin-bottom:2px;" ><a href="javascript:void(0)"  onclick="updated(' . "'" . $row->usulan_id . "'" . ')"><i class="fa fa-edit"></i> Edit</a></li>';
                           }
                            if ($row->usulan_status == 100 || $row->usulan_status == 0 and $is_inputusulan) {
                                $menu .= '<li style="margin-left:10px; margin-bottom:2px;" ><a onclick="deleted(' . "'" . $row->usulan_id . "'" . ')"  href="javascript:void(0)"><i class="fa fa-trash"></i> Hapus </a></li>';
                            }
                        }
                    }
                    $menu .= "</ul></div>";
                    return $menu;
                })
                ->rawColumns(['menu', 'status', 'file','kamus_nama'])
                ->make(true);
        }
    }


    public function getusulanPerOpPivot(Request $request)
    {
        $data = Usulan::getusulanPerOpPivot($request);
        return response()->json($data);
    }
    public function usulanPerKecamatanDatagridOp(Request $request)
    {
        $data = Usulan::getJsonPerKecamatanOp($request);
        return response()->json($data);
    }

    public function usulanPerKecamatanDatagrid(Request $request)
    {
        $data = Usulan::getJsonPerKecamatan($request);
        return response()->json($data);
    }

    public function usulanPerOpdDatagrid(Request $request)
    {
        $data = Usulan::getJsonPerOpd($request);
        return response()->json($data);
    }

    public function usulanPerOpDatagrid(Request $request)
    {
        $data = Usulan::getJsonPerOp($request);
        return response()->json($data);
    }


    public function usulanSemuaDatagrid(Request $request)
    {
        $data = Usulan::usulanSemuaDatagrid($request);
        return response()->json($data);
    }
    
    public function usulanPerDesaSemuaDatagridChart(Request $request)
    {
        $data = Usulan::usulanPerDesaSemuaDatagridChart($request);
        return response()->json($data);
    }

    public function usulanPerDesaSemuaGraph(Request $request)
    {
        $data = Usulan::usulanPerDesaSemuaGraph($request);
        return response()->json($data);
    }

    public function usulanPerDesaSemuaDatagrid(Request $request)
    {
        $data = Usulan::usulanPerDesaSemuaDatagrid($request);
        return response()->json($data);
    }

    public function usulanPerKecSemuaDatagrid(Request $request)
    {
        $data = Usulan::usulanPerKecSemuaDatagrid($request);
        return response()->json($data);
    }


    public function form(Request $request)
    {
        $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
        $gettotalnominal = Usulan::selectRaw('SUM(subtotal) as total')->where('usulan_tahun', $tahunaktif)->where('usulan_deleted', 0)->where('data_usulan.desa_id', Auth::getUser()->desa_id)->first()->total;
        $getbataspagu = Setting::where('desa_id', Auth::getUser()->desa_id)->first()->setting_batasan_pagu;
        $data['tahunaktif'] = $tahunaktif;
        $data['data'] = (!empty($request->id)) ? Usulan::find($request->id) : "";
        $data['smallTitle'] = "Usulan";
        $data['bidang'] = Bidang::orderby('bidang_urut', 'ASC')->get();
        if (!empty($request->id)) {
            $data['isu'] = Isu::where('bidang_id', $data['data']->bidang_id)->get();
            $data['kamus'] = Kamus::where('isu_id', $data['data']->isu_id)->get();
        }
        $data['batas_usulan'] = $getbataspagu - $gettotalnominal;
        $content = view($this->menuActive . '.' . $this->submnActive . '.form', $data)->render();
        return ['status' => 'success', 'content' => $content];
    }


    public function lihat(Request $request)
    {
        $is_verifikasi = 0;

        $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
        $gettotalnominal = Usulan::selectRaw('SUM(subtotal) as total')->where('usulan_tahun', $tahunaktif)->where('usulan_deleted', 0)->where('data_usulan.desa_id', Auth::getUser()->desa_id)->first()->total;
        
        $data['data'] = (!empty($request->id)) ? Usulan::selectRaw('*,((data_usulan.subtotal)::numeric)::text as subtotalstring')->find($request->id) : "";
        $data['smallTitle'] = "Usulan";
        $getDesa = Desa::where('id', $data['data']->desa_id)->first();
        $getbataspagu = Setting::where('desa_id', $getDesa->id)->first()->setting_batasan_pagu;
        $data['kecamatan'] = Kecamatan::where('id', $getDesa->kecamatan_id)->first()->kecamatan_nama;
        $data['desa'] = $getDesa->desa_nama;
        $data['bidang'] = Bidang::where('id', $data['data']->bidang_id)->first();
        $data['isu'] = Isu::where('isu_id', $data['data']->isu_id)->first();
        $data['kamus'] = Kamus::where('kamus_id', $data['data']->kamus_id)->first();
        $data['penerima'] = Penerima::where('usulan_id', $request->id)->orderby('penerima_id', 'asc')->get();
        $data['batas_usulan'] = $getbataspagu - $gettotalnominal;
        $tahapan = DB::table('tahapan')->where('tahapan_jenis', 'verifikasi')->where('tahapan_kunci', 0)->where('kecamatan_id', Auth::getUser()->kecamatan_id)->first();
        $now = date('Y-m-d H:i:s');
        if ($tahapan) {

            if ((strtotime($tahapan->tgl_awal) < strtotime($now)) and (strtotime($now) < strtotime($tahapan->tgl_akhir))) {
                $is_verifikasi = 1;
            }
        }
        $data['is_verifikasi'] = $is_verifikasi;
        $content = view('kecamatan' . '.' . 'usulan' . '.form', $data)->render();
        return ['status' => 'success', 'content' => $content];
    }


    public function formEdit(Request $request)
    {
        $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
        $gettotalnominal = Usulan::selectRaw('SUM(subtotal) as total')->where('usulan_tahun', $tahunaktif)->where('usulan_deleted', 0)->where('data_usulan.desa_id', Auth::getUser()->desa_id)->first()->total;
        $getbataspagu = Setting::where('desa_id', Auth::getUser()->desa_id)->first()->setting_batasan_pagu;
        $data['data'] = (!empty($request->id)) ? Usulan::selectRaw('*,((data_usulan.subtotal)::numeric)::text as subtotalstring')->find($request->id) : "";
        $data['smallTitle'] = "Usulan";
        $getDesa = Desa::where('id', $data['data']->desa_id)->first();
        $data['kecamatan'] = Kecamatan::where('id', $getDesa->kecamatan_id)->first()->kecamatan_nama;
        $data['desa'] = $getDesa->desa_nama;
        $data['tahun'] = $tahunaktif;
        $data['bidang'] = Bidang::where('id', $data['data']->bidang_id)->first();
        $data['isu'] = Isu::where('isu_id', $data['data']->isu_id)->first();
        $data['kamus'] = Kamus::where('kamus_id', $data['data']->kamus_id)->first();
        $data['penerima'] = Penerima::where('usulan_id', $request->id)->orderby('penerima_id', 'asc')->get();
        $data['batas_usulan'] = $getbataspagu - $gettotalnominal;
        $content = view('desa' . '.' . 'usulan' . '.formedit', $data)->render();
        return ['status' => 'success', 'content' => $content];
    }

  public function save0(Request $request)
{
    // 1. HAPUS error_reporting(0) agar kita tahu jika ada masalah sistem
    // error_reporting(0); 
    set_time_limit(300);

    // Validasi Total Awal
    $clean_total = (int)str_replace('.', '', $request->total);
    if ($clean_total == 0) {
        return response()->json(['status' => 'error', 'code' => '500', 'message' => 'Total Usulan Tidak Boleh 0 atau Format Salah!']);
    }

    // Rules Validation
    $rules = [
        'bidang_id'  => 'required',
        'isu_id'     => 'required',
        'kamus_id'   => 'required',
        'manfaat'    => 'required',
        'vol'        => 'required',
        'penerima.*' => 'required',
        'lat.*'      => 'required',
        'long.*'     => 'required',
        'lokasi.*'   => 'required',
    ];

    // Tambahan Rules berdasarkan Kamus ID
    if ($request->kamus_id == 47 || $request->kamus_id == 49) {
        $rules['vol2.*'] = 'required';
        $rules['rab.*'] = 'required';
    }

    $messages = [
        'required' => 'Kolom Harus Diisi',
    ];

    $validator = Validator::make($request->all(), $rules, $messages);

    if ($validator->fails()) {
        return $validator->messages();
    }

    // Cek Pagu / Batas Anggaran
    $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
    $gettotalnominal = Usulan::selectRaw('SUM(subtotal) as total')
        ->where('usulan_tahun', $tahunaktif)
        ->where('usulan_deleted', 0)
        ->where('data_usulan.desa_id', Auth::getUser()->desa_id)
        ->value('total') ?? 0; // Pakai value() dan null coalescing agar lebih aman

    $getbataspagu = Setting::where('desa_id', Auth::getUser()->desa_id)->value('setting_batasan_pagu') ?? 0;
    $batas_usulan = $getbataspagu - $gettotalnominal;

    // Jika Insert Baru (ID kosong) dan Melebihi Batas
    if (empty($request->id) && $clean_total > $batas_usulan) {
        return response()->json(['status' => 'error', 'code' => '500', 'message' => 'Usulan Melebihi Batas Anggaran !!']);
    }

    DB::beginTransaction();
    try {
        // --- LOGIC SAVE HEADER (USULAN) ---
        $dtUsulan = (!empty($request->id)) ? Usulan::find($request->id) : new Usulan;
        
        $dtUsulan->bidang_id     = $request->bidang_id;
        $dtUsulan->isu_id        = $request->isu_id;
        $dtUsulan->kamus_id      = $request->kamus_id;
        $dtUsulan->usulan_status = (!empty($request->id)) ? $request->usulan_status : 100;
        $dtUsulan->manfaat       = $request->manfaat;
        $dtUsulan->usulan_tahun  = $tahunaktif;
        
        // Data yang hanya diupdate jika baru atau logic tertentu
        if (empty($request->id)) {
            $dtUsulan->subtotal      = $clean_total;
            $dtUsulan->usulan_volume = $request->vol;
            $dtUsulan->desa_id       = Auth::getUser()->desa_id;
            $dtUsulan->usulan_qr     = $request->usulan_qr;
            $dtUsulan->usulan_id_qr  = $request->usulan_id_qr;
            $dtUsulan->created_at    = date('Y-m-d H:i:s');
            $dtUsulan->user_created  = Auth::getUser()->id;
            $dtUsulan->ip_created    = $request->ip();
        } else {
            // Jika Edit, update nominal dan volume juga agar sinkron
            $dtUsulan->subtotal      = $clean_total;
            $dtUsulan->usulan_volume = $request->vol;
        }

        $dtUsulan->satuan       = $request->satuan;
        $dtUsulan->usulan_deleted = '0';
        $dtUsulan->skpd_id      = Kamus::where('kamus_id', $request->kamus_id)->value('skpd_id'); // Pakai value lebih cepat
        $dtUsulan->updated_at   = date('Y-m-d H:i:s');
        $dtUsulan->user_updated = Auth::getUser()->id;
        $dtUsulan->ip_updated   = $request->ip();
        
        $dtUsulan->save();
        $idUsulan = $dtUsulan->usulan_id;

        // --- LOGIC SAVE DETAIL (PENERIMA) ---
        
        // BUG FIX: Menggunakan foreach loop agar aman terhadap index array yang tidak urut
        if (!empty($request->penerima) && is_array($request->penerima)) {
            
            // Loop berdasarkan array penerima
            foreach ($request->penerima as $i => $nama_penerima) {
                
                // Ambil ID Penerima jika ada (untuk edit), gunakan null coalescing operator (??) untuk safety
                $idPenerima = $request->penerima_id[$i] ?? null;
                
                // FindOrNew: Cari jika ID ada, Buat baru jika tidak
                $dtPenerima = (!empty($idPenerima)) ? Penerima::find($idPenerima) : new Penerima;

                // Jika record tidak ditemukan (misal ID dikirim tapi di DB sudah hilang), buat baru
                if(!$dtPenerima) $dtPenerima = new Penerima;

                $dtPenerima->usulan_id      = $idUsulan;
                $dtPenerima->penerima_nama  = $nama_penerima;
                
                // Gunakan operator ?? '' untuk mencegah error "Undefined index" jika data kosong
                $dtPenerima->penerima_nik   = $request->nik[$i] ?? '';
                $dtPenerima->penerima_lat   = $request->lat[$i] ?? 0;
                $dtPenerima->penerima_long  = $request->long[$i] ?? 0;
                $dtPenerima->penerima_lokasi= $request->lokasi[$i] ?? '';
                
                // Logic RAB per item
                $rabItem = $request->rab[$i] ?? $request->total;
                $dtPenerima->penerima_rab   = (int)str_replace('.', '', $rabItem);
                
                $dtPenerima->penerima_volume = $request->vol2[$i] ?? 0;
                
                // Gabungkan string untuk jenis
                $jenis_usaha = $request->jenis_usaha[$i] ?? '';
                $jenis_lain  = $request->jenis[$i] ?? '';
                $dtPenerima->penerima_jenis = $jenis_usaha . $jenis_lain;
                
                $dtPenerima->penerima_manfaat = $request->manfaat;
                $dtPenerima->penerima_tahun   = $tahunaktif;
                $dtPenerima->kamus_id         = $request->kamus_id;
                
                // Logic Sarpras & Barang
                $pc       = !empty($request->pc[$i]) ? $request->pc[$i] . ',' : '';
                $print    = !empty($request->print[$i]) ? $request->print[$i] . ',' : '';
                $scan     = !empty($request->scan[$i]) ? $request->scan[$i] . ',' : '';
                $anjungan = !empty($request->anjungan[$i]) ? $request->anjungan[$i] . ',' : '';
                
                $sarpras_val = $request->sarpras[$i] ?? '';
                $dtPenerima->penerima_sarpras = $sarpras_val . $pc . $print . $scan . $anjungan;
                
                $dtPenerima->is_perbarui      = 1;
                $dtPenerima->is_dtks          = $request->dtks[$i] ?? null;
                $dtPenerima->penerima_ketua   = $request->ketua[$i] ?? null;
                $dtPenerima->penerima_sk      = $request->no_sk2[$i] ?? null;

                // Reset status usulan jika kondisi tertentu
                if (in_array($dtPenerima->usulan_status, [8, 10, 12])) {
                    $dtPenerima->usulan_status = 0;
                }

                // EKSEKUSI SAVE HANYA SEKALI DI SINI
                // Ini mencegah bug double save atau skip save
                $dtPenerima->save();
            }
        }

        // Catat Log Activity
        $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
        $requestActivity = [
            'action_type' => $act . ' data',
            'message'     => $act . ' Data Usulan oleh ' . Auth::getUser()->username,
            'created_name'=> Auth::getUser()->username,
        ];
        Activitys::add($requestActivity);

        DB::commit();
        return response()->json(['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!']);

    } catch (\Exception $e) {
        DB::rollback();
        // Return pesan error asli untuk debugging (bisa diubah message-nya saat production)
        return response()->json([
            'status' => 'error', 
            'code' => '500', 
            'message' => 'Data Gagal Disimpan: ' . $e->getMessage() . ' Line: ' . $e->getLine()
        ]);
    }
}

public function save(Request $request)
{
    // 1. Setup Awal
    set_time_limit(300); // 5 Menit timeout

    // 2. Validasi & Bersihkan Format Angka
    $clean_total = (int)str_replace('.', '', $request->total);
    if ($clean_total <= 0) {
        return response()->json([
            'status' => 'error', 
            'code' => '500', 
            'message' => 'Total Usulan Tidak Boleh 0 atau Format Salah!'
        ]);
    }

    // 3. Rules Validation Laravel
    $rules = [
        'bidang_id'  => 'required',
        'isu_id'     => 'required',
        'kamus_id'   => 'required',
        'manfaat'    => 'required',
        'vol'        => 'required',
        'penerima'   => 'required|array', // Pastikan penerima adalah array
        'penerima.*' => 'required',
    ];

    // Tambahan Rules berdasarkan Kamus ID
    if (in_array($request->kamus_id, [47, 49])) {
        $rules['vol2.*'] = 'required';
        $rules['rab.*']  = 'required';
    }

    $validator = Validator::make($request->all(), $rules, ['required' => 'Kolom Harus Diisi']);

    if ($validator->fails()) {
        return $validator->messages();
    }

    // 4. Cek Pagu / Batas Anggaran
    $desa_id = Auth::getUser()->desa_id;
    $tahunaktif = TahunAktif::where('is_aktif', '1')->value('tahun');

    $gettotalnominal = Usulan::selectRaw('SUM(subtotal) as total')
        ->where('usulan_tahun', $tahunaktif)
        ->where('usulan_deleted', 0)
        ->where('desa_id', $desa_id)
        ->value('total') ?? 0;

    $getbataspagu = Setting::where('desa_id', $desa_id)->value('setting_batasan_pagu') ?? 0;
    $batas_usulan = $getbataspagu - $gettotalnominal;

    // Jika Insert Baru dan Melebihi Batas
    if (empty($request->id) && $clean_total > $batas_usulan) {
        return response()->json([
            'status' => 'error', 
            'code' => '500', 
            'message' => 'Usulan Melebihi Batas Anggaran !! Sisa: ' . number_format($batas_usulan)
        ]);
    }

    // --- MULAI TRANSAKSI ---
    DB::beginTransaction(); 
    try {
        // A. SIMPAN HEADER (USULAN)
        $dtUsulan = (!empty($request->id)) ? Usulan::find($request->id) : new Usulan;
        
        // Safety check: jika ID ada tapi data tidak ditemukan
        if(!$dtUsulan) $dtUsulan = new Usulan;

        $dtUsulan->bidang_id     = $request->bidang_id;
        $dtUsulan->isu_id        = $request->isu_id;
        $dtUsulan->kamus_id      = $request->kamus_id;
        $dtUsulan->usulan_status = (!empty($request->id)) ? $request->usulan_status : 100;
        $dtUsulan->manfaat       = $request->manfaat;
        $dtUsulan->usulan_tahun  = $tahunaktif;
        $dtUsulan->satuan        = $request->satuan;
        $dtUsulan->usulan_deleted = '0';
        $dtUsulan->skpd_id       = Kamus::where('kamus_id', $request->kamus_id)->value('skpd_id');

        // Isi data create jika baru
        if (empty($dtUsulan->id)) { 
            $dtUsulan->desa_id       = $desa_id;
            $dtUsulan->created_at    = now();
            $dtUsulan->user_created  = Auth::id();
            $dtUsulan->ip_created    = $request->ip();
        } 
        
        // Selalu update nominal & volume
        $dtUsulan->subtotal      = $clean_total;
        $dtUsulan->usulan_volume = $request->vol;
        $dtUsulan->updated_at    = now();
        $dtUsulan->user_updated  = Auth::id();
        $dtUsulan->ip_updated    = $request->ip();

        // Simpan Header
        if (!$dtUsulan->save()) {
            throw new \Exception("Gagal Menyimpan Header Usulan");
        }
        $idUsulan = $dtUsulan->usulan_id;

        // B. SIMPAN DETAIL (PENERIMA)
        $total_input_penerima = count($request->penerima);
        $total_tersimpan = 0;

        if ($total_input_penerima > 0) {
            foreach ($request->penerima as $i => $nama_penerima) {
                
                // Skip jika nama kosong
                if(empty($nama_penerima)) continue;

                $idPenerima = $request->penerima_id[$i] ?? null;
                
                // Logic FindOrNew yang aman
                $dtPenerima = null;
                if($idPenerima) $dtPenerima = Penerima::find($idPenerima);
                if(!$dtPenerima) $dtPenerima = new Penerima;

                $dtPenerima->usulan_id       = $idUsulan;
                $dtPenerima->penerima_nama   = $nama_penerima;
                
                // Gunakan Null Coalescing (??) untuk mencegah error Undefined Index
                $dtPenerima->penerima_nik    = $request->nik[$i] ?? '';
                $dtPenerima->penerima_lat    = $request->lat[$i] ?? 0;
                $dtPenerima->penerima_long   = $request->long[$i] ?? 0;
                $dtPenerima->penerima_lokasi = $request->lokasi[$i] ?? '';
                
                // Logic RAB Item
                $rabItem = $request->rab[$i] ?? $request->total;
                $dtPenerima->penerima_rab    = (int)str_replace('.', '', $rabItem);
                
                $dtPenerima->penerima_volume = $request->vol2[$i] ?? 0;
                
                // Jenis Usaha
                $jenis_usaha = $request->jenis_usaha[$i] ?? '';
                $jenis_lain  = $request->jenis[$i] ?? '';
                $dtPenerima->penerima_jenis = $jenis_usaha . $jenis_lain;
                
                $dtPenerima->penerima_manfaat = $request->manfaat;
                $dtPenerima->penerima_tahun   = $tahunaktif;
                $dtPenerima->kamus_id         = $request->kamus_id;

                // Sarpras Logic
                $sarpras_string = ($request->sarpras[$i] ?? '') . 
                                  (!empty($request->pc[$i]) ? $request->pc[$i] . ',' : '') .
                                  (!empty($request->print[$i]) ? $request->print[$i] . ',' : '') .
                                  (!empty($request->scan[$i]) ? $request->scan[$i] . ',' : '') .
                                  (!empty($request->anjungan[$i]) ? $request->anjungan[$i] . ',' : '');
                
                $dtPenerima->penerima_sarpras = $sarpras_string;
                $dtPenerima->is_perbarui      = 1;
                $dtPenerima->is_dtks          = $request->dtks[$i] ?? null;
                $dtPenerima->penerima_ketua   = $request->ketua[$i] ?? null;
                $dtPenerima->penerima_sk      = $request->no_sk2[$i] ?? null;

                // Reset Status jika perlu
                if (in_array($dtPenerima->usulan_status, [8, 10, 12])) {
                    $dtPenerima->usulan_status = 0;
                }

                // Coba Simpan Per Item
                if ($dtPenerima->save()) {
                    $total_tersimpan++;
                }
            }
        }

        // C. VALIDASI AKHIR INTEGRITAS DATA
        // Jika jumlah data yang sukses disimpan tidak sama dengan jumlah input user
        if ($total_tersimpan !== $total_input_penerima || $total_tersimpan === 0) {
            // Throw Exception agar masuk ke catch() dan memicu ROLLBACK
            throw new \Exception("Gagal Menyimpan: Input $total_input_penerima data, tapi hanya $total_tersimpan yang tersimpan.");
        }

        // D. LOG ACTIVITY
        $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
        Activitys::add([
            'action_type' => $act . ' data',
            'message'     => "$act Data Usulan Sukses ($total_tersimpan Penerima) oleh " . Auth::getUser()->username,
            'created_name'=> Auth::getUser()->username,
        ]);

        // E. COMMIT (Simpan Permanen)
        DB::commit();

        return response()->json([
            'status' => 'success', 
            'code' => '200', 
            'message' => 'Data Berhasil Disimpan !!'
        ]);

    } catch (\Exception $e) {
        // F. ROLLBACK (Batalkan Semua)
        // Jika ada error di atas (misal jumlah tidak sama), script masuk sini.
        // Usulan yang tadi dibuat di tahap A akan DIHAPUS otomatis oleh DB.
        DB::rollback();

        return response()->json([
            'status' => 'error', 
            'code' => '500', 
            'message' => 'Data Gagal Disimpan (Rollback): ' . $e->getMessage()
        ]);
    }
}


    public function proposal(Request $request)
    {
        $tahunaktif         = app('request')->tahun;
        $id_desa            = base64_decode($request->id);
        $getDesa            = DB::table('reff_desa')->where('id', $id_desa)->first();
        $data['desa']       = $getDesa->desa_nama;
        $data['desa_lurah'] = $getDesa->desa_lurah;
        $kecamatan          = Kecamatan::where('id', $getDesa->kecamatan_id)->first();
        $data['kecamatan']  = $kecamatan->kecamatan_nama;
        $data['nama_camat'] = $kecamatan->kecamatan_camat;
        $data['nip']        = $kecamatan->kecamatan_nip;
        $data['tahun']      = $tahunaktif;
        $data['u']          = Usulan::join('reff_kamus', 'reff_kamus.kamus_id', '=', 'data_usulan.kamus_id')->where('data_usulan.desa_id', $getDesa->id)->where('usulan_deleted', 0)->where('usulan_tahun', $tahunaktif)->get();
        // $data['u']       = Usulan::join('reff_kamus', 'reff_kamus.kamus_id', '=', 'data_usulan.kamus_id')->where('data_usulan.desa_id', $getDesa->id)->where('usulan_deleted', 0)->where('usulan_tahun', $tahunaktif)->whereIn('usulan_status', [1, 3, 5])->get();
        $today              = Carbon::now()->isoFormat('D MMMM Y');
        $data['now'] = $today;
        $pdf = PDF::loadview('desa.usulan.proposal', $data);
        $pdf->setPaper([0, 0, 609.449, 935.433], 'portrait');
        return $pdf->stream();
    }

    public function verifikasi(Request $request)
    {

        date_default_timezone_set("Asia/Jakarta");
        $dtUsulan = Usulan::find($request->usulan_id);
        $dtUsulan->usulan_status = $request->usulan_status;


        $act = "";
        $type = "success";
        // user kecamatan 
        if (Auth::getUser()->level_user == 5) {
            if ($request->usulan_status == 1) {
                $act = "Menerima";
                $dtUsulan->tgl_usulan_catatan_kec   = date('Y-m-d H:i:s');
            } elseif ($request->usulan_status == 2) {
                $act = "Catatan";
                $type = "warning";
                $dtUsulan->tgl_usulan_catatan_kec2   = date('Y-m-d H:i:s');
            } elseif ($request->usulan_status == 8) {
                $act = "Tolak";
                $type = "warning";
                $dtUsulan->tgl_usulan_catatan_kec2   = date('Y-m-d H:i:s');
            } else {
                $act = "Mengembalikan";
                $type = "warning";
            }

            $dtUsulan->usulan_catatan_kec = ($request->keterangan) ?  $request->keterangan : $dtUsulan->usulan_catatan_kec;
            $dtUsulan->usulan_catatan_kec2 = ($request->alasan) ? $request->alasan : $dtUsulan->usulan_catatan_kec2;
            //user opd
        } elseif (Auth::getUser()->level_user == 4) {
            if ($request->usulan_status == 3) {
                $act = "Menerima";
                $dtUsulan->tgl_usulan_catatan_opd   = date('Y-m-d H:i:s');
            } elseif ($request->usulan_status == 4) {
                $act = "Catatan";
                $type = "warning";
                $dtUsulan->tgl_usulan_catatan_opd2   = date('Y-m-d H:i:s');
            } else {
                $act = "Mengembalikan";
                $type = "warning";
            }

            $dtUsulan->usulan_catatan_opd = ($request->keterangan) ?  $request->keterangan : $dtUsulan->usulan_catatan_opd;
            $dtUsulan->usulan_catatan_opd2 = ($request->alasan) ? $request->alasan : $dtUsulan->usulan_catatan_opd2;

            //    user bappeda
        } elseif (Auth::getUser()->level_user == 3) {
            if ($request->usulan_status == 5) {
                $act = "Menerima";
                $dtUsulan->tgl_usulan_catatan_bidang   = date('Y-m-d H:i:s');
            } elseif ($request->usulan_status == 6) {
                $act = "Catatan";
                $type = "warning";
                $dtUsulan->tgl_usulan_catatan_bidang2   = date('Y-m-d H:i:s');
            } else {
                $act = "Mengembalikan";
                $type = "warning";
            }
            $dtUsulan->usulan_catatan_bidang = ($request->keterangan) ?  $request->keterangan : $dtUsulan->usulan_catatan_bidang;
            $dtUsulan->usulan_catatan_bidang2 = ($request->alasan) ? $request->alasan : $dtUsulan->usulan_catatan_bidang2;
            $dtUsulan->tgl_usulan_catatan_bidang2   = date('Y-m-d H:i:s');
        } elseif (Auth::getUser()->level_user == 2) {
            if ($request->usulan_status == 10) {
                $dtUsulan->tgl_usulan_catatan_opd2   = date('Y-m-d H:i:s');
                $dtUsulan->usulan_catatan_opd = ($request->keterangan) ?  $request->keterangan . ' (ditolak Operator)' : $dtUsulan->usulan_catatan_opd;
                $dtUsulan->usulan_catatan_opd2 = ($request->alasan) ? $request->alasan . ' (ditolak Operator)' : $dtUsulan->usulan_catatan_opd2;
            } elseif ($request->usulan_status == 8) {
                $dtUsulan->tgl_usulan_catatan_kec2   = date('Y-m-d H:i:s');
                $dtUsulan->usulan_catatan_kec = ($request->keterangan) ?  $request->keterangan . ' (ditolak Operator)' : $dtUsulan->usulan_catatan_kec;
                $dtUsulan->usulan_catatan_kec2 = ($request->alasan) ? $request->alasan . ' (ditolak Operator)' : $dtUsulan->usulan_catatan_kec2;
            } elseif (Auth::getUser()->level_user == 3) {
                $dtUsulan->usulan_catatan_bidang = ($request->keterangan) ?  $request->keterangan . ' (ditolak Operator)' : $dtUsulan->usulan_catatan_bidang;
                $dtUsulan->usulan_catatan_bidang2 = ($request->alasan) ? $request->alasan . ' (ditolak Operator)' : $dtUsulan->usulan_catatan_bidang2;
            }
        }

        // $getPenerima = Penerima::where('usulan_id', $request->usulan_id)->get();

        // $data['usulan_status'] = $request->usulan_status;
        // Penerima::where('usulan_id', $request->usulan_id)->update($data);
        if ($request->penerima_id) {
            for ($i = 0; $i < count($request->penerima_id); $i++) {
                $penerima = Penerima::find($request->penerima_id[$i]);
                $penerima->usulan_status = $request->penerima_status[$i];

                if ($request->penerima_status[$i] == 8 || $request->penerima_status[$i] == 10 || $request->penerima_status[$i] == 12) {


                    $penerimaDitolak                   = new Penerimaditolak;
                    $penerimaDitolak->penerima_id      = $penerima->penerima_id;
                    $penerimaDitolak->penerima_nama    = $penerima->penerima_nama;
                    $penerimaDitolak->penerima_nik     = $penerima->penerima_nik;
                    $penerimaDitolak->penerima_rab     = $penerima->penerima_rab;
                    $penerimaDitolak->penerima_sk      = $penerima->penerima_sk;
                    $penerimaDitolak->usulan_id        = $penerima->usulan_id;
                    $penerimaDitolak->kamus_id         = $penerima->kamus_id;
                    $penerimaDitolak->penerima_manfaat = $penerima->penerima_manfaat;
                    $penerimaDitolak->penerima_ketua   = $penerima->penerima_ketua;
                    $penerimaDitolak->penerima_volume  = $penerima->penerima_volume;
                    $penerimaDitolak->penerima_lat     = $penerima->penerima_lat;
                    $penerimaDitolak->penerima_long    = $penerima->penerima_long;
                    $penerimaDitolak->penerima_lokasi  = $penerima->penerima_lokasi;
                    $penerimaDitolak->penerima_jenis   = $penerima->penerima_jenis;
                    $penerimaDitolak->is_dtks          = $penerima->is_dtks;
                    $penerimaDitolak->penerima_sarpras = $penerima->penerima_sarpras;
                    $penerimaDitolak->penerima_tahun   = $penerima->penerima_tahun;
                    $penerimaDitolak->usulan_status    = $request->usulan_status;




                    $penerimaDitolak->save();
                }

                $penerima->save();

                $requestActivity = [
                    'action_type'   =>  $act . ' Verifikasi',
                    'message'       =>  $act . ' Verifikasi Usulan Desa' . $request->penerima_id[$i],
                    'created_name'       =>  Auth::getUser()->username,
                ];

                Activitys::add($requestActivity);
            }
        }

        $dtUsulan->save();

        if ($dtUsulan) {
            return  back()->with('message', 'Berhasil ' . $act . ' Usulan')->with('type', $type);
        } else {
            return back()->with('message', 'Data Gagal Diverifikasi')->with('type', 'error');
        }
    }

    public function cetakpdf(Request $request)
    {
        error_reporting(0);
        ini_set('memory_limit', '-1');

        ini_set('max_execution_time', 1200);
        $data['usulan']      = Usulan::where('usulan_id',base64_decode($request->f))->get();
        $data['penerima']    = Penerima::where('usulan_id', $data['usulan'][0]->usulan_id)->get();
        $data['jml']         = count($data['penerima']);
        $data['no']          = 0;
        $data['urut']        = 1;
        $data['desa']        = Desa::find($data['usulan'][0]->desa_id);
        $data['kec']         = Kecamatan::find($data['desa']->kecamatan_id);
        $data['nama_bidang'] = Bidang::find($data['usulan'][0]->bidang_id)->bidang_nama;
        $data['isu_nama']    = Isu::find(Kamus::find($data['usulan'][0]->kamus_id)->isu_id)->isu_nama;
        $data['kamus']       = Kamus::find($data['usulan'][0]->kamus_id);
        $data['skpd_nama']   = Skpd::where('id', Kamus::find($data['usulan'][0]->kamus_id)->skpd_id)->first();
        $pdf                 = PDF::loadview('desa.usulan.pdf', $data);
        
        // $pdf = PDF::loadview('qrCode', $data);

        $pdf->setPaper([0, 0, 609.449, 935.433], 'portrait');
        return $pdf->stream();
        // return view('desa.usulan.pdf', $data);
        // return view('qrCode', $data);
    }



    public function cetakpdfpublic(Request $request)
    {
        // echo url('/') . '/view?v=' . $request->v;
        // exit();
        error_reporting(0);
        $data['usulan']      = Usulan::where('usulan_id_qr', 'LIKE', '%/view?v=' . $request->v . '%')->first();
        $data['penerima']    = Penerima::where('usulan_id', $data['usulan']->usulan_id)->get();
        $data['jml']         = count($data['penerima']);
        $data['no']          = 0;
        $data['urut']        = 1;
        $data['desa']        = Desa::find($data['usulan']->desa_id);
        $data['kec']         = Kecamatan::find($data['desa']->kecamatan_id)->kecamatan_nama;
        $data['nama_bidang'] = Bidang::find($data['usulan']->bidang_id)->bidang_nama;
        $data['isu_nama']    = Isu::find($data['usulan']->isu_id)->isu_nama;
        $data['kamus']       = Kamus::find($data['usulan']->kamus_id);
        $data['skpd_nama']   = Skpd::where('id', Kamus::find($data['usulan']->kamus_id)->skpd_id)->first();
        // $pdf = PDF::loadview('desa.usulan.pdf', $data);
        // $pdf = PDF::loadview('qrCode', $data);
        // $pdf->setPaper([0, 0, 609.449, 935.433], 'portrait');
        // return $pdf->stream();
        return view('desa.usulan.pdf', $data);
        // return view('qrCode', $data);
    }

    public function filesaveold(Request $request)
    {

        $rules = [
            'file' => 'max:6144', // 2048 KB = 2 MB 4
        ];
        
        $messages = [
            'max' => 'Ukuran file maksimal adalah 6 MB.',
        ];
        $validator  = Validator::make($request->all(), $rules, $messages);
        if (!$validator->fails()) {
            $dtUsulan               = (!empty($request->id)) ? Usulan::find($request->id) : new Usulan;

            $getnamaUsulan = Kamus::where('kamus_id', $dtUsulan->kamus_id)->first()->kamus_nama;

            // if ($request->kondisi == 'timpa') {
            $file = $request->file('file');
            $ext_foto = $request->file->getClientOriginalExtension();
            $nameFile = md5(base64_encode($request->id).time()) . '.' . $ext_foto;
            $FileUploadPath = public_path() . '/uploads/file/';
            // Baca konten file untuk mendeteksi script injection
            $fileContent = file_get_contents($file->getRealPath());

            // Pola-pola yang dianggap berbahaya (bisa diperluas sesuai kebutuhan)
            $maliciousPatterns = [
                '/<\?php/i',           // PHP code
                '/<script>/i',         // HTML <script> tag
                '/<\/script>/i',       // HTML closing <script> tag
                '/on\w+=["\'].*?["\']/i', // Inline event handlers (e.g., onclick, onload)
                '/javascript:/i',      // JavaScript protocol
                '/eval\(/i',           // eval function in JavaScript/PHP
                '/base64_decode\(/i',  // PHP base64_decode function
                '/system\(/i',         // PHP system() function
            ];

            // Periksa apakah ada pola berbahaya dalam konten file
            foreach ($maliciousPatterns as $pattern) {

                if (preg_match($pattern, $fileContent)) {
                    $return = ['status' => 'error', 'code' => '500', 'message' => 'File mengandung konten berbahaya dan tidak dapat diunggah.'];
                    return response()->json($return);
                }

            }

            $move = $file->move($FileUploadPath, $nameFile);
            // }
            if ($move) {
                $dtUsulan->usulan_file = $nameFile;
                if(filesize($FileUploadPath.$dtUsulan->usulan_file)){
                    $sts=0;
                    if($dtUsulan->usulan_status==3 || $dtUsulan->usulan_status==4){
                        $sts=1;  
                      
                    }
                    if($dtUsulan->usulan_status==1 || $dtUsulan->usulan_status==2){
                        $sts=0;
                        $dtUsulan->usulan_catatan_kec = $dtUsulan->usulan_catatan_kec .'<br> File Diunggah Ulang pada '.date('d-m-Y H:i:s');
                    }
                    $dtUsulan->usulan_status = $sts;
                }
                $dtUsulan->save();
            }
            $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
            $requestActivity = [
                'action_type'   =>  $act . ' data',
                'message'       =>  $act . ' Data File Usulan ' .  $getnamaUsulan,
                'created_name'       =>  Auth::getUser()->username,
            ];
            Activitys::add($requestActivity);


            if ($dtUsulan) {
                $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
            } else {
                $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
            }

            return response()->json($return);
        } else {

            return $validator->messages();
        }
    }

    public function filesave(Request $request)
    {
        $rules = [
            'file' => 'max:6144', // 2048 KB = 2 MB 4
        ];
        
        $messages = [
            'max' => 'Ukuran file maksimal adalah 6 MB.',
        ];

        $validator  = Validator::make($request->all(), $rules, $messages);
        
        if (!$validator->fails()) {
            $dtUsulan = (!empty($request->id)) ? Usulan::find($request->id) : new Usulan;

            // Pastikan data ditemukan sebelum akses properti (Prevent Crash jika ID salah)
            if (!$dtUsulan) {
                return response()->json(['status' => 'error', 'code' => '404', 'message' => 'Data Usulan tidak ditemukan.']);
            }

            // Cek Kamus (Optional: Tambahkan handling jika kamus_id null pada data baru)
            $kamus = Kamus::where('kamus_id', $dtUsulan->kamus_id)->first();
            $getnamaUsulan = $kamus ? $kamus->kamus_nama : 'Usulan Baru';

            // Ambil file dari request
            $file = $request->file('file');
            
            // PERBAIKAN 1: Gunakan variabel $file yang konsisten, bukan $request->file
            $ext_foto = $file->getClientOriginalExtension();
            
            $nameFile = md5(base64_encode($request->id).time()) . '.' . $ext_foto;
            $FileUploadPath = public_path() . '/uploads/file/';
            
            // Baca konten file untuk mendeteksi script injection
            $fileContent = file_get_contents($file->getRealPath());

            // Pola-pola yang dianggap berbahaya
            $maliciousPatterns = [
                '/<\?php/i',           // PHP code
                '/<script>/i',         // HTML <script> tag
                '/<\/script>/i',       // HTML closing <script> tag
                '/on\w+=["\'].*?["\']/i', // Inline event handlers
                '/javascript:/i',      // JavaScript protocol
                '/eval\(/i',           // eval function
                '/base64_decode\(/i',  // PHP base64_decode
                '/system\(/i',         // PHP system()
            ];

            foreach ($maliciousPatterns as $pattern) {
                if (preg_match($pattern, $fileContent)) {
                    $return = ['status' => 'error', 'code' => '500', 'message' => 'File mengandung konten berbahaya dan tidak dapat diunggah.'];
                    return response()->json($return);
                }
            }

            // Pindahkan file
            $move = $file->move($FileUploadPath, $nameFile);

            if ($move) {
                $dtUsulan->usulan_file = $nameFile;
                
                // PERBAIKAN 2: Bersihkan cache status file agar filesize akurat membaca file baru
                clearstatcache();
                
                $fullPath = $FileUploadPath . $nameFile;

                // PERBAIKAN 3: Cek existence dulu baru filesize agar lebih robust
                if (file_exists($fullPath) && filesize($fullPath) > 0) {
                    $sts = 0;
                    if ($dtUsulan->usulan_status == 3 || $dtUsulan->usulan_status == 4) {
                        $sts = 1;      
                    }
                    if ($dtUsulan->usulan_status == 1 || $dtUsulan->usulan_status == 2) {
                        $sts = 0;
                        $dtUsulan->usulan_catatan_kec = $dtUsulan->usulan_catatan_kec .'<br> File Diunggah Ulang pada '.date('d-m-Y H:i:s');
                    }
                    $dtUsulan->usulan_status = $sts;
                }
                
                $dtUsulan->save();
            }

            $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
            $requestActivity = [
                'action_type'   =>  $act . ' data',
                'message'       =>  $act . ' Data File Usulan ' .  $getnamaUsulan,
                'created_name'  =>  Auth::getUser()->username,
            ];
            Activitys::add($requestActivity);

            if ($dtUsulan) {
                $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
            } else {
                $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
            }

            return response()->json($return);
            
        } else {
            return $validator->messages();
        }
    }


    public function filesaveba(Request $request)
    {

        $rules = array();

        $messages = array(
            'required'  => 'Kolom Harus Diisi',
        );
        $validator  = Validator::make($request->all(), $rules, $messages);
        if (!$validator->fails()) {
            $dtKamus               = (!empty($request->id)) ? Kamus::find($request->id) : new Kamus;

            $getnamaUsulan = Kamus::where('kamus_id', $dtKamus->kamus_id)->first()->kamus_nama;

            // if ($request->kondisi == 'timpa') {
            $file = $request->file('file');
            $ext_foto = $request->file->getClientOriginalExtension();
            $nameFile = $request->id . '.' . $ext_foto;
            $FileUploadPath = public_path() . '/uploads/ba/';
            $move = $file->move($FileUploadPath, $nameFile);
            // }
            if ($move) {
                $dtKamus->file_ba = $nameFile;


                $dtKamus->save();
            }
            $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
            $requestActivity = [
                'action_type'   =>  $act . ' data',
                'message'       =>  $act . ' Data File Berita Acara ' .  $getnamaUsulan,
                'created_name'       =>  Auth::getUser()->username,
            ];
            Activitys::add($requestActivity);


            if ($dtKamus) {
                $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
            } else {
                $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
            }

            return response()->json($return);
        } else {

            return $validator->messages();
        }
    }


    public function deleteUsulan(Request $request)
    {

        $dtUsulan            =  (!empty($request->id)) ? Usulan::find($request->id) : new Usulan;
        $dtUsulan->usulan_deleted   = '1';
        $dtUsulan->usulan_catatan_bidang = 'Dihapus ' . Auth::getUser()->username;
        $dtUsulan->usulan_alasan        = $request->alasan;
        $dtUsulan->save();
        if ($dtUsulan) {

            $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Dihapus !!'];
        } else {
            $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Dihapus !!'];
        }
        return $return;
    }

    public function verifikasiuser(Request $request)
    {
        $dtPenerima = Penerima::find($request->id);
        $dtPenerima->usulan_status = $request->sts;
        $dtPenerima->save();

        $dtUsulan = Usulan::find($dtPenerima->usulan_id);
        $getUsulanid = Penerima::where('penerima_id', $request->id)->first();
        $getRabUsulan = Usulan::where('usulan_id', $getUsulanid->usulan_id)->first()->subtotal;


        if ($request->sts == 2 || $request->sts == 4 || $request->sts == 6) {
            $dtUsulan->subtotal = $getRabUsulan -  $getUsulanid->penerima_rab;

            $act = $getUsulanid->penerima_nama . ' ditolak oleh ' . Auth::getUser()->username;
        } else {
            $dtUsulan->subtotal = $getRabUsulan +  $getUsulanid->penerima_rab;
            $act = $getUsulanid->penerima_nama . ' diterima oleh ' . Auth::getUser()->username;
        }

        $dtUsulan->save();


        $requestActivity = [
            'action_type'   =>  'verifikasi' . ' data',
            'message'       =>  $act,
            'created_name'       =>  Auth::getUser()->username,
        ];
        Activitys::add($requestActivity);

        if ($dtPenerima) {
            return json_encode(['sts' => 'success', 'total' => number_format($dtUsulan->subtotal, 0, ',', '.')]);
        } else {
            return json_encode(['sts' => 'error']);
        }
    }

    function genqr(Request $request) {
        $usulan = Usulan::find($request->id);
        if($usulan->usulan_qr=="src"){
            $usulan->usulan_qr = $request->usulan_qr;
            $usulan->save();
        }
        if ($usulan) {
            return json_encode(['sts' => 'success']);
        } else {
            return json_encode(['sts' => 'error']);
        }
    }
}
