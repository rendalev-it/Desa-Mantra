@php

    $tahunaktif = App\Models\TahunAktif::where('is_aktif','1')->first()->tahun;
@endphp

<header class="navbar navbar-fixed bluegradient" >
  {{-- <div class="navbar--header blue-gradient"> --}}
  <div class="navbar--header" style="background-color: white !important;">
    <a href="{!! route('dashboard',$tahunaktif) !!}" class="logo text-center " style="padding: 10px !important; background-color: white !important;">
      <img src="{{ asset('AssetsDesaMantra')}}/jombangBaru.png" width="300px;" class="logo-jombang" alt="">
      {{-- <img src="{{ asset('AssetsDesaMantra')}}/jombangBaru.png" width="120" alt=""> --}}
      {{-- <h4>Nama Admin</h4> --}}
    </a>
    <a href="javascript:void(0)" class="navbar--btn text-black" data-toggle="sidebar" title="Toggle Sidebar">
      <i class="fa fa-bars"></i>
    </a>
  </div>
  <a href="javascript:void(0)" class="navbar--btn text-black" data-toggle="sidebar" title="Toggle Sidebar">
    <i class="fa fa-bars"></i>
  </a>

  <div class="navbar--nav ml-auto">
    <ul class="nav">
      <li class="nav-item" style="color: black;">
        <a href="" class="nav-link">
          {{-- <i class="fa fa-bell"></i> --}}
          Tahun Usulan {{$tahunaktif}}
        </a>
      </li>
      
      {{-- <li class="nav-item dropdown">
        <a href="javascript:void(0)" class="nav-link" data-toggle="dropdown">
          <span class="text-white">Tahun 2021</span>
        </a>
        <ul class="dropdown-menu">
          <li>
            <a href="javascript:void(0)" onclick="Kosong()">
              2021
            </a>
          </li>
          <li>
            <a href="javascript:void(0)" onclick="Kosong()">
              2022
            </a>
          </li>
        </ul>
      </li> --}}
      <li class="nav-item dropdown nav--user online">
        <a href="javascript:void(0)" class="nav-link" data-toggle="dropdown">
          @if(Auth::getUser()->photo != null && is_file('uploads/users/'.Auth::getUser()->photo))
            <img width="100px;" src="{!! url('uploads/users/'.Auth::getUser()->photo) !!}" alt="" class="rounded-circle">
          @else
            @if (Auth::getUser()->gender != 'Laki - Laki')
              <img width="100px;" src="{!! url('assets/img/avatars/user_man.png') !!}" alt="" class="rounded-circle">
            @else
              <img width="100px;" src="{!! url('assets/img/avatars/user_girl.png') !!}" alt="" class="rounded-circle">
            @endif
          @endif
          <span >{{ Auth::getUser()->username }}</span>
          <i class="fa fa-angle-down "></i>
        </a>
        <ul class="dropdown-menu">
          <li>
            <a href="{{route('myprofile')}}">
              <i class="far fa-user"></i>Profile
            </a>
          </li>
          <li>
            <a href="{!! route('logout') !!}">
              <i class="fa fa-power-off"></i>Logout
            </a>
          </li>
        </ul>
      </li>
    </ul>
  </div>
</header>
