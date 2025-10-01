<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Http\Libraries\Datagrid;
use Auth;

class Desa extends Authenticatable
{
  use Notifiable;
  protected $table = 'reff_desa';
  protected $fillable = [
    'id', 'desa_nama',
  ];
  protected $primaryKey = 'id';
  public $timestamps = false;

  public function creator()
  {
    return $this->belongsTo('App\Models\Users', 'creator_id');
  }

  public static function getJson($input)
  {
    $table  = "reff_desa";
    $select = "reff_desa.*";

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
