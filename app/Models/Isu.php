<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Http\Libraries\Datagrid;
use Auth, DB;

class Isu extends Authenticatable
{
  use Notifiable;
  protected $table = 'reff_isu';
  protected $fillable = [
    'isu_id', 'isu_nama', 'isu_tahun', 'bidang_id', 'isu_kunci', 'isu_wajib',
  ];

  protected $primaryKey = 'isu_id';
  public $timestamps = false;

  public function creator()
  {
    return $this->belongsTo('App\Models\Users', 'creator_id');
  }

  public static function getJson($input)
  {
    $table  = "reff_isu";
    $select = "reff_isu.*,bidang_nama";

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
      return $data->join('reff_bidang', 'reff_bidang.id', '=', 'reff_isu.bidang_id');
    });
    return $data;
  }

  public static function getMappingJson($input)
  {

    $tahunAktif = TahunAktif::where('is_aktif', '1')->first()->tahun;

    // $getUsulan = Usulan::selectRaw('isu_nama, (SUM(subtotal)::numeric)::text as anggaran, reff_isu.siskeudes')->join('reff_isu', 'reff_isu.isu_id', '=', 'data_usulan.isu_id')
    //   ->where('user_created', Auth::getUser()->id)
    //   ->where('usulan_tahun', $tahunAktif)
    //   ->where('usulan_deleted', 0)
    //   ->groupBy('data_usulan.isu_id', 'isu_nama', 'siskeudes')
    //   ->limit(10)
    // ->offset((int)$input->offset)
    //   ->get();
    // $total = Usulan::selectRaw('isu_nama, (SUM(subtotal)::numeric)::text as anggaran, reff_isu.siskeudes')->join('reff_isu', 'reff_isu.isu_id', '=', 'data_usulan.isu_id')
    //   ->where('user_created', Auth::getUser()->id)
    //   ->where('usulan_tahun', $tahunAktif)
    //   ->where('usulan_deleted', 0)
    //   ->groupBy('data_usulan.isu_id', 'isu_nama', 'siskeudes')
    //   ->count();

    $getUsulan = DB::select(DB::raw("select ri.isu_id,ri.isu_nama as berkadang,ri.siskeudes as siskeudes,
    sum(du.subtotal) as anggaran from data_usulan du join reff_isu ri
     on ri.isu_id=du.isu_id where   usulan_deleted='0' AND usulan_tahun='" . $tahunAktif . "' AND user_created='" . Auth::getUser()->id . "' group by ri.isu_id"));

    // dd($getUsulan);
    $rows = [];
    foreach ($getUsulan as $gu) {
      $rows[] = [
        'isu_nama' => $gu->berkadang,
        'siskeudes' => $gu->siskeudes,
        'anggaran' => number_format($gu->anggaran, 0, ',', '.')
      ];
    }
    return ['total' => count($getUsulan), 'rows' => $rows];
  }
}
