<div class="panel panel-form">

  <div class="panel-heading panel-add">
    <h3 class="panel-title"><i class="fa fa-plus-square m-r-10"></i> Form File </h3>
  </div>
  <div class="panel-content">
    <form class="form-save p-t-10" enctype="multipart/form-data">
      @if(!empty($data))
        <input type="hidden" class="form-control" name="id" value="{{$data->file_id}}">
      @endif   
         
        <div class="col-md-10 col-sm-6 col-xs-12">
          <div class="form-group row m-b-0">
            <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Tahun <span class='text-red'>*</span></span>
            <div class="col-md-9">
              <select name="tahun" id="tahun" class="form-control form-control-sm">
                <option value="">--Pilih Tahun--</option>
                @for ($tahun=2020; $tahun<=(date('Y')+2); $tahun++ )
                  <option value="{{$tahun}}" @if(!empty($data)) {{($data->tahun==$tahun)?'selected':''}} @else {{($tahun==(date('Y')))?'selected':''}} @endif>{{$tahun}}</option>
                @endfor
              </select>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">
          <div class="form-group row m-b-0">
            <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Nama <span class='text-red'>*</span></span>
            <div class="col-md-9">
              <input type="text" name="nama_file" class="form-control form-control-sm" @if(!empty($data))  value="{{$data->nama_file}}" @endif>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">
          <div class="form-group row m-b-0">
            <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">File <span class='text-red'>*</span></span>
            <div class="col-md-9">
              @if (!empty($data))
                  <span>{{$data->file}}</span>
                  <br>
              @endif
              <input type="file" name="file">
              <br>
              <small class="text-red">*biarkan kosong jika tidak ingin merubah file</small>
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
       url: "{!!route('savefile')!!}",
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