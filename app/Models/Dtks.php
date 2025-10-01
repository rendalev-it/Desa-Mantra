<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Http\Libraries\Datagrid;
use Auth;

class Dtks extends Authenticatable
{
  use Notifiable;
  protected $table = 'reff_dtks';
  // protected $fillable = [
  //   'file_id', 'tahun', 'file', 'nama_file'
  // ];

  protected $primaryKey = 'dtks_id';
  public $timestamps = false;

  public static function getJson($input)
  {
    $table  = "reff_dtks";
    $select = "reff_dtks.*";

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

      return $data->where('keterangan', $tahunAktif)->where('desa_id', Auth::getUser()->desa_id);
    });
    return $data;
  }
}
