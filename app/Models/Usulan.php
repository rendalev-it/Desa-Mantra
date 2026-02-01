<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use App\Http\Libraries\Datagrid;
use Auth;
use Illuminate\Support\Facades\DB;

class Usulan extends Model
{
  use Notifiable;
  protected $table = 'data_usulan';
  // protected $fillable = [
  //   'tahapan_id', 'tgl_awal', 'tgl_akhir', 'tahun', 'menu', 'ket', 'kecamatan_id', 'status',
  // ];
  protected $guarded = [];
  protected $primaryKey = 'usulan_id';
  public $timestamps = false;




  public static function getJson($input)
  {


    $table  = "data_usulan";
    $select = "data_usulan.*, (data_usulan.subtotal::numeric)::text ,isu_nama,kamus_nama,
     string_agg(penerima_nama, ', ') AS nama_penerima,nama, concat(coalesce(usulan_catatan_kec2,'',usulan_catatan_kec2),' ',
      coalesce(usulan_catatan_kec,'',usulan_catatan_kec),' ', coalesce(usulan_catatan_bidang2,'',usulan_catatan_bidang2)
      ,' ', coalesce(usulan_catatan_bidang,'',usulan_catatan_bidang)
      ,' ', coalesce(usulan_catatan_opd2,'',usulan_catatan_opd2)
      ,' ', coalesce(usulan_catatan_opd,'',usulan_catatan_opd)
      ) as catatan";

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

    $data = $datagrid->datagrid_query($param, function ($data) use ($input) {

      $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
      $desa_id = Auth::getUser()->desa_id;
      $data->join('data_penerima', 'data_penerima.usulan_id', '=', 'data_usulan.usulan_id')
        ->join('data_users', 'data_users.id', '=', 'data_usulan.user_created')
        ->join('reff_kamus', 'reff_kamus.kamus_id', '=', 'data_usulan.kamus_id')
        ->join('reff_isu', 'reff_isu.isu_id', '=', 'data_usulan.isu_id')
        ->where('data_usulan.usulan_tahun', $tahunaktif)
        ->where('data_usulan.desa_id', $desa_id)
        ->where('usulan_deleted', 0);

      if ($input->sts == 0) {
        $data->where('data_usulan.usulan_status', 0);
      } elseif ($input->sts == 1) {
        $data->whereIn('data_usulan.usulan_status', [1, 3, 5]);
      } elseif ($input->sts == 2) {
        $data->whereIn('data_usulan.usulan_status', [2, 4, 6]);
      }

      return $data->groupby('data_usulan.usulan_id', 'isu_nama', 'kamus_nama', 'nama');
    });
    return $data;
  }

  public static function getdetailpenerima($input)
  {

    $select = [];
    $data1 = Penerima::where('usulan_id', app('request')->usulan_id)->get();
    $data2 = Penerima::where('usulan_id', app('request')->usulan_id)->get();
    foreach ($data1 as $value) {
      $vol = ($value->penerima_volume) ? $value->penerima_volume : 1;
      $select[] = [
        'penerima_nama' => $value->penerima_nama,
        'penerima_volume' => $vol,
        'penerima_rab' => number_format($value->penerima_rab, 0, ',', '.'),
        'penerima_lokasi' => $value->penerima_lokasi,
        'usulan_status' => $value->usulan_status,
      ];
    }
    return ['total' => count($data2), 'rows' => $select];
  }

  public static function getJsonPerKecamatan($input)
  {


    $table  = "data_usulan";
    $select = " usulan_volume,
                usulan_file,
                data_usulan.usulan_status,
                data_usulan.usulan_id, 
                data_usulan.subtotal,
                isu_nama, 
                kamus_nama,
                CASE 
                    WHEN LENGTH(string_agg(penerima_nama, ', ')) > 100 
                    THEN LEFT(string_agg(penerima_nama, ', '), 100) || '......'
                    ELSE string_agg(penerima_nama, ', ')
                END AS nama_penerima,
                nama, 
                CONCAT(
                    COALESCE(usulan_catatan_kec2, ''), ' | ',
                    COALESCE(usulan_catatan_kec, ''), ' ',
                    COALESCE(usulan_catatan_bidang2, ''), ' | ',
                    COALESCE(usulan_catatan_bidang, ''), ' | ',
                    COALESCE(usulan_catatan_opd2, ''), ' | ',
                    COALESCE(usulan_catatan_opd, '')
                ) AS catatan,
                reff_kamus.kamus_nama,
                reff_isu.bkk
            ";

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


    $data = $datagrid->datagrid_query($param, function ($data) use ($input) {

      $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
      if ($_GET['tahun']) {
        $tahunaktif = $_GET['tahun'];
      }
      $desa = DB::table('reff_desa')->where('kecamatan_id', Auth::getUser()->kecamatan_id)->get();

      foreach ($desa as $d) {
        $desa_id[] = $d->id;
      }
      $data->join('data_penerima', 'data_penerima.usulan_id', '=', 'data_usulan.usulan_id')
        ->join('data_users', 'data_users.id', '=', 'data_usulan.user_created')
        ->join('reff_kamus', 'reff_kamus.kamus_id', '=', 'data_usulan.kamus_id')
        ->join('reff_isu', 'reff_isu.isu_id', '=', 'data_usulan.isu_id')
        ->where('data_usulan.usulan_tahun', $tahunaktif)
        ->where('usulan_deleted', 0);
      if (app('request')->dsi) {
        $data->where('data_usulan.desa_id', base64_decode(app('request')->dsi));
      } else {
        $data->whereIn('data_usulan.desa_id', $desa_id);
      }

      if (app('request')->sts == 0) {
        $data->where('data_usulan.usulan_status', 0);
      } elseif (app('request')->sts == 1) {
        $data->whereIn('data_usulan.usulan_status', [1, 3, 5, 10, 12]);
      } elseif (app('request')->sts == 2) {
        $data->whereIn('data_usulan.usulan_status', [2, 4, 6]);
      } elseif (app('request')->sts == 8) {
        $data->whereIn('data_usulan.usulan_status', [8]);
      }else{
        $data->whereIn('data_usulan.usulan_status', [1,2,3,4,5,6,7,8,9,10,11,12,0,100]);
      }

      return $data->groupby('data_usulan.usulan_id', 
                    'isu_nama', 
                    'usulan_file',
                    'kamus_nama', 
                    'reff_isu.bkk',
                    'data_usulan.usulan_status',
                    'data_usulan.usulan_tahun',
                    'data_usulan.kamus_id',
                    'data_usulan.subtotal',
                    'data_usulan.usulan_volume',
                    'data_usulan.usulan_catatan_kec2',
                    'data_usulan.usulan_catatan_kec',
                    'data_usulan.usulan_catatan_bidang2',
                    'data_usulan.usulan_catatan_bidang',
                    'data_usulan.usulan_catatan_opd',
                    'data_usulan.usulan_catatan_opd2',
                    'nama')->orderBy('data_usulan.usulan_id', 'DESC');
    });


    return $data;
  }

  public static function getJsonPerKecamatanOp($input)
  {

    error_reporting(0);
    $table  = "data_usulan";
    $select = "usulan_volume,
                usulan_file,
                data_usulan.usulan_status,
                data_usulan.usulan_id, 
                data_usulan.subtotal,
                isu_nama, 
                kamus_nama,
                   CASE 
                    WHEN LENGTH(string_agg(penerima_nama, ', ')) > 100 
                    THEN LEFT(string_agg(penerima_nama, ', '), 100) || '......'
                    ELSE string_agg(penerima_nama, ', ')
                END AS nama_penerima,
                nama, 
                CONCAT(
                    COALESCE(usulan_catatan_kec2, ''), ' | ',
                    COALESCE(usulan_catatan_kec, ''), ' ',
                    COALESCE(usulan_catatan_bidang2, ''), ' | ',
                    COALESCE(usulan_catatan_bidang, ''), ' | ',
                    COALESCE(usulan_catatan_opd2, ''), ' | ',
                    COALESCE(usulan_catatan_opd, '')
                ) AS catatan,
                reff_kamus.kamus_nama,
                reff_isu.bkk";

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


    $data = $datagrid->datagrid_query($param, function ($data) use ($input) {

      $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
      if ($_GET['tahun']) {
        $tahunaktif = $_GET['tahun'];
      }
      $id_kecamatan = Auth::getUser()->kecamatan_id;
      if (app('request')->kci != 'MA==') {
        $id_kecamatan = base64_decode($_GET['kci']);
        $desa = DB::table('reff_desa')->where('kecamatan_id', $id_kecamatan)->get();
      } elseif (app('request')->kci == 'MA==') {
        $desa = DB::table('reff_desa')->get();
      }

      $desa_id[] = null;
      foreach ($desa as $d) {
        $desa_id[] = $d->id;
      }
      $data = $data->join('data_penerima', 'data_penerima.usulan_id', '=', 'data_usulan.usulan_id')
        ->join('data_users', 'data_users.id', '=', 'data_usulan.user_created')
        ->join('reff_kamus', 'reff_kamus.kamus_id', '=', 'data_usulan.kamus_id')
        ->join('reff_isu', 'reff_isu.isu_id', '=', 'data_usulan.isu_id')
        ->where('data_usulan.usulan_tahun', $tahunaktif)
        ->where('usulan_deleted', 0);
      if (app('request')->dsi != 'MA==') {
        $data->where('data_usulan.desa_id', base64_decode(app('request')->dsi));
      } else {
        $data->whereIn('data_usulan.desa_id', $desa_id);
      }

      if (app('request')->sts == 0) {
        $data->where('data_usulan.usulan_status', 0);
      } elseif (app('request')->sts == 1) {
        $data->whereIn('data_usulan.usulan_status', [1, 3, 5]);
      } elseif (app('request')->sts == 2) {
        $data->whereIn('data_usulan.usulan_status', [2, 4, 6]);
      } elseif (app('request')->sts == 12) {
        $data->whereIn('data_usulan.usulan_status', [8, 10, 12]);
      }

      return  $data->groupby('data_usulan.usulan_id', 
      'isu_nama', 
      'usulan_file',
      'kamus_nama', 
      'reff_isu.bkk',
      'data_usulan.usulan_status',
      'data_usulan.usulan_tahun',
      'data_usulan.kamus_id',
      'data_usulan.subtotal',
      'data_usulan.usulan_volume',
      'data_usulan.usulan_catatan_kec2',
      'data_usulan.usulan_catatan_kec',
      'data_usulan.usulan_catatan_bidang2',
      'data_usulan.usulan_catatan_bidang',
      'data_usulan.usulan_catatan_opd',
      'data_usulan.usulan_catatan_opd2',
      'nama')->orderBy('data_usulan.usulan_id', 'DESC');
    });


    return $data;
  }


  public static function getJsonPerBidang($input)
  {


    $table  = "data_usulan";
    $select = "usulan_volume,
    usulan_file,
    data_usulan.usulan_status,
    data_usulan.usulan_id, 
    data_usulan.subtotal,
    isu_nama, 
    kamus_nama,
    CASE 
        WHEN LENGTH(string_agg(penerima_nama, ', ')) > 100 
        THEN LEFT(string_agg(penerima_nama, ', '), 100) || '......'
        ELSE string_agg(penerima_nama, ', ')
    END AS nama_penerima,
    nama, 
    CONCAT(
        COALESCE(usulan_catatan_kec2, ''), ' | ',
        COALESCE(usulan_catatan_kec, ''), ' ',
        COALESCE(usulan_catatan_bidang2, ''), ' | ',
        COALESCE(usulan_catatan_bidang, ''), ' | ',
        COALESCE(usulan_catatan_opd2, ''), ' | ',
        COALESCE(usulan_catatan_opd, '')
    ) AS catatan,
    reff_kamus.kamus_nama,
    reff_isu.bkk,desa_nama,skpd_nama";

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


    $data = $datagrid->datagrid_query($param, function ($data) use ($input) {

      $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
      $data->join('data_penerima', 'data_penerima.usulan_id', '=', 'data_usulan.usulan_id')
        ->join('data_users', 'data_users.id', '=', 'data_usulan.user_created')
        ->join('reff_kamus', 'reff_kamus.kamus_id', '=', 'data_usulan.kamus_id')
        ->join('reff_isu', 'reff_isu.isu_id', '=', 'data_usulan.isu_id')
        ->join('reff_desa', 'reff_desa.id', '=', 'data_usulan.desa_id')
        ->join('reff_skpd', 'reff_skpd.id', '=', 'data_usulan.skpd_id')
        ->where('data_usulan.usulan_tahun', $tahunaktif)
        ->where('data_usulan.bidang_id', Auth::getUser()->bidang_id)
        ->where('usulan_deleted', 0);
      if ($_GET['sts'] != 100) {
        $data->where('data_usulan.usulan_status', $_GET['sts']);
      } elseif ($_GET['sts'] == 100) {
        $data->whereIn('data_usulan.usulan_status', [0, 1, 2, 3, 4, 5, 6, 8, 10, 12]);
      }
      if (@$_GET['kci']) {
        $data->where("reff_desa.kecamatan_id",@$_GET['kci']);
      }
      if (@$_GET['dsi']) {
       $data->where("reff_desa.id",@$_GET['dsi']);
      }


      return $data->groupby('data_usulan.usulan_id', 
      'isu_nama', 
      'usulan_file',
      'kamus_nama', 
      'reff_isu.bkk',
      'data_usulan.usulan_status',
      'data_usulan.usulan_tahun',
      'data_usulan.kamus_id',
      'data_usulan.subtotal',
      'data_usulan.usulan_volume',
      'data_usulan.usulan_catatan_kec2',
      'data_usulan.usulan_catatan_kec',
      'data_usulan.usulan_catatan_bidang2',
      'data_usulan.usulan_catatan_bidang',
      'data_usulan.usulan_catatan_opd',
      'data_usulan.usulan_catatan_opd2',
      'nama','desa_nama','skpd_nama')->orderBy('data_usulan.usulan_id', 'DESC');
    });
    return $data;
  }

  public static function getJsonPerOpd($input)
  {


    $table  = "data_usulan";
    $select = " usulan_volume,
                usulan_file,
                data_usulan.usulan_status,
                data_usulan.usulan_id, 
                data_usulan.subtotal,
                isu_nama, 
                kamus_nama,
                CASE 
                    WHEN LENGTH(string_agg(penerima_nama, ', ')) > 100 
                    THEN LEFT(string_agg(penerima_nama, ', '), 100) || '......'
                    ELSE string_agg(penerima_nama, ', ')
                END AS nama_penerima,
                nama, 
                CONCAT(
                    COALESCE(usulan_catatan_kec2, ''), ' | ',
                    COALESCE(usulan_catatan_kec, ''), ' ',
                    COALESCE(usulan_catatan_bidang2, ''), ' | ',
                    COALESCE(usulan_catatan_bidang, ''), ' | ',
                    COALESCE(usulan_catatan_opd2, ''), ' | ',
                    COALESCE(usulan_catatan_opd, '')
                ) AS catatan,
                reff_kamus.kamus_nama,
                reff_isu.bkk
            ";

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


    $data = $datagrid->datagrid_query($param, function ($data) use ($input) {

      $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
      $data->join('data_penerima', 'data_penerima.usulan_id', '=', 'data_usulan.usulan_id')
        ->join('data_users', 'data_users.id', '=', 'data_usulan.user_created')
        ->join('reff_kamus', 'reff_kamus.kamus_id', '=', 'data_usulan.kamus_id')
        ->join('reff_isu', 'reff_isu.isu_id', '=', 'data_usulan.isu_id')
        ->where('data_usulan.usulan_tahun', $tahunaktif)
        ->where('data_usulan.skpd_id', Auth::getUser()->skpd_id)
        ->where('usulan_deleted', 0);

      if ($input->kci != 0 and $input->dsi == 0) {
        $desa = Desa::where('kecamatan_id', $input->kci)->get();
        foreach ($desa as $des) {
          $desa_id[] = $des->id;
        }
      }

      if ($input->dsi) {
        $desa_id = [$input->dsi];
      }

      if ($input->kci || $input->dsi) {
        $data->whereIn('data_usulan.desa_id', $desa_id);
      }



      if ($input->sts != 100) {
        if ($input->sts == 3) {
          $data->whereIn('data_usulan.usulan_status', [3, 5, 12]);
        } else {
          $data->where('data_usulan.usulan_status', $input->sts);
        }
      } elseif ($input->sts == 100) {
        $data->whereIn('data_usulan.usulan_status', [0, 1, 2, 3, 4, 5, 6, 8, 10, 12]);
      }



      return $data->groupby('data_usulan.usulan_id', 
                    'isu_nama', 
                    'usulan_file',
                    'kamus_nama', 
                    'reff_isu.bkk',
                    'data_usulan.usulan_status',
                    'data_usulan.usulan_tahun',
                    'data_usulan.kamus_id',
                    'data_usulan.subtotal',
                    'data_usulan.usulan_volume',
                    'data_usulan.usulan_catatan_kec2',
                    'data_usulan.usulan_catatan_kec',
                    'data_usulan.usulan_catatan_bidang2',
                    'data_usulan.usulan_catatan_bidang',
                    'data_usulan.usulan_catatan_opd',
                    'data_usulan.usulan_catatan_opd2',
                    'nama')->orderBy('data_usulan.usulan_id', 'DESC');
                  });
    return $data;
  }

  public static function getJsonPerOp($input)
  {


    $table  = "data_usulan";
    $select = "usulan_volume,
                usulan_file,
                data_usulan.usulan_status,
                data_usulan.usulan_id, 
                data_usulan.subtotal,
                isu_nama, 
                kamus_nama,
                desa_nama,
                kecamatan_nama,
                CASE 
                    WHEN LENGTH(string_agg(penerima_nama, ', ')) > 100 
                    THEN LEFT(string_agg(penerima_nama, ', '), 100) || '......'
                    ELSE string_agg(penerima_nama, ', ')
                END AS nama_penerima,
                CONCAT(
                    COALESCE(usulan_catatan_kec2, ''), ' | ',
                    COALESCE(usulan_catatan_kec, ''), ' ',
                    COALESCE(usulan_catatan_bidang2, ''), ' | ',
                    COALESCE(usulan_catatan_bidang, ''), ' | ',
                    COALESCE(usulan_catatan_opd2, ''), ' | ',
                    COALESCE(usulan_catatan_opd, '')
                ) AS catatan,
                reff_kamus.kamus_nama,
                reff_isu.bkk";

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


    $data = $datagrid->datagrid_query($param, function ($data) use ($input) {

      $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
      $data->join('data_penerima', 'data_penerima.usulan_id', '=', 'data_usulan.usulan_id')
        ->join('reff_desa', 'reff_desa.id', '=', 'data_usulan.desa_id')
        ->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'reff_desa.kecamatan_id')
        ->join('reff_skpd', 'reff_skpd.id', '=', 'data_usulan.skpd_id')
        ->join('reff_bidang', 'reff_bidang.id', '=', 'data_usulan.bidang_id')
        ->join('reff_kamus', 'reff_kamus.kamus_id', '=', 'data_usulan.kamus_id')
        ->join('reff_isu', 'reff_isu.isu_id', '=', 'data_usulan.isu_id')
        // ->where('data_usulan.usulan_tahun', $tahunaktif)

        ->where('usulan_deleted', 0);

      if (app('request')->sk) {
        $data->where('data_usulan.skpd_id', app('request')->sk);
      }
      if (app('request')->bid) {
        $data->where('data_usulan.bidang_id', app('request')->bid);
      }

      if (app('request')->tahun) {
        $data->where('data_usulan.usulan_tahun', app('request')->tahun);
      }

      if (app('request')->kec) {
        $desa = Desa::where('kecamatan_id', app('request')->kec)->get();
        foreach ($desa as $des) {
          $desa_id[] = $des->id;
        }
      }

      if (app('request')->des) {
        $desa_id = [app('request')->des];
      }

      if (app('request')->kec || app('request')->des) {
        $data->whereIn('data_usulan.desa_id', $desa_id);
      }



      if (app('request')->sts) {
        if (app('request')->sts == 3) {
          $data->whereIn('data_usulan.usulan_status', [1, 3, 5]);
        } elseif (app('request')->sts == 4) {
          $data->whereIn('data_usulan.usulan_status', [2, 4, 6]);
        } elseif (app('request')->sts == 10) {
          $data->whereIn('data_usulan.usulan_status', [8, 10, 12]);
        }
      }



      return $data->groupby('data_usulan.usulan_id', 
      'isu_nama', 
      'usulan_file',
      'kamus_nama', 
      'reff_isu.bkk',
      'data_usulan.usulan_status',
      'data_usulan.usulan_tahun',
      'data_usulan.kamus_id',
      'data_usulan.subtotal',
      'data_usulan.usulan_volume',
      'data_usulan.usulan_catatan_kec2',
      'data_usulan.usulan_catatan_kec',
      'data_usulan.usulan_catatan_bidang2',
      'data_usulan.usulan_catatan_bidang',
      'data_usulan.usulan_catatan_opd',
      'data_usulan.usulan_catatan_opd2',
      'desa_nama',
      'kecamatan_nama')->orderBy('data_usulan.usulan_id', 'DESC');
    });
    return $data;
  }

  public static function getusulanPerOpPivot($input)
  {



    $data = DB::table("data_usulan")->selectRaw("usulan_volume, desa_nama,bidang_nama,skpd_nama,kecamatan_nama, (data_usulan.subtotal::numeric)::text ,isu_nama,kamus_nama,
     concat(coalesce(usulan_catatan_kec2,'',usulan_catatan_kec2),' ',
      coalesce(usulan_catatan_kec,'',usulan_catatan_kec),' ', coalesce(usulan_catatan_bidang2,'',usulan_catatan_bidang2)
      ,' ', coalesce(usulan_catatan_bidang,'',usulan_catatan_bidang)
      ,' ', coalesce(usulan_catatan_opd2,'',usulan_catatan_opd2)
      ,' ', coalesce(usulan_catatan_opd,'',usulan_catatan_opd)
      ) as catatan");


    $data->join('reff_desa', 'reff_desa.id', '=', 'data_usulan.desa_id')
      ->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'reff_desa.kecamatan_id')
      ->join('reff_skpd', 'reff_skpd.id', '=', 'data_usulan.skpd_id')
      ->join('reff_bidang', 'reff_bidang.id', '=', 'data_usulan.bidang_id')
      ->join('reff_kamus', 'reff_kamus.kamus_id', '=', 'data_usulan.kamus_id')
      ->join('reff_isu', 'reff_isu.isu_id', '=', 'data_usulan.isu_id')
      ->where('usulan_deleted', 0);

    if (app('request')->sk) {
      $data->where('data_usulan.skpd_id', app('request')->sk);
    }
    if (app('request')->bid) {
      $data->where('data_usulan.bidang_id', app('request')->bid);
    }

    if (app('request')->tahun) {
      $data->where('data_usulan.usulan_tahun', app('request')->tahun);
    }

    if (app('request')->kec) {
      $desa = Desa::where('kecamatan_id', app('request')->kec)->get();
      foreach ($desa as $des) {
        $desa_id[] = $des->id;
      }
    }

    if (app('request')->des) {
      $desa_id = [app('request')->des];
    }

    if (app('request')->kec || app('request')->des) {
      $data->whereIn('data_usulan.desa_id', $desa_id);
    }



    if (app('request')->sts) {
      if (app('request')->sts == 3) {
        $data->whereIn('data_usulan.usulan_status', [1, 3, 5]);
      } elseif (app('request')->sts == 4) {
        $data->whereIn('data_usulan.usulan_status', [2, 4, 6]);
      } elseif (app('request')->sts == 10) {
        $data->whereIn('data_usulan.usulan_status', [8, 10, 12]);
      }
    }



    return $data->groupby('data_usulan.usulan_id', 'isu_nama', 'kamus_nama', 'desa_nama', 'kecamatan_nama', 'bidang_nama', 'skpd_nama')->get();
  }


  public static function usulanPerpenerimaDatagrid($input)
  {


    $table  = "data_penerima";
    $select = "data_usulan.usulan_id, data_usulan.usulan_status, penerima_rab, penerima_nik,penerima_nama,penerima_lokasi,isu_nama,kamus_nama,desa_nama,skpd_nama,kecamatan_nama,bidang_nama, concat(coalesce(usulan_catatan_kec2,'',usulan_catatan_kec2),' ',
    coalesce(usulan_catatan_kec,'',usulan_catatan_kec),' ', coalesce(usulan_catatan_bidang2,'',usulan_catatan_bidang2)
    ,' ', coalesce(usulan_catatan_bidang,'',usulan_catatan_bidang)
    ,' ', coalesce(usulan_catatan_opd2,'',usulan_catatan_opd2)
    ,' ', coalesce(usulan_catatan_opd,'',usulan_catatan_opd)
    ) as catatan";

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


    $data = $datagrid->datagrid_query($param, function ($data) use ($input) {

      if (app('request')->tahun) {
        $tahunaktif = app('request')->tahun;
      } else {
        $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
      }
      $data->join('data_usulan', 'data_usulan.usulan_id', '=', 'data_penerima.usulan_id')
        ->join('reff_desa', 'reff_desa.id', '=', 'data_usulan.desa_id')
        ->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'reff_desa.kecamatan_id')
        ->join('reff_skpd', 'reff_skpd.id', '=', 'data_usulan.skpd_id')
        ->join('reff_bidang', 'reff_bidang.id', '=', 'data_usulan.bidang_id')
        ->join('reff_kamus', 'reff_kamus.kamus_id', '=', 'data_usulan.kamus_id')
        ->join('reff_isu', 'reff_isu.isu_id', '=', 'data_usulan.isu_id')
        ->where('data_usulan.usulan_tahun', $tahunaktif)
        ->where('penerima_rab', '!=', '0')
        ->where('usulan_deleted', 0);

      if (app('request')->sk) {
        $data->where('data_usulan.skpd_id', app('request')->sk);
      }
      if (app('request')->bid) {
        $data->where('data_usulan.bidang_id', app('request')->bid);
      }

      if (app('request')->kec) {
        $desa = Desa::where('kecamatan_id', app('request')->kec)->get();
        foreach ($desa as $des) {
          $desa_id[] = $des->id;
        }
      }

      if (app('request')->des) {
        $desa_id = [app('request')->des];
      }

      if (app('request')->kec || app('request')->des) {
        $data->whereIn('data_usulan.desa_id', $desa_id);
      }



      if (app('request')->sts) {
        if (app('request')->sts == 3) {
          $data->whereIn('data_usulan.usulan_status', [1, 3, 5]);
        } elseif (app('request')->sts == 4) {
          $data->whereIn('data_usulan.usulan_status', [2, 4, 6]);
        } elseif (app('request')->sts == 10) {
          $data->whereIn('data_usulan.usulan_status', [8, 10, 12]);
        }
      }



      // return  $data->groupby('data_penerima.penerima_id', 'isu_nama', 'kamus_nama', 'nama');
      return $data;
    });
    return $data;
  }
  public static function usulanPerpenerimaPivot($input)
  {


    $data  = DB::table("data_penerima")->selectRaw("
     CASE
    WHEN data_penerima.usulan_status = 0 THEN '(0) Dibuat'
    WHEN data_penerima.usulan_status = 1 THEN '(1) Diterima Kecamatan'
    WHEN data_penerima.usulan_status = 2 THEN '(2) Catatan Kecamatan'
    WHEN data_penerima.usulan_status = 8 THEN '(8) Ditolak Kecamatan'
    WHEN data_penerima.usulan_status = 3 THEN '(3) Diterima OPD'
    WHEN data_penerima.usulan_status = 4 THEN '(4) Catatan OPD'
    WHEN data_penerima.usulan_status = 10 THEN '(10) Ditolak OPD'
    WHEN data_penerima.usulan_status = 5 THEN '(5) Diterima Bidang'
    WHEN data_penerima.usulan_status = 6 THEN '(6) Catatan Bidang'
    WHEN data_penerima.usulan_status = 12 THEN '(12) Ditolak Bidang'
    ELSE 'The quantity is under 30'
END AS usulan_status
     , penerima_rab, penerima_nik,penerima_nama,penerima_lokasi,isu_nama,kamus_nama,desa_nama,skpd_nama,kecamatan_nama,bidang_nama, concat(coalesce(usulan_catatan_kec2,'',usulan_catatan_kec2),' ',
    coalesce(usulan_catatan_kec,'',usulan_catatan_kec),' ', coalesce(usulan_catatan_bidang2,'',usulan_catatan_bidang2)
    ,' ', coalesce(usulan_catatan_bidang,'',usulan_catatan_bidang)
    ,' ', coalesce(usulan_catatan_opd2,'',usulan_catatan_opd2)
    ,' ', coalesce(usulan_catatan_opd,'',usulan_catatan_opd)
    ) as catatan");

    if (app('request')->tahun) {
      $tahunaktif = app('request')->tahun;
    } else {
      $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
    }
    $data->join('data_usulan', 'data_usulan.usulan_id', '=', 'data_penerima.usulan_id')
      ->join('reff_desa', 'reff_desa.id', '=', 'data_usulan.desa_id')
      ->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'reff_desa.kecamatan_id')
      ->join('reff_skpd', 'reff_skpd.id', '=', 'data_usulan.skpd_id')
      ->join('reff_bidang', 'reff_bidang.id', '=', 'data_usulan.bidang_id')
      ->join('reff_kamus', 'reff_kamus.kamus_id', '=', 'data_usulan.kamus_id')
      ->join('reff_isu', 'reff_isu.isu_id', '=', 'data_usulan.isu_id')
      ->where('data_usulan.usulan_tahun', $tahunaktif)
      ->where('penerima_rab', '!=', '0')
      ->where('usulan_deleted', 0);

    if (app('request')->sk) {
      $data->where('data_usulan.skpd_id', app('request')->sk);
    }
    if (app('request')->bid) {
      $data->where('data_usulan.bidang_id', app('request')->bid);
    }

    if (app('request')->kec) {
      $desa = Desa::where('kecamatan_id', app('request')->kec)->get();
      foreach ($desa as $des) {
        $desa_id[] = $des->id;
      }
    }

    if (app('request')->des) {
      $desa_id = [app('request')->des];
    }

    if (app('request')->kec || app('request')->des) {
      $data->whereIn('data_usulan.desa_id', $desa_id);
    }



    if (app('request')->sts) {
      if (app('request')->sts == 3) {
        $data->whereIn('data_usulan.usulan_status', [1, 3, 5]);
      } elseif (app('request')->sts == 4) {
        $data->whereIn('data_usulan.usulan_status', [2, 4, 6]);
      } elseif (app('request')->sts == 10) {
        $data->whereIn('data_usulan.usulan_status', [8, 10, 12]);
      }
    }



    // return  $data->groupby(
    //   'data_penerima.penerima_id',
    //   'data_usulan.usulan_id',
    //   "reff_desa.desa_nama",
    //   "reff_kecamatan.kecamatan_nama",
    //   "reff_skpd.skpd_nama",
    //   "reff_bidang.bidang_nama",
    //   'isu_nama',
    //   'kamus_nama'
    // )->get();
    return $data->get();
  }

  public static function laporantolakDatagrid($input)
  {


    $table  = "data_penerima_ditolak";
    $select = 'data_usulan.usulan_status,bidang_nama, skpd_nama,reff_kecamatan.kecamatan_nama,reff_desa.desa_nama,
    data_penerima_ditolak.penerima_nama as penerima_ditolak, 
    data_penerima.penerima_nama as penerima_diperbarui, 
    data_penerima.is_perbarui,
    data_penerima_ditolak.penerima_lokasi as lokasi_ditolak,
    data_penerima.penerima_lokasi	 as 	lokasi_diperbarui,
    data_penerima.penerima_manfaat	 as 	penerima_manfaat,
    data_penerima_ditolak.penerima_manfaat	 as 	penerima_manfaat_diperbarui,
    kamus_nama';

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


    $data = $datagrid->datagrid_query($param, function ($data) use ($input) {

      if (app('request')->tahun) {
        $tahunaktif = app('request')->tahun;
      } else {
        $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
      }
      $data->leftjoin('data_penerima', 'data_penerima.penerima_id', '=', 'data_penerima_ditolak.penerima_id')
        ->join('data_usulan', 'data_usulan.usulan_id', '=', 'data_penerima_ditolak.usulan_id')
        ->join('reff_desa', 'reff_desa.id', '=', 'data_usulan.desa_id')
        ->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'reff_desa.kecamatan_id')
        ->join('reff_skpd', 'reff_skpd.id', '=', 'data_usulan.skpd_id')
        ->join('reff_bidang', 'reff_bidang.id', '=', 'data_usulan.bidang_id')
        ->join('reff_kamus', 'reff_kamus.kamus_id', '=', 'data_usulan.kamus_id')
        ->join('reff_isu', 'reff_isu.isu_id', '=', 'data_usulan.isu_id')
        ->where('data_usulan.usulan_tahun', $tahunaktif)
        ->where('data_penerima.penerima_rab', '!=', '0')
        // ->where('reff_kecamatan.id', '!=', '1000')
        ->where('usulan_deleted', 0);

      if (app('request')->sk) {
        $data->where('data_usulan.skpd_id', app('request')->sk);
      }
      if (app('request')->bid) {
        $data->where('data_usulan.bidang_id', app('request')->bid);
      }

      if (app('request')->kec) {
        $desa = Desa::where('kecamatan_id', app('request')->kec)->get();
        foreach ($desa as $des) {
          $desa_id[] = $des->id;
        }
      }

      if (app('request')->des) {
        $desa_id = [app('request')->des];
      }

      if (app('request')->kec || app('request')->des) {
        $data->whereIn('data_usulan.desa_id', $desa_id);
      }



      if (app('request')->sts) {
        if (app('request')->sts == 3) {
          $data->whereIn('data_usulan.usulan_status', [1, 3, 5]);
        } elseif (app('request')->sts == 4) {
          $data->whereIn('data_usulan.usulan_status', [2, 4, 6]);
        } elseif (app('request')->sts == 10) {
          $data->whereIn('data_usulan.usulan_status', [8, 10, 12]);
        }
      }



      // return  $data->groupby('data_penerima.penerima_id', 'isu_nama', 'kamus_nama', 'nama');
      return $data;
    });
    return $data;
  }


  public static function hasilverifikasiDatagrid($input)
  {


    if (app('request')->tahun) {
      $tahunaktif = app('request')->tahun;
    } else {
      $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
    }

    $data = Usulan::join('reff_desa', 'reff_desa.id', '=', 'data_usulan.desa_id')
      ->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'reff_desa.kecamatan_id')
      ->join('reff_skpd', 'reff_skpd.id', '=', 'data_usulan.skpd_id')
      ->join('reff_bidang', 'reff_bidang.id', '=', 'data_usulan.bidang_id')
      ->join('reff_kamus', 'reff_kamus.kamus_id', '=', 'data_usulan.kamus_id')
      ->join('reff_isu', 'reff_isu.isu_id', '=', 'reff_kamus.isu_id')
      ->where('data_usulan.usulan_tahun', $tahunaktif)
      ->where('reff_kecamatan.id', '!=', '1000')
      ->where('usulan_deleted', 0);

    if (app('request')->sk) {
      $data->where('data_usulan.skpd_id', app('request')->sk);
    }
    if ($input->dataSearch['value']) {
      $data->where($input->dataSearch['field'], 'ilike', '%' . $input->dataSearch['value'] . '%');
    }
    if (app('request')->bid) {
      $data->where('data_usulan.bidang_id', app('request')->bid);
    }

    if (app('request')->kec) {
      $desa = Desa::where('kecamatan_id', app('request')->kec)->get();
      foreach ($desa as $des) {
        $desa_id[] = $des->id;
      }
    }

    if (app('request')->des) {
      $desa_id = [app('request')->des];
    }

    if (app('request')->kec || app('request')->des) {
      $data->whereIn('data_usulan.desa_id', $desa_id);
    }



    if (app('request')->sts) {
      if (app('request')->sts == 3) {
        $data->whereIn('data_usulan.usulan_status', [1, 3, 5]);
      } elseif (app('request')->sts == 4) {
        $data->whereIn('data_usulan.usulan_status', [2, 4, 6]);
      } elseif (app('request')->sts == 10) {
        $data->whereIn('data_usulan.usulan_status', [8, 10, 12]);
      }
    }
    $select = [];
    foreach ($data->skip($input->limit)->take($input->offset)->get() as $key => $value) {
      $getPenerimaverif = Penerima::selectRaw('penerima_volume ,penerima_rab')->where('usulan_id', $value->usulan_id)->whereIn('usulan_status', [1, 3, 5])->get();
      $rab = 0;
      $vol = 0;
      foreach ($getPenerimaverif as $key => $val) {

        $v = (floatval(str_replace(',', '.', $val->penerima_volume))) ? floatval(str_replace(',', '.', $val->penerima_volume)) : 1;
        $vol = $vol + $v;
        $vl =  (floatval(str_replace(',', '.', $val->penerima_volume))) ? floatval(str_replace(',', '.', $val->penerima_volume)) : 1;
        $srab = ($value->kamus_id != 24) ? ($vl * $val->penerima_rab) : $val->penerima_rab;
        $rab = $rab + $srab;
      }

      // $rab = $getPenerimaverif->rab;

      //RAB (penerima_rab X penerima_volume Kecuali Kamus BOKASI)
      // if ($value->kamus_id != 24) {
      //   $rab = $vol * $rab;
      // }
      $select[] = [
        'usulan_id' => $value->usulan_id,
        'isu_nama' => $value->isu_nama,
        'kamus_nama' => $value->kamus_nama,
        'kecamatan_nama' => $value->kecamatan_nama,
        'desa_nama' => $value->desa_nama,
        'vol' => $vol,
        'rab' => number_format($rab, 0, ',', '.'),
        'skpd_nama' => $value->skpd_nama,
      ];
    }

    if (app('request')->tahun) {
      $tahunaktif = app('request')->tahun;
    } else {
      $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
    }

    $data2 = Usulan::join('reff_desa', 'reff_desa.id', '=', 'data_usulan.desa_id')
      ->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'reff_desa.kecamatan_id')
      ->join('reff_skpd', 'reff_skpd.id', '=', 'data_usulan.skpd_id')
      ->join('reff_bidang', 'reff_bidang.id', '=', 'data_usulan.bidang_id')
      ->join('reff_kamus', 'reff_kamus.kamus_id', '=', 'data_usulan.kamus_id')
      ->join('reff_isu', 'reff_isu.isu_id', '=', 'reff_kamus.isu_id')
      ->where('data_usulan.usulan_tahun', $tahunaktif)
      ->where('reff_kecamatan.id', '!=', '1000')
      ->where('usulan_deleted', 0);

    if (app('request')->sk) {
      $data2->where('data_usulan.skpd_id', app('request')->sk);
    }
    if (app('request')->bid) {
      $data2->where('data_usulan.bidang_id', app('request')->bid);
    }

    if (app('request')->kec) {
      $desa = Desa::where('kecamatan_id', app('request')->kec)->get();
      foreach ($desa as $des) {
        $desa_id[] = $des->id;
      }
    }

    if (app('request')->des) {
      $desa_id = [app('request')->des];
    }

    if (app('request')->kec || app('request')->des) {
      $data2->whereIn('data_usulan.desa_id', $desa_id);
    }

    if ($input->dataSearch['value']) {
      $data2->where($input->dataSearch['field'],   'ilike', '%' . $input->dataSearch['value'] . '%');
    }

    if (app('request')->sts) {
      if (app('request')->sts == 3) {
        $data2->whereIn('data_usulan.usulan_status', [1, 3, 5]);
      } elseif (app('request')->sts == 4) {
        $data2->whereIn('data_usulan.usulan_status', [2, 4, 6]);
      } elseif (app('request')->sts == 10) {
        $data2->whereIn('data_usulan.usulan_status', [8, 10, 12]);
      }
    }
    return ['total' => count($data2->get()), 'rows' =>  $select];
  }


  public static function usulanSemuaDatagrid($input)
  {
    error_reporting(0);
    $getusulan = DB::table('data_usulan')
      ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total,usulan_tahun ')
      ->where('usulan_deleted', 0)
      ->where('user_created', Auth::getUser()->id)
      ->groupBy('usulan_tahun')
      ->get();
    $select = [];
    foreach ($getusulan as $gu) {
      $usulanPending = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_pending,count(usulan_id) as jml_pending ')
        ->where('usulan_deleted', 0)
        ->where('usulan_status', 0)
        ->where('user_created', Auth::getUser()->id)
        ->where('usulan_tahun', $gu->usulan_tahun)
        ->first();
      $usulanVerif = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_verif,count(usulan_id) as jml_verif ')
        ->where('usulan_deleted', 0)
        ->whereIn('usulan_status', [1, 3, 5])
        ->where('user_created', Auth::getUser()->id)
        ->where('usulan_tahun', $gu->usulan_tahun)
        ->first();
      $usulanDitolak = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_ditolak,count(usulan_id) as jml_catatan ')
        ->where('usulan_deleted', 0)
        ->whereIn('usulan_status', [2, 4, 6])
        ->where('user_created', Auth::getUser()->id)
        ->where('usulan_tahun', $gu->usulan_tahun)
        ->first();
      $select[] = [
        'total_pending' => $usulanPending->total_pending,
        'jml_pending' => $usulanPending->jml_pending,
        'total_verif' => $usulanVerif->total_verif,
        'jml_verif' => $usulanVerif->jml_verif,
        'total_ditolak' => $usulanDitolak->total_ditolak,
        'jml_catatan' => $usulanDitolak->jml_catatan,
        'total_semua' => $usulanPending->total_pending + $usulanVerif->total_verif + $usulanDitolak->total_ditolak,
        'jml_semua' => $usulanPending->jml_pending + $usulanVerif->jml_verif + $usulanDitolak->jml_catatan,
        'usulan_tahun' => $gu->usulan_tahun
      ];
    }


    return ['total' => count($select), 'rows' => $select];
  }


  public static function usulanPerDesaSemuaGraph($input)
  {
    error_reporting(0);
    $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
    if ($input->tahun) {
      $tahunaktif = $input->tahun;
    }
    $desa_id =  Auth::getUser()->desa_id;

    $getUsulan = Usulan::SelectRaw('data_usulan.kamus_id, (sum(data_usulan.subtotal)::numeric)::text as vol, kamus_nama')->where('desa_id',  $desa_id)
      ->join('reff_kamus', 'reff_kamus.kamus_id', 'data_usulan.kamus_id')
      ->where('usulan_tahun', $tahunaktif)
      ->where('usulan_deleted', 0)
      ->groupBy('data_usulan.kamus_id', 'kamus_nama', 'kamus_harga')->get();

    $select = [];
    foreach ($getUsulan as $gu) {
      $select[] = [
        'kamus_nama' => $gu->kamus_nama,
        'total' => $gu->vol,
      ];
    }


    return ['total' => count($select), 'rows' => $select];
  }

  public static function usulanPerKecSemuaDatagridold($input)
  {
    error_reporting(0);

    $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
    if ($input->tahun) {
      $tahunaktif = $input->tahun;
    }
    // $kecamatan_id =  Auth::getUser()->kecamatan_id;
    // if (base64_decode($input->dsi)) {
    //   $kecamatan_id = base64_decode($input->dsi);
    // }
    $getkecamatan = Kecamatan::whereNotIn('id', ['1000'])->orderBy('kecamatan_nama', 'asc')->get();
    $select = [];
    foreach ($getkecamatan as $gk) {
      
     
      $ds = Desa::where('kecamatan_id', $gk->id)->whereNotIn('id', [187, 184, 186, 188])->get();
      $dsId = null;
      foreach ($ds as $d) {
        $dsId[] = $d->id;
      }
      $pagu = Setting::selectRaw("SUM(CAST(setting_batasan_pagu as INTEGER)) as setting_batasan_pagu")->whereIn('desa_id',$dsId)->first()->setting_batasan_pagu;
      $usulanPending = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_pending,count(usulan_id) as jml_pending ')
        ->where('usulan_deleted', 0)
        ->where('usulan_status', 0)
        ->whereIn('desa_id', $dsId)
        ->where('usulan_tahun', $tahunaktif)
        ->first();
      $usulanVerif = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_verif,count(usulan_id) as jml_verif ')
        ->where('usulan_deleted', 0)
        ->whereIn('usulan_status', [1, 3, 5])
        ->whereIn('desa_id', $dsId)
        ->where('usulan_tahun', $tahunaktif)
        ->first();
      $usulanDitolak = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_ditolak,count(usulan_id) as jml_ditolak ')
        ->where('usulan_deleted', 0)
        ->whereIn('usulan_status', [8, 10, 12])
        ->whereIn('desa_id', $dsId)
        ->where('usulan_tahun', $tahunaktif)
        ->first();
      $usulanCatatan = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_catatan,count(usulan_id) as jml_catatan ')
        ->where('usulan_deleted', 0)
        ->whereIn('usulan_status', [2, 4, 6])
        ->whereIn('desa_id', $dsId)
        ->where('usulan_tahun', $tahunaktif)
        ->first();
      $select[] = [
        'total_pending' => $usulanPending->total_pending,
        'jml_pending' => $usulanPending->jml_pending,
        'total_verif' => $usulanVerif->total_verif,
        'jml_verif' => $usulanVerif->jml_verif,
        'total_ditolak' => $usulanDitolak->total_ditolak,
        'jml_ditolak' => $usulanDitolak->jml_ditolak,
        'jml_catatan' => $usulanCatatan->jml_catatan,
        'total_catatan' => $usulanCatatan->total_catatan,
        'total_semua' => $usulanPending->total_pending + $usulanVerif->total_verif + $usulanDitolak->total_ditolak + $usulanDitolak->total_ditolak,
        'jml_semua' => $usulanPending->jml_pending + $usulanVerif->jml_verif + $usulanCatatan->jml_catatan + $usulanDitolak->jml_ditolak,
        'kecamatan_nama' => $gk->kecamatan_nama,
        'sisa_pagu' => ($pagu ) - ($usulanPending->total_pending + $usulanVerif->total_verif + $usulanDitolak->total_ditolak + $usulanCatatan->total_catatan),
        'pagu' => $pagu 
      ];
    }


    return ['total' => count($select), 'rows' => $select];
  }

public static function usulanPerKecSemuaDatagrid($input)
  {
    error_reporting(0);

    // 1. Tentukan Tahun Aktif
    $tahunaktif = $input->tahun ? $input->tahun : TahunAktif::where('is_aktif', '1')->value('tahun');

    // 2. Ambil Data Kecamatan
    $getkecamatan = Kecamatan::select('id', 'kecamatan_nama')
      ->where('id', '!=', '1000')
      ->orderBy('kecamatan_nama', 'asc')
      ->get();

    // 3. DEFINE NAMA TABEL DARI MODEL (Agar tidak error "Table not found")
    $tblDesa = (new Desa)->getTable();       // Mengambil nama tabel asli dari model Desa
    $tblSetting = (new Setting)->getTable(); // Mengambil nama tabel asli dari model Setting
    $tblUsulan = 'data_usulan';              // Sesuai kode asli Anda menggunakan string ini

    $excludedDesa = [187, 184, 186, 188];

    // -----------------------------------------------------------
    // QUERY 1: PAGU (Sekarang menggunakan nama tabel dinamis)
    // -----------------------------------------------------------
    $paguData = DB::table($tblSetting)
      ->join($tblDesa, "$tblSetting.desa_id", '=', "$tblDesa.id")
      ->whereNotIn("$tblDesa.id", $excludedDesa)
      ->selectRaw("$tblDesa.kecamatan_id, SUM(CAST(setting_batasan_pagu as DECIMAL(20,2))) as total_pagu")
      ->groupBy("$tblDesa.kecamatan_id")
      ->pluck('total_pagu', 'kecamatan_id');

    // -----------------------------------------------------------
    // QUERY 2: USULAN (Sekarang menggunakan nama tabel dinamis)
    // -----------------------------------------------------------
    $usulanData = DB::table($tblUsulan)
      ->join($tblDesa, "$tblUsulan.desa_id", '=', "$tblDesa.id")
      ->select("$tblDesa.kecamatan_id")
      // Pending (Status 0)
      ->selectRaw("SUM(CASE WHEN usulan_status = 0 THEN subtotal ELSE 0 END) as total_pending")
      ->selectRaw("COUNT(CASE WHEN usulan_status = 0 THEN 1 END) as jml_pending")
      // Verif (Status 1, 3, 5)
      ->selectRaw("SUM(CASE WHEN usulan_status IN (1, 3, 5) THEN subtotal ELSE 0 END) as total_verif")
      ->selectRaw("COUNT(CASE WHEN usulan_status IN (1, 3, 5) THEN 1 END) as jml_verif")
      // Ditolak (Status 8, 10, 12)
      ->selectRaw("SUM(CASE WHEN usulan_status IN (8, 10, 12) THEN subtotal ELSE 0 END) as total_ditolak")
      ->selectRaw("COUNT(CASE WHEN usulan_status IN (8, 10, 12) THEN 1 END) as jml_ditolak")
      // Catatan (Status 2, 4, 6)
      ->selectRaw("SUM(CASE WHEN usulan_status IN (2, 4, 6) THEN subtotal ELSE 0 END) as total_catatan")
      ->selectRaw("COUNT(CASE WHEN usulan_status IN (2, 4, 6) THEN 1 END) as jml_catatan")
      // Filter Global
      ->where('usulan_deleted', 0)
      ->whereNotIn("$tblDesa.id", $excludedDesa)
      ->where('usulan_tahun', $tahunaktif)
      ->groupBy("$tblDesa.kecamatan_id")
      ->get()
      ->keyBy('kecamatan_id');

    $select = [];

    // -----------------------------------------------------------
    // MAPPING DATA
    // -----------------------------------------------------------
    foreach ($getkecamatan as $gk) {
      $id = $gk->id;

      // Gunakan null coalescing operator untuk handle data kosong
      $pagu = isset($paguData[$id]) ? $paguData[$id] : 0;
      $usulan = isset($usulanData[$id]) ? $usulanData[$id] : null;

      $t_pending = $usulan ? $usulan->total_pending : 0;
      $j_pending = $usulan ? $usulan->jml_pending : 0;
      $t_verif   = $usulan ? $usulan->total_verif : 0;
      $j_verif   = $usulan ? $usulan->jml_verif : 0;
      $t_ditolak = $usulan ? $usulan->total_ditolak : 0;
      $j_ditolak = $usulan ? $usulan->jml_ditolak : 0;
      $t_catatan = $usulan ? $usulan->total_catatan : 0;
      $j_catatan = $usulan ? $usulan->jml_catatan : 0;

      $select[] = [
        'total_pending' => (string)$t_pending,
        'jml_pending'   => $j_pending,
        'total_verif'   => (string)$t_verif,
        'jml_verif'     => $j_verif,
        'total_ditolak' => (string)$t_ditolak,
        'jml_ditolak'   => $j_ditolak,
        'jml_catatan'   => $j_catatan,
        'total_catatan' => (string)$t_catatan,
        'total_semua'   => $t_pending + $t_verif + $t_ditolak + $t_catatan,
        'jml_semua'     => $j_pending + $j_verif + $j_ditolak + $j_catatan,
        'kecamatan_nama'=> $gk->kecamatan_nama,
        'sisa_pagu'     => $pagu - ($t_pending + $t_verif + $t_ditolak + $t_catatan),
        'pagu'          => $pagu
      ];
    }

    return ['total' => count($select), 'rows' => $select];
  }

  public static function usulanPerDesaSemuaDatagrid($input)
  {
    error_reporting(0);

    $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
    if ($input->tahun) {
      $tahunaktif = $input->tahun;
    }
    $kecamatan_id =  Auth::getUser()->kecamatan_id;
    if (base64_decode($input->dsi)) {
      $kecamatan_id = base64_decode($input->dsi);
    }
    $getdesa = Desa::where('kecamatan_id',  $kecamatan_id)->whereNotIn('id', [187, 184, 186, 188])->orderBy('desa_nama', 'asc')->get();
    $select = [];
    foreach ($getdesa as $gd) {
      $pagu = Setting::where('desa_id',$gd->id)->first()->setting_batasan_pagu;
      $usulanPending = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_pending,count(usulan_id) as jml_pending ')
        ->where('usulan_deleted', 0)
        ->where('usulan_status', 0)
        ->where('desa_id', $gd->id)
        ->where('usulan_tahun', $tahunaktif)
        ->first();
      $usulanVerif = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_verif,count(usulan_id) as jml_verif ')
        ->where('usulan_deleted', 0)
        ->whereIn('usulan_status', [1, 3, 5])
        ->where('desa_id', $gd->id)
        ->where('usulan_tahun', $tahunaktif)
        ->first();
      $usulanDitolak = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_ditolak,count(usulan_id) as jml_ditolak ')
        ->where('usulan_deleted', 0)
        ->whereIn('usulan_status', [8, 10, 12])
        ->where('desa_id', $gd->id)
        ->where('usulan_tahun', $tahunaktif)
        ->first();
      $usulanCatatan = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_catatan,count(usulan_id) as jml_catatan ')
        ->where('usulan_deleted', 0)
        ->whereIn('usulan_status', [2, 4, 6])
        ->where('desa_id', $gd->id)
        ->where('usulan_tahun', $tahunaktif)
        ->first();
      $select[] = [
        'total_pending' => $usulanPending->total_pending,
        'jml_pending' => $usulanPending->jml_pending,
        'total_verif' => $usulanVerif->total_verif,
        'jml_verif' => $usulanVerif->jml_verif,
        'total_ditolak' => $usulanDitolak->total_ditolak,
        'jml_ditolak' => $usulanDitolak->jml_ditolak,
        'jml_catatan' => $usulanCatatan->jml_catatan,
        'total_catatan' => $usulanCatatan->total_catatan,
        'total_semua' => $usulanPending->total_pending + $usulanVerif->total_verif + $usulanDitolak->total_ditolak + $usulanCatatan->total_catatan,
        'jml_semua' => $usulanPending->jml_pending + $usulanVerif->jml_verif + $usulanCatatan->jml_catatan + $usulanDitolak->jml_ditolak,
        'desa_nama' => $gd->desa_nama,
        'sisa_pagu' => $pagu - ($usulanPending->total_pending + $usulanVerif->total_verif + $usulanDitolak->total_ditolak + $usulanCatatan->total_catatan),
        'pagu' => $pagu
      ];
    }


    return ['total' => count($select), 'rows' => $select];
  }
  
  public static function usulanPerDesaSemuaDatagridChart($input)
  {
    error_reporting(0);

    $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
    if ($input->tahun) {
      $tahunaktif = $input->tahun;
    }
    $kecamatan_id =  Auth::getUser()->kecamatan_id;
    if (base64_decode($input->dsi)) {
      $kecamatan_id = base64_decode($input->dsi);
    }
    $getdesa = Desa::where('kecamatan_id',  $kecamatan_id)->whereNotIn('id', [187, 184, 186, 188])->orderBy('desa_nama', 'asc')->get();
    $select = [];
    foreach ($getdesa as $gd) {
      $pagu = Setting::where('desa_id',$gd->id)->first()->setting_batasan_pagu;
      $usulanDraft = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_pending,count(usulan_id) as jml_pending ')
        ->where('usulan_deleted', 0)
        ->where('usulan_status', 100)
        ->where('desa_id', $gd->id)
        ->where('usulan_tahun', $tahunaktif)
        ->first();
      $usulanPending = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_pending,count(usulan_id) as jml_pending ')
        ->where('usulan_deleted', 0)
        ->where('usulan_status', 0)
        ->where('desa_id', $gd->id)
        ->where('usulan_tahun', $tahunaktif)
        ->first();
      $usulanVerif = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_verif,count(usulan_id) as jml_verif ')
        ->where('usulan_deleted', 0)
        ->whereIn('usulan_status', [1, 3, 5])
        ->where('desa_id', $gd->id)
        ->where('usulan_tahun', $tahunaktif)
        ->first();
      $usulanDitolak = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_ditolak,count(usulan_id) as jml_ditolak ')
        ->where('usulan_deleted', 0)
        ->whereIn('usulan_status', [8, 10, 12])
        ->where('desa_id', $gd->id)
        ->where('usulan_tahun', $tahunaktif)
        ->first();
      $usulanCatatan = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_catatan,count(usulan_id) as jml_catatan ')
        ->where('usulan_deleted', 0)
        ->whereIn('usulan_status', [2, 4, 6])
        ->where('desa_id', $gd->id)
        ->where('usulan_tahun', $tahunaktif)
        ->first();
        
      $select[] = [
        'status' => 'draft',
        'total_pending' => $usulanPending->total_pending,
        'jml_pending' => $usulanPending->jml_pending,
        'total_verif' => $usulanVerif->total_verif,
        'jml_verif' => $usulanVerif->jml_verif,
        'total_ditolak' => $usulanDitolak->total_ditolak,
        'jml_ditolak' => $usulanDitolak->jml_ditolak,
        'jml_catatan' => $usulanCatatan->jml_catatan,
        'total_catatan' => $usulanCatatan->total_catatan,
        'total_semua' => $usulanPending->total_pending + $usulanVerif->total_verif + $usulanDitolak->total_ditolak + $usulanCatatan->total_catatan,
        'jml_semua' => $usulanPending->jml_pending + $usulanVerif->jml_verif + $usulanCatatan->jml_catatan + $usulanDitolak->jml_ditolak,
        'desa_nama' => $gd->desa_nama,
        'sisa_pagu' => $pagu - ($usulanPending->total_pending + $usulanVerif->total_verif + $usulanDitolak->total_ditolak + $usulanCatatan->total_catatan),
        'pagu' => $pagu
      ];
      $select[] = [
        'status' => 'menunggu konfirmasi',
        'total_pending' => $usulanDraft->total_pending,
        'jml_pending' => $usulanPending->jml_pending,
        'total_verif' => $usulanVerif->total_verif,
        'jml_verif' => $usulanVerif->jml_verif,
        'total_ditolak' => $usulanDitolak->total_ditolak,
        'jml_ditolak' => $usulanDitolak->jml_ditolak,
        'jml_catatan' => $usulanCatatan->jml_catatan,
        'total_catatan' => $usulanCatatan->total_catatan,
        'total_semua' => $usulanDraft->total_pending + $usulanVerif->total_verif + $usulanDitolak->total_ditolak + $usulanCatatan->total_catatan,
        'jml_semua' => $usulanPending->jml_pending + $usulanVerif->jml_verif + $usulanCatatan->jml_catatan + $usulanDitolak->jml_ditolak,
        'desa_nama' => $gd->desa_nama,
        'sisa_pagu' => $pagu - ($usulanPending->total_pending + $usulanVerif->total_verif + $usulanDitolak->total_ditolak + $usulanCatatan->total_catatan),
        'pagu' => $pagu
      ];
    }


    return ['total' => count($select), 'rows' => $select];
  }

  public static function usulanPerDesaSemuaDatagridop($input)
  {
    error_reporting(0);

    $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
    if ($_GET['tahun']) {
      $tahunaktif = $_GET['tahun'];
    }
    if (base64_decode($input->kci)) {
      $kecamatan_id = base64_decode($input->kci);
    }
    $getdesa = Desa::where('kecamatan_id',  $kecamatan_id)->get();
   
    $select = [];
    foreach ($getdesa as $gd) {
       $pagu = Setting::where('desa_id', $gd->id)->first()->setting_batasan_pagu;
      $usulanPending = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_pending,count(usulan_id) as jml_pending ')
        ->where('usulan_deleted', 0)
        ->where('usulan_status', 0)
        ->where('desa_id', $gd->id)
        ->where('usulan_tahun', $tahunaktif)
        ->first();
      $usulanVerif = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_verif,count(usulan_id) as jml_verif ')
        ->where('usulan_deleted', 0)
        ->whereIn('usulan_status', [1, 3, 5])
        ->where('desa_id', $gd->id)
        ->where('usulan_tahun', $tahunaktif)
        ->first();
      $usulanCatatan = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_ditolak,count(usulan_id) as jml_catatan ')
        ->where('usulan_deleted', 0)
        ->whereIn('usulan_status', [2, 4, 6])
        ->where('desa_id', $gd->id)
        ->where('usulan_tahun', $tahunaktif)
        ->first();
      $usulanTolak = DB::table('data_usulan')
        ->selectRaw('(sum(data_usulan.subtotal)::numeric)::text as total_ditolak,count(usulan_id) as jml_catatan ')
        ->where('usulan_deleted', 0)
        ->whereIn('usulan_status', [8, 10, 12])
        ->where('desa_id', $gd->id)
        ->where('usulan_tahun', $tahunaktif)
        ->first();
      $sisa =  $pagu - ($usulanPending->total_pending + $usulanVerif->total_verif + $usulanCatatan->total_ditolak + $usulanTolak->total_ditolak);
      // if ($sisa) {
        $select[] = [
          'total_pending' => $usulanPending->total_pending,
          'jml_pending' => $usulanPending->jml_pending,
          'total_verif' => $usulanVerif->total_verif,
          'jml_verif' => $usulanVerif->jml_verif,
          'total_ditolak' => $usulanCatatan->total_ditolak,
          'jml_catatan' => $usulanCatatan->jml_catatan,
          'total_semua' => $usulanPending->total_pending + $usulanVerif->total_verif + $usulanCatatan->total_ditolak,
          'jml_semua' => $usulanPending->jml_pending + $usulanVerif->jml_verif + $usulanCatatan->jml_catatan + $usulanTolak->jml_catatan,
          'desa_nama' => $gd->desa_nama,
          'sisa_pagu' => $sisa,
          'pagu' => $pagu
        ];
      // }
    }


    return ['total' => count($select), 'rows' => $select];
  }



  // +++++++++++++++++++++++++++++++++++ RELATION +++++++++++++++++++++++++++
  public function penerima()
  {
    return $this->hasMany('App\Models\Penerima', 'usulan_id');
  }

  public function user()
  {
    return $this->belongsTo('App\Models\Users', 'user_created');
  }

  public function kamus()
  {
    return $this->belongsTo('App\Models\Kamus', 'kamus_id');
  }

  public function getHTMLIsuKamus()
  {
    return $this->kamus->isu->isu_nama . "<br><font style='color:orange;'>" . $this->kamus->kamus_nama . "</font>";
  }

  public function getSumPenerima()
  {
    $rts = Penerima::where('usulan_id', $this->usulan_id)->get()->map(function ($rt) {
      return $rt->penerima_rab;
    })->all();
    if (count($rts) == 0) {
      $rt = KegiatanUsulan::where('usulan_id', $this->usulan_id)->get()->map(function ($rt) {
        return $rt->KEGIATAN_RAB;
      })->all();

      $sum = 0;
      for ($x = 0; $x < count($rt); $x++) {
        $sum += $rt[$x];
      }
    } else {
      $sum = 0;
      for ($x = 0; $x < count($rts); $x++) {
        $sum += $rts[$x];
      }
    }
    return

      $sum;
  }

  public function getHTMLIconStatus()
  {
    return $this->toHtmlIconStatus($this->usulan_status);
  }

  public static function toHtmlIconStatus($instatus)
  {
    if ($instatus == 0) {
      $status = '<i class="fa fa-refresh text-info"></i>';
      $posisi = 'kelurahan';
    } elseif ($instatus == 5) {
      $status = '<i class="fa fa-check text-success"></i>';
      $status .= 'OPD<br>';
      $status .= '<i class="fa fa-check text-success"></i>';
      $status .= 'Bidang<br>';
      $status .= '<i class="fa fa-check text-success"></i>';
      $status .= 'Kecamatan<br>';
      $status .= '<i class="fa fa-check text-success"></i>';
      $status .= 'Desa<br>';
    }

    return $status;
  }
}
