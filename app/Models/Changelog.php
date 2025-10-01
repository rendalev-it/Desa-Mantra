<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use App\Http\Libraries\Datagrid;
use Auth;

class Changelog extends Model
{
  use Notifiable;
  protected $table = 'changelog';
  // protected $fillable = [
  //   'id', 'bidang_nama',
  // ];
  protected $primaryKey = 'id';
  public $timestamps = true;

  public static function getJson($input)
  {
    $table  = "changelog";
    $select = "changelog.*";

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
