<div class="panel panel-form">
  <div class="panel-heading panel-add">
    <h3 class="panel-title"><i class="fa fa-plus-square m-r-10"></i> Form {{$submn_active}}</h3>
  </div>
  <div class="panel-content">
    <form class="form-save p-t-10">
      @if(!empty($data))
        <input type="hidden" class="form-control" name="id" value="{{$id}}">
      @endif

      


      <div class="row">
        <div class="col-md-6 col-sm-12 col-xs-12">

          <div class="form-group row m-b-0">
            <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Nama Desa<span class='text-red'>*</span></span>
            <div class="col-md-9">
              <input type="text" readonly   autocomplete='off' class="form-control form-control-sm" placeholder="masukkan nama lengkap" @if(!empty($data)) value="{{$data->desa_nama}}" @endif>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">

          <div class="form-group row m-b-0">
            <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Nama Kepala Desa<span class='text-red'>*</span></span>
            <div class="col-md-9">
              <input type="text" name="desa_lurah" id='desa_lurah' required="required" autocomplete='off' class="form-control form-control-sm" placeholder="ketik disini.." @if(!empty($data)) value="{{$data->desa_lurah}}" @endif>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">
       
          <div class="form-group row m-b-0">
            <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Nomor Telepon<span class='text-red'>*</span></span>
            <div class="col-md-9">
              <input type="text" name="desa_telp" id='desa_telp' required="required" autocomplete='off' class="form-control form-control-sm" placeholder="ketik disini.." @if(!empty($data)) value="{{$data->desa_telp}}" @endif>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">

        </div>
        <div class="col-md-6 col-sm-12 col-xs-12">

          <div class="form-group row m-b-0">
            <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Kecamatan<span class='text-red'>*</span></span>
            <div class="col-md-9">
              <select name="kecamatan_id" id="kecamatan_id" class="form-control form-control-sm">
                  <option value="">--Pilih Kecamatan--</option>
                @foreach ($kecamatan as $b )
                  <option value="{{$b->id}}" @if(!empty($data)) {{($data->kecamatan_id==$b->id)?'selected':''}} @endif>{{$b->kecamatan_nama}}</option>
                @endforeach
              </select>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">

          <div class="form-group row m-b-0">
            <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Desa<span class='text-red'>*</span></span>
            <div class="col-md-9">
              <select name="desa_id" id="desa_id" class="form-control form-control-sm">
                  <option value="">--Pilih Desa--</option>
                  @if(!empty($data))
                  @foreach ($desa as $b )
                    <option value="{{$b->id}}" @if(!empty($data)) {{($data->desa_id==$b->id)?'selected':''}} @endif>{{$b->desa_nama}}</option>
                  @endforeach
                @endif
              </select>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">

          <div class="form-group row m-b-0">
            <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Email<span class='text-red'>*</span></span>
            <div class="col-md-9">
              <input name="email" id='email' onkeyup="cekMail()" required="required" autocomplete='off' class="form-control form-control-sm" placeholder="masukkan email" @if(!empty($data)) value="{{$data->email}}" readonly="" @endif>
              <div class='iconStatus text-green' id='icon_email'></div>
              <p class='messageError errorMail'></p>
              <input type='hidden' name='statusMail' @if(empty($data)) value='Exist' @else value='Ready' @endif id='statusMail' class='form-control'>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">

          <div class="form-group row m-b-0">
            <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Username<span class='text-red'>*</span></span>
            <div class="col-md-9">
              <input type="text" name="username" id='username' onkeyup="cekUsername()" required="required" autocomplete='off' class="form-control form-control-sm" placeholder="masukkan username" @if(!empty($data)) value="{{$data->username}}" readonly="" @endif>
              <div class='iconStatus text-green' id='icon_ussername'></div>
              <p class='messageError errorUsername'></p>
              <input type='hidden' name='statusUsername' @if(empty($data)) value='Exist' @else value='Ready' @endif id='statusUsername' class='form-control'>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">

          <div class="form-group row m-b-0">
            <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Nama Akun<span class='text-red'>*</span></span>
            <div class="col-md-9">
              <input type="text" name="nama" id='nama' required="required" autocomplete='off' class="form-control form-control-sm" placeholder="masukkan nama lengkap" @if(!empty($data)) value="{{$data->nama}}" @endif>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">

        </div>
       
      </div>
      <hr class="m-t-10 m-b-10">
      <div class="text-right">
        <button type="button" class="btn btn-sm btn-rounded btn-outline-warning btn-cancel"><i class="fa fa-chevron-left fs-14 m-r-5"></i> Kembali</button>
        <button type="submit" class="btn btn-sm btn-rounded btn-primary btn-submit">Simpan <i class="fa fa-save fs-14 m-l-5"></i></button>
      </div>
    </form>
  </div>
</div>

<script type="text/javascript">

$('#kecamatan_id').chosen();

    $('#kecamatan_id').on('change',function(){
      $.post("{!! route('getDesa') !!}", {kecamatan_id:$(this).val()}).done(function(data){
              if (data.status == 'success') {
                $('#desa_id').html('<option value="">--Pilih Desa--</option>');
                $.each(data.data,function (index, kolom){
                  $('#desa_id').append('<option value="'+kolom.id+'">'+kolom.desa_nama+'</option>');
                })
                
              }else{
                $('#desa_id').html('<option value="">--Pilih Desa--</option>');
              }
            });
    });
    var onLoad = (function() {
        $('.panel-form').animateCss('fadeInDown');
        disabledBtn();
    })();

    function disabledBtn() {
        var stMail = $('#statusMail').val();
        var stUsername = $('#statusUsername').val();
        if (stMail == 'Ready' && stUsername == 'Ready') {
          $('.btn-submit').removeAttr('disabled');
        }else{
          $('.btn-submit').attr('disabled', true);
        }
    }

  // function loadFilePhoto(event) {
  //     var image = URL.createObjectURL(event.target.files[0]);
  //     $('#preview-photo').fadeOut(function(){
  //         $(this).attr('src', image).fadeIn().css({
  //             '-webkit-animation' : 'showSlowlyElement 700ms',
  //             'animation'         : 'showSlowlyElement 700ms'
  //         });
  //     });
  // };

  function cekMail() {
    var email = $('#email').val();
    var atpos = email.indexOf("@");
    var dotpos = email.lastIndexOf(".");
    if (email != '') {
      if (atpos < 1 || dotpos < atpos+2 || dotpos+2 >= email.length) {
        $('#grMail').attr('class','form-group has-error');
        $('#icon_email').attr('class','iconStatus text-red');
        $('#icon_email').html('<i class="fa fa-warning"></i>');
        $('.errorMail').html('Email Tidak Sesuai');
        $('#statusMail').val('Exist');
        disabledBtn();
      }else{
        $.post("{!! route('getEmail') !!}", {email:email}).done(function(data){
          if (data.status == 'success') {
            $('#grMail').attr('class','form-group has-error');
            $('#icon_email').attr('class','iconStatus text-red');
            $('#icon_email').html('<i class="fa fa-warning"></i>');
            $('.errorMail').html('Email Telah Terdaftar');
            $('#statusMail').val('Exist');
            disabledBtn();
          }else{
            $('#grMail').attr('class','form-group');
            $('#icon_email').attr('class','iconStatus text-green');
            $('#icon_email').html('<i class="fa fa-check-circle"></i>');
            $('.errorMail').html('');
            $('#statusMail').val('Ready');
            disabledBtn();
          }
        });
      }
    }else{
      $('#grMail').attr('class','form-group');
      $('#icon_email').attr('class','iconStatus');
      $('#icon_email').html('');
      $('.errorMail').html('');
      $('#statusMail').val('Exist');
      disabledBtn();
    }
  }

  function cekUsername() {
    var username = $('#username').val();
    if (username != '') {
      $.post("{!! route('getUsername') !!}", {username:username}).done(function(data){
        if (data.status == 'success') {
          $('#grUsername').attr('class','form-group has-error');
          $('#icon_username').attr('class','iconStatus text-red');
          $('#icon_username').html('<i class="fa fa-warning"></i>');
          $('.errorUsername').html('Username Telah Terdaftar');
          $('#statusUsername').val('Exist');
          disabledBtn();
        }else{
          $('#grUsername').attr('class','form-group');
          $('#icon_username').attr('class','iconStatus text-green');
          $('#icon_username').html('<i class="fa fa-check-circle"></i>');
          $('.errorUsername').html('');
          $('#statusUsername').val('Ready');
          disabledBtn();
        }
      });
    }else{
      $('#grUsername').attr('class','form-group');
      $('#icon_username').attr('class','iconStatus');
      $('#icon_username').html('');
      $('.errorUsername').html('');
      $('#statusUsername').val('Exist');
      disabledBtn();
    }
  }

  $('.btn-cancel').click(function(e){
    e.preventDefault();
    $('.panel-form').animateCss('fadeOutUp');
    $('.other-page').fadeOut(function(){
      $('.other-page').empty();
      $('.main-layer').fadeIn();
    });
  });

  $('.btn-submit').click(function(e){
     e.preventDefault();
     $('.btn-submit').html('Please wait...').attr('disabled', true);
     var data  = new FormData($('.form-save')[0]);
     $.ajax({
       url: "{{ route('saveUserDesa') }}",
       type: 'POST',
       data: data,
       async: true,
       cache: false,
       contentType: false,
       processData: false
     }).done(function(data){
       $('.form-save').validate(data, 'has-error');
       if(data.status == 'success'){
         swal("Success !", data.message, "success");
         $('.other-page').fadeOut(function(){
           $('.other-page').empty();
           $('.main-layer').fadeIn();
           datagrid.reload();
         });
       } else if(data.status == 'error') {
         $('.btn-submit').html('Simpan <i class="fa fa-save fs-14 m-l-5"></i>').removeAttr('disabled');
         swal('Waduh !', data.message, 'warning');
       } else {
         var n = 0;
         for(key in data){
           if (n == 0) {var dt0 = key;}
           n++;
         }
         $('.btn-submit').html('Simpan <i class="fa fa-save fs-14 m-l-5"></i>').removeAttr('disabled');
         swal('Waduh !', 'Kolom '+dt0+' Tidak Boleh Kosong !!', 'error');
       }
     }).fail(function() {
       swal("MAAF !","Terjadi Kesalahan, Silahkan Ulangi Kembali !!", "warning");
       $('.btn-submit').html('Simpan <i class="fa fa-save fs-14 m-l-5"></i>').removeAttr('disabled');
     });
   });
</script>