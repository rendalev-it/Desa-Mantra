<div class="panel panel-form">

  <div class="panel-heading panel-add">
    <h3 class="panel-title"><i class="fa fa-plus-square m-r-10"></i> Form {{$smallTitle}} </h3>
  </div>
  <div class="panel-content">
    <form class="form-save p-t-10">
      @if(!empty($data))
        <input type="hidden" class="form-control" name="id" value="{{$data->jadwal_desa_id}}">
      @endif   
        
          <div class="form-group row m-b-0">
            <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Kecamatan <span class='text-red'>*</span></span>
            <div class="col-md-9">
              <select name="kecamatan_id" id="kecamatan_id" class="form-control form-control-sm">
                @foreach ($kecamatan as $i=>$k )
                    @if(!empty($data))
                      @if($data->kecamatan_id==$k->id)
                      <option value="{{$k->id}}" @if(!empty($data)) {{($data->kecamatan_id==$k->id)?'selected':''}} @endif>{{$k->kecamatan_nama}}</option>
                      @endif
                    @else
                      @if($i++==0)
                      <option value="">--Pilih Kecamatan--</option>
                      @endif
                      <option value="{{$k->id}}" @if(!empty($data)) {{($data->kecamatan_id==$k->id)?'selected':''}} @endif>{{$k->kecamatan_nama}}</option>
                  @endif
                @endforeach
              </select>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">

          <div class="form-group row m-b-0">
            <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Desa<span class='text-red'>*</span></span>
            <div class="col-md-9">
              <select name="desa_id" id="desa_id" class="form-control form-control-sm">
                @if(!empty($data))
                @foreach ($desa as $i=>$d )
                    @if(!empty($data))
                      @if($data->desa_id==$d->id)
                      <option value="{{$d->id}}" @if(!empty($data)) {{($data->desa_id==$d->id)?'selected':''}} @endif>{{$d->desa_nama}}</option>
                      @endif
                    @else
                      @if($i++==0)
                      <option value="">--Pilih Kecamatan--</option>
                      @endif
                      <option value="{{$d->id}}" @if(!empty($data)) {{($data->desa_id==$d->id)?'selected':''}} @endif>{{$d->desa_nama}}</option>
                  @endif
                @endforeach
                @endif
              </select>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">
        
        
        
          <div class="form-group row m-b-0">
            <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Tanggal Awal <span class='text-red'>*</span></span>
            <div class="col-md-9">
              <input name="tgl_awal" id='tgl_awal' required="required" autocomplete='off' class="form-control form-control-sm" placeholder="masukkan disini" @if(!empty($data)) value="{{$data->tgl_awal}}"  @endif>
             </div>
          </div>
          <hr class="m-t-10 m-b-10">
        
       
        
          <div class="form-group row m-b-0">
            <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Tanggal Akhir <span class='text-red'>*</span></span>
            <div class="col-md-9">
              <input name="tgl_akhir" id='tgl_akhir'  required="required" autocomplete='off' class="form-control form-control-sm" placeholder="masukkan disini" @if(!empty($data)) value="{{$data->tgl_akhir}}"  @endif>
             </div>
          </div>
          <hr class="m-t-10 m-b-10">
        </div>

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
$('#tgl_awal').datetimepicker({weekStart: 0, todayBtn:  1, minDate:1, autoclose: 1, todayHighlight: 1, startView: 2, minView: 2, forceParse: 0, });
$('#tgl_akhir').datetimepicker({weekStart: 0, todayBtn:  1, minDate:1, autoclose: 1, todayHighlight: 1, startView: 2, minView: 2, forceParse: 0, });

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

$('#kecamatan_id').chosen();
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
       url: "{!!route('saveTahapandesa')!!}",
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
    var isu_nama = $('#isu_nama').val();
    if (isu_nama != '') {
     
        $.post("{!! route('getIsu') !!}", {isu_nama:isu_nama}).done(function(data){
          if (data.status == 'success') {
            $('#grMail').attr('class','form-group has-error');
            $('#icon_email').attr('class','iconStatus text-red');
            $('#icon_email').html('<i class="fa fa-warning"></i>');
            $('.errorMail').html('Nama Isu Sudah ada');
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