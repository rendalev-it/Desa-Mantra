<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusUsulan extends Model
{
  protected $table = 'hstatus_usulan';
  protected $primaryKey = 'status_usulan_id';
  public $timestamps = false;

  public function creator()
  {
    return $this->belongsTo('App\Models\Users', 'creator_id');
  }
}
