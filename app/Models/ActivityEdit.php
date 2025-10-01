<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityEdit extends Model
{
  protected $table = 'history_usulan';
  protected $primaryKey = 'history_usulan_id';
  public $timestamps = false;

  public function creator()
  {
    return $this->belongsTo('App\Models\Users', 'creator_id');
  }
}
