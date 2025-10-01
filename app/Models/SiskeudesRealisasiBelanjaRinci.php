<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Http\Libraries\Datagrid;
use Auth;

class SiskeudesRealisasiBelanjaRinci extends Authenticatable
{
  protected $connection = 'mysql2';

  protected $table = 'siskeudes_realisasi_belanja_rinci';

  protected $primaryKey = 'no_bukti';
}
