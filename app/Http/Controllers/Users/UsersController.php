<?php

namespace App\Http\Controllers\Users;

use Illuminate\Http\Request;
use App\Models\Users;
use App\Http\Controllers\Controller;
use App\Http\Libraries\CompresImage;
use Auth, Redirect, Validator, DB;

use App\Http\Libraries\Activitys;
use App\Models\Bidang;
use App\Models\Skpd;
use App\Models\Kecamatan;
use App\Models\Desa;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
  private $title = "Admin";
  private $menuActive = "pengguna";
  private $submnActive = "admin";

  public function main(Request $request)
  {
    $this->data['title'] = $this->title;
    $this->data['mn_active'] = $this->menuActive;
    $this->data['submn_active'] = $this->submnActive;
    $this->data['smallTitle'] = "";

    return view($this->menuActive . '.' . $this->submnActive . '.main')->with('data', $this->data);
  }

  public function datagrid(Request $request)
  {
    $data = Users::getUserAdmin($request);
    return response()->json($data);
  }

  public function detail(Request $request)
  {
    $id = $request->id;
    $data['data'] = Users::find($id);

    if (!empty($data['data'])) {
      $content = view($this->menuActive . '.' . $this->submnActive . '.show', $data)->render();

      return ['status' => 'success', 'content' => $content, 'data' => $data];
    } else {
      return ['status' => 'failed', 'content' => ''];
    }
  }

  public function form(Request $request)
  {
    $data['data'] = (!empty($request->id)) ? Users::find($request->id) : "";

    $content = view($this->menuActive . '.' . $this->submnActive . '.form', $data)->render();
    return ['status' => 'success', 'content' => $content];
  }

  public function save(Request $request)
  {

    $rules = array(
      'email'         => 'required',
      'username'      => 'required',
      'nama'          => 'required',
    );
    $messages = array(
      'required'  => 'Kolom Harus Diisi',
    );

    $validator  = Validator::make($request->all(), $rules, $messages);
    if (!$validator->fails()) {

      $dtUser               = (!empty($request->id)) ? Users::find($request->id) : new Users;
      $dtUser->username     = $request->username;
      $dtUser->email        = $request->email;
      $dtUser->password     = bcrypt($request->username);
      $dtUser->nama         = $request->nama;
      // $dtUser->gender       = $request->jenis_kelamin;
      // $dtUser->address      = $request->alamat;
      // $dtUser->phone        = $request->phone;
      // if (!empty($request->photo)) {
      //   $ukuranFile = filesize($request->photo);
      //   $ext_foto         = $request->photo->getClientOriginalExtension();
      //   $filename         = date('Ymd-His') . "_" . $request->username . "." . $ext_foto;
      //   $temp_foto        = 'uploads/users/Admin/';
      //   $proses           = $request->photo->move($temp_foto, $filename);
      //   $dtUser->photo    = $filename;
      // }
      $dtUser->level_user   = '1';
      $dtUser->is_banned    = '0';
      $dtUser->save();

      $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
      $requestActivity = [
        'action_type'   =>  $act . ' data',
        'message'       =>  $act . ' Data ' . $request->username,
        'created_name'       =>  Auth::getUser()->username,
      ];
      Activitys::add($requestActivity);


      if ($dtUser) {
        $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
      } else {
        $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
      }

      return response()->json($return);
    } else {

      return $validator->messages();
    }
  }

  public function nonaktif(Request $request)
  {
    $user = Users::find($request->id);
    $user->is_banned = '1';
    $user->save();

    if ($user) {
      return ['status' => 'success'];
    } else {
      return ['status' => 'error'];
    }
  }

  public function aktif(Request $request)
  {
    $user = Users::find($request->id);
    $user->is_banned = '0';
    $user->save();

    if ($user) {
      return ['status' => 'success'];
    } else {
      return ['status' => 'error'];
    }
  }

  public function resetPass(Request $request)
  {
    $user = Users::find($request->id);
    $user->password = Hash::make('pass');
    $user->save();

    if ($user) {
      return ['status' => 'success'];
    } else {
      return ['status' => 'error'];
    }
  }

  public function delete(Request $request)
  {
    $do_delete = Users::find($request->id);
    $user->is_deleted = 'yes';
    if (!empty($do_delete)) {
      $do_delete->save();
      return ['status' => 'success'];
    } else {
      return ['status' => 'error'];
    }
  }


  public function operatormain(Request $request)
  {
    $this->data['title'] = 'Operator';
    $this->data['mn_active'] = 'pengguna';
    $this->data['submn_active'] = 'operator';
    $this->data['smallTitle'] = "";
    return view('pengguna' . '.' . 'operator' . '.main')->with('data', $this->data);
  }
  public function operatorform(Request $request)
  {
    $data['data'] = (!empty($request->id)) ? Users::find($request->id) : "";
    // $data['bidang'] = Bidang::get();
    $data['submn_active'] = 'operator';
    $content = view($this->menuActive . '.' . 'operator' . '.form', $data)->render();
    return ['status' => 'success', 'content' => $content];
  }

  public function bidangmain(Request $request)
  {
    $this->data['title'] = 'Bidang';
    $this->data['mn_active'] = 'pengguna';
    $this->data['submn_active'] = 'bidang';
    $this->data['smallTitle'] = "";
    return view('pengguna' . '.' . 'bidang' . '.main')->with('data', $this->data);
  }


  public function operatordatagrid(Request $request)
  {
    $data = Users::getUserOperator($request);
    return response()->json($data);
  }


  public function bidangdatagrid(Request $request)
  {
    $data = Users::getUserBidang($request);
    return response()->json($data);
  }

  public function bidangform(Request $request)
  {
    $data['data'] = (!empty($request->id)) ? Users::find($request->id) : "";
    $data['bidang'] = Bidang::get();
    $data['submn_active'] = 'bidang';
    $content = view($this->menuActive . '.' . 'bidang' . '.form', $data)->render();
    return ['status' => 'success', 'content' => $content];
  }

  public function bidangsave(Request $request)
  {

    $rules = array(
      'email'         => 'required',
      'username'      => 'required',
      'nama'          => 'required',
      'bidang_id'          => 'required',
    );
    $messages = array(
      'required'  => 'Kolom Harus Diisi',
    );

    $validator  = Validator::make($request->all(), $rules, $messages);
    if (!$validator->fails()) {

      $dtUser               = (!empty($request->id)) ? Users::find($request->id) : new Users;
      $dtUser->username     = $request->username;
      $dtUser->email        = $request->email;
      $dtUser->password     = bcrypt($request->username);
      $dtUser->nama         = $request->nama;
      $dtUser->level_user   = '3';
      $dtUser->is_banned    = '0';
      $dtUser->bidang_id    = $request->bidang_id;
      $dtUser->save();

      $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
      $requestActivity = [
        'action_type'   =>  $act . ' data',
        'message'       =>  $act . ' Data Bidang ' . $request->username,
        'created_name'       =>  Auth::getUser()->username,
      ];
      Activitys::add($requestActivity);


      if ($dtUser) {
        $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
      } else {
        $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
      }

      return response()->json($return);
    } else {

      return $validator->messages();
    }
  }
  
  public function operatorsave(Request $request)
  {

    $rules = array(
      'email'         => 'required',
      'username'      => 'required',
      'nama'          => 'required',
    );
    $messages = array(
      'required'  => 'Kolom Harus Diisi',
    );

    $validator  = Validator::make($request->all(), $rules, $messages);
    if (!$validator->fails()) {

      $dtUser               = (!empty($request->id)) ? Users::find($request->id) : new Users;
      $dtUser->username     = $request->username;
      $dtUser->email        = $request->email;
      $dtUser->password     = bcrypt($request->username);
      $dtUser->nama         = $request->nama;
      $dtUser->level_user   = '2';
      $dtUser->is_banned    = '0';
      $dtUser->save();

      $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
      $requestActivity = [
        'action_type'   =>  $act . ' data',
        'message'       =>  $act . ' Data Bidang ' . $request->username,
        'created_name'       =>  Auth::getUser()->username,
      ];
      Activitys::add($requestActivity);


      if ($dtUser) {
        $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
      } else {
        $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
      }

      return response()->json($return);
    } else {

      return $validator->messages();
    }
  }


  public function skpdmain(Request $request)
  {
    $this->data['title'] = 'OPD';
    $this->data['mn_active'] = 'pengguna';
    $this->data['submn_active'] = 'opd';
    $this->data['smallTitle'] = "";
    return view('pengguna' . '.' . 'skpd' . '.main')->with('data', $this->data);
  }


  public function skpddatagrid(Request $request)
  {
    $data = Users::getUserSkpd($request);
    return response()->json($data);
  }

  public function skpdform(Request $request)
  {
    $data['data'] = (!empty($request->id)) ? Users::find($request->id) : "";
    $data['skpd'] = Skpd::get();
    $data['submn_active'] = 'opd';
    $content = view($this->menuActive . '.' . 'skpd' . '.form', $data)->render();
    return ['status' => 'success', 'content' => $content];
  }

  public function skpdsave(Request $request)
  {

    $rules = array(
      'email'         => 'required',
      'username'      => 'required',
      'nama'          => 'required',
      'skpd_id'          => 'required',
    );
    $messages = array(
      'required'  => 'Kolom Harus Diisi',
    );

    $validator  = Validator::make($request->all(), $rules, $messages);
    if (!$validator->fails()) {

      $dtUser               = (!empty($request->id)) ? Users::find($request->id) : new Users;
      $dtUser->username     = $request->username;
      $dtUser->email        = $request->email;
      $dtUser->password     = bcrypt($request->username);
      $dtUser->nama         = $request->nama;
      $dtUser->level_user   = '4';
      $dtUser->is_banned    = '0';
      $dtUser->skpd_id    = $request->skpd_id;
      $dtUser->save();

      $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
      $requestActivity = [
        'action_type'   =>  $act . ' data',
        'message'       =>  $act . ' Data Skpd ' . $request->username,
        'created_name'       =>  Auth::getUser()->username,
      ];
      Activitys::add($requestActivity);


      if ($dtUser) {
        $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
      } else {
        $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
      }

      return response()->json($return);
    } else {

      return $validator->messages();
    }
  }


  public function kecamatanmain(Request $request)
  {
    $this->data['title'] = 'Kecamatan';
    $this->data['mn_active'] = 'pengguna';
    $this->data['submn_active'] = 'kecamatan';
    $this->data['smallTitle'] = "";
    return view('pengguna' . '.' . 'kecamatan' . '.main')->with('data', $this->data);
  }


  public function kecamatandatagrid(Request $request)
  {
    $data = Users::getUserKecamatan($request);
    return response()->json($data);
  }

  public function kecamatanform(Request $request)
  {
    $data['data'] = (!empty($request->id)) ? Users::find($request->id) : "";
    $data['kecamatan'] = Kecamatan::orderby('kecamatan_nama', 'asc')->get();
    $data['submn_active'] = 'Kecamatan';
    $content = view($this->menuActive . '.' . 'kecamatan' . '.form', $data)->render();
    return ['status' => 'success', 'content' => $content];
  }

  public function kecamatansave(Request $request)
  {

    $rules = array(
      'email'         => 'required',
      'username'      => 'required',
      'nama'          => 'required',
      'kecamatan_id'          => 'required',
    );
    $messages = array(
      'required'  => 'Kolom Harus Diisi',
    );

    $validator  = Validator::make($request->all(), $rules, $messages);
    if (!$validator->fails()) {

      $dtUser               = (!empty($request->id)) ? Users::find($request->id) : new Users;
      $dtUser->username     = $request->username;
      $dtUser->email        = $request->email;
      $dtUser->password     = bcrypt($request->username);
      $dtUser->nama         = $request->nama;
      $dtUser->level_user   = '5';
      $dtUser->is_banned    = '0';
      $dtUser->kecamatan_id    = $request->kecamatan_id;
      $dtUser->save();

      $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
      $requestActivity = [
        'action_type'   =>  $act . ' data',
        'message'       =>  $act . ' Data Kecamatan ' . $request->username,
        'created_name'       =>  Auth::getUser()->username,
      ];
      Activitys::add($requestActivity);


      if ($dtUser) {
        $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
      } else {
        $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
      }

      return response()->json($return);
    } else {

      return $validator->messages();
    }
  }



  public function desamain(Request $request)
  {
    $this->data['title'] = 'Desa';
    $this->data['mn_active'] = 'pengguna';
    $this->data['submn_active'] = 'desa';
    $this->data['smallTitle'] = "";
    return view('pengguna' . '.' . 'desa' . '.main')->with('data', $this->data);
  }


  public function Desadatagrid(Request $request)
  {
    $data = Users::getUserDesa($request);
    return response()->json($data);
  }

  public function desaform(Request $request)
  {
    $data['id'] = $request->id;
    $data['data'] = (!empty($request->id)) ? Users::join('reff_desa', 'reff_desa.id', 'data_users.desa_id')->find($request->id) : "";
    $data['kecamatan'] = Kecamatan::orderby('kecamatan_nama', 'asc')->get();
    if (!empty($request->id)) {
      $data['desa'] = Desa::where('kecamatan_id', $data['data']->kecamatan_id)->get();
    }
    $data['submn_active'] = 'desa';
    $content = view($this->menuActive . '.' . 'desa' . '.form', $data)->render();
    return ['status' => 'success', 'content' => $content];
  }

  public function desasave(Request $request)
  {

    $rules = array(
      // 'email'         => 'required',
      'username'      => 'required',
      'nama'          => 'required',
      'desa_id'          => 'required',
    );
    $messages = array(
      'required'  => 'Kolom Harus Diisi',
    );

    $validator  = Validator::make($request->all(), $rules, $messages);
    if (!$validator->fails()) {

      $dtUser               = (!empty($request->id)) ? Users::find($request->id) : new Users;

      $dtUser->username     = $request->username;
      $dtUser->email        = $request->email;
      $dtUser->password     = bcrypt($request->username);
      $dtUser->nama         = $request->nama;
      $dtUser->level_user   = '6';
      $dtUser->is_banned    = '0';
      $dtUser->desa_id    = $request->desa_id;
      $dtUser->kecamatan_id    = $request->kecamatan_id;

      $dtUser->save();

      $dtDesa               =  (!empty($request->id)) ?  Desa::find($request->desa_id) : new Desa;
      $dtDesa->desa_lurah   = $request->desa_lurah;
      $dtDesa->desa_telp   = $request->desa_telp;
      $dtDesa->save();

      $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
      $requestActivity = [
        'action_type'   =>  $act . ' data',
        'message'       =>  $act . ' Data Desa ' . $request->username,
        'created_name'       =>  Auth::getUser()->username,
      ];
      Activitys::add($requestActivity);


      if ($dtDesa) {
        $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
      } else {
        $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
      }

      return response()->json($return);
    } else {

      return $validator->messages();
    }
  }

  // user hibah 
  public function hmain(Request $request)
  {
    $this->data['title'] = 'User Hibah';
    $this->data['mn_active'] = 'pengguna hibah';
    $this->data['submn_active'] = 'user hibah';
    $this->data['smallTitle'] = "";

    return view('hibah.user.main')->with('data', $this->data);
  }

  public function hdatagrid(Request $request)
  {
    $data = Users::getUserHibah($request);
    return response()->json($data);
  }

  public function hdetail(Request $request)
  {
    $id = $request->id;
    $data['data'] = Users::find($id);

    if (!empty($data['data'])) {
      $content = view('hibah.user.show', $data)->render();

      return ['status' => 'success', 'content' => $content, 'data' => $data];
    } else {
      return ['status' => 'failed', 'content' => ''];
    }
  }

  public function hform(Request $request)
  {
    $data['data'] = (!empty($request->id)) ? Users::find($request->id) : "";

    $content = view('hibah.user.form', $data)->render();
    return ['status' => 'success', 'content' => $content];
  }

  public function hsave(Request $request)
  {

    $rules = array(
      'email'         => 'required',
      'username'      => 'required',
      'nama'          => 'required',
    );
    $messages = array(
      'required'  => 'Kolom Harus Diisi',
    );

    $validator  = Validator::make($request->all(), $rules, $messages);
    if (!$validator->fails()) {

      $dtUser               = (!empty($request->id)) ? Users::find($request->id) : new Users;
      $dtUser->username     = $request->username;
      $dtUser->email        = $request->email;
      $dtUser->password     = bcrypt($request->username);
      $dtUser->nama         = $request->nama;
      // $dtUser->gender       = $request->jenis_kelamin;
      // $dtUser->address      = $request->alamat;
      // $dtUser->phone        = $request->phone;
      // if (!empty($request->photo)) {
      //   $ukuranFile = filesize($request->photo);
      //   $ext_foto         = $request->photo->getClientOriginalExtension();
      //   $filename         = date('Ymd-His') . "_" . $request->username . "." . $ext_foto;
      //   $temp_foto        = 'uploads/users/Admin/';
      //   $proses           = $request->photo->move($temp_foto, $filename);
      //   $dtUser->photo    = $filename;
      // }
      $dtUser->level_user   = '99';
      $dtUser->is_banned    = '0';
      $dtUser->save();

      $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
      $requestActivity = [
        'action_type'   =>  $act . ' data',
        'message'       =>  $act . ' Data ' . $request->username,
        'created_name'       =>  Auth::getUser()->username,
      ];
      Activitys::add($requestActivity);


      if ($dtUser) {
        $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
      } else {
        $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
      }

      return response()->json($return);
    } else {

      return $validator->messages();
    }
  }


  //Relasi user hibah 
  public function hrmain(Request $request)
  {
    $this->data['title'] = 'Relasi User Hibah';
    $this->data['mn_active'] = 'relasi';
    $this->data['submn_active'] = 'relasi';
    $this->data['smallTitle'] = "";

    return view('hibah.ruser.main')->with('data', $this->data);
  }

  public function hrdatagrid(Request $request)
  {
    $data = Users::getRUserHibah($request);
    return response()->json($data);
  }



  public function hrform(Request $request)
  {
    $data['users'] =  Users::where('level_user', 3)->where('is_banned', 0)->get();
    $data['opd'] =  Skpd::orderby('skpd_nama', 'ASC')->get();

    $content = view('hibah.ruser.form', $data)->render();
    return ['status' => 'success', 'content' => $content];
  }

  public function hrsave(Request $request)
  {

    $rules = array(
      'email'         => 'required',
      'username'      => 'required',
      'nama'          => 'required',
    );
    $messages = array(
      'required'  => 'Kolom Harus Diisi',
    );

    $validator  = Validator::make($request->all(), $rules, $messages);
    if (!$validator->fails()) {

      $dtUser               = (!empty($request->id)) ? Users::find($request->id) : new Users;
      $dtUser->username     = $request->username;
      $dtUser->email        = $request->email;
      $dtUser->password     = bcrypt($request->username);
      $dtUser->nama         = $request->nama;
      // $dtUser->gender       = $request->jenis_kelamin;
      // $dtUser->address      = $request->alamat;
      // $dtUser->phone        = $request->phone;
      // if (!empty($request->photo)) {
      //   $ukuranFile = filesize($request->photo);
      //   $ext_foto         = $request->photo->getClientOriginalExtension();
      //   $filename         = date('Ymd-His') . "_" . $request->username . "." . $ext_foto;
      //   $temp_foto        = 'uploads/users/Admin/';
      //   $proses           = $request->photo->move($temp_foto, $filename);
      //   $dtUser->photo    = $filename;
      // }
      $dtUser->level_user   = '99';
      $dtUser->is_banned    = '0';
      $dtUser->save();

      $act = (!empty($request->id)) ? 'Edit' : 'Tambah';
      $requestActivity = [
        'action_type'   =>  $act . ' data',
        'message'       =>  $act . ' Data ' . $request->username,
        'created_name'       =>  Auth::getUser()->username,
      ];
      Activitys::add($requestActivity);


      if ($dtUser) {
        $return = ['status' => 'success', 'code' => '200', 'message' => 'Data Berhasil Disimpan !!'];
      } else {
        $return = ['status' => 'error', 'code' => '500', 'message' => 'Data Gagal Disimpan !!'];
      }

      return response()->json($return);
    } else {

      return $validator->messages();
    }
  }
}
