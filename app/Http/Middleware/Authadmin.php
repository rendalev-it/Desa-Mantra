<?php

namespace App\Http\Middleware;

use App\Models\TahunAktif;
use Closure;
use Auth;

class Authadmin
{
  /**
   * Handle an incoming request.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \Closure  $next
   * @return mixed
   */
  public function handle($request, Closure $next)
  {
    $tahunaktif = TahunAktif::where('is_aktif', '1')->first()->tahun;
    if (Auth::check()) {
      if (Auth::user()->level_user == 1) {
        return $next($request);
      } else {
        // Auth::logout();
        $url = route('dashboard', $tahunaktif);
        return redirect($url)->with('title', 'Maaf !!')->with('message', 'Anda Bukan Admin !!')->with('type', 'warning');
      }
    } else {
      $url = route('login') . '?next_url=' . $request->path();
      return redirect($url);
    }
  }
}
