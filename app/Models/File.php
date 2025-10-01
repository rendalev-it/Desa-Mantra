<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Http\Libraries\Datagrid;
use Auth;

class File extends Authenticatable
{
  use Notifiable;
  protected $table = 'reff_file';
  protected $fillable = [
    'file_id', 'tahun', 'file', 'nama_file'
  ];

  protected $primaryKey = 'file_id';
  public $timestamps = false;

  public static function getJson($input)
  {
    $table  = "reff_file";
    $select = "reff_file.*";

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
      return $data->where('tahun', $tahunaktif)->orderBy('nama_file', 'ASC');
    });
    return $data;
  }
}
