<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Http\Libraries\Datagrid;
use Auth;

class SiskeudesRealisasi extends Authenticatable
{
  // protected $connection = 'mysql2';

  protected $table = 'siskeudes_realisasi_danadesa_spp';

  protected $primaryKey = 'no_bukti';
}
