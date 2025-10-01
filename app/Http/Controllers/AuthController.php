<?php

namespace App\Http\Controllers;

date_default_timezone_set('Asia/Jakarta');

use Illuminate\Http\Request;
use App\Models\Users;
use App\Http\Libraries\Activitys;
use App\Models\Bidang;
use App\Models\Kamus;
use App\Models\Penerima;
use App\Models\Penerimaditolak;
use App\Models\Tahapan;
use App\Models\TahunAktif;
use App\Models\Usulan;
use Auth, Redirect, Validator, DB;
use DateInterval;
use DatePeriod;
use DateTime;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{


  public function getexcel()
  {
    header("Content-Type: application/force-download");
    header("Cache-Control: no-cache, must-revalidate");
    header("content-disposition: attachment;filename=Penerima" . date('dmYHis') . ".xls");
    $penerima = Penerima::selectRaw('kecamatan_nama, desa_nama,kamus_nama,usulan_volume,sum(penerima_rab) as rab ,data_usulan.desa_id ')
      ->join('data_usulan', 'data_usulan.usulan_id', '=', 'data_penerima.usulan_id')
      ->join('data_users', 'data_users.id', '=', 'data_usulan.user_created')
      ->join('reff_desa', 'reff_desa.id', '=', 'data_users.desa_id')
      ->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'reff_desa.kecamatan_id')
      ->join('reff_kamus', 'reff_kamus.kamus_id', '=', 'data_usulan.kamus_id')
      ->where('usulan_tahun', 2021)->where('usulan_deleted', 0)
      ->where('usulan_tahun', 2021)
      ->groupby('kecamatan_nama', 'desa_nama', 'data_usulan.desa_id', 'kamus_nama', 'usulan_volume')->orderby('kecamatan_nama', 'ASC')->get();
?>


    <table width="100%" border="1">
      <tr>
        <td>NAMA KECAMATAN</td>
        <td>NAMA DESA</td>
        <td>URAIAN</td>
        <td>JUMLAH</td>
        <td>SUB TOTAL</td>
        <td>TOTAL</td>
      </tr>
      <?php
      error_reporting(0);
      $index = -1;
      foreach ($penerima as $i => $pen) {
        if ($penerima[$index]->kecamatan_nama != $pen->kecamatan_nama) {
          $nama_kecamatan = $pen->kecamatan_nama;
        } else {
          $nama_kecamatan = '';
        }
        if ($penerima[$index]->desa_nama != $pen->desa_nama) {
          $nama_desa = $pen->desa_nama;
          $nominal = Usulan::selectRaw('sum(subtotal::numeric)::text as rab')
            ->where('usulan_tahun', 2021)
            ->where('usulan_deleted', 0)
            ->where('desa_id', $pen->desa_id)->first()->rab;
        } else {
          $nama_desa = '';
          $nominal = '';
        }
        $index++;

      ?>
        <tr>
          <td><?= $nama_kecamatan ?></td>
          <td><?= $nama_desa ?></td>
          <td><?= $pen->kamus_nama ?></td>
          <td><?= $pen->usulan_volume ?></td>
          <td><?= $pen->rab ?></td>
          <td><?= $nominal  ?></td>
        </tr>
      <?php
      }
      ?>
    </table>
<?php

  }

  public function login(Request $request)
  {


    $tahunAktif =   TahunAktif::where('is_aktif', '1')->first()->tahun;

    $this->data['title'] = 'Login';
    $this->data['next_url'] = empty($request->next_url) ? '' : $request->next_url;
    $this->data['jadwal'] = Tahapan::join('reff_kecamatan', 'reff_kecamatan.id', '=', 'tahapan.kecamatan_id')
      ->where('tahapan_jenis', 'input')->get();
    $this->data['menu'] = Bidang::get();

    $this->data['tahunAktif'] = $tahunAktif;
    return view('component.login')->with('data', $this->data);
  }




  public function doLogin(Request $request)
  {
    $request->validate([
        'username' => 'required|string', // Bisa NIK atau username
        'password' => 'required|string',
    ]);

    $cekUsername = Users::where('username', $request->username)->orwhere('nik', $request->username)->first();

    if (empty($cekUsername)) {
      $cekEmail = Users::where('email', $request->username)->first();
      if (empty($cekEmail)) {
        $return = ['status' => 'error', 'message' => 'Akun Tidak Dapat Ditemukan, Silahkan Cek Kembali Email / Username Anda !!'];
        return response()->json($return);
      } else {
        $data['email'] = strip_tags($request->username);
        $userColumn = 'email';
      }
    } else {
      $data['username'] = strip_tags($request->username);
      $userColumn = 'username';
    }
    $fieldType = is_numeric($request->username) ? 'nik' : 'username';
    $cek = Auth::attempt([$fieldType => $request->username, 'password' => strip_tags($request->password)]);

    if ($cek) {
      if (Auth::user()->is_banned == 0) {
        $user = Users::find(Auth::user()->id);
        $user->last_login = date("Y-m-d H:i:s");
        $user->save();

        $requestActivity = [
          'action_type'   => 'Login',
          'message'       => 'Melakukan Login Sistem',
        ];
        $saveActivity = Activitys::add($requestActivity);

        $return = ['status' => 'success', 'message' => 'Login Berhasil'];
      } else {
        Auth::logout();
        $return = ['status' => 'error', 'message' => 'Akun sedang di Non-Aktfikan, Silahkan menghubungin Admin untuk Aktifkan Akun !!'];
      }
    } else {
      $return = ['status' => 'error', 'message' => 'Username atau Password Salah, silahkan Coba Kembali !!'];
    }
    return response()->json($return);
  }


  public function doReset(Request $request)
  {
    $getUsers = Users::selectRaw('*,data_users.id as user_id')->join('reff_desa', 'reff_desa.id', '=', 'data_users.desa_id')->where('username', $request->username)->where('desa_telp', $request->desa_telp)->first();

    if ($getUsers) {
      $dtUser = Users::find($getUsers->user_id);
      $dtUser->password = Hash::make('desamantra');
      $dtUser->save();
      $return = ['status' => 'success', 'message' => 'desamantra'];
    } else {
      $return = ['status' => 'error', 'message' => ' Silahkan menghubungi Admin untuk Reset Akun !!'];
    }

    return $return;
  }


  public function logout(Request $request)
  {
    $requestActivity = [
      'action_type'   => 'Logout',
      'message'       => 'Keluar Dari Sistem',
    ];
    $saveActivity = Activitys::add($requestActivity);

    $logout = Auth::logout();
    return Redirect::route('login')->with('title', 'Berhasil !')->with('message', 'Anda telah logout.')->with('type', 'success');
  }

  public function bersih()
  {
    $getpenerima = Penerima::where('penerima_tahun', 2023)->whereIn('usulan_status', [8, 10])->get();
    $str = '';
    foreach ($getpenerima as $key => $value) {
      $cek = Usulan::where('usulan_id', $value->usulan_id)->where('usulan_deleted', 0)->whereIn('usulan_status', [1, 3, 5])->where('usulan_tahun', 2023)->get();
      if (count($cek)) {
        $str .= 'Nama :' . $value->penerima_nama . ' Status :' . $value->usulan_status . ' Status Usulan :' . $cek[0]->usulan_status . ' perbarui :' . $value->is_perbarui . ' <br>';

        // $dtPenerima = Penerima::find($value->penerima_id);
        // $dtPenerima->usulan_status = $cek[0]->usulan_status;
        // $dtPenerima->status_cutoff = 'diubah_operator tanggal : ' . date('Y-m-d H:i:s');
        // $dtPenerima->save();
        // dd('ok');
      }
    }
    return $str;
  }


  public function pindahtolak()
  {
    $usulan = Usulan::where('usulan_deleted', 0)->wherein('kamus_id', [8, 9])->wherein('usulan_status', [2, 4])->where('usulan_tahun', 2023)->get();

    foreach ($usulan as $u) {
      $penerima = Penerima::where('usulan_id', $u->usulan_id)->get();

      foreach ($penerima as $j => $p) {

        $arr[] = $p->penerima_nama;
        $penerimaDitolak                   = new Penerimaditolak;
        $penerimaDitolak->penerima_id      = $p->penerima_id;
        $penerimaDitolak->penerima_nama    = $p->penerima_nama;
        $penerimaDitolak->penerima_nik     = $p->penerima_nik;
        $penerimaDitolak->penerima_rab     = $p->penerima_rab;
        $penerimaDitolak->penerima_sk      = $p->penerima_sk;
        $penerimaDitolak->usulan_id        = $p->usulan_id;
        $penerimaDitolak->kamus_id         = $p->kamus_id;
        $penerimaDitolak->penerima_manfaat = $p->penerima_manfaat;
        $penerimaDitolak->penerima_ketua   = $p->penerima_ketua;
        $penerimaDitolak->penerima_volume  = $p->penerima_volume;
        $penerimaDitolak->penerima_lat     = $p->penerima_lat;
        $penerimaDitolak->penerima_long    = $p->penerima_long;
        $penerimaDitolak->penerima_lokasi  = $p->penerima_lokasi;
        $penerimaDitolak->penerima_jenis   = $p->penerima_jenis;
        $penerimaDitolak->is_dtks          = $p->is_dtks;
        $penerimaDitolak->penerima_sarpras = $p->penerima_sarpras;
        $penerimaDitolak->penerima_tahun   = $p->penerima_tahun;
        $penerimaDitolak->usulan_status    = $p->usulan_status;

        $penerimaDitolak->save();

        $pen = Penerima::find($p->penerima_id);
        $pen->usulan_status = 10;
        $pen->save();

        $j++;
      }
      $usu = Usulan::find($u->usulan_id);
      $usu->usulan_status = 10;
      $usu->save();
    }
    return $j;
    // return $arr;
  }
}
