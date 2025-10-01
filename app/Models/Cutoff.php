<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Http\Libraries\Datagrid;
use Auth, DB;

class Cutoff extends Authenticatable
{
  use Notifiable;
  protected $table = 'cutoff';
  protected $fillable = [
    'id', 'tahapan', 'is_aktif'
  ];

  protected $primaryKey = 'id';
  public $timestamps = false;

  public static function getJson($input)
  {
    $tahunAktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
    $total = Cutoff::count();
    $cutoff = Cutoff::limit($input->offset)->offset($input->limit)->orderBy('id', 'asc')->get();
    foreach ($cutoff as $key => $value) {
      ++$key;
      $cek = DB::table('data_usulan_' . $key)->where('status_cutoff', $value->id)->where('usulan_tahun', $tahunAktif)->first();
      $is_ok = 0;
      if ($cek) {
        $is_ok = 1;
      }
      $rows[] = ['id' => $value->id, 'tahapan' => $value->tahapan, 'is_aktif' => $is_ok];
    }
    $data = ['total' => $total, 'rows' => $rows];
    return response()->json($data);
  }
}
