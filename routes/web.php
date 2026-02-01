<?php


use App\Models\TahunAktif;
use App\Models\Usulan;
use App\Models\Users;
use App\Models\Penerima;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;


if (env('APP_ENV') === 'production') {
  URL::forceScheme('https');
}


Route::get('/api/data-penerima',[App\Http\Controllers\DataController::class,'datapenerima']);

Route::get('/bersih',[App\Http\Controllers\AuthController::class,'bersih']);
Route::get('/pindahtolak',[App\Http\Controllers\AuthController::class,'pindahtolak']);
Route::get('/getexcel',[App\Http\Controllers\AuthController::class,'getexcel']);
Route::get('/',function () {
  $tahunaktif = @TahunAktif::where('is_aktif','1')->first()->tahun;
  return redirect()->route('dashboard',$tahunaktif);
});

Route::get('/login', [App\Http\Controllers\AuthController::class,'login'])->name('login');
Route::get('/apps/login',[App\Http\Controllers\AuthController::class,'login'])->name('apps/login');
Route::post('/doLogin',[App\Http\Controllers\AuthController::class,'doLogin'])->name('doLogin');
Route::post('/doReset',[App\Http\Controllers\AuthController::class,'doReset'])->name('doReset');
Route::get('logout',[App\Http\Controllers\AuthController::class,'logout'])->name('logout');

// Route::get('p',function () {
//   return Hash::make('jombangkab01#@!A');
//   // return Hash::make('admin');
// });



Route::group(['middleware' => 'auth'], function () {

  Route::get('/{tahun}/home',[App\Http\Controllers\DashboardController::class,'main'])->name('dashboard');
  Route::post('/getRT',[App\Http\Controllers\OtherController::class,'getRT'])->name('getRT');
  Route::post('/getEmail',[App\Http\Controllers\OtherController::class,'getEmail'])->name('getEmail');
  Route::post('/getBidang',[App\Http\Controllers\OtherController::class,'getBidang'])->name('getBidang');
  Route::post('/getSkpd',[App\Http\Controllers\OtherController::class,'getSkpd'])->name('getSkpd');
  Route::post('/getIsu',[App\Http\Controllers\OtherController::class,'getIsu'])->name('getIsu');
  Route::post('/getAllIsu',[App\Http\Controllers\OtherController::class,'getAllIsu'])->name('getAllIsu');
  Route::post('/getListIsu',[App\Http\Controllers\OtherController::class,'getListIsu'])->name('getListIsu');
  Route::post('/getListKamus',[App\Http\Controllers\OtherController::class,'getListKamus'])->name('getListKamus');
  Route::post('/getDetailKamus',[App\Http\Controllers\OtherController::class,'getDetailKamus'])->name('getDetailKamus');
  Route::post('/getUsername',[App\Http\Controllers\OtherController::class,'getUsername'])->name('getUsername');
  Route::get('/getdtks/{tahun}/dtks',[App\Http\Controllers\OtherController::class,'getdtks'])->name('getdtks');


  Route::get('/getkamus',[App\Http\Controllers\Master\MasterController::class,'kamusmain'])->name('getkamus');
  Route::post('/datagrid',[App\Http\Controllers\Master\MasterController::class,'kamusdatagrid'])->name('getkamusDatagrid');
  Route::get('/getmapping',[App\Http\Controllers\Master\MasterController::class,'getmapping'])->name('getmapping');
  Route::post('/getmappingdatagrid',[App\Http\Controllers\Master\MasterController::class,'getmappingdatagrid'])->name('getmappingdatagrid');
  Route::get('/cetakmapping',[App\Http\Controllers\Master\MasterController::class,'cetakmapping'])->name('cetakmapping');




  Route::get('/verifikasiuser',[App\Http\Controllers\UsulanController::class,'verifikasiuser'])->name('verifikasiuser');
  Route::post('/gen-qr',[App\Http\Controllers\UsulanController::class,'genqr'])->name('genqr');


  Route::get('/realisasinew',[App\Http\Controllers\RealisasiController::class,'indexnew'])->name('realisasinew');
  Route::get('/realisasi',[App\Http\Controllers\RealisasiController::class,'index'])->name('realisasi');
  Route::get('/realisasi/desa/{id}',[App\Http\Controllers\RealisasiController::class,'desa'])->name('realisasi.desa');
  Route::get('/realisasi/desa2/{id}/{id2}',[App\Http\Controllers\RealisasiController::class,'desa2'])->name('realisasi.desa2');
  Route::get('/realisasi/desa2new',[App\Http\Controllers\RealisasiController::class,'desa2new'])->name('realisasi.desa2new');

  Route::get('/monitoringba',[App\Http\Controllers\MonitoringOPDController::class,'indexba']);
  Route::get('monitoringba/datatables',[App\Http\Controllers\MonitoringOPDController::class,'dataTablesBa'])->name('monitoringba.datatables');

  Route::get('/realisasi/cetak',[App\Http\Controllers\RealisasiController::class,'cetak'])->name('realisasi.cetak');
  Route::get('/realisasi/cetak2',[App\Http\Controllers\RealisasiController::class,'cetak2'])->name('realisasi.cetak2');
  Route::get('/realisasi/cetak3',[App\Http\Controllers\RealisasiController::class,'cetak3'])->name('realisasi.cetak3');

  Route::get('/realisasi/cetaknew',[App\Http\Controllers\RealisasiController::class,'cetaknew']);
  Route::get('/realisasi/cetak2new',[App\Http\Controllers\RealisasiController::class,'cetak2new']);
  Route::get('/realisasi/cetak3new',[App\Http\Controllers\RealisasiController::class,'cetak3new']);

  Route::post('/getCekJitut',[App\Http\Controllers\OtherController::class,'getCekJitut'])->name('getCekJitut');
  Route::post('/getCekKesenian',[App\Http\Controllers\OtherController::class,'getCekKesenian'])->name('getCekKesenian');


  Route::get('/getdtks',[App\Http\Controllers\Master\MasterController::class,'getdtks'])->name('getdtks');
  Route::post('/getdtksdatagrid',[App\Http\Controllers\Master\MasterController::class,'getdtksdatagrid'])->name('getdtksdatagrid');
  Route::get('/getpenerimausulan',[App\Http\Controllers\OtherController::class,'getpenerimausulan'])->name('getpenerimausulan');
  Route::get('/cetakpdf',[App\Http\Controllers\UsulanController::class,'cetakpdf'])->name('cetakpdf');
  Route::post('/usulanSemuaDatagrid',[App\Http\Controllers\UsulanController::class,'usulanSemuaDatagrid'])->name('usulanSemuaDatagrid');
  Route::post('/usulanPerDesaSemuaDatagrid',[App\Http\Controllers\UsulanController::class,'usulanPerDesaSemuaDatagrid'])->name('usulanPerDesaSemuaDatagrid');
  Route::post('/usulanPerDesaSemuaDatagridChart',[App\Http\Controllers\UsulanController::class,'usulanPerDesaSemuaDatagridChart'])->name('usulanPerDesaSemuaDatagridChart');
  Route::post('/usulanPerKecSemuaDatagrid',[App\Http\Controllers\UsulanController::class,'usulanPerKecSemuaDatagrid'])->name('usulanPerKecSemuaDatagrid');
  Route::post('/usulanPerDesaSemuaGraph',[App\Http\Controllers\UsulanController::class,'usulanPerDesaSemuaGraph'])->name('usulanPerDesaSemuaGraph');

  Route::post('/verifikasi',[App\Http\Controllers\UsulanController::class,'verifikasi'])->name('verifikasi');

  Route::post('/filesave',[App\Http\Controllers\UsulanController::class,'filesave'])->name('fileusulansave');
  Route::post('/filesaveba',[App\Http\Controllers\UsulanController::class,'filesaveba'])->name('filesaveba');
  Route::get('/proposal',[App\Http\Controllers\UsulanController::class,'proposal'])->name('proposal');

  Route::get('/berita-acara',[App\Http\Controllers\UsulanController::class,'beritaacara'])->name('beritaacara');


  Route::group(array('prefix' => 'kecamatan'), function () {
    Route::get('/table',[App\Http\Controllers\UsulanController::class,'mainPerKecamatan'])->name('usulanPerKecamatan');
    Route::post('/datagrid',[App\Http\Controllers\UsulanController::class,'usulanPerKecamatanDatagrid'])->name('usulanPerKecamatanDatagrid');
    Route::post('/datagridop',[App\Http\Controllers\UsulanController::class,'usulanPerKecamatanDatagridOp'])->name('usulanPerKecamatanDatagridOp');
    Route::get('/tablerekap',[App\Http\Controllers\UsulanController::class,'mainRekapPerKecamatan'])->name('usulanRekapPerKecamatan');
  });


  Route::group(array('prefix' => 'laporan'), function () {

    Route::get('/laporan/laporantolak',[App\Http\Controllers\UsulanController::class,'laporantolak'])->name('laporantolak');
    Route::post('laporantolak/datagrid',[App\Http\Controllers\UsulanController::class,'laporantolakDatagrid'])->name('laporantolakDatagrid');
    Route::get('/laporantolak/export',[App\Http\Controllers\UsulanController::class,'exportlaporantolak'])->name('exportlaporantolak');

    Route::get('/laporan/hasilverifikasi',[App\Http\Controllers\UsulanController::class,'hasilverifikasi'])->name('hasilverifikasi');
    Route::post('hasilverifikasi/datagrid',[App\Http\Controllers\UsulanController::class,'hasilverifikasiDatagrid'])->name('hasilverifikasiDatagrid');
    Route::get('/hasilverifikasi/export',[App\Http\Controllers\UsulanController::class,'exporthasilverifikasi'])->name('exporthasilverifikasi');

    Route::post('/hasilverifikasi/getdetailpenerima',[App\Http\Controllers\UsulanController::class,'getdetailpenerima'])->name('getdetailpenerima');

    Route::get('/laporan/tabel',[App\Http\Controllers\UsulanController::class,'lapusulanPerOp'])->name('lapusulanop');
    Route::get('/laporan',[App\Http\Controllers\UsulanController::class,'exportusulanPerOp'])->name('laporanop');
    Route::get('/lappenerimaPerOp',[App\Http\Controllers\UsulanController::class,'lappenerimaPerOp'])->name('lappenerimaop');
    Route::get('/exportpenerimaPerOp',[App\Http\Controllers\UsulanController::class,'exportpenerimaPerOp'])->name('exportpenerimaPerOp');
    Route::post('/datagridop',[App\Http\Controllers\UsulanController::class,'usulanPerOpDatagrid'])->name('usulanPerOpDatagrid');
    Route::get('/getusulanPerOpPivot',[App\Http\Controllers\UsulanController::class,'getusulanPerOpPivot'])->name('getusulanPerOpPivot');
    Route::post('/datagridoppenerima',[App\Http\Controllers\UsulanController::class,'usulanPerpenerimaDatagrid'])->name('usulanPerpenerimaDatagrid');
    Route::get('/Pivotoppenerima',[App\Http\Controllers\UsulanController::class,'usulanPerpenerimaPivot'])->name('usulanPerpenerimaPivot');
  });

  Route::group(array('prefix' => 'operator'), function () {
    Route::post('/datagrid',[App\Http\Controllers\UsulanController::class,'usulanPerKecamatanDatagrid'])->name('usulanPerKecamatanDatagrid');
    Route::post('/datagridoperator',[App\Http\Controllers\UsulanController::class,'usulanPerBidangDatagridop'])->name('usulanPerBidangDatagridoperator');
    Route::get('/tablerekap',[App\Http\Controllers\UsulanController::class,'mainRekapPerKecamatanop'])->name('usulanRekapPerKecamatanop');
    Route::get('/usulankurang200',[App\Http\Controllers\UsulanController::class,'usulankurang200'])->name('usulankurang200');
  });

  Route::group(array('prefix' => 'opd'), function () {
    Route::get('/table',[App\Http\Controllers\UsulanController::class,'mainusulanPerOpd'])->name('usulanPerOpd');
    Route::post('/datagrid',[App\Http\Controllers\UsulanController::class,'usulanPerOpdDatagrid'])->name('usulanPerOpdDatagrid');

    Route::get('/uploadba',[App\Http\Controllers\UsulanController::class,'uploadba'])->name('uploadba');
    Route::post('/datagridba',[App\Http\Controllers\UsulanController::class,'datagridba'])->name('datagridba');

    Route::get('/laporan/tabel',[App\Http\Controllers\UsulanController::class,'lapusulanPerOpd'])->name('lapusulan');
    Route::get('/laporan',[App\Http\Controllers\UsulanController::class,'exportusulanPerOpd'])->name('laporan');
  });

  Route::group(array('prefix' => 'bidang'), function () {
    Route::get('/table',[App\Http\Controllers\UsulanController::class,'mainPerBidang'])->name('usulanPerBidang');
    Route::post('/datagrid',[App\Http\Controllers\UsulanController::class,'usulanPerBidangDatagrid'])->name('usulanPerBidangDatagrid');
  });

  Route::group(array('prefix' => 'desa'), function () {
    Route::get('/table',[App\Http\Controllers\UsulanController::class,'main'])->name('usulan');
    Route::get('/rekap',[App\Http\Controllers\UsulanController::class,'rekap'])->name('rekap');
    Route::post('/datagrid',[App\Http\Controllers\UsulanController::class,'usulandatagrid'])->name('usulanDatagrid');
    Route::post('/form',[App\Http\Controllers\UsulanController::class,'form'])->name('formUsulandesa');
    Route::post('/lihat',[App\Http\Controllers\UsulanController::class,'lihat'])->name('formUsulanlihatdesa');
    Route::post('/formEdit',[App\Http\Controllers\UsulanController::class,'formEdit'])->name('formEditdesa');
    Route::post('/save',[App\Http\Controllers\UsulanController::class,'save'])->name('saveUsulan');
    Route::post('/delete',[App\Http\Controllers\UsulanController::class,'deleteUsulan'])->name('deleteUsulan');
  });

  Route::group(array('prefix' => 'file'), function () {
    Route::get('/',[App\Http\Controllers\SettingController::class,'filemain'])->name('file');
    Route::post('/datagrid',[App\Http\Controllers\SettingController::class,'filedatagrid'])->name('fileDatagrid');
    Route::post('/form',[App\Http\Controllers\SettingController::class,'fileform'])->name('formfile');
    Route::post('/save',[App\Http\Controllers\SettingController::class,'filesave'])->name('savefile');
    Route::get('/serah-terima',[App\Http\Controllers\SettingController::class,'serahterima'])->name('serah-terima');
    Route::get('/cetak-serah-terima',[App\Http\Controllers\SettingController::class,'cetakserahterima'])->name('cetak-serah-terima');
  });


  Route::group(array('prefix' => 'profile'), function () {
    Route::get('/',[App\Http\Controllers\ProfileController::class,'index'])->name('myprofile');
    Route::post('/update',[App\Http\Controllers\ProfileController::class,'update'])->name('update_profile');
    Route::post('/updatedesa',[App\Http\Controllers\ProfileController::class,'updatedesa'])->name('update_profil_desa');
    Route::post('/updatekec',[App\Http\Controllers\ProfileController::class,'updatekec'])->name('update_profil_kec');
    Route::post('/formEditPassword',[App\Http\Controllers\ProfileController::class,'formEditPassword'])->name('formEditPassword');
    Route::post('/editPassword',[App\Http\Controllers\ProfileController::class,'editPassword'])->name('editPassword');
  });

  Route::group(['middleware' => 'auth'], function () {
    Route::group(array('prefix' => 'pengguna'), function () {

      Route::group(array('prefix' => 'admin'), function () {
        Route::get('/',[App\Http\Controllers\Users\UsersController::class,'main'])->name('userAdmin');
        Route::post('/datagrid',[App\Http\Controllers\Users\UsersController::class,'datagrid'])->name('UserAdminDatagrid');
        Route::post('/form',[App\Http\Controllers\Users\UsersController::class,'form'])->name('formUserAdmin');
        Route::post('/save',[App\Http\Controllers\Users\UsersController::class,'save'])->name('saveUserAdmin');
        Route::post('/detail',[App\Http\Controllers\Users\UsersController::class,'detail'])->name('detailUserAdmin');
        Route::post('/delete',[App\Http\Controllers\Users\UsersController::class,'delete'])->name('deleteUserAdmin');

        Route::post('/nonaktif',[App\Http\Controllers\Users\UsersController::class,'nonaktif'])->name('nonActiveUserAdmin');
        Route::post('/aktif',[App\Http\Controllers\Users\UsersController::class,'aktif'])->name('activeUserAdmin');
        Route::post('/resetPass',[App\Http\Controllers\Users\UsersController::class,'resetPass'])->name('resetPass');
      });

      Route::group(array('prefix' => 'operator'), function () {
        Route::get('/',[App\Http\Controllers\Users\UsersController::class,'operatormain'])->name('userOperator');
        Route::post('/datagrid',[App\Http\Controllers\Users\UsersController::class,'operatordatagrid'])->name('UserOperatorDatagrid');
        Route::post('/form',[App\Http\Controllers\Users\UsersController::class,'operatorform'])->name('formUserOperator');
        Route::post('/save',[App\Http\Controllers\Users\UsersController::class,'operatorsave'])->name('saveUserOperator');
      });

      Route::group(array('prefix' => 'bidang'), function () {
        Route::get('/',[App\Http\Controllers\Users\UsersController::class,'bidangmain'])->name('userBidang');
        Route::post('/datagrid',[App\Http\Controllers\Users\UsersController::class,'bidangdatagrid'])->name('UserBidangDatagrid');
        Route::post('/form',[App\Http\Controllers\Users\UsersController::class,'bidangform'])->name('formUserBidang');
        Route::post('/save',[App\Http\Controllers\Users\UsersController::class,'bidangsave'])->name('saveUserBidang');
      });


      Route::group(array('prefix' => 'skpd'), function () {
        Route::get('/',[App\Http\Controllers\Users\UsersController::class,'skpdmain'])->name('userSkpd');
        Route::post('/datagrid',[App\Http\Controllers\Users\UsersController::class,'skpddatagrid'])->name('UserSkpdDatagrid');
        Route::post('/form',[App\Http\Controllers\Users\UsersController::class,'skpdform'])->name('formUserSkpd');
        Route::post('/save',[App\Http\Controllers\Users\UsersController::class,'skpdsave'])->name('saveUserSkpd');
      });

      Route::group(array('prefix' => 'kecamatan'), function () {
        Route::get('/',[App\Http\Controllers\Users\UsersController::class,'kecamatanmain'])->name('userKecamatan');
        Route::post('/datagrid',[App\Http\Controllers\Users\UsersController::class,'kecamatandatagrid'])->name('UserKecamatanDatagrid');
        Route::post('/form',[App\Http\Controllers\Users\UsersController::class,'kecamatanform'])->name('formUserKecamatan');
        Route::post('/save',[App\Http\Controllers\Users\UsersController::class,'kecamatansave'])->name('saveUserKecamatan');
      });
      Route::group(array('prefix' => 'desa'), function () {
        Route::get('/',[App\Http\Controllers\Users\UsersController::class,'desamain'])->name('userDesa');
        Route::post('/getdesa',[App\Http\Controllers\OtherController::class,'getdesa'])->name('getDesa');
        Route::post('/datagrid',[App\Http\Controllers\Users\UsersController::class,'desadatagrid'])->name('UserDesaDatagrid');
        Route::post('/form',[App\Http\Controllers\Users\UsersController::class,'desaform'])->name('formUserDesa');
        Route::post('/save',[App\Http\Controllers\Users\UsersController::class,'desasave'])->name('saveUserDesa');
      });
    });



    Route::group(array('prefix' => 'master'), function () {
      Route::group(array('prefix' => 'bidang'), function () {
        Route::get('/',[App\Http\Controllers\Master\MasterController::class,'bidangmain'])->name('bidang');
        Route::post('/datagrid',[App\Http\Controllers\Master\MasterController::class,'bidangdatagrid'])->name('bidangDatagrid');
        Route::post('/form',[App\Http\Controllers\Master\MasterController::class,'bidangform'])->name('formBidang');
        Route::post('/save',[App\Http\Controllers\Master\MasterController::class,'bidangsave'])->name('saveBidang');
      });
      Route::group(array('prefix' => 'skpd'), function () {
        Route::get('/',[App\Http\Controllers\Master\MasterController::class,'Skpdmain'])->name('skpd');
        Route::post('/datagrid',[App\Http\Controllers\Master\MasterController::class,'Skpddatagrid'])->name('skpdDatagrid');
        Route::post('/form',[App\Http\Controllers\Master\MasterController::class,'Skpdform'])->name('formSkpd');
        Route::post('/save',[App\Http\Controllers\Master\MasterController::class,'Skpdsave'])->name('saveSkpd');
      });

      Route::group(array('prefix' => 'isu'), function () {
        Route::get('/',[App\Http\Controllers\Master\MasterController::class,'isumain'])->name('isu');
        Route::post('/datagrid',[App\Http\Controllers\Master\MasterController::class,'isudatagrid'])->name('isuDatagrid');
        Route::post('/form',[App\Http\Controllers\Master\MasterController::class,'isuform'])->name('formIsu');
        Route::post('/save',[App\Http\Controllers\Master\MasterController::class,'isusave'])->name('saveIsu');
        Route::post('/isudelete',[App\Http\Controllers\Master\MasterController::class,'isudelete'])->name('isudelete');
      });

      Route::group(array('prefix' => 'kamus'), function () {
        Route::get('/',[App\Http\Controllers\Master\MasterController::class,'kamusmain'])->name('kamus');
        Route::post('/getkamus',[App\Http\Controllers\OtherController::class,'getkamus'])->name('getKamus');
        Route::post('/datagrid',[App\Http\Controllers\Master\MasterController::class,'kamusdatagrid'])->name('kamusDatagrid');
        Route::post('/form',[App\Http\Controllers\Master\MasterController::class,'kamusform'])->name('formKamus');
        Route::post('/save',[App\Http\Controllers\Master\MasterController::class,'kamussave'])->name('saveKamus');
        Route::post('/delete',[App\Http\Controllers\Master\MasterController::class,'kamusdelete'])->name('deleteKamus');
      });
    });


    Route::group(array('prefix' => 'tahapan'), function () {
      Route::group(array('prefix' => 'kecamatan'), function () {
        Route::get('/',[App\Http\Controllers\TahapanController::class,'tahapanmain'])->name('tahapan');
        Route::post('/datagrid',[App\Http\Controllers\TahapanController::class,'tahapandatagrid'])->name('tahapanDatagrid');
        Route::post('/form',[App\Http\Controllers\TahapanController::class,'tahapanform'])->name('formTahapan');
        Route::post('/save',[App\Http\Controllers\TahapanController::class,'tahapansave'])->name('saveTahapan');
        Route::post('/delete',[App\Http\Controllers\TahapanController::class,'deleteTahapan'])->name('deleteTahapan');
        Route::post('/ubahstatusTahapan',[App\Http\Controllers\TahapanController::class,'ubahstatusTahapan'])->name('ubahstatusTahapan');
      });

      Route::group(array('prefix' => 'desa'), function () {
        Route::get('/',[App\Http\Controllers\TahapanController::class,'tahapandesamain'])->name('tahapandesa');
        Route::post('/datagrid',[App\Http\Controllers\TahapanController::class,'tahapandesadatagrid'])->name('tahapandesaDatagrid');
        Route::post('/form',[App\Http\Controllers\TahapanController::class,'tahapandesaform'])->name('formTahapandesa');
        Route::post('/save',[App\Http\Controllers\TahapanController::class,'tahapandesasave'])->name('saveTahapandesa');
        Route::post('/delete',[App\Http\Controllers\TahapanController::class,'deleteTahapandesa'])->name('deleteTahapandesa');
      });
    });


    Route::group(array('prefix' => 'setting'), function () {

      Route::group(array('prefix' => 'pagu'), function () {
        Route::get('/',[App\Http\Controllers\SettingController::class,'settingpagumain'])->name('settingPagu');
        Route::post('/datagrid',[App\Http\Controllers\SettingController::class,'settingpagudatagrid'])->name('settingPaguDatagrid');
        Route::post('/form',[App\Http\Controllers\SettingController::class,'settingpaguform'])->name('formSettingPagu');
        Route::post('/save',[App\Http\Controllers\SettingController::class,'settingpagusave'])->name('saveSettingPagu');
      });

      Route::group(array('prefix' => 'pengecualian'), function () {
        Route::get('/',[App\Http\Controllers\SettingController::class,'desapengecualianmain'])->name('desaPengecualian');
        Route::post('/datagrid',[App\Http\Controllers\SettingController::class,'desapengecualiandatagrid'])->name('desaPengecualianDatagrid');
        Route::post('/form',[App\Http\Controllers\SettingController::class,'desapengecualianform'])->name('formdesaPengecualian');
        Route::post('/save',[App\Http\Controllers\SettingController::class,'desapengecualiansave'])->name('savedesaPengecualian');
        Route::post('/delete',[App\Http\Controllers\SettingController::class,'deletepengecualian'])->name('deletepengecualian');
      });

      Route::group(array('prefix' => 'tahun'), function () {
        Route::get('/',[App\Http\Controllers\SettingController::class,'tahunmain'])->name('tahun');
        Route::post('/datagrid',[App\Http\Controllers\SettingController::class,'tahundatagrid'])->name('tahunDatagrid');
        Route::post('/form',[App\Http\Controllers\SettingController::class,'tahunform'])->name('formtahun');
        Route::post('/save',[App\Http\Controllers\SettingController::class,'tahunsave'])->name('savetahun');
      });
    });

    Route::group(array('prefix' => 'cutoff'), function () {
      Route::get('/',[App\Http\Controllers\CutoffController::class,'cutoffmain'])->name('cutoff');
      Route::post('/datagrid',[App\Http\Controllers\CutoffController::class,'cutoffdatagrid'])->name('cutoffDatagrid');
      Route::post('/save',[App\Http\Controllers\CutoffController::class,'cutoffsave'])->name('savecutoff');
      Route::post('/form',[App\Http\Controllers\CutoffController::class,'cutoffform'])->name('formcutoff');
    });
    
    Route::group(array('prefix' => 'verifikasi-sektor'), function () {
      Route::get('/',[App\Http\Controllers\VerifikasiSektorController::class,'main'])->name('verif.sektor');
      Route::post('/datagrid',[App\Http\Controllers\VerifikasiSektorController::class,'cutoffdatagrid'])->name('cutoffDatagrid');
      Route::post('/save',[App\Http\Controllers\VerifikasiSektorController::class,'cutoffsave'])->name('savecutoff');
      Route::post('/form',[App\Http\Controllers\VerifikasiSektorController::class,'cutoffform'])->name('formcutoff');
    });
  });

});

// changelog 
Route::get('/view',[App\Http\Controllers\UsulanController::class,'cetakpdfpublic']);
Route::get('/changelog',[App\Http\Controllers\ChangelogController::class,'main'])->name('changelog');
Route::post('/changelog/datagrid',[App\Http\Controllers\ChangelogController::class,'datagrid'])->name('changelog.datagrid');
Route::get('/changelog/form',[App\Http\Controllers\ChangelogController::class,'form'])->name('formchangelog');
Route::post('/changelog/save',[App\Http\Controllers\ChangelogController::class,'save'])->name('savechangelog');

Route::post('/gettabmon',[App\Http\Controllers\RealisasiController::class,'tablemon'])->name('gettabmon');


Route::get('/apps/view',[App\Http\Controllers\UsulanController::class,'cetakpdfpublic']);
Route::get('/counter',[App\Http\Controllers\Api::class,'counter']);

Route::post('/getdesa',[App\Http\Controllers\OtherController::class,'getdesa'])->name('getListDesa');


Route::get('/inject',function(){
  $get = Users::where("level_user",6)->get();
  $kamus_id = 45;// dasawisma 44;//kegiatan RT /42;//Honor Rw /43; //honor rt;
  $isu_id =32;
  $bidang_id=8;
  $skpd_id = 46;
  $harga= 1000000; //kegiatan rt //1800000 Honor;
  foreach ($get as $key => $v) {
    $getref=DB::table("ref_desa_mantra")->where("desa_id",$v->desa_id)->first();

    // inject honor RT
    // $usulan = new Usulan;
    // $usulan->usulan_tahun = 2026;
    // $usulan->kamus_id = $kamus_id; //honor RT
    // $usulan->subtotal = ($harga*@$getref->rt); 
    // $usulan->user_created = $v->id; 
    // $usulan->usulan_status = 5; 
    // $usulan->satuan = "tahun"; 
    // $usulan->usulan_qty = @$getref->rt; 
    // $usulan->usulan_volume = @$getref->rt; 
    // $usulan->isu_id = $isu_id; 
    // $usulan->desa_id = $v->desa_id;  
    // $usulan->bidang_id = $bidang_id;  
    // $usulan->skpd_id = $skpd_id;  
    // $usulan->usulan_deleted = 0;  
    // $usulan->is_mantra = 1; 
    // $usulan->manfaat = "honor RT"; 
    // $usulan->save();

    // $ke=1;
    // for ($i=0; $i < @$getref->rt; $i++) { 
    //   $penerima = new Penerima;
    //   $penerima->usulan_id = $usulan->usulan_id;
    //   $penerima->penerima_nama = '';
    //   $penerima->penerima_lokasi = 'Lokasi '.$ke;
    //   $penerima->penerima_deleted = 0;
    //   $penerima->penerima_tahun = 2026;
    //   $penerima->kamus_id = $kamus_id;
    //   $penerima->penerima_rab = $harga;
    //   $penerima->is_mantra = 1;
    //   $penerima->save();
    //   $ke++;
    // }

    // Honor Rw
    // $usulan = new Usulan;
    // $usulan->usulan_tahun = 2026;
    // $usulan->kamus_id = $kamus_id; 
    // $usulan->subtotal = ($harga*@$getref->rw); 
    // $usulan->user_created = $v->id; 
    // $usulan->usulan_status = 5; 
    // $usulan->satuan = "tahun"; 
    // $usulan->usulan_qty = @$getref->rw; 
    // $usulan->usulan_volume = @$getref->rw; 
    // $usulan->isu_id = $isu_id; 
    // $usulan->desa_id = $v->desa_id;  
    // $usulan->bidang_id = $bidang_id;  
    // $usulan->skpd_id = $skpd_id;  
    // $usulan->usulan_deleted = 0;  
    // $usulan->is_mantra = 1; 
    // $usulan->manfaat = "honor RT"; 
    // $usulan->save();

    // $ke=1;
    // for ($i=0; $i < @$getref->rt; $i++) { 
    //   $penerima = new Penerima;
    //   $penerima->usulan_id = $usulan->usulan_id;
    //   $penerima->penerima_nama = '';
    //   $penerima->penerima_lokasi = 'Lokasi '.$ke;
    //   $penerima->penerima_deleted = 0;
    //   $penerima->penerima_tahun = 2026;
    //   $penerima->kamus_id = $kamus_id;
    //   $penerima->penerima_rab = $harga;
    //   $penerima->is_mantra = 1;
    //   $penerima->save();
    //   $ke++;
    // }

      // kegiatan RT
    // $usulan = new Usulan;
    // $usulan->usulan_tahun = 2026;
    // $usulan->kamus_id = $kamus_id; 
    // $usulan->subtotal = ($harga*@$getref->rt); 
    // $usulan->user_created = $v->id; 
    // $usulan->usulan_status = 5; 
    // $usulan->satuan = "tahun"; 
    // $usulan->usulan_qty = @$getref->rt; 
    // $usulan->usulan_volume = @$getref->rt; 
    // $usulan->isu_id = $isu_id; 
    // $usulan->desa_id = $v->desa_id;  
    // $usulan->bidang_id = $bidang_id;  
    // $usulan->skpd_id = $skpd_id;  
    // $usulan->usulan_deleted = 0;  
    // $usulan->is_mantra = 1; 
    // $usulan->manfaat = "honor RT"; 
    // $usulan->save();

    // $ke=1;
    // for ($i=0; $i < @$getref->rt; $i++) { 
    //   $penerima = new Penerima;
    //   $penerima->usulan_id = $usulan->usulan_id;
    //   $penerima->penerima_nama = '';
    //   $penerima->penerima_lokasi = 'Lokasi '.$ke;
    //   $penerima->penerima_deleted = 0;
    //   $penerima->penerima_tahun = 2026;
    //   $penerima->kamus_id = $kamus_id;
    //   $penerima->penerima_rab = $harga;
    //   $penerima->is_mantra = 1;
    //   $penerima->save();
    //   $ke++;
    // }

    // $usulan = new Usulan;
    // $usulan->usulan_tahun = 2026;
    // $usulan->kamus_id = $kamus_id; 
    // $usulan->subtotal = ($harga*@$getref->rt*2); 
    // $usulan->user_created = $v->id; 
    // $usulan->usulan_status = 5; 
    // $usulan->satuan = "tahun"; 
    // $usulan->usulan_qty = @$getref->rt*2; 
    // $usulan->usulan_volume = @$getref->rt*2; 
    // $usulan->isu_id = $isu_id; 
    // $usulan->desa_id = $v->desa_id;  
    // $usulan->bidang_id = $bidang_id;  
    // $usulan->skpd_id = $skpd_id;  
    // $usulan->usulan_deleted = 0;  
    // $usulan->is_mantra = 1; 
    // $usulan->manfaat = "honor RT"; 
    // $usulan->save();

    // $ke=1;
    // for ($i=0; $i < (@$getref->rt*2); $i++) { 
    //   $penerima = new Penerima;
    //   $penerima->usulan_id = $usulan->usulan_id;
    //   $penerima->penerima_nama = '';
    //   $penerima->penerima_lokasi = 'Lokasi '.$ke;
    //   $penerima->penerima_deleted = 0;
    //   $penerima->penerima_tahun = 2026;
    //   $penerima->kamus_id = $kamus_id;
    //   $penerima->penerima_rab = $harga;
    //   $penerima->is_mantra = 1;
    //   $penerima->save();
    //   $ke++;
    // }
  }
});
