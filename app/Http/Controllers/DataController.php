<?php

namespace App\Http\Controllers;

use App\Models\ActivitySystems;
use App\Models\Desa;
use App\Models\Isu;
use App\Models\Kecamatan;
use App\Models\Penerima;
use App\Models\Usulan;
use Illuminate\Http\Request;
use DB;

class DataController extends Controller{


    function datapenerima(Request $req){
   
        $data = DB::table("view_per_penerima")->get();
        return response()->json(["status"=>"success","code"=>200,"data"=>$data]);
    }
}