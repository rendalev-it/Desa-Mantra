<div class="panel panel-form">

  <div class="panel-heading panel-add">
    <h3 class="panel-title"><i class="fa fa-plus-square m-r-10"></i> Form {{$smallTitle}} </h3>
  </div>
  <div class="panel-content">
    <form class="form-save p-t-10">
      @if(!empty($data))
        <input type="hidden" class="form-control" name="id" value="{{$data->desa_pengecualian_id}}">
      @endif   
         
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
        <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Isu<span class='text-red'>*</span></span>
        <div class="col-md-9">
          <select name="isu_id" id="isu_id" class="form-control form-control-sm">
              <option value="">--Pilih Isu--</option>
              @foreach ($isu as $b )
                <option value="{{$b->isu_id}}" @if(!empty($data)) {{($isu_id==$b->isu_id)?'selected':''}} @endif>{{$b->isu_nama}}</option>
              @endforeach
          </select>
        </div>
      </div>
      <hr class="m-t-10 m-b-10">
      
      <div class="form-group row m-b-0">
        <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Kamus<span class='text-red'>*</span></span>
        <div class="col-md-9">
          <select name="kamus_id" id="kamus_id" class="form-control form-control-sm">
              <option value="">--Pilih Kamus--</option>
              @if(!empty($data))
              @foreach ($kamus as $b )
                <option value="{{$b->kamus_id}}" @if(!empty($data)) {{($data->kamus_id==$b->kamus_id)?'selected':''}} @endif>{{$b->kamus_nama}}</option>
              @endforeach
            @endif
          </select>
        </div>
      </div>
      <hr class="m-t-10 m-b-10">

      <div class="form-group row m-b-0" >
        <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Jenis <span class='text-red'>*</span></span>
        <div class="col-md-9">
          <select name="jenis" id="" class="form-control">
            <option value="">::Pilih::</option>
            <option value="wajib"  @if(!empty($data)) @if($data->is_wajib==1)selected @endif @endif>Wajib</option>
            <option value="tidak_boleh"  @if(!empty($data)) @if($data->is_tidak_boleh==1)selected @endif @endif>Tidak Boleh Input</option>
          </select>
        </div>
      </div>
      <hr class="m-t-10 m-b-10" >
    
     
      
      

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
$('#setting_batasan_pagu').maskMoney({prefix:'', allowNegative: false, thousands:'.', decimal:',', precision:0, affixesStay: false});
$('#kecamatan_id').chosen();
$('#isu_id').chosen();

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
    
    
    $('#isu_id').on('change',function(){
      $.post("{!! route('getKamus') !!}", {isu_id:$(this).val()}).done(function(data){
              if (data.status == 'success') {
                $('#kamus_id').html('<option value="">--Pilih Kamus--</option>');
                $.each(data.data,function (index, kolom){
                  $('#kamus_id').append('<option value="'+kolom.kamus_id+'">'+kolom.kamus_nama+'</option>');
                })
                
              }else{
                $('#kamus_id').html('<option value="">--Pilih Kamus--</option>');
              }
            });
    });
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
       url: "{!!route('savedesaPengecualian')!!}",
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


  

  function disabledBtn() {
        var stMail = $('#statusMail').val();
        if (stMail == 'Ready') {
          $('.btn-submit').removeAttr('disabled');
        }else{
          $('.btn-submit').attr('disabled', true);
        }
    }

</script>