
<div class="panel panel-form">

  <div class="panel-heading panel-add">
    <h3 class="panel-title" ><i class="fa fa-plus-square m-r-10"></i> Form {{$smallTitle}} </h3>
    <span style="float:right">Usulan Maksimal : Rp. {{number_format($batas_usulan,0,',','.')}}</span> 
  </div>

  <div class="panel-content">
    <form class="form-save p-t-10" method="post" action="">
      @if(!empty($data))
        <input type="hidden" class="form-control" name="id" value="{{$data->usulan_id}}">
      @endif
    
      <input type="hidden" class="form-control"  placeholder="Harga" id="harga" readonly="">
      @if(empty($data))
      <input type="hidden" class="form-control"  id="id-qr" name="usulan_id_qr" value="{{url('/').'/view?v='.base64_encode(date('dmYhis'))}}" readonly="">
      <input type="hidden" class="form-control"  id="data-qr" name="usulan_qr" readonly="">
      @endif
     
      <input type="hidden" class="form-control"  placeholder="Harga" id="minimal" value="0" readonly="">
        <div class="col-md-12 col-md-6 col-xs-12 d-none">
          <div class="form-group row m-b-0">
            <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Bidang <span class='text-red'>*</span></span>
            <div class="col-md-10">
              <select name="bidang_id" id="bidang_id" class="form-control form-control-sm">
                <option value="">--Pilih Bidang--</option>
                @foreach ($bidang as $b )
                  <option value="{{$b->id}}" @if(!empty($data)) {{($data->bidang_id==$b->id)?'selected':''}} @endif>{{$b->bidang_nama}}</option>
                @endforeach
              </select>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">

        </div>

        <div class="col-md-12 col-md-6 col-xs-12">
          <div class="form-group row m-b-0">
            <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Isu Usulan <span class='text-red'>*</span></span>
            <div class="col-md-10">
              <select name="isu_id" id="isu_id" class="form-control form-control-sm">
                <option value="">--Pilih Isu--</option>
                @if(!empty($data))
                  @foreach ($isu as $b )
                    <option value="{{$b->isu_id}}" @if(!empty($data)) {{($data->isu_id==$b->isu_id)?'selected':''}} @endif>{{$b->isu_nama}}</option>
                  @endforeach
                @endif
              </select>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">

        </div>
        
        <div class="col-md-12 col-md-6 col-xs-12">
          <div class="form-group row m-b-0">
            <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Kamus Usulan <span class='text-red'>*</span></span>
            <div class="col-md-10">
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

        </div>

        <div class="col-md-12 col-md-6 col-xs-12">
          <div class="form-group row m-b-0">
            <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Manfaat <span class='text-red'>*</span></span>
            <div class="col-md-10">
              <input name="manfaat" id='manfaat'  required="required" autocomplete='off' class="form-control form-control-sm" placeholder="tulis manfaat" @if(!empty($data)) value="{{$data->kamus_satuan}}"  @endif>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">

        </div>
       
        <div class="col-md-12 col-md-6 col-xs-12">
          <div class="form-group row m-b-0">
            <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Jumlah Penerima <span class='text-red'>*</span></span>
            <div class="col-md-2">
              <input type="text" onkeypress="return event.charCode >= 48 && event.charCode <= 57" name="vol" id='vol'  required="required" autocomplete='off' class="form-control form-control-sm" placeholder="Jumlah" @if(!empty($data)) value="{{$data->kamus_satuan}}"  @endif>
            </div>
            <div class="col-md-2">
              <input name="satuan" id='satuan' readonly required="required" autocomplete='off' class="form-control form-control-sm" placeholder="Satuan" @if(!empty($data)) value="{{$data->kamus_satuan}}"  @endif>
            </div>
            <span class="label-text col-md-2 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Total <span class='text-red'>*</span></span>
            
            <div class="col-md-4">
              <input name="total" id='total' readonly required="required" autocomplete='off' class="form-control form-control-sm" placeholder="Rp." @if(!empty($data)) value="{{$data->kamus_satuan}}"  @endif>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">
          <div class="no_sk">

          </div>
          <div class="penerima">
          </div>
          <div class="text-right">
            <button type="button" class="btn btn-sm btn-rounded btn-outline-warning btn-cancel"><i class="fa fa-chevron-left fs-14 m-r-5"></i> Kembali</button>
            <button type="button" class="btn btn-sm btn-rounded btn-primary btn-submit" id="btn-submit">Simpan <i class="fa fa-save fs-14 m-l-5"></i></button>
          </div>

        </div>

        </div>
      </div>
    </form>
  </div>
</div>
<script>
  $(document).ready(function() {
  $(window).keydown(function(event){
    if(event.keyCode == 13) {
      event.preventDefault();
      return false;
    }
  });
});
</script>
@if(empty($data))

<div id="qr" style="display: none;"></div>
<script src="{{ asset('js/qrcode.js') }}"></script>
<script type="text/javascript">
//var qrDiv = document.getElementById('qr')
//var qrCode = new QRCode(
   // qrDiv,
   // {
    //    text: $('#id-qr').val(),
    //    width: 150,
    //    height: 150,
    //    onSuccess: (value) => {
            // console.log('value',value);
     //   }
   // }
//);
//var src = qrDiv.children[0].toDataURL("image/png");
//document.getElementById('data-qr').value  = src;
</script>
@endif
@include("desa.js.js$tahunaktif")
