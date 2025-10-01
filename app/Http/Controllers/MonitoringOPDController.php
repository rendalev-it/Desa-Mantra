<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Kecamatan;
use App\Models\Penerima;
use App\Models\SKPD;
use App\Models\Users;
use App\Models\Usulan;
use Illuminate\Http\Request;
use DB;
use File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\DataTables;
use Response;

class MonitoringOPDController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function index()
    {

        $tahun = Session::get('TahunAktif');
        $kecamatan   = Kecamatan::orderBy('KEC_NAMA')->get();
        $bidang = Bidang::orderBy('BIDANG_NAMA')->get();
        $skpd    = SKPD::orderBy('SKPD_KODE')->get();
        return View('monitoringopd.index', compact('kecamatan', 'tahun', 'bidang', 'skpd'));
    }
    public function index2()
    {

        $tahun = Session::get('TahunAktif');
        $kecamatan   = Kecamatan::orderBy('KEC_NAMA')->get();
        $bidang = Bidang::orderBy('BIDANG_NAMA')->get();
        $skpd    = SKPD::orderBy('SKPD_KODE')->get();
        return View('monitoringopd.index2', compact('kecamatan', 'tahun', 'bidang', 'skpd'));
    }
    public function index3()
    {

        $tahun = Session::get('TahunAktif');
        $kecamatan   = Kecamatan::orderBy('KEC_NAMA')->get();
        $bidang = Bidang::orderBy('BIDANG_NAMA')->get();
        $skpd    = SKPD::orderBy('SKPD_KODE')->get();
        return View('monitoringopd.index3', compact('kecamatan', 'tahun', 'bidang', 'skpd'));
    }
    public function indexba()
    {
        $tahun = Session::get('TahunAktif');
        $kecamatan   = Kecamatan::orderBy('KEC_NAMA')->get();
        $bidang = Bidang::orderBy('BIDANG_NAMA')->get();
        $skpd    = SKPD::orderBy('SKPD_KODE')->get();
        return View('monitoringopd.indexba', compact('kecamatan', 'tahun', 'bidang', 'skpd'));
    }
    public function dataTables(Request $request)
    {
        ini_set('memory_limit', '-1');
        $level = [1, 2, 3, 4, 5, 6];
        $tahun = Session::get('TahunAktif');
        $ids = Users::whereIn('level', $level)->pluck('id')->all();
        $usulans = Usulan::join('REF_KAMUS', 'DAT_USULAN.KAMUS_ID', '=', 'REF_KAMUS.KAMUS_ID')
            ->join('REF_SKPD', 'REF_KAMUS.KAMUS_SKPD', '=', 'REF_SKPD.SKPD_ID')
            ->where("USULAN_TAHUN", $tahun)
            ->where('USULAN_DELETED', 0)
            ->where('USULAN_TUJUAN', 6)
            ->wherein('USER_CREATED', $ids)
            ->with([
                "user",
                "kamus",
                "kamus.isu",
                "kamus.skpd",
            ]);
        if (isset($request->pengusul)) {
            if (Auth::user()->level == 9) {
                $x = Users::where('KEC_ID', $request->pengusul)->first();
                $usulans = $usulans->where('USER_CREATED', $x->id);
            } else {
                $usulans = $usulans->where('USER_CREATED', $request->pengusul);
            }
        }
        if (isset($request->skpd)) {
            $skpd = $request->skpd;
            $usulans = $usulans->whereHas('kamus', function ($kamus) use ($skpd) {
                return $kamus->where('KAMUS_SKPD', $skpd);
            });
        }
        if (isset($request->kecamatan)) {
            $kecamatan = $request->kecamatan;
            $usulans = $usulans->wherehas("user", function ($user) use ($kecamatan) {
                $user->where('KEC_ID', $kecamatan);
            });
        }
        if (isset($request->bidang)) {
            $bidang = $request->bidang;
            $usulans = $usulans->whereHas('kamus', function ($kamus) use ($bidang) {
                $kamus->whereHas('isu', function ($isu) use ($bidang) {
                    $isu->whereHas('bidang', function ($a) use ($bidang) {
                        return $a->where('BIDANG_ID', $bidang);
                    });
                });
            });
        }
        if (isset($request->isu)) {
            $isu = $request->isu;
            $usulans = $usulans->whereHas('kamus', function ($kamus) use ($isu) {
                $kamus->whereHas('isu', function ($isu2) use ($isu) {
                    return $isu2->where('ISU_ID', $isu);
                });
            });
        }
        if (isset($request->opd)) {
            $opd = $request->opd;
            $usulans = $usulans->whereHas('kamus', function ($kamus) use ($opd) {
                return $kamus->where('KAMUS_SKPD', $opd);
            });
        }
        $data = $usulans;
        return DataTables::of($data)->addColumn('penerima', function ($data) {
            return $data->penerima()->pluck('PENERIMA_NAMA')->all();
        })->addColumn('usulan', function ($data) {
            return $data->getHTMLIsuKamus();
        })->addColumn('total', function ($data) {
            return "Rp. " . number_format($data->getSumPenerima(), 0, '.', ',');;
        })->addColumn('pengusul', function ($data) {
            return $data->user->name;
        })->addColumn('status', function ($data) {
            return $data->getHTMLIconStatus();
        })->addColumn('tgl_update', function ($data) {
            if ($data->UPDATED_AT <> null) {
                $dt = new  \Carbon\Carbon($data->UPDATED_AT);
                setlocale(LC_TIME, 'IND');
                $tgl = $dt->formatLocalized('%e %B %Y');
                return $tgl;
            } else {
                return '';
            }
        })->addColumn('aksi', function ($data) {
            return '<span class="btn-group" role="group" aria-label="Basic example">' .
                '<button id="show" data-id="' . $data->USULAN_ID . '"  class="btn btn-info" title="Lihat" title-pos="up"><i class="fa fa-eye"></i></button></span>';
        })
            ->rawColumns(['usulan', 'penerima', 'total', 'pengusul', 'status', 'tgl_update', 'aksi'])
            ->make(true);
    }
    public function dataTables2(Request $request)
    {
        ini_set('memory_limit', '-1');
        $tahun = Session::get('TahunAktif');
        $q = 'SELECT DISTINCT "BU_V"."TAHUN",CAST("CREATE_AT" AS DATE) "TGL"  FROM "BU_V" WHERE "TAHUN"=' . "'" . $tahun . "'" . ' GROUP BY "BU_V"."TAHUN",CAST("CREATE_AT" AS DATE)';
        $tgl = DB::select(DB::raw("$q"));
        $level = [1, 2, 3, 4, 5, 6];
        $ids = Users::whereIn('level', $level)->pluck('id')->all();
        $usulans = Usulan::join('REF_KAMUS', 'DAT_USULAN.KAMUS_ID', '=', 'REF_KAMUS.KAMUS_ID')
            ->join('REF_SKPD', 'REF_KAMUS.KAMUS_SKPD', '=', 'REF_SKPD.SKPD_ID')
            ->where("USULAN_TAHUN", $tahun)
            ->where('USULAN_DELETED', 0)
            ->where('USULAN_TUJUAN', 6)
            ->where('UPDATED_AT', '>', $tgl[0]->TGL)
            ->wherein('USER_CREATED', $ids)
            ->with([
                "user",
                "kamus",
                "kamus.isu",
                "kamus.skpd",
            ]);
        if (isset($request->pengusul)) {
            if (Auth::user()->level == 9) {
                $x = Users::where('KEC_ID', $request->pengusul)->first();
                $usulans = $usulans->where('USER_CREATED', $x->id);
            } else {
                $usulans = $usulans->where('USER_CREATED', $request->pengusul);
            }
        }
        if (isset($request->skpd)) {
            $skpd = $request->skpd;
            $usulans = $usulans->whereHas('kamus', function ($kamus) use ($skpd) {
                return $kamus->where('KAMUS_SKPD', $skpd);
            });
        }
        if (isset($request->kecamatan)) {
            $kecamatan = $request->kecamatan;
            $usulans = $usulans->wherehas("user", function ($user) use ($kecamatan) {
                $user->where('KEC_ID', $kecamatan);
            });
        }
        if (isset($request->bidang)) {
            $bidang = $request->bidang;
            $usulans = $usulans->whereHas('kamus', function ($kamus) use ($bidang) {
                $kamus->whereHas('isu', function ($isu) use ($bidang) {
                    $isu->whereHas('bidang', function ($a) use ($bidang) {
                        return $a->where('BIDANG_ID', $bidang);
                    });
                });
            });
        }
        if (isset($request->isu)) {
            $isu = $request->isu;
            $usulans = $usulans->whereHas('kamus', function ($kamus) use ($isu) {
                $kamus->whereHas('isu', function ($isu2) use ($isu) {
                    return $isu2->where('ISU_ID', $isu);
                });
            });
        }
        if (isset($request->opd)) {
            $opd = $request->opd;
            $usulans = $usulans->whereHas('kamus', function ($kamus) use ($opd) {
                return $kamus->where('KAMUS_SKPD', $opd);
            });
        }
        $data = $usulans;
        return DataTables::of($data)->addColumn('penerima', function ($data) {
            return $data->penerima()->pluck('PENERIMA_NAMA')->all();
        })->addColumn('usulan', function ($data) {
            return $data->getHTMLIsuKamus();
        })->addColumn('total', function ($data) {
            return "Rp. " . number_format($data->getSumPenerima(), 0, '.', ',');;
        })->addColumn('pengusul', function ($data) {
            return $data->user->name;
        })->addColumn('status', function ($data) {
            return $data->getHTMLIconStatus();
        })->addColumn('tgl_update', function ($data) {
            $dt = new  \Carbon\Carbon($data->UPDATED_AT);
            setlocale(LC_TIME, 'IND');
            $tgl = $dt->formatLocalized('%e %B %Y');
            return $tgl;
        })->addColumn('aksi', function ($data) {
            return '<span class="btn-group" role="group" aria-label="Basic example">' .
                '<button id="show" data-id="' . $data->USULAN_ID . '"  class="btn btn-info" title="Lihat" title-pos="up"><i class="fa fa-eye"></i></button></span>';
        })
            ->rawColumns(['usulan', 'penerima', 'total', 'pengusul', 'status', 'tgl_update', 'aksi'])
            ->make(true);
    }
    public function dataTables3(Request $request)
    {
        ini_set('memory_limit', '-1');
        $level = [1, 2, 3, 4, 5, 6];
        $tahun = Session::get('TahunAktif');
        $ids = Users::whereIn('level', $level)->pluck('id')->all();
        $usulans = Usulan::join('REF_KAMUS', 'DAT_USULAN.KAMUS_ID', '=', 'REF_KAMUS.KAMUS_ID')
            ->join('REF_SKPD', 'REF_KAMUS.KAMUS_SKPD', '=', 'REF_SKPD.SKPD_ID')
            ->where("USULAN_TAHUN", $tahun)
            ->where('USULAN_DELETED', 0)
            ->where('USULAN_TUJUAN', 6)
            ->wherein('USER_CREATED', $ids)
            ->with([
                "user",
                "kamus",
                "kamus.isu",
                "kamus.skpd",
            ]);
        if (isset($request->pengusul)) {
            if (Auth::user()->level == 9) {
                $x = Users::where('KEC_ID', $request->pengusul)->first();
                $usulans = $usulans->where('USER_CREATED', $x->id);
            } else {
                $usulans = $usulans->where('USER_CREATED', $request->pengusul);
            }
        }
        if (isset($request->skpd)) {
            $skpd = $request->skpd;
            $usulans = $usulans->whereHas('kamus', function ($kamus) use ($skpd) {
                return $kamus->where('KAMUS_SKPD', $skpd);
            });
        }
        if (isset($request->kecamatan)) {
            $kecamatan = $request->kecamatan;
            $usulans = $usulans->wherehas("user", function ($user) use ($kecamatan) {
                $user->where('KEC_ID', $kecamatan);
            });
        }
        if (isset($request->bidang)) {
            $bidang = $request->bidang;
            $usulans = $usulans->whereHas('kamus', function ($kamus) use ($bidang) {
                $kamus->whereHas('isu', function ($isu) use ($bidang) {
                    $isu->whereHas('bidang', function ($a) use ($bidang) {
                        return $a->where('BIDANG_ID', $bidang);
                    });
                });
            });
        }
        if (isset($request->isu)) {
            $isu = $request->isu;
            $usulans = $usulans->whereHas('kamus', function ($kamus) use ($isu) {
                $kamus->whereHas('isu', function ($isu2) use ($isu) {
                    return $isu2->where('ISU_ID', $isu);
                });
            });
        }
        if (isset($request->opd)) {
            $opd = $request->opd;
            $usulans = $usulans->whereHas('kamus', function ($kamus) use ($opd) {
                return $kamus->where('KAMUS_SKPD', $opd);
            });
        }
        $data = $usulans;
        return DataTables::of($data)->addColumn('penerima', function ($data) {
            return $data->penerima()->pluck('PENERIMA_NAMA')->all();
        })->addColumn('usulan', function ($data) {
            return $data->getHTMLIsuKamus();
        })->addColumn('total', function ($data) {
            return "Rp. " . number_format($data->getSumPenerima(), 0, '.', ',');;
        })->addColumn('pengusul', function ($data) {
            return $data->user->name;
        })->addColumn('status', function ($data) {
            return $data->getHTMLIconStatus();
        })->addColumn('tgl_update', function ($data) {
            if ($data->UPDATED_AT <> null) {
                $dt = new  \Carbon\Carbon($data->UPDATED_AT);
                setlocale(LC_TIME, 'IND');
                $tgl = $dt->formatLocalized('%e %B %Y');
                return $tgl;
            } else {
                return '';
            }
        })->addColumn('aksi', function ($data) {
            return '<span class="btn-group" role="group" aria-label="Basic example">' .
                '<button id="show" data-id="' . $data->USULAN_ID . '"  class="btn btn-info" title="Lihat" title-pos="up"><i class="fa fa-eye"></i></button></span>';
        })
            ->rawColumns(['usulan', 'penerima', 'total', 'pengusul', 'status', 'tgl_update', 'aksi'])
            ->make(true);
    }
    public function dataTablesBa(Request $request)
    {

        ini_set('memory_limit', '-1');
        $level = [1, 2, 3, 4, 5, 6];
        $tahun = app('request')->tahun;
        $ids = Users::whereIn('level_user', $level)->pluck('id')->all();
        $usulans = Usulan::join('reff_kamus', 'data_usulan.kamus_id', '=', 'reff_kamus.kamus_id')
            ->join('reff_skpd', 'reff_kamus.skpd_id', '=', 'reff_skpd.id')
            ->where("usulan_tahun", $tahun)
            ->where('usulan_deleted', 0)
            // ->where('USULAN_TUJUAN', 6)
            ->wherein('user_created', $ids)
            ->with([
                "user",
                "kamus",
                "kamus.isu",
                "kamus.skpd",
            ])
            ->orderBy('data_usulan.created_at', 'DESC');

        if (isset($request->pengusul)) {
            if (Auth::user()->level == 6) {
                $x = Users::where('kecamatan_id', $request->pengusul)->first();
                $usulans = $usulans->where('user_created', $x->id);
            } else {
                $usulans = $usulans->where('user_created', $request->pengusul);
            }
        }
        if (isset($request->skpd)) {
            $skpd = $request->skpd;
            $usulans = $usulans->whereHas('kamus', function ($kamus) use ($skpd) {
                // return $kamus->where('KAMUS_SKPD', $skpd);
            });
        }
        // if(isset($request->kecamatan))
        // {
        //     $kecamatan=$request->kecamatan;
        // 	$usulans = $usulans->wherehas("user",function($user) use($kecamatan){
        // 		$user->where('KEC_ID',$kecamatan);
        // 	});
        // }
        // if (isset($request->bidang))
        // {
        //     $bidang=$request->bidang;
        //     $usulans = $usulans->whereHas('kamus',function($kamus) use($bidang){
        //     	$kamus->whereHas('isu',function($isu) use($bidang){
        // 			$isu->whereHas('bidang',function($a) use($bidang){
        // 				return $a->where('BIDANG_ID', $bidang );
        // 			} );
        // 		});
        //     });
        // }
        // if (isset($request->isu))
        // {
        //     $isu=$request->isu;
        //     $usulans = $usulans->whereHas('kamus',function($kamus) use($isu){
        //     	$kamus->whereHas('isu',function($isu2) use($isu){
        // 			return $isu2->where('ISU_ID', $isu );
        // 		});
        //     });
        // }
        // if (isset($request->opd))
        // {
        //     $opd=$request->opd;
        //     $usulans = $usulans->whereHas('kamus',function($kamus) use($opd){
        //     	return $kamus->where('KAMUS_SKPD',$opd);
        //     });
        // }

        $data = $usulans;


        return DataTables::of($data)->addColumn('penerima', function ($data) {
            return $data->penerima()->pluck('penerima_nama')->all();
        })
            ->addColumn('usulan', function ($data) {
                return $data->getHTMLIsuKamus();
            })
            ->addColumn('total', function ($data) {
                return "Rp. " . number_format($data->getSumPenerima(), 0, '.', ',');;
            })
            ->addColumn('pengusul', function ($data) {
                return Users::join('reff_desa', 'reff_desa.id', '=', 'data_users.desa_id')->where('data_users.id', $data->user_created)->first()->desa_nama;
            })
            ->addColumn('status', function ($data) {
                // return $data->getHTMLIconStatus();
            })
            ->addColumn('tgl_update', function ($data) {
                if ($data->updated_at <> null) {
                    $dt = new  \Carbon\Carbon($data->updated_at);
                    setlocale(LC_TIME, 'IND');
                    $tgl = $dt->formatLocalized('%e %B %Y');
                    return $tgl;
                } else {
                    return '';
                }
            })
            ->addColumn('aksi', function ($data) {

                if ($data->BA_FILE <> null) {
                    return "";
                } else {
                    return '<span class="btn-group" role="group" aria-label="Basic example">' .
                        '<button id="show" data-id="' . $data->USULAN_ID . '"  class="btn btn-info" title="Upload File" title-pos="up"><i class="fa fa-upload"></i></button></span>';
                }
            })->addColumn('file', function ($data) {
                if ($data->BA_FILE <> null) {
                    return '<span style=" white-space: nowrap;"><a href="' . route('files.ba', $data->BA_FILE) . '" target="_blank"  > <i class="fa fa-file"></i></a> <span data-id="' . $data->USULAN_ID . '" class="hapus btn btn-danger btn-sm "><i class="fa fa-trash"></i></span></span>';
                } else {
                    return "";
                }
            })
            ->rawColumns(['usulan', 'penerima', 'total', 'pengusul', 'status', 'tgl_update', 'aksi', 'file'])
            ->make(true);
    }



    public function cetak3(Request $request)
    {
        ini_set('memory_limit', '-1');
        $level = [1, 2, 3, 4, 5, 6];
        $tahun = Session::get('TahunAktif');
        $ids = Users::whereIn('level', $level)->pluck('id')->all();
        $usulans = Usulan::join('REF_KAMUS', 'DAT_USULAN.KAMUS_ID', '=', 'REF_KAMUS.KAMUS_ID')
            ->join('REF_SKPD', 'REF_KAMUS.KAMUS_SKPD', '=', 'REF_SKPD.SKPD_ID')
            ->where("USULAN_TAHUN", $tahun)
            ->where('USULAN_DELETED', 0)
            ->where('USULAN_TUJUAN', 6)
            ->wherein('USER_CREATED', $ids)
            ->with([
                "user",
                "kamus",
                "kamus.isu",
                "kamus.skpd",
            ]);
        if (isset($request->pengusul)) {
            if (Auth::user()->level == 9) {
                $x = Users::where('KEC_ID', $request->pengusul)->first();
                $usulans = $usulans->where('USER_CREATED', $x->id);
            } else {
                $usulans = $usulans->where('USER_CREATED', $request->pengusul);
            }
        }
        if (isset($request->skpd)) {
            $skpd = $request->skpd;
            $usulans = $usulans->whereHas('kamus', function ($kamus) use ($skpd) {
                return $kamus->where('KAMUS_SKPD', $skpd);
            });
        }
        if (isset($request->kecamatan)) {
            $kecamatan = $request->kecamatan;
            $usulans = $usulans->wherehas("user", function ($user) use ($kecamatan) {
                $user->where('KEC_ID', $kecamatan);
            });
        }
        if (isset($request->bidang)) {
            $bidang = $request->bidang;
            $usulans = $usulans->whereHas('kamus', function ($kamus) use ($bidang) {
                $kamus->whereHas('isu', function ($isu) use ($bidang) {
                    $isu->whereHas('bidang', function ($a) use ($bidang) {
                        return $a->where('BIDANG_ID', $bidang);
                    });
                });
            });
        }
        if (isset($request->isu)) {
            $isu = $request->isu;
            $usulans = $usulans->whereHas('kamus', function ($kamus) use ($isu) {
                $kamus->whereHas('isu', function ($isu2) use ($isu) {
                    return $isu2->where('ISU_ID', $isu);
                });
            });
        }
        if (isset($request->opd)) {
            $opd = $request->opd;
            $usulans = $usulans->whereHas('kamus', function ($kamus) use ($opd) {
                return $kamus->where('KAMUS_SKPD', $opd);
            });
        }
        $usulan = $usulans->select('USULAN_ID')->pluck('USULAN_ID');
        $data = Penerima::whereIn('USULAN_ID', $usulan)->orderBy('USULAN_ID')->get();
        $opd = SKPD::find($request->opd);
        return View('monitoringopd.cetak3', compact('data', 'opd'));
    }
    public function show(Request $request)
    {
        $tahun = Session::get('TahunAktif');
        $usulans = Usulan::where('USULAN_ID', $request->usulan_id)->get();
        $table = 'DAT_PENERIMA_BUV';
        return View('monitoringopd.lihat', compact('usulans', 'table'));
    }
    public function show2(Request $request)
    {
        $tahun = Session::get('TahunAktif');
        $q = 'SELECT DISTINCT "BU_V"."TAHUN",CAST("CREATE_AT" AS DATE) "TGL"  FROM "BU_V" WHERE "TAHUN"=' . "'" . $tahun . "'" . ' GROUP BY "BU_V"."TAHUN",CAST("CREATE_AT" AS DATE)';
        $tgl = DB::select(DB::raw("$q"));
        $tanggal = $tgl[0]->TGL;
        $usulans = Usulan::where('USULAN_ID', $request->usulan_id)->get();
        $table = 'DAT_PENERIMA_BUV';
        return View('monitoringopd.lihat2', compact('usulans', 'table', 'tanggal'));
    }
    public function show3(Request $request)
    {
        $tahun = Session::get('TahunAktif');
        $usulans = Usulan::where('USULAN_ID', $request->usulan_id)->get();
        $table = 'DAT_PENERIMA_BUV';
        return View('monitoringopd.lihat3', compact('usulans', 'table'));
    }

    public function storeFile(Request $request)
    {
        $this->validate($request, [
            'file' => 'required|mimes:doc,docx,pdf',
        ]);

        $path = $request->file->store(null, 'ba');
        $usulan = Usulan::find($request->usulan_id);
        $usulan->BA_FILE = $path;
        // $document->SignedBy = getNip()??null;
        $usulan->save();
        return response()->json();
    }
    public function getFile($files)
    {
        $path = storage_path('app/uploads/ba/') . $files;
        $file = File::get($path);
        $type = File::mimeType($path);
        $response = Response::make($file, 200);
        $response->header("Content-Type", $type);
        return $response;
    }
    public function destroy($id)
    {
        $usulan = Usulan::find($id);
        $usulan->BA_FILE = null;
        // $document->SignedBy = getNip()??null;
        $usulan->save();
        return 1;
    }
}
