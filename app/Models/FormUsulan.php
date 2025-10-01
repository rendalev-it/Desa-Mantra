<?php

namespace App\Models;

use App\Http\Libraries\Datagrid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class FormUsulan extends Model
{

    protected $table = 'hform_usulan';
    // protected $fillable = [
    //     'id', 'bidang_nama',
    // ];
    protected $primaryKey = 'form_usulan_id';
    public $timestamps = false;

    public function creator()
    {
        return $this->belongsTo('App\Models\Users', 'creator_id');
    }

    public static function getJson($input)
    {
        $table  = "hform_usulan";
        $select = "*";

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
            $data->join('hmenu_usulan', 'hmenu_usulan.menu_usulan_id', 'hform_usulan.id_menu_usulan')
                ->join('reff_skpd', 'reff_skpd.id', 'hmenu_usulan.id_reff_skpd')
                ->where('form_usulan_apbd', app('request')->segment(5))
                ->where('form_usulan_tahun_apbd', app('request')->segment(4));
            if (Auth::getUser()->level_user == 99) {
                $data->where('id_user', Auth::id());
            }
            return $data;
        });
        return $data;
    }
}
