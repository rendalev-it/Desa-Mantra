@extends('component.layout')

@section('extended_css')
    <style>
    .table-profile{
      margin: 20px 10px;
    }
    
    td{
      padding-right: 20px;
      padding-bottom: 15px;
      font-size: 14px;
      color: #141414;
    }
  </style>
@stop

@section('content')
<section class="page--header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-6">
          <h2 class="page--title h5">{{ $data['title'] }}</h2>
          <ul class="breadcrumb">
            <li class="breadcrumb-item active"><span>{{ $data['smallTitle'] }}</span></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="main--content">
    <div class="row gutter-20">
      <div class="col-md-12">
        <div class="panel">
            <div class="panel-content">
                <div class="row panel-profile">
                    <div class="col-md-3 text-center">
                        @if(Auth::getUser()->photo != null && is_file('uploads/users/'.Auth::getUser()->photo))
                        <img src="{!! url('uploads/users/'.Auth::getUser()->photo) !!}" alt="" class="rounded-circle">
                        @else
                            @if (Auth::getUser()->gender != 'Laki - Laki')
                            <img src="{!! url('assets/img/avatars/user_man.png') !!}" alt="" class="rounded-circle">
                            @else
                            <img src="{!! url('assets/img/avatars/user_girl.png') !!}" alt="" class="rounded-circle">
                            @endif
                    @endif
                    </div>
                    <div class="col-md-9">
                        <table>
                            <tr>
                                <td><b>Nama</b></td>
                                <td>{{ $user->nama }}</td>
                            </tr>
                            <tr>
                                <td><b>Username</b></td>
                                <td>{{ $user->username }}</td>
                            </tr>
                            <tr>
                                <td><b>Password</b></td>
                                <td><b>*****</b></td>
                            </tr>
                            <tr>
                                <td><b></b></td>
                                <td><button class="btn btn-sm btn-success" id="edit">Edit Profile</button></td>
                            </tr>

                        </table>
                    </div>
                </div>

                <form method="POST" action="{{ route('update_profile') }}" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <input type="hidden" name="id" value="{{ $user->id }}">
                    <div class="row panel-edit" style="display: none;">
                        <div class="col-md-3 text-center">
                            @if(Auth::getUser()->photo != null && is_file('uploads/users/'.Auth::getUser()->photo))
                        <img src="{!! url('uploads/users/'.Auth::getUser()->photo) !!}" alt="" class="rounded-circle">
                        @else
                            @if (Auth::getUser()->gender != 'Laki - Laki')
                            <img src="{!! url('assets/img/avatars/user_man.png') !!}" alt="" class="rounded-circle">
                            @else
                            <img src="{!! url('assets/img/avatars/user_girl.png') !!}" alt="" class="rounded-circle">
                            @endif
                    @endif
                            <br><br>
                            <input type="file" class="upload" onchange="loadFilePhoto(event)" name="foto" accept="image/*" class="form-control customInput input-sm">
                        </div>

                        <div class="col-md-9">
                            <table>
                                <tr>
                                    <td><b>Nama</b></td>
                                    <td width="400px">
                                        <input type="text" class="form-control" id="name" name="name" value="{{ $user->nama }}">

                                    </td>
                                </tr>
                                <tr>
                                    <td><b>Username</b></td>
                                    <td>
                                        <input type="text" class="form-control" id="username" readonly="" name="username" value="{{ $user->username }}">
                                    </td>
                                </tr>
                                <tr>
                                    <td><b>Password</b></td>
                                    <td><input type="password" class="form-control" autocomplete="new-password" name="password" placeholder="kosongi jika tidak ingin mengubah password"> </td>
                                </tr>

                                <tr>
                                    <td><b></b></td>
                                    <td>
                                        <button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-refresh"></i> Perbarui</button>
                                        <a href="#" class="btn btn-sm btn-success" id="kembali"> Kembali</a>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </form>
            </div>  
         </div>
         @if (Auth::getUser()->level_user==6)
            <form method="POST" action="{{ route('update_profil_desa') }}" enctype="multipart/form-data">
                {{ csrf_field() }}
                <input type="hidden" name="id" value="{{ $desa->id }}">
                <div class="panel">
                    <div class="panel-content">
                        
                        <div class="row" >
                        

                            <div class="col-md-6">
                            <div class="form-group">
                                <label for="">Desa</label>
                                <input type="text" readonly value="{{$desa->desa_nama}}" class="form-control form-control-sm">
                            </div>
                            <div class="form-group">
                                <label for="">Nama Kepala Desa</label>
                                <input type="text" name="desa_lurah" value="{{$desa->desa_lurah}}" class="form-control form-control-sm">
                            </div>
                            <div class="form-group">
                                <label for="">NIP</label>
                                <input type="text"  name="desa_nip" value="{{$desa->desa_nip}}" class="form-control form-control-sm">
                            </div>
                            </div>
                            <div class="col-md-6">
                            <div class="form-group">
                                <label for="">No.Telp</label>
                                <input type="text"  name="desa_telp" value="{{$desa->desa_telp}}" class="form-control form-control-sm">
                            </div>
                            <div class="form-group d-none">
                                <label for="">Latitude</label>
                                <input type="text"  name="desa_lat" value="{{$desa->desa_lat}}" class="form-control form-control-sm">
                            </div>
                            <div class="form-group d-none">
                                <label for="">Logitude</label>
                                <input type="text"  name="desa_long" value="{{$desa->desa_long}}" class="form-control form-control-sm">
                            </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-sm btn-primary">Perbarui</button>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </form>
        @endif
        @if (Auth::getUser()->level_user==5)
        <form method="POST" action="{{ route('update_profil_kec') }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            <input type="hidden" name="id" value="{{ $kec->id }}">
            <div class="panel">
                <div class="panel-content">
                    
                    <div class="row" >
                    

                        <div class="col-md-6">
                        <div class="form-group">
                            <label for="">Kecamatan</label>
                            <input type="text" readonly value="{{$kec->kecamatan_nama}}" class="form-control form-control-sm">
                        </div>
                        <div class="form-group">
                            <label for="">Nama Camat</label>
                            <input type="text" name="kecamatan_camat" value="{{$kec->kecamatan_camat}}" class="form-control form-control-sm">
                        </div>
                        <div class="form-group">
                            <label for="">NIP</label>
                            <input type="text"  name="kecamatan_nip" value="{{$kec->kecamatan_nip}}" class="form-control form-control-sm">
                        </div>
                        </div>
                        <div class="col-md-6">
                        <div class="form-group">
                            <label for="">No.Telp</label>
                            <input type="text"  name="kecamatan_telp" value="{{$kec->kecamatan_telp}}" class="form-control form-control-sm">
                        </div>
                       
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <button type="submit" class="btn btn-sm btn-primary">Perbarui</button>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </form>
    @endif
        </div>
    </div>
  </section>
@stop

@section('extended_js')
  <script type="text/javascript">
    $('button#edit').click(function(){
        $('.panel-edit').show();
        $('.panel-profile').hide();
    });

    $('#kembali').click(function(){
        $('.panel-edit').hide();
        $('.panel-profile').show();
    });

    function loadFilePhoto(event) {
        var image = URL.createObjectURL(event.target.files[0]);
        $('#preview-photo').fadeOut(function(){
            $(this).attr('src', image).fadeIn().css({
                '-webkit-animation' : 'showSlowlyElement 700ms',
                'animation'         : 'showSlowlyElement 700ms'
            });
        });
    };
  </script>
@stop
