<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Http\Libraries\Datagrid;
use Auth;

class TahunAktif extends Authenticatable
{
  use Notifiable;
  protected $table = 'tahun_aktif';
  protected $fillable = [
    'id', 'tahun', 'is_aktif'
  ];

  protected $primaryKey = 'id';
  public $timestamps = false;

  public static function getJson($input)
  {
    $table  = "tahun_aktif";
    $select = "tahun_aktif.*";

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
