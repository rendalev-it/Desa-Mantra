<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class ActivitySystems extends Model
{
  protected $table = 'activity_system';
  protected $primaryKey = 'id_activity';
  public $timestamps = false;

  public function creator()
  {
    return $this->belongsTo('App\Models\Users', 'creator_id');
  }

  public static function counter($input)
  {
    // if (!empty(DB::table('tbl_counter')->where('ip_address', $input->ip())->whereDate('date_visit', date('Y-m-d'))->first())) {
    //   $data = DB::table('tbl_counter')->update(
    //     ['ip_address' => $input->ip(), 'date_visit' => date('Y-m-d H:i:s')]
    //   );
    // } else {
    $data = DB::table('tbl_counter')->insert(
      ['id_counter' => self::unique_code(9), 'ip_address' => $input, 'date_visit' => date('Y-m-d H:i:s')]
    );
    // }

    return $data;
  }

  public static function unique_code($limit)
  {
    return substr(base_convert(sha1(uniqid(mt_rand())), 16, 36), 0, $limit);
  }
}
