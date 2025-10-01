<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Http\Libraries\Datagrid;
use Auth;

class Kamus extends Model
{
  use Notifiable;
  protected $table = 'reff_kamus';
  protected $fillable = [
    'kamus_id', 'kamus_nama', 'kamus_tahun', 'bidang_id', 'kamus_kunci', 'kamus_harga', 'kamus_satuan', 'kamus_batasan_jumlah', 'kamus_keterangan', 'isu_wajib',
  ];

  protected $primaryKey = 'kamus_id';
  public $timestamps = false;

  public function creator()
  {
    return $this->belongsTo('App\Models\Users', 'creator_id');
  }

  public static function getJson($input)
  {
    $table  = "reff_kamus";
    $select = "reff_kamus.*,bidang_nama,skpd_nama,isu_nama,bkk";

    $replace_field  = [
      // ['old_name' => '', 'new_name' => ''],
    ];

    $param = [
      'input'         => $input->all(),
      'select'        => $select,
      'table'         => $table,
      'replace_field' => $replace_field
    ];
    $datagrid = new Datagrid;
    $data = $datagrid->datagrid_query($param, function ($data) {
      if (Auth::getUser()->level_user == 1) {
        return $data->join('reff_isu', 'reff_isu.isu_id', '=', 'reff_kamus.isu_id')
          ->join('reff_bidang', 'reff_bidang.id', '=', 'reff_isu.bidang_id')
          ->join('reff_skpd', 'reff_skpd.id', '=', 'reff_kamus.skpd_id');
      } else {
        $tahunAktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
        return $data->join('reff_isu', 'reff_isu.isu_id', '=', 'reff_kamus.isu_id')
          ->join('reff_bidang', 'reff_bidang.id', '=', 'reff_isu.bidang_id')
          ->join('reff_skpd', 'reff_skpd.id', '=', 'reff_kamus.skpd_id')
          ->where('kamus_tahun',  $tahunAktif);
      }
    });
    return $data;
  }

  public static function datagridba($input)
  {
    $table  = "reff_kamus";
    $select = "reff_kamus.*,bidang_nama,skpd_nama,isu_nama";

    $replace_field  = [
      // ['old_name' => '', 'new_name' => ''],
    ];

    $param = [
      'input'         => $input->all(),
      'select'        => $select,
      'table'         => $table,
      'replace_field' => $replace_field
    ];
    $datagrid = new Datagrid;
    $data = $datagrid->datagrid_query($param, function ($data) {

      $tahunAktif = TahunAktif::where('is_aktif', '1')->first()->tahun;

      $data->join('reff_isu', 'reff_isu.isu_id', '=', 'reff_kamus.isu_id')
        ->join('reff_bidang', 'reff_bidang.id', '=', 'reff_isu.bidang_id')
        ->join('reff_skpd', 'reff_skpd.id', '=', 'reff_kamus.skpd_id');
      if (Auth::getUser()->level_user == 4) {
        $data->where('skpd_id', Auth::getUser()->skpd_id);
      } elseif (Auth::getUser()->level_user == 3) {
        $data->where('bidang_id', Auth::getUser()->bidang_id);
      }
      return $data->where('kamus_tahun',  $tahunAktif);
    });
    return $data;
  }

  // +++++++++++++++++++++++++++++++++++ RELATION +++++++++++++++++++++++++++++++++++++++++++++++++++++

  public function isu()
  {
    return $this->belongsTo('App\Models\Isu', 'isu_id');
  }

  public function usulan()
  {
    return $this->hasMany('App\Models\Usulan', 'kamus_id');
  }

  public function skpd()
  {
    return $this->belongsTo('App\Models\Skpd', 'skpd_id');
  }
}
