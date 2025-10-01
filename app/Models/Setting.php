<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Http\Libraries\Datagrid;
use Auth;

class Setting extends Authenticatable
{
  use Notifiable;
  protected $table = 'setting';
  protected $fillable = [
    'setting_id', 'setting_tahun', 'setting_batasan_pagu'
  ];

  protected $primaryKey = 'setting_id';
  public $timestamps = false;

  public function creator()
  {
    return $this->belongsTo('App\Models\Users', 'creator_id');
  }

  public static function getJson($input)
  {
    $table  = "setting";
    $select = "setting.*,desa_nama,kecamatan_nama";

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
      return $data->join("reff_desa", "reff_desa.id","=","setting.desa_id")
                  ->join("reff_kecamatan", "reff_kecamatan.id","=","setting.kecamatan_id");
    });
    return $data;
  }
}
