<div class="panel panel-form">

  <div class="panel-heading panel-add">
    <h3 class="panel-title"><i class="fa fa-plus-square m-r-10"></i> Form  {{ $smallTitle }}</h3>
  </div>

  <div class="panel-content">
    <form class="form-save p-t-10">
      @if(!empty($data))
        <input type="hidden" class="form-control" name="id" value="{{$data->id}}">
      @endif
    
        <div class="col-md-6 col-sm-6 col-xs-12">
          <div class="form-group row m-b-0">
            <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Nama Bidang<span class='text-red'>*</span></span>
            <div class="col-md-9">
              <input name="bidang_nama" id='bidang_nama' onkeyup="cekBidang()" required="required" autocomplete='off' class="form-control form-control-sm" placeholder="masukkan disini" @if(!empty($data)) value="{{$data->bidang_nama}}"  @endif>
              <div class='iconStatus text-green' id='icon_email'></div>
              <p class='messageError errorMail'></p>
              <input type='hidden' name='statusMail' @if(empty($data)) value='Exist' @else value='Ready' @endif id='statusMail' class='form-control'>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">

        </div>
        
        <div class='clearfix p-b-5'></div>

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
    var onLoad = (function() {
        $('.panel-form').animateCss('fadeInDown');
    })();

  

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
       url: "{!!route('saveBidang')!!}",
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


   function cekBidang() {
    var bidang_nama = $('#bidang_nama').val();
    if (bidang_nama != '') {
     
        $.post("{!! route('getBidang') !!}", {bidang_nama:bidang_nama}).done(function(data){
          if (data.status == 'success') {
            $('#grMail').attr('class','form-group has-error');
            $('#icon_email').attr('class','iconStatus text-red');
            $('#icon_email').html('<i class="fa fa-warning"></i>');
            $('.errorMail').html('Nama Bidang Sudah ada');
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
      
    }else{
      $('#grMail').attr('class','form-group');
      $('#icon_email').attr('class','iconStatus');
      $('#icon_email').html('');
      $('.errorMail').html('');
      $('#statusMail').val('Exist');
      disabledBtn();
    }
  }

  function disabledBtn() {
        var stMail = $('#statusMail').val();
        if (stMail == 'Ready') {
          $('.btn-submit').removeAttr('disabled');
        }else{
          $('.btn-submit').attr('disabled', true);
        }
    }

</script>