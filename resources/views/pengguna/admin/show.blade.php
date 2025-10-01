<div class="box box-primary b-t-non" id='panel-add'>
  <h4 class="labelBlue">
      <i class="fa fa-info iconLabel m-r-5"></i> Detail 
  </h4>

  <div class="panel">
    <div class="panel-content p-b-15">
     
      <div class="row">
          <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 p-0">
              <div class="form-group row m-b-0">
                <label class="label-text text-md-right col-form-label col-md-4 col-sm-4 col-xs-6 m-b-0">Email</label>
                <label class="col-form-label m-t-0 m-b-0">: {{ $data->email }}</label>
              </div>

              <div class="form-group row m-b-0">
                <label class="label-text text-md-right col-form-label col-md-4 col-sm-4 col-xs-6 m-b-0">Username</label>
                <label class="col-form-label m-t-0 m-b-0">: {{ $data->username }}</label>
              </div>

              <div class="form-group row m-b-0">
                <label class="label-text text-md-right col-form-label col-md-4 col-sm-4 col-xs-6 m-b-0">Nama</label>
                <label class="col-form-label m-t-0 m-b-0">: {{ $data->nama }}</label>
              </div>

          </div>
          <div class='clearfix p-b-5'></div>

          {{-- <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 p-0">
              <center>
                  @if (empty($data->photo))
                      @if ($data->gender == 'Laki - Laki')
                        <img src="{!! url('assets/img/avatars/user_man.png') !!}" class="img-polaroid m-r-4" style="object-fit: cover;" height="150px" width="150px">
                      @else
                        <img src="{!! url('assets/img/avatars/user_girl.png') !!}" class="img-polaroid m-r-4" style="object-fit: cover;" height="150px" width="150px">
                      @endif
                  @else
                      <img src="{!! url('uploads/users/Admin/'.$data->photo) !!}" style="object-fit: cover;" class="img-polaroid m-r-4" height="150px" width="150px">
                  @endif
              </center>
          </div>
          <div class='clearfix p-b-5'></div> --}}
      </div>
      
      <hr>
      <div class="text-right">
        <button type="button" class="btn btn-sm btn-rounded btn-outline-warning btn-cancel"><i class="fa fa-chevron-left fs-14 m-r-5"></i> Kembali</button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  var onLoad = (function() {
    $('#panel-add').animateCss('fadeInDown');
  })();

  $('.btn-cancel').click(function(e){
    e.preventDefault();
    $('#panel-add').animateCss('fadeOutUp');
    $('.other-page').fadeOut(function(){
      $('.other-page').empty();
      $('.main-layer').fadeIn();
    });
  });

</script>
