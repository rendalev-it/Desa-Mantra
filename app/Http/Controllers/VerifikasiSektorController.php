<?php

namespace App\Http\Controllers;

date_default_timezone_set("Asia/Jakarta");

use App\Models\Kecamatan;
use App\Models\Tahapan;
use App\Models\Tahapandesa;
use Validator, Auth, DB;
use Illuminate\Http\Request;
use App\Http\Libraries\Activitys;
use App\Models\Bidang;
use App\Models\Desa;
use App\Models\Isu;
use App\Models\Kamus;
use App\Models\Penerima;
use App\Models\Penerimaditolak;
use App\Models\Setting;
use App\Models\Skpd;
use App\Models\TahunAktif;
use App\Models\Usulan;
use Carbon\Carbon;
use Users;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Crypt;
use Pdf as PDF;

class VerifikasiSektorController extends Controller
{
    private $title = "Verifikasi";
    private $menuActive = "Sektor";
    private $submnActive = "verifsektor";

    public function main(Request $request)
    {
        date_default_timezone_set("Asia/Jakarta");
    }
}