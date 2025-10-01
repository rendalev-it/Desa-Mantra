<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Http\Libraries\Datagrid;
use Auth;

class Users extends Authenticatable
{
  use Notifiable;

  protected $table = 'data_users';
  protected $fillable = [
    'id', 'username', 'email', 'password', 'nama', 'level_user', 'is_banned',  'creator_id', 'last_login', 'remember_token', 'created_at', 'updated_at',
  ];
  protected $primaryKey = 'id';
  protected $hidden = [
    'password', 'remember_token',
  ];

  public function creator()
  {
    return $this->belongsTo('App\Models\Users', 'creator_id');
  }

  public static function getUserAdmin($input)
  {
    $table  = "data_users";
    $select = "data_users.*";

    $replace_field  = [];

    $param = [
      'input'         => $input->all(),
      'select'        => $select,
      'table'         => $table,
      'replace_field' => $replace_field
    ];
    $datagrid = new Datagrid;
    $data = $datagrid->datagrid_query($param, function ($data) {
      return $data->where('level_user', '1');
    });
    return $data;
  }


  public static function getUserOperator($input)
  {
    $table  = "data_users";
    $select = "data_users.*";

    $replace_field  = [];

    $param = [
      'input'         => $input->all(),
      'select'        => $select,
      'table'         => $table,
      'replace_field' => $replace_field
    ];
    $datagrid = new Datagrid;
    $data = $datagrid->datagrid_query($param, function ($data) {
      return $data->where('level_user', '2');
    });
    return $data;
  }


  public static function getUserBidang($input)
  {
    $table  = "data_users";
    $select = "data_users.*,reff_bidang.bidang_nama";

    $replace_field  = [];

    $param = [
      'input'         => $input->all(),
      'select'        => $select,
      'table'         => $table,
      'replace_field' => $replace_field
    ];
    $datagrid = new Datagrid;
    $data = $datagrid->datagrid_query($param, function ($data) {
      return $data->join('reff_bidang', 'reff_bidang.id', '=', 'data_users.bidang_id')
        ->where('level_user', '3');
    });
    return $data;
  }


  public static function getUserSkpd($input)
  {
    $table  = "data_users";
    $select = "data_users.*,reff_skpd.skpd_nama";

    $replace_field  = [];

    $param = [
      'input'         => $input->all(),
      'select'        => $select,
      'table'         => $table,
      'replace_field' => $replace_field
    ];
    $datagrid = new Datagrid;
    $data = $datagrid->datagrid_query($param, function ($data) {
      return $data->join('reff_skpd', 'reff_skpd.id', '=', 'data_users.skpd_id')
        ->where('level_user', '4');
    });
    return $data;
  }

  public static function getUserKecamatan($input)
  {
    $table  = "data_users";
    $select = "data_users.*,reff_kecamatan.kecamatan_nama";

    $replace_field  = [];

    $param = [
      'input'         => $input->all(),
      'select'        => $select,
      'table'         => $table,
      'replace_field' => $replace_field
    ];
    $datagrid = new Datagrid;
    $data = $datagrid->datagrid_query($param, function ($data) {
      return $data->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'data_users.kecamatan_id')
        ->where('level_user', '5');
    });
    return $data;
  }

  public static function getUserDesa($input)
  {
    $table  = "data_users";
    $select = "data_users.*,reff_desa.desa_nama,reff_kecamatan.kecamatan_nama";

    $replace_field  = [];

    $param = [
      'input'         => $input->all(),
      'select'        => $select,
      'table'         => $table,
      'replace_field' => $replace_field
    ];
    $datagrid = new Datagrid;
    $data = $datagrid->datagrid_query($param, function ($data) {
      return $data->join('reff_desa', 'reff_desa.id', '=', 'data_users.desa_id')
        ->join('reff_kecamatan', 'reff_kecamatan.id', 'reff_desa.kecamatan_id')
        ->where('level_user', '6');
    });
    return $data;
  }



  public static function getRUserHibah($input)
  {
    $table  = "data_users";
    $select = "data_users.*,reff_desa.desa_nama";

    $replace_field  = [];

    $param = [
      'input'         => $input->all(),
      'select'        => $select,
      'table'         => $table,
      'replace_field' => $replace_field
    ];
    $datagrid = new Datagrid;
    $data = $datagrid->datagrid_query($param, function ($data) {
      return $data->join('reff_desa', 'reff_desa.id', '=', 'data_users.desa_id')
        ->where('level_user', '6');
    });
    return $data;
  }

  public static function getUserHibah($input)
  {
    $table  = "data_users";
    $select = "data_users.*";

    $replace_field  = [];

    $param = [
      'input'         => $input->all(),
      'select'        => $select,
      'table'         => $table,
      'replace_field' => $replace_field
    ];
    $datagrid = new Datagrid;
    $data = $datagrid->datagrid_query($param, function ($data) {
      return $data->where('level_user', '99');
    });
    return $data;
  }
}
