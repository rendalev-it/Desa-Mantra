<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Http\Libraries\Datagrid;
use Auth;

class Kesenian extends Authenticatable
{
  use Notifiable;
  protected $table = 'ref_kesenian';
  // protected $fillable = [
  //   'id', 'desa_nama',
  // ];
  protected $primaryKey = 'id';
  // public $timestamps = false;

}
