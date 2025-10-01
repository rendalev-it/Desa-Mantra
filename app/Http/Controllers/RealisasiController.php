<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use App\Models\TahunAktif;
use App\Models\Users;
use App\Models\Usulan;
use App\Models\Desa;
use App\Models\SiskeudesRincianApbdes;
use App\Models\SiskeudesRealisasiBelanjaRinci;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Session;

class RealisasiController extends Controller
{

    public function index(Request $request)
    {

        $this->data['title'] = 'Monitoring Realisasi Desa Mantra';
        $this->data['mn_active'] = 'monitoring';
        $this->data['submn_active'] = 'realisasi';
        $this->data['smallTitle'] = "";
        // dd(request()->segment(1));
        $t = TahunAktif::where('is_aktif', 1)->first()->tahun;
        // $ta = Session::get('TahunAktif');
        $ta = $request->tahun;
        Session::put('TahunAktif', $ta);
        $tahun = ($ta) ? $ta : Session::put('TahunAktif', $t);
        $tahun2 = (int)$tahun;
        $kecamatan   = Kecamatan::orderBy('kecamatan_nama')->get();
        $kecamatan_id = $request->kec;
        $desa = [];
        if ($kecamatan_id <> null) {
            $kec = $kecamatan_id;
            $sql = 'SELECT desa.*,COALESCE ( realisasi, 0 )realisasi
        FROM ( SELECT data_users.id,"kecamatan_nama" , B."id" as desa_id,B.desa_kode, desa_nama, COALESCE ( rab, 0 ) AS rab 
        FROM data_users LEFT JOIN ( SELECT "data_usulan"."user_created", SUM ( "data_penerima"."penerima_rab" ) AS rab 
        FROM "data_usulan" LEFT JOIN "data_penerima" ON "data_usulan"."usulan_id" = "data_penerima"."usulan_id" 
        WHERE "data_usulan"."usulan_tahun" = ' . $tahun . ' AND "usulan_deleted" = 0 GROUP BY "data_usulan"."user_created" ) A 
        ON A."user_created" = data_users. ID JOIN "reff_desa" B ON data_users."desa_id" = B."id" 
        JOIN "reff_kecamatan" on data_users."kecamatan_id"="reff_kecamatan"."id" WHERE level_user = 6 AND  data_users."kecamatan_id"=' . $kec . ' ) desa 
        LEFT JOIN (SELECT * FROM realisasi WHERE tahun=' . $tahun2 . ') r on desa."desa_kode"=r.kd_desa 
        ORDER BY "kecamatan_nama",COALESCE ( realisasi, 0 ) desc
                ';
            $desa = DB::select(DB::raw($sql));
        } else {
            $sql = 'SELECT desa.*,COALESCE ( realisasi, 0 )realisasi
        FROM ( SELECT data_users.id,"kecamatan_nama" , B."id" as desa_id,B.desa_kode, desa_nama, COALESCE ( rab, 0 ) AS rab 
        FROM data_users LEFT JOIN ( SELECT "data_usulan"."user_created", SUM ( "data_penerima"."penerima_rab" ) AS rab 
        FROM "data_usulan" LEFT JOIN "data_penerima" ON "data_usulan"."usulan_id" = "data_penerima"."usulan_id" 
        WHERE "data_usulan"."usulan_tahun" = ' . $tahun . ' AND "usulan_deleted" = 0 GROUP BY "data_usulan"."user_created" ) A 
        ON A."user_created" = data_users. ID JOIN "reff_desa" B ON data_users."desa_id" = B."id" 
        JOIN "reff_kecamatan" on data_users."kecamatan_id"="reff_kecamatan"."id" WHERE level_user = 6 ) desa 
        LEFT JOIN (SELECT * FROM realisasi WHERE tahun=' . $tahun2 . ') r on desa."desa_kode"=r.kd_desa 
        ORDER BY "kecamatan_nama",COALESCE ( realisasi, 0 ) desc
                ';

            $desa = DB::select(DB::raw($sql));
        }

        $data = array(
            'kecamatan' => $kecamatan,
            'kecamatan_id' => $kecamatan_id,
            'desa' => $desa,
            'no' => 1,
            'sestahun' => $tahun,
            'data' => $this->data
        );
        return view('realisasi.index', $data);
    }


    public function indexnew(Request $request)
    {


        $this->data['title'] = 'Monitoring Realisasi Desa Mantra';
        $this->data['mn_active'] = 'monitoring';
        $this->data['submn_active'] = 'realisasinew';
        $this->data['smallTitle'] = "";
        $tahun = (app('request')->tahun) ? app('request')->tahun : TahunAktif::where('is_aktif', 1)->first()->tahun;

        $kecamatan = Kecamatan::whereNotIn('id', [1000])->orderby('kecamatan_nama', 'asc')->get();


        $data['kecamatan'] = $kecamatan;
        $data['data'] = $this->data;
        return view('realisasi.indexnew', $data);
    }

    public function laporan_index(Request $request)
    {
        // dd(request()->segment(1));
        $tahun = Session::get('TahunAktif');
        $tahun2 = (int)$tahun;
        $kecamatan   = Kecamatan::orderBy('kecamatan_nama')->get();
        $kecamatan_id = $request->kec;
        $desa = [];
        if ($kecamatan_id <> null) {
            $kec = $kecamatan_id;
            $sql = 'SELECT desa.*,COALESCE ( realisasi, 0 )realisasi
        FROM ( SELECT data_users.id,"kecamatan_nama" , B."id" as desa_id,B.desa_kode, desa_nama, COALESCE ( rab, 0 ) AS rab 
        FROM data_users LEFT JOIN ( SELECT "data_usulan"."user_created", SUM ( "data_penerima"."penerima_rab" ) AS rab 
        FROM "data_usulan" LEFT JOIN "data_penerima" ON "data_usulan"."usulan_id" = "data_penerima"."usulan_id" 
        WHERE "data_usulan"."usulan_tahun" = ' . $tahun . ' AND "usulan_deleted" = 0 GROUP BY "data_usulan"."user_created" ) A 
        ON A."user_created" = data_users. ID JOIN "reff_desa" B ON data_users."desa_id" = B."id" 
        JOIN "reff_kecamatan" on data_users."kecamatan_id"="reff_kecamatan"."id" WHERE level_user = 6 AND  data_users."kecamatan_id"=' . $kec . ' ) desa 
        LEFT JOIN (SELECT * FROM realisasi WHERE tahun=' . $tahun2 . ') r on desa."desa_kode"=r.kd_desa 
        ORDER BY "kecamatan_nama",COALESCE ( realisasi, 0 ) desc
                ';
            $desa = DB::select(DB::raw($sql));
        } else {
            $sql = 'SELECT desa.*,COALESCE ( realisasi, 0 )realisasi
        FROM ( SELECT data_users.id,"kecamatan_nama" , B."id" as desa_id,B.desa_kode, desa_nama, COALESCE ( rab, 0 ) AS rab 
        FROM data_users LEFT JOIN ( SELECT "data_usulan"."user_created", SUM ( "data_penerima"."penerima_rab" ) AS rab 
        FROM "data_usulan" LEFT JOIN "data_penerima" ON "data_usulan"."usulan_id" = "data_penerima"."usulan_id" 
        WHERE "data_usulan"."usulan_tahun" = ' . $tahun . ' AND "usulan_deleted" = 0 GROUP BY "data_usulan"."user_created" ) A 
        ON A."user_created" = data_users. ID JOIN "reff_desa" B ON data_users."desa_id" = B."id" 
        JOIN "reff_kecamatan" on data_users."kecamatan_id"="reff_kecamatan"."id" WHERE level_user = 6 ) desa 
        LEFT JOIN (SELECT * FROM realisasi WHERE tahun=' . $tahun2 . ') r on desa."desa_kode"=r.kd_desa 
        ORDER BY "kecamatan_nama",COALESCE ( realisasi, 0 ) desc
                ';

            $desa = DB::select(DB::raw($sql));
        }
        $data = array(
            'kecamatan' => $kecamatan,
            'kecamatan_id' => $kecamatan_id,
            'desa' => $desa,
            'no' => 1
        );
        return view('realisasi.laporan_index', $data);
    }

    public function cetak(Request $request)
    {
        $this->data['title'] = 'Usulan Desa Mantra';
        $this->data['mn_active'] = 'monitoring';
        $this->data['submn_active'] = 'Usulan Desa Mantra';
        $this->data['smallTitle'] = "";
        $tahun = Session::get('TahunAktif');
        $tahun2 = (int)$tahun;
        $kecamatan_id = $request->kec;
        $kecamatan   = Kecamatan::find($kecamatan_id);
        $desa = [];
        if ($kecamatan_id <> null) {
            $kec = $kecamatan_id;
            $sql = 'SELECT desa.*,COALESCE ( realisasi, 0 )realisasi
        FROM ( SELECT data_users.id,"kecamatan_nama" , B."id" as desa_id,B.desa_kode, desa_nama, COALESCE ( rab, 0 ) AS rab 
        FROM data_users LEFT JOIN ( SELECT "data_usulan"."user_created", SUM ( "data_penerima"."penerima_rab" ) AS rab 
        FROM "data_usulan" LEFT JOIN "data_penerima" ON "data_usulan"."usulan_id" = "data_penerima"."usulan_id" 
        WHERE "data_usulan"."usulan_tahun" = ' . $tahun . ' AND "usulan_deleted" = 0 GROUP BY "data_usulan"."user_created" ) A 
        ON A."user_created" = data_users. ID JOIN "reff_desa" B ON data_users."desa_id" = B."id" 
        JOIN "reff_kecamatan" on data_users."kecamatan_id"="reff_kecamatan"."id" WHERE level_user = 6 AND  data_users."kecamatan_id"=' . $kec . ' ) desa 
        LEFT JOIN (SELECT * FROM realisasi WHERE tahun=' . $tahun2 . ') r on desa."desa_kode"=r.kd_desa 
        ORDER BY "kecamatan_nama",COALESCE ( realisasi, 0 ) desc
                ';
            $desa = DB::select(DB::raw($sql));
        } else {
            $sql = 'SELECT desa.*,COALESCE ( realisasi, 0 )realisasi
        FROM ( SELECT data_users.id,"kecamatan_nama" , B."id" as desa_id,B.desa_kode, desa_nama, COALESCE ( rab, 0 ) AS rab 
        FROM data_users LEFT JOIN ( SELECT "data_usulan"."user_created", SUM ( "data_penerima"."penerima_rab" ) AS rab 
        FROM "data_usulan" LEFT JOIN "data_penerima" ON "data_usulan"."usulan_id" = "data_penerima"."usulan_id" 
        WHERE "data_usulan"."usulan_tahun" = ' . $tahun . ' AND "usulan_deleted" = 0 GROUP BY "data_usulan"."user_created" ) A 
        ON A."user_created" = data_users. ID JOIN "reff_desa" B ON data_users."desa_id" = B."id" 
        JOIN "reff_kecamatan" on data_users."kecamatan_id"="reff_kecamatan"."id" WHERE level_user = 6 ) desa 
        LEFT JOIN (SELECT * FROM realisasi WHERE tahun=' . $tahun2 . ') r on desa."desa_kode"=r.kd_desa 
        ORDER BY "kecamatan_nama",COALESCE ( realisasi, 0 ) desc
                ';

            $desa = DB::select(DB::raw($sql));
        }
        // dd($desa);
        $data = array(
            'kecamatan' => $kecamatan,
            'kecamatan_id' => $kecamatan_id,
            'desa' => $desa,
            'no' => 1,
            'data' => $this->data
        );

        return view('realisasi.cetak', $data);
    }

    public function cetaknew(Request $request)
    {
        $data['tahun'] = $request->tahun;
        return view('realisasi.cetaknew', $data);
    }

    public function cetak2(Request $request)
    {


        // dd(request()->segment(1));
        $tahun = Session::get('TahunAktif');
        $tahun2 = (int)$tahun;
        $kecamatan_id = $request->kec;
        $kecamatan   = Kecamatan::find($kecamatan_id);

        $desa = [];
        if ($kecamatan_id <> null) {
            $desa = DB::select(DB::raw("SELECT * from kegiatan_realisasi where tahun =$tahun2 and kec_id=$kecamatan_id"));
        } else {
            $desa = DB::select(DB::raw("SELECT * from kegiatan_realisasi where tahun =$tahun2"));
        }

        $data = array(
            'kecamatan' => $kecamatan,
            'kecamatan_id' => $kecamatan_id,
            'desa' => $desa,
            'no' => 1
        );
        return view('realisasi.cetak2', $data);
    }

    public function cetak2new(Request $request)
    {


        // dd(request()->segment(1));

        $kecamatan_id = $request->kec;
        $kecamatan   = Kecamatan::find($kecamatan_id);

        $desa = [];

        $desa = SiskeudesRincianApbdes::selectRaw('sum(anggaran) as nilai, nama_kec, nama_desa, nama_sub, nama_keg')
            ->where('nama_kec', 'LIKE', '% ' . $kecamatan->kecamatan_nama . '%')
            ->where('tahun', $request->tahun)
            ->where('kd_sumberdana', 'PBK')
            ->where('nama_akun', 'BELANJA')
            ->where('delete_sync', 'N')
            ->groupby('nama_sub')
            ->groupby('kd_desa')
            ->orderby('nama_kec')
            ->get();

        $realisasi = SiskeudesRealisasiBelanjaRinci::selectRaw('sum(nilai) as nilai, nama_kec, nama_desa, nama_subbidang, nama_keg')
            ->where('tahun', $request->tahun)
            ->where('nama_rinci', 'LIKE', '%Belanja%')
            ->where('kd_sumberdana', 'PBK')
            ->where('delete_sync', 'N')
            ->groupby('nama_subbidang')
            ->groupby('kd_desa')
            ->get();

        $data = array(
            'kecamatan' => $kecamatan,
            'kecamatan_id' => $kecamatan_id,
            'desa' => $desa,
            'realisasi' => $realisasi,
            'no' => 1
        );
        return view('realisasi.cetak2new', $data);
    }


    public function cetak3(Request $request)
    {
        $tahun = Session::get('TahunAktif');
        $kecamatan_id = $request->kec;
        $desa = [];
        $level = [1, 2, 3, 4, 5, 6];
        $tahun = Session::get('TahunAktif');
        $ids = Users::whereIn('level_user', $level)->pluck('id')->all();
        $usulans = Usulan::join('reff_kamus', 'data_usulan.kamus_id', '=', 'reff_kamus.kamus_id')
            ->join('reff_skpd', 'reff_kamus.skpd_id', '=', 'reff_skpd.id')
            ->join('data_users', 'data_users.id', '=', 'data_usulan.user_created')
            ->join('reff_desa', 'data_users.desa_id', '=', 'reff_desa.id')
            ->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'reff_desa.kecamatan_id')
            ->where("usulan_tahun", $tahun)
            ->where('usulan_deleted', 0)
            // ->where('USULAN_TUJUAN', 6)
            ->wherein('user_created', $ids)
            ->with([
                "user",
                "kamus",
                "kamus.isu",
                "kamus.skpd",
            ])->orderBy('kecamatan_nama')->orderBy('desa_nama');
        if (isset($kecamatan_id)) {
            $kecamatan = $kecamatan_id;
            $usulans = $usulans->wherehas("user", function ($user) use ($kecamatan) {
                $user->where('kecamatan_id', $kecamatan);
            });
        }
        $kecamatan   = Kecamatan::find($kecamatan_id);
        $data = array(
            'kecamatan' => $kecamatan,
            'kecamatan_id' => $kecamatan_id,
            'desa' => $usulans->get(),
            'no' => 1
        );
        return view('realisasi.cetak3', $data);
    }

    public function cetak3new(Request $request)
    {
        $tahun = Session::get('TahunAktif');
        $data['kecamatan_id'] = $kecamatan_id = $request->kec;
        return view('realisasi.cetak3new', $data);
    }

    public function desa(Request $request, $id)
    {
        error_reporting(0);
        $this->data['title'] = 'Usulan Desa Mantra';
        $this->data['mn_active'] = 'monitoring';
        $this->data['submn_active'] = 'realisasi';
        $this->data['smallTitle'] = "";
        $data = $this->data;
        $tahun = app('request')->tahun;
        $desa = Users::join('reff_desa', 'reff_desa.id', '=', 'data_users.desa_id')->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'reff_desa.kecamatan_id')->where('data_users.id', $id)->first();
        $tb1 = 'data_users';
        $tb2 = '"data_usulan"';
        $tb3 = '"data_penerima"';
        $on = '"data_usulan"."usulan_id"="data_penerima"."usulan_id"';
        $s = '"data_usulan"."user_created",sum("data_penerima"."penerima_rab") as rab ';
        $w = '"user_created"';
        $g = '"data_usulan"."user_created"';
        $k = 'data_users."kecamatan_id"';
        $kel = 'B."id"';
        $thn = '"data_usulan"."usulan_tahun"';
        $xx = 'and "usulan_deleted"=0';
        $j = 'JOIN "reff_desa" B on data_users."desa_id"=B."id"';
        $total = DB::select(DB::raw("SELECT $s from $tb2 LEFT JOIN $tb3 ON $on where $w in ('$id') and $thn=$tahun $xx GROUP BY $g"));
        return View('realisasi.desa', compact('tahun', 'id', 'desa', 'total', 'data'));
    }




    public function desa2(Request $request, $id, $id2)
    {
        $this->data['title'] = 'Laporan Realisasi';
        $this->data['mn_active'] = 'monitoring';
        $this->data['submn_active'] = 'realisasi';
        $this->data['smallTitle'] = "";
        $data = $this->data;
        $tahun = $request->tahun;
        $desa = Users::join('reff_desa', 'reff_desa.id', '=', 'data_users.desa_id')
            ->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'reff_desa.kecamatan_id')
            ->where('data_users.id', $id)->first();

        return View('realisasi.desa2', compact('tahun', 'id', 'desa', 'id2', 'data'));
    }

    public function desa2new(Request $request)
    {

        error_reporting(0);

        $this->data['title'] = 'Laporan Realisasi';
        $this->data['mn_active'] = 'monitoring';
        $this->data['submn_active'] = 'realisasinew';
        $this->data['smallTitle'] = "";
        $data = $this->data;
        $tahun = $request->tahun;
        $desa = Users::join('reff_desa', 'reff_desa.id', '=', 'data_users.desa_id')
            ->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'reff_desa.kecamatan_id')
            ->where('reff_desa.id', app('request')->id)->first();

        $pendapatan = SiskeudesRincianApbdes::selectRaw('kd_akun,siskeudes_rincian_apbdes.nama_akun,kd_kelompok,nama_kelompok,kd_jenis,nama_jenis,kd_rinci,nama_rinci,sum(anggaran) as nilai')->where('tahun', $request->tahun)
            ->where('kd_sumberdana', 'PBK')
            ->where('nama_akun', 'PENDAPATAN')
            ->where('delete_sync', 'N')
            ->where('kd_desa', $desa->desa_kode)
            ->groupby('kd_akun')
            ->get();
        $belanja = SiskeudesRincianApbdes::selectRaw('kd_kelompok,kd_bid,nama_bid,sum(anggaran) as nilai')
            ->where('tahun', $request->tahun)
            ->where('kd_sumberdana', 'PBK')
            ->where('nama_akun', 'BELANJA')
            ->where('delete_sync', 'N')
            ->where('kd_desa', $desa->desa_kode)
            ->groupby('nama_bid')
            ->orderby('kd_kelompok', 'asc')
            ->get();

        $belanjarinci = SiskeudesRincianApbdes::selectRaw('nama_bid,kd_keg,nama_sub,sum(anggaran) as nilai')
            ->where('tahun', $request->tahun)
            ->where('kd_sumberdana', 'PBK')
            ->where('nama_akun', 'BELANJA')
            ->where('delete_sync', 'N')
            ->where('kd_desa', $desa->desa_kode)
            ->groupby('nama_sub')
            ->orderby('nama_sub', 'asc')
            ->get();

        $kegiatan = SiskeudesRincianApbdes::selectRaw('nama_sub,nama_keg, kd_keg,sum(anggaran) as nilai')
            ->where('tahun', $request->tahun)
            ->where('kd_sumberdana', 'PBK')
            ->where('nama_akun', 'BELANJA')
            ->where('delete_sync', 'N')
            ->where('kd_desa', $desa->desa_kode)
            ->groupby('nama_keg')
            ->orderby('kd_keg', 'asc')
            ->get();

        $kelompok = SiskeudesRincianApbdes::selectRaw('nama_keg, kd_kelompok,nama_kelompok,sum(anggaran) as nilai')
            ->where('tahun', $request->tahun)
            ->where('kd_sumberdana', 'PBK')
            ->where('nama_akun', 'BELANJA')
            ->where('delete_sync', 'N')
            ->where('kd_desa', $desa->desa_kode)
            ->groupby('nama_keg')
            ->groupby('nama_kelompok')
            ->orderby('kd_kelompok', 'asc')
            ->get();

        $rinci = SiskeudesRincianApbdes::selectRaw('kd_rinci,nama_rinci,nama_keg, nama_kelompok,sum(anggaran) as nilai')
            ->where('tahun', $request->tahun)
            ->where('kd_sumberdana', 'PBK')
            ->where('nama_akun', 'BELANJA')
            ->where('delete_sync', 'N')
            ->where('kd_desa', $desa->desa_kode)
            ->groupby('nama_keg')
            ->groupby('nama_kelompok')
            ->groupby('nama_rinci')
            ->orderby('kd_rinci', 'asc')
            ->get();

        //Pendapatan
        $r_pendapatan = SiskeudesRincianApbdes::selectRaw('kd_desa,sum(anggaran) as anggaran')
            ->where('tahun', $request->tahun)
            ->where('kd_sumberdana', 'PBK')
            ->where('kd_desa', $desa->desa_kode)
            ->where('nama_akun', 'PENDAPATAN')
            ->where('delete_sync', 'N')
            ->groupby('kd_desa', 'tahun')
            ->get();
        // Realisasi Belanja
        $r_belanja = SiskeudesRealisasiBelanjaRinci::selectraw('nama_subbidang,nama_bid, SUM(nilai) as nilai')
            ->where('nama_rinci', 'LIKE', '%Belanja%')
            ->where('kd_sumberdana', 'PBK')
            ->where('tahun', $request->tahun)
            ->where('kd_desa', $desa->desa_kode)
            ->groupby('nama_bid')
            ->get();

        $r_belanjas = SiskeudesRealisasiBelanjaRinci::selectraw('nama_subbidang,SUM(nilai) as nilai')
            ->where('nama_rinci', 'LIKE', '%Belanja%')
            ->where('kd_sumberdana', 'PBK')
            ->where('tahun', $request->tahun)
            ->where('kd_desa', $desa->desa_kode)
            ->groupby('nama_subbidang')
            ->get();

        $r_belanjak = SiskeudesRealisasiBelanjaRinci::selectraw('nama_keg,SUM(nilai) as nilai')
            ->where('nama_rinci', 'LIKE', '%Belanja%')
            ->where('kd_sumberdana', 'PBK')
            ->where('tahun', $request->tahun)
            ->where('kd_desa', $desa->desa_kode)
            ->groupby('nama_keg')
            ->get();

        // $r_belanjaj = SiskeudesRealisasiBelanjaRinci::selectraw('nama_keg,nama_jenis,SUM(nilai) as nilai')
        //     ->where('nama_rinci', 'LIKE', '%Belanja%')
        //     ->where('kd_sumberdana', 'PBK')
        //     ->where('tahun', $request->tahun)
        //     ->where('kd_desa', $desa->desa_kode)
        //     ->groupby('nama_keg')
        //     ->groupby('nama_jenis')
        //     ->get();
        $r_belanjar = SiskeudesRealisasiBelanjaRinci::selectraw('nama_rinci,nama_keg,nama_jenis,SUM(nilai) as nilai')
            ->where('nama_rinci', 'LIKE', '%Belanja%')
            ->where('kd_sumberdana', 'PBK')
            ->where('tahun', $request->tahun)
            ->where('kd_desa', $desa->desa_kode)
            ->groupby('nama_keg')
            ->groupby('nama_jenis')
            ->groupby('nama_rinci')
            ->get();


        return View('realisasi.desa2new', compact(
            'tahun',
            'desa',
            'data',
            'pendapatan',
            'belanja',
            'belanjarinci',
            'kegiatan',
            'kelompok',
            'rinci',
            'r_pendapatan',
            'r_belanja',
            'r_belanjas',
            'r_belanjak',
            'r_belanjar',
            'r_belanjaj',
        ));
    }


    public function laporan_desa2(Request $request, $id, $id2)
    {
        set_time_limit(-1);
        $tahun = Session::get('TahunAktif');
        $desa = Users::find($id);
        return View('realisasi.laporan_desa2', compact('tahun', 'id', 'desa', 'id2'));
    }


    public function tablemon(Request $request)
    {

        error_reporting(0);
        function rp($numb)
        {
            return number_format($numb, 0, ',', '.');
        }

        $dt = Desa::selectRaw('sum(subtotal) as jumlah_usulan, kecamatan_nama, desa_nama,desa_id,desa_kode,data_usulan.user_created')
            ->join('reff_kecamatan', 'reff_kecamatan.id', '=', 'reff_desa.kecamatan_id')
            ->join('data_usulan', 'data_usulan.desa_id', '=', 'reff_desa.id');
        if (app('request')->kec) {
            $dt->where('kecamatan_id', app('request')->kec);
        }
        $desa = $dt->whereNotIn('reff_desa.id', [1000])
            ->groupby('desa_id', 'kecamatan_nama', 'desa_nama', 'desa_kode', 'user_created')
            ->orderby('kecamatan_nama')
            ->where('usulan_deleted', 0)
            ->where('usulan_tahun', $request->tahun)
            ->get();

        //Pendapatan
        $pndptn = SiskeudesRincianApbdes::selectRaw('kd_desa,sum(anggaran) as anggaran')
            ->where('tahun', $request->tahun)
            ->where('kd_sumberdana', 'PBK')
            // ->where('kd_akun', '5.')
            ->where('nama_akun', 'PENDAPATAN')
            ->where('delete_sync', 'N')
            ->groupby('kd_desa', 'tahun')
            ->get();

        $rblnj = SiskeudesRealisasiBelanjaRinci::selectRaw('kd_desa,sum(nilai) as nilai')
            ->where('nama_rinci', 'LIKE', '%Belanja%')
            ->where('kd_sumberdana', 'PBK')
            ->where('tahun', $request->tahun)
            ->groupby('kd_sumberdana', 'kd_desa')
            ->get();

?>
        <table class="table table-hover table-striped table-bordered" id="table" style="font-size: 12px;">
            <thead>
                <tr>
                    <th rowspan="2" style="text-align: center;">No</th>
                    <th rowspan="2" style="text-align: center;">Kecamatan</th>
                    <th rowspan="2" style="text-align: center;">Desa</th>
                    <th rowspan="2" style="text-align: center;">Usulan (Rp)</th>
                    <th rowspan="2" style="text-align: center;">Realisasi Pendapatan (Rp)
                    </th>
                    <th rowspan="2" style="text-align: center;">Realisasi Belanja (Rp)</th>
                    <th colspan="2" style="text-align: center;">Progres Pendapatan</th>
                    <th colspan="2" style="text-align: center;">Progres Belanja</th>
                    <th rowspan="2" style="text-align: center;">Selisih Pendapatan dg
                        Belanja</th>
                </tr>
                <tr>
                    <th style="text-align: center;">Selisih (Rp)</th>
                    <th style="text-align: center;">Progres %</th>
                    <th style="text-align: center;">Selisih (Rp)</th>
                    <th style="text-align: center;">Progres</th>
                </tr>

            </thead>
            <tbody>
                <?php foreach ($desa as $i => $d) {
                    if ($d->jumlah_usulan) {
                        // {{-- Realisasi Belanja --}}

                        $r_belanja = 0;
                        foreach ($rblnj as $k1) {
                            if ($k1->kd_desa == $d->desa_kode) {
                                $r_belanja = $k1->nilai;
                            }
                        }

                        // {{-- Realisasi Pendapatan --}}

                        $r_pendapatan = 0;
                        foreach ($pndptn as $k2) {
                            if ($k2->kd_desa == $d->desa_kode) {
                                $r_pendapatan = $k2->anggaran;
                            }
                        }
                ?>

                        <tr>
                            <td><?= ++$i ?></td>
                            <td><?= $d->kecamatan_nama ?></td>
                            <td><?= $d->desa_nama ?></td>
                            <td align="right">
                                <a href="<?= route('realisasi.desa', $d->user_created) ?>?tahun=<?= app('request')->tahun ?>">
                                    <?= rp($d->jumlah_usulan) ?>
                                </a>
                            </td>
                            <td align="right">
                                <?php if ($r_pendapatan) { ?>
                                    <a href="<?= route('realisasi.desa2new') ?>?id=<?= $d->desa_id ?>&tahun=<?= app('request')->tahun ?>">
                                        <?= rp($r_pendapatan) ?>
                                    </a>
                                <?php } else {
                                    echo "0";
                                } ?>
                            </td>

                            <td align="right">
                                <?php if ($r_belanja) { ?>
                                    <a href="?tahun=<?= app('request')->tahun ?>">
                                        <?= rp($r_belanja) ?>
                                    </a>
                                <?php } else {
                                    echo "0";
                                } ?>
                            </td>
                            <td align="right">
                                <?= rp($d->jumlah_usulan - $r_pendapatan) ?>
                            </td>
                            <td align="right">
                                <?= $r_pendapatan ? round(($r_pendapatan / $d->jumlah_usulan) * 100, 2) : 0 ?>
                            </td>
                            <td align="right">
                                <?= rp($d->jumlah_usulan - $r_belanja) ?>
                            </td>
                            <td align="right">
                                <?= $r_belanja ? round(($r_belanja / $d->jumlah_usulan) * 100, 2) : 0 ?>
                            </td>
                            <td align="right">
                                <?= rp($r_pendapatan - $r_belanja) ?>
                            </td>
                        </tr>
                <?php
                    }
                }
                ?>
            </tbody>
        </table>
<?php
    }
}
