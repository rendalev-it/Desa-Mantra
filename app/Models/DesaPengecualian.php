<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Http\Libraries\Datagrid;
use Auth;

class DesaPengecualian extends Authenticatable
{
  use Notifiable;
  protected $table = 'desa_pengecualian';
  protected $fillable = [
    'desa_pengecualian_id', 'desa_id', 'kecamatan_id', 'tahun', 'kamus_id', 'pengecualian_jumlah_min', 'pengecualian_wajib', 'pengecualian_jumlah_max'
  ];

  protected $primaryKey = 'desa_pengecualian_id';
  public $timestamps = false;



  public static function getJson($input)
  {
    $table  = "desa_pengecualian";
    $select = "desa_pengecualian.*,kamus_nama,desa_nama,kecamatan_nama";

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
      $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;

      return $data->join('reff_desa', 'reff_desa.id', '=', 'desa_pengecualian.desa_id')
        ->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'desa_pengecualian.kecamatan_id')
        ->join('reff_kamus', 'reff_kamus.kamus_id', '=', 'desa_pengecualian.kamus_id')
        ->where('tahun', $tahunaktif);
    });
    return $data;
  }
}
