<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Http\Libraries\Datagrid;
use Auth;

class Tahapan extends Authenticatable
{
  use Notifiable;
  protected $table = 'tahapan';
  protected $fillable = [
    'tahapan_id', 'tgl_awal', 'tgl_akhir', 'tahun', 'menu', 'ket', 'kecamatan_id', 'status',
  ];

  protected $primaryKey = 'tahapan_id';
  public $timestamps = false;

  public static function getJson($input)
  {
    $table  = "tahapan";
    $select = "tahapan.*,kecamatan_nama";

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
      return $data->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'tahapan.kecamatan_id');
    });
    return $data;
  }
}
