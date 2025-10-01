<?php

namespace App\Http\Libraries;

use App\Models\ActivitySystems;
use App\Models\ActivityEdit;
use App\Models\Users;
use Auth;

class Activitys
{
	public static function add($request)
	{
		$user = Users::find(Auth::id());

		$addActivity = new ActivitySystems;
		$addActivity->created_at = date("Y-m-d H:i:s");
		$addActivity->action_type = $request['action_type'];
		$addActivity->creator_id = $user->id;
		$addActivity->level_user = $user->level_user;
		$addActivity->created_name = $user->nama;
		$addActivity->ip_address = $_SERVER['REMOTE_ADDR'];
		$addActivity->message = $request['message'];
		$addActivity->save();

		if ($addActivity) {
			$return = ['status' => 'success', 'code' => '200', 'message' => 'Aktivitas Berhasil Disimpan !!', 'data' => $addActivity];
		} else {
			$return = ['status' => 'error', 'code' => '500', 'message' => 'Aktivitas Gagal Disimpan !!', 'data' => ''];
		}
		return $return;
	}


	public static function addactivity($request)
	{
		$user = Users::find(Auth::id());

		$addActivity = new ActivityEdit;
		$addActivity->created_at = date("Y-m-d H:i:s");
		$addActivity->id_data_user = $user->id;
		$addActivity->level_user = $user->level_user;
		$addActivity->created_name = $user->nama;
		$addActivity->from_deskripsi = $request['from_deskripsi'];
		$addActivity->to_deskripsi = $request['to_deskripsi'];
		$addActivity->id_form_usulan = $request['id_form_usulan'];
		$addActivity->kolom = $request['kolom'];
		$addActivity->save();

		if ($addActivity) {
			$return = ['status' => 'success', 'code' => '200', 'message' => 'Aktivitas Berhasil Disimpan !!', 'data' => $addActivity];
		} else {
			$return = ['status' => 'error', 'code' => '500', 'message' => 'Aktivitas Gagal Disimpan !!', 'data' => ''];
		}
		return $return;
	}
}
