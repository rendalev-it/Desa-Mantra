<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use Illuminate\Http\Request;
use App\Models\TahunAktif;
use Auth, Redirect, Validator, DB;
use Jurosh\PDFMerge\PDFMerger;

class DashboardController extends Controller
{
    private $title = "Halaman Utama";
    private $menuActive = "dashboard";
    private $submnActive = "dashboard";

    public function main(Request $request)
    {
        $this->data['title'] = $this->title;
        $this->data['mn_active'] = $this->menuActive;
        $data['mn_active'] = $this->menuActive;
        $this->data['submn_active'] = $this->submnActive;
        $this->data['smallTitle'] = "";
        $data['tahunaktif'] =   TahunAktif::where('is_aktif', '1')->first()->tahun;
        if (Auth::getUser()->level_user == 6) {
            return view('desa.dashboard.main', $data)->with('data', $this->data);
        } elseif (Auth::getUser()->level_user == 5) {

            $data['kecamatan'] = Kecamatan::where("id", Auth::getUser()->kecamatan_id)->first()->kecamatan_nama;
            return view('kecamatan.dashboard.main', $data)->with('data', $this->data);
        } else {
            $data['kecamatan'] = Kecamatan::orderby('kecamatan_nama', 'asc')->get();
            return view('operator.dashboard.main', $data)->with('data', $this->data);
        }
       
    }
}
