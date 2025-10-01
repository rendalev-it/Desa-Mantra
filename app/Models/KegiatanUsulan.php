<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KegiatanUsulan extends Model
{
    protected $table    = 'MUSRENBANG.DAT_KEGIATAN';
    protected $primaryKey = 'KEGIATAN_ID';
    public $timestamps = false;
    public $incrementing = false;

    public function usulan()
    {
        return $this->belongsTo('App\Usulan', 'USULAN_ID');
    }
}
