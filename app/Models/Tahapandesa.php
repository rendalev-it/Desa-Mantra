<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Http\Libraries\Datagrid;
use Auth;

class Tahapandesa extends Authenticatable
{
  use Notifiable;
  protected $table = 'jadwal_desa';
  protected $fillable = [
    'jadwal_desa_id', 'tgl_awal', 'tgl_akhir', 'tahun', 'kecamatan_id', 'desa_id',
  ];

  protected $primaryKey = 'jadwal_desa_id';
  public $timestamps = false;

  public static function getJson($input)
  {
    $table  = "jadwal_desa";
    $select = "jadwal_desa.*,kecamatan_nama,desa_nama";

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
      return $data->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'jadwal_desa.kecamatan_id')
        ->join('reff_desa', 'reff_desa.id', '=', 'jadwal_desa.desa_id');
    });
    return $data;
  }
}
