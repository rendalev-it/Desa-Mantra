<?php

namespace App\Http\Controllers;

use App\Models\Changelog;
use Validator, Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChangelogController extends Controller
{
    private $title = "Changelog Sistem";
    private $menuActive = "changelog";
    private $submnActive = "main";

    public function main()
    {
        $this->data['title'] = $this->title;
        $this->data['mn_active'] = $this->menuActive;
        $this->data['submn_active'] = $this->submnActive;
        $this->data['smallTitle'] = "";
        return view('operator.changelog.main')->with('data', $this->data);
    }


    public function datagrid(Request $request)
    {
        $data = Changelog::getJson($request);
        return $data;
    }

    public function form(Request $request)
    {
        $this->data['title'] = $this->title;
        $this->data['mn_active'] = $this->menuActive;
        $this->data['submn_active'] = $this->submnActive;
        $this->data['smallTitle'] = "";
        $data['data'] = (!empty($request->id)) ? Changelog::find($request->id) : "";
        $data['versi'] = Changelog::selectRaw('max(id) as id')->first()->id + 1;
        return view('operator.changelog.form', $data)->with('data', $this->data);
    }

    public function save(Request $request)
    {

        $rules = array(
            'versi'         => 'required',
            'deskripsi'          => 'required',
            'tanggal'          => 'required',
        );
        $messages = array(
            'required'  => 'Kolom Harus Diisi',
        );

        $validator  = Validator::make($request->all(), $rules, $messages);
        if (!$validator->fails()) {

            $dtChangelog               = (!empty($request->id)) ? Changelog::find($request->id) : new Changelog;
            if (empty($request->id)) {
                $id = Changelog::selectRaw('max(id) as id')->first()->id + 1;
                $dtChangelog->id     = $id;
            }
            $dtChangelog->versi     = $request->versi;
            $dtChangelog->deskripsi         = $request->deskripsi;
            $dtChangelog->tanggal   = $request->tanggal;
            $dtChangelog->save();

            if ($dtChangelog) {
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
