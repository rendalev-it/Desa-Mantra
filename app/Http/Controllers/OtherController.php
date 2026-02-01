<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Users;
use App\Models\Bidang;
use App\Models\Desa;
use App\Models\DesaPengecualian;
use App\Models\Isu;
use App\Models\Kamus;
use App\Models\Kesenian;
use App\Models\Penerima;
use App\Models\Skpd;
use App\Models\TahunAktif;
use App\Models\Usulan;
use Auth, Validator, DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;


class OtherController extends Controller
{
  public function getEmail(Request $request)
  {
    if (!empty($request->id)) {
      $data = Users::where('email', $request->email)->where('id', '!=', $request->id)->first();
    } else {
      $data = Users::where('email', $request->email)->first();
    }
    if (!empty($data)) {
      $return =  ['status' => 'success', 'code' => '200', 'message' => 'Data ditemukan !!', 'row' => $data];
    } else {
      $return =  ['status' => 'error', 'code' => '404', 'message' => 'Data tidak ditemukan !!', 'row' => ''];
    }
    return response()->json($return);
  }

  public function getBidang(Request $request)
  {
    if (!empty($request->id)) {
      $data = Bidang::where('bidang_nama', $request->bidang_nama)->where('id', '!=', $request->id)->first();
    } else {
      $data = Bidang::where('bidang_nama', $request->bidang_nama)->first();
    }
    if (!empty($data)) {
      $return =  ['status' => 'success', 'code' => '200', 'message' => 'Data ditemukan !!', 'row' => $data];
    } else {
      $return =  ['status' => 'error', 'code' => '404', 'message' => 'Data tidak ditemukan !!', 'row' => ''];
    }
    return response()->json($return);
  }


  public function getSkpd(Request $request)
  {
    if (!empty($request->id)) {
      $data = Skpd::where('skpd_nama', $request->skpd_nama)->where('id', '!=', $request->id)->first();
    } else {
      $data = Skpd::where('skpd_nama', $request->skpd_nama)->first();
    }
    if (!empty($data)) {
      $return =  ['status' => 'success', 'code' => '200', 'message' => 'Data ditemukan !!', 'row' => $data];
    } else {
      $return =  ['status' => 'error', 'code' => '404', 'message' => 'Data tidak ditemukan !!', 'row' => ''];
    }
    return response()->json($return);
  }


  public function getIsu(Request $request)
  {
    if (!empty($request->id)) {
      $data = Isu::where('isu_nama', $request->isu_nama)->where('id', '!=', $request->id)->first();
    } else {
      $data = Isu::where('isu_nama', $request->isu_nama)->first();
    }
    if (!empty($data)) {
      $return =  ['status' => 'success', 'code' => '200', 'message' => 'Data ditemukan !!', 'row' => $data];
    } else {
      $return =  ['status' => 'error', 'code' => '404', 'message' => 'Data tidak ditemukan !!', 'row' => ''];
    }
    return response()->json($return);
  }

  public function getAllIsu(Request $request)
  {
    $tahunAktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
    if (!empty($request->bidang_id)) {
      $data = Isu::where('bidang_id', $request->bidang_id)->where('isu_tahun', $tahunAktif)->get();
    }
    if (!empty($data)) {
      $return =  ['status' => 'success', 'code' => '200', 'message' => 'Data ditemukan !!', 'data' => $data];
    } else {
      $return =  ['status' => 'error', 'code' => '404', 'message' => 'Data tidak ditemukan !!', 'data' => ''];
    }
    return response()->json($return);
  }


  public function getListIsu(Request $request)
  {
    // error_reporting(0);
    // ROLES INI BERLAKU HARUS ADA YANG WAJIB MINIMAL 1 USULAN
    $tahunAktif = TahunAktif::where('is_aktif', '1')->first()->tahun;




    $kamuswajibArr = [];
    $isuwajibArr = [];
    $wajib = DesaPengecualian::where('is_wajib', 1)->where('desa_id', Auth::getUser()->desa_id)->where('tahun', $tahunAktif)->get();
    foreach ($wajib as $w) {
      $kamuswajibArr[] = [$w->kamus_id];
      $isuwajibArr[] = [$w->isu_id];
    }
    $cekWajib = Usulan::where('usulan_deleted', '0')->whereIn('kamus_id', $kamuswajibArr)->where('usulan_tahun', $tahunAktif)->where('user_created', Auth::getUser()->id)->get();
    // cek apakah kamus sudah terpenuhi

    if (count($kamuswajibArr) == count($cekWajib)) {
      //jika sudah terpenuhi maka eksekusi ini...
      $isu = Isu::whereNotIn('isu_id', $isuwajibArr)->where('isu_tahun', $tahunAktif)->get();
      foreach ($isu as $isu_) {

        // jika terdapat di array ini berarti boleh ambil lagi

        $getKamusTerambil = Usulan::wherenotin('kamus_id', [0])->where('usulan_deleted', '0')->where('desa_id', Auth::getUser()->desa_id)->where('usulan_tahun', $tahunAktif)->get();
        $idKamusTerambilArr = [];
        foreach ($getKamusTerambil as $gk) {
          $idKamusTerambilArr[] = [$gk->kamus_id];
        }

        $wajib = DesaPengecualian::where('is_wajib', 1)->where('isu_id', $isu_->isu_id)->where('desa_id', Auth::getUser()->desa_id)->where('tahun', $tahunAktif)->get();
        $kamusWajibArr = [];
        foreach ($wajib as $w) {
          $kamusWajibArr[] = [$w->kamus_id];
        }

        $tidakboleh = DesaPengecualian::where('is_tidak_boleh', 1)->where('isu_id', $isu_->isu_id)->where('desa_id', Auth::getUser()->desa_id)->where('tahun', $tahunAktif)->get();
        $kamusTidakBolehArr = [];
        foreach ($tidakboleh as $w) {
          $kamusTidakBolehArr = [$w->kamus_id];
        }

        if (!empty($isu_->isu_id)) {
          $dataCek = [];
          $getkam = Kamus::whereNotIn('kamus_id', $idKamusTerambilArr)->whereIn('kamus_id', $kamusWajibArr)->where('isu_id', $isu_->isu_id)->get();
          foreach ($getkam as $gk) {
            $dataCek[] = [
              'kamus_id' => $gk->kamus_id,
              'kamus_nama' => $gk->kamus_nama,
              'kamus_harga' => $gk->kamus_harga,
              'kamus_satuan' => $gk->kamus_satuan,
            ];
          }

          // jika rules yang pertama sudah terpenuhi
          if (count($dataCek) == 0) {
            $getkam = Kamus::whereNotIn('kamus_id', $kamusTidakBolehArr)
              ->whereNotIn('kamus_id', $idKamusTerambilArr)
              ->where('isu_id', $isu_->isu_id)->get();

            foreach ($getkam as $gk) {
              $dataCek[] = [
                'kamus_id' => $gk->kamus_id,
                'kamus_nama' => $gk->kamus_nama,
                'kamus_harga' => $gk->kamus_harga,
                'kamus_satuan' => $gk->kamus_satuan,
              ];
            }
          }
        }




        if (count($dataCek) != 0) {
          $data[] = [
            'isu_id' => $isu_->isu_id,
            'isu_nama' => $isu_->isu_nama,
            'bidang_id' => $isu_->bidang_id,
            'is_wajib' => 0,
          ];
        }
      }
    } else {
      // mencari isu yang wajib
      $isu = Isu::whereIn('isu_id', $isuwajibArr)->get();
      foreach ($isu as $isu_) {
          $data[] = [
            'isu_id' => $isu_->isu_id,
            'isu_nama' => $isu_->isu_nama,
            'bidang_id' => $isu_->bidang_id,
            'is_wajib' => 1,
          ];
      }
    }



    if (!empty($data)) {
      $return =  ['status' => 'success', 'code' => '200', 'message' => 'Data ditemukan !!', 'data' => $data];
    } else {
      $return =  ['status' => 'error', 'code' => '404', 'message' => 'Data tidak ditemukan !!', 'data' => ''];
    }
    return response()->json($return);
  }


  public function getListKamus(Request $request)
  {

    $tahunAktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
    // jika terdapat di array ini berarti boleh ambil lagi
    $getKamusTerambil = Usulan::wherenotin('kamus_id', [0])->where('usulan_deleted', '0')->where('desa_id', Auth::getUser()->desa_id)->where('usulan_tahun', $tahunAktif)->get();
    $idKamusTerambilArr = [];
    foreach ($getKamusTerambil as $gk) {
      $idKamusTerambilArr[] = [$gk->kamus_id];
    }

    $wajib = DesaPengecualian::where('is_wajib', 1)->where('isu_id', $request->isu_id)->where('desa_id', Auth::getUser()->desa_id)->where('tahun', $tahunAktif)->get();
    $kamusWajibArr = [];
    foreach ($wajib as $w) {
      $kamusWajibArr[] = [$w->kamus_id];
    }

    $tidakboleh = DesaPengecualian::where('is_tidak_boleh', 1)->where('isu_id', $request->isu_id)->where('desa_id', Auth::getUser()->desa_id)->where('tahun', $tahunAktif)->get();
    $kamusTidakBolehArr = [];
    foreach ($tidakboleh as $w) {
      $kamusTidakBolehArr[] = [$w->kamus_id];
    }

    if (!empty($request->isu_id)) {
      $data = [];
      $getkam = Kamus::whereNotIn('kamus_id', $idKamusTerambilArr)->whereIn('kamus_id', $kamusWajibArr)->where('isu_id', $request->isu_id)->get();
      foreach ($getkam as $gk) {
        $data[] = [
          'kamus_id' => $gk->kamus_id,
          'kamus_nama' => $gk->kamus_nama,
          'kamus_harga' => $gk->kamus_harga,
          'kamus_satuan' => $gk->kamus_satuan,
        ];
      }

      // jika rules yang pertama sudah terpenuhi
      if (count($data) == 0) {
        $getkam = Kamus::whereNotIn('kamus_id', $kamusTidakBolehArr)
          ->whereNotIn('kamus_id', $idKamusTerambilArr)
          ->where('isu_id', $request->isu_id)->get();

        foreach ($getkam as $gk) {
          $data[] = [
            'kamus_id' => $gk->kamus_id,
            'kamus_nama' => $gk->kamus_nama,
            'kamus_harga' => $gk->kamus_harga,
            'kamus_satuan' => $gk->kamus_satuan,
          ];
        }
      }
    }
    if (!empty($data)) {
      $return =  ['status' => 'success', 'code' => '200', 'message' => 'Data ditemukan !!', 'data' => $data];
    } else {
      $return =  ['status' => 'error', 'code' => '404', 'message' => 'Data tidak ditemukan !!', 'data' => ''];
    }
    return response()->json($return);
  }

  public function getDetailKamus(Request $request)
  {

    $tahunAktif = TahunAktif::where('is_aktif', '1')->first()->tahun;

    if (!empty($request->kamus_id)) {
      $data = Kamus::where('kamus_id', $request->kamus_id)->where('kamus_tahun', $tahunAktif)->get();
    }
    if (!empty($data)) {
      $return =  ['status' => 'success', 'code' => '200', 'message' => 'Data ditemukan !!', 'data' => $data];
    } else {
      $return =  ['status' => 'error', 'code' => '404', 'message' => 'Data tidak ditemukan !!', 'data' => ''];
    }
    return response()->json($return);
  }

  public function getUsername(Request $request)
  {
    if (!empty($request->id)) {
      $data = Users::where('username', $request->username)->where('id', '!=', $request->id)->first();
    } else {
      $data = Users::where('username', $request->username)->first();
    }
    if (!empty($data)) {
      $return =  ['status' => 'success', 'code' => '200', 'message' => 'Data ditemukan !!', 'row' => $data];
    } else {
      $return =  ['status' => 'error', 'code' => '404', 'message' => 'Data tidak ditemukan !!', 'row' => ''];
    }
    return response()->json($return);
  }


  public function getdesa(Request $request)
  {
    if (!empty($request->kecamatan_id)) {
      $data = Desa::where('kecamatan_id', $request->kecamatan_id)->orderby('desa_nama', 'asc')->get();
    }
    if (!empty($data)) {
      $return =  ['status' => 'success', 'code' => '200', 'message' => 'Data ditemukan !!', 'data' => $data];
    } else {
      $return =  ['status' => 'error', 'code' => '404', 'message' => 'Data tidak ditemukan !!', 'data' => ''];
    }
    return response()->json($return);
  }

  public function getkamus(Request $request)
  {
    if (!empty($request->isu_id)) {
      $data = Kamus::where('isu_id', $request->isu_id)->get();
    }
    if (!empty($data)) {
      $return =  ['status' => 'success', 'code' => '200', 'message' => 'Data ditemukan !!', 'data' => $data];
    } else {
      $return =  ['status' => 'error', 'code' => '404', 'message' => 'Data tidak ditemukan !!', 'data' => ''];
    }
    return response()->json($return);
  }


  public function getpenerimausulan(Request $request)
  {
    if (!empty($request->usulan_id)) {
      $data = Penerima::where('usulan_id', $request->usulan_id)->get();
    }
    if (!empty($data)) {
      $return =  ['status' => 'success', 'code' => '200', 'message' => 'Data ditemukan !!', 'data' => $data];
    } else {
      $return =  ['status' => 'error', 'code' => '404', 'message' => 'Data tidak ditemukan !!', 'data' => ''];
    }
    return response()->json($return);
  }


  public function getdtks(Request $request)
  {
    $return = '0';
    if (!empty($request->nik)) {
      $tahunAktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
      $data = DB::table('reff_dtks')->where('dtks_nik', $request->nik)->where('keterangan', $tahunAktif)->first();
      if ($data) {
        $return = $data->dtks_nama . '&' . $data->dtks_nik . '&' . $data->alamat;
      }
    }

    echo $return;
  }

  public function testing(Request $request)
  {
    $data['data'] = Users::select('level_user')->distinct()->get();
    return view('testing', $data);
  }

  public function gantiTahunSession(Request $request)
  {
    $tahun = $request->tahun;
    Session::put('TahunAktif', $tahun);
    return Redirect::back()->withErrors(['msg', 'The Message']);
  }

  public function getCekJitut(Request $request)
  {
    if ($request->kamus_id == 25 || $request->kamus_id == 26) {
      $data = Usulan::whereIn('kamus_id', [25, 26])->where('usulan_deleted', 0)->where('desa_id', Auth::getUser()->desa_id)->count();
    } else {
      $data = null;
    }
    if (!empty($data)) {
      $return =  ['status' => 'success', 'code' => '200', 'message' => 'found', 'data' => $data];
    } else {
      $return =  ['status' => 'error', 'code' => '404', 'message' => 'notfound', 'data' => ''];
    }
    return response()->json($return);
  }

  public function getCekKesenian(Request $request)
  {
    // $tahunAktif = TahunAktif::where('is_aktif', '1')->first()->tahun;

    $data = Kesenian::where('no_induk', $request->no_reg)->first();
    if (!empty($data)) {
      $return['data'] =  $data;
    } else {
      $return['data'] =  null;
    }
    return response()->json($return);
  }

  function getRT(Request $request){
    $return['data'] = DB::table("ref_desa_mantra_2027")->where("desa_id",Auth::getUser()->desa_id)->first();
    return response()->json($return);
  }
}
