<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Models\Users;
use App\Http\Libraries\CompresImage;
use App\Models\Desa;
use App\Models\Kecamatan;
use Auth, Redirect, Validator, Session, Hash, DB;

class ProfileController extends Controller
{
    private $title = "My Profil";
    private $menuActive = "profile";
    private $submnActive = "";

    public function index()
    {
        $this->data['title'] = $this->title;
        $this->data['mn_active'] = $this->menuActive;
        $this->data['submn_active'] = $this->submnActive;
        $this->data['smallTitle'] = "";

        $data['user'] = Users::find(Auth::getUser()->id);
        if (Auth::getUser()->level_user == 6) {
            $data['desa'] = Desa::where('id', Auth::getUser()->desa_id)->first();
        }
        if (Auth::getUser()->level_user == 5) {
            $data['kec'] = Kecamatan::where('id', Auth::getUser()->kecamatan_id)->first();
        }
        return view('profile.main', $data)->with('data', $this->data);
    }

    public function update(Request $request)
    {
        // return $request->all();
        $id = $request->id;

        $pass = bcrypt($request->password);
        $cekMail = Users::find($id);

        $profile            = Users::find($id);
        $profile->nama      = $request->name;
        if ($request->password != null) {
            $profile->password = $pass;

            $dtUpdate['password'] = $pass;
            if (DB::connection('mysql2')->table('users')->where('username', $profile->username)->count()) {
                DB::connection('mysql2')->table('users')->where('username', $profile->username)->update($dtUpdate);
            }
        }

        if (!empty($request->foto)) {
            $image = $request->file('foto');
            $ext_foto = $request->foto->getClientOriginalExtension();
            $nameImage = md5(date('YmdHis') . $request->username) . '.' . $ext_foto;
            $imageUploadPath = public_path() . '/uploads/users/' . $nameImage;
            $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);
            $imageTemp = $_FILES["foto"]["tmp_name"];
            $compressedImage = CompresImage::compressImage($imageTemp, $imageUploadPath, 20);
            $profile->photo = $nameImage;
        }
        $profile->save();

        if ($profile) {
            return redirect(route('myprofile'));
        }
    }


    public function updatedesa(Request $request)
    {
        // return $request->all();
        $id = $request->id;

        $profile            = Desa::find($id);
        $profile->desa_lurah      = $request->desa_lurah;
        $profile->desa_nip      = $request->desa_nip;
        $profile->desa_telp      = $request->desa_telp;
        $profile->desa_lat      = $request->desa_lat;
        $profile->desa_long      = $request->desa_long;
        $profile->save();

        if ($profile) {
            return redirect(route('myprofile'));
        }
    }

    public function updatekec(Request $request)
    {
        // return $request->all();
        $id = $request->id;

        $profile            = Kecamatan::find($id);
        $profile->kecamatan_camat      = $request->kecamatan_camat;
        $profile->kecamatan_nip      = $request->kecamatan_nip;
        $profile->kecamatan_telp      = $request->kecamatan_telp;
        $profile->save();

        if ($profile) {
            return redirect(route('myprofile'));
        }
    }
}
