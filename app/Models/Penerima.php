<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Http\Libraries\Datagrid;
use Auth;

class Penerima extends Authenticatable
{
  use Notifiable;
  protected $table = 'data_penerima';
  // protected $fillable = [
  //   'tahapan_id', 'tgl_awal', 'tgl_akhir', 'tahun', 'menu', 'ket', 'kecamatan_id', 'status',
  // ];
  protected $guarded = [];

  protected $primaryKey = 'penerima_id';
  public $timestamps = true;

  public static function getJson($input)
  {
    $table  = "data_penerima";
    $select = "data_penerima.*";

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
      return $data;
    });
    return $data;
  }
}
