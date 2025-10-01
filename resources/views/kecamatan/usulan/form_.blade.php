
<div class="panel panel-form">

  <div class="panel-heading panel-add">
    <h3 class="panel-title" ><i class="fa fa-plus-square m-r-10"></i> Form {{$smallTitle}} </h3>
    <span style="float:right"></span> 
  </div>

  <div class="panel-content">
    <form class="form-save p-t-10">
      @if(!empty($data))
        <input type="hidden" class="form-control" name="id" value="{{$data->usulan_id}}">
        <input type="hidden" class="form-control" name="bidang_id" value="{{$bidang->id}}">
        <input type="hidden" class="form-control" name="kamus_id" value="{{$kamus->kamus_id}}">
        <input type="hidden" class="form-control" name="isu_id" value="{{$isu->isu_id}}">
      @endif
    
      <input type="hidden" class="form-control"  placeholder="Harga" id="harga" readonly="">
      <input type="hidden" class="form-control"  placeholder="Harga" id="minimal" value="0" readonly="">
      @if(Auth::getUser()->level_user!=6)
        <div class="col-md-12 col-md-6 col-xs-12">
          <div class="row mt-2 row m-b-0">
            <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Kecamatan <span class='text-red'>*</span></span>
            <div class="col-md-10">
                <input type="text" class="form-control form-control-sm" value="{{$kecamatan}}" readonly>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">
          <div class="row mt-2 row m-b-0">
            <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Desa <span class='text-red'>*</span></span>
            <div class="col-md-10">
                <input type="text" class="form-control form-control-sm" value="{{$desa}}" readonly>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">

        </div>
        @endif
        <div class="col-md-12 col-md-6 col-xs-12">
          <div class="row mt-2 row m-b-0">
            <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Bidang <span class='text-red'>*</span></span>
            <div class="col-md-10">
                <input type="text" class="form-control form-control-sm" value="{{$bidang->bidang_nama}}" readonly>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">

        </div>

        <div class="col-md-12 col-md-6 col-xs-12">
          <div class="row mt-2 row m-b-0">
            <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Isu Usulan <span class='text-red'>*</span></span>
            <div class="col-md-10">
              <input type="text" class="form-control form-control-sm" value="{{$isu->isu_nama}}" readonly>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">

        </div>
        
        <div class="col-md-12 col-md-6 col-xs-12">
          <div class="row mt-2 row m-b-0">
            <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Kamus Usulan <span class='text-red'>*</span></span>
            <div class="col-md-10">
              <input type="text" class="form-control form-control-sm" value="{{$kamus->kamus_nama}}" readonly>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">

        </div>

        <div class="col-md-12 col-md-6 col-xs-12">
          <div class="row mt-2 row m-b-0">
            <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Manfaat <span class='text-red'>*</span></span>
            <div class="col-md-10">
              <input name="manfaat" id='manfaat' readonly required="required" autocomplete='off' class="form-control form-control-sm" placeholder="tulis manfaat" @if(!empty($data)) value="{{$data->manfaat}}"  @endif>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">

        </div>
       
        <div class="col-md-12 col-md-6 col-xs-12">
          <div class="row mt-2 row m-b-0">
            <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Jumlah Penerima <span class='text-red'>*</span></span>
            <div class="col-md-2">
              <input type="text" readonly onkeypress="return event.charCode >= 48 && event.charCode <= 57" name="vol" id='vol'  required="required" autocomplete='off' class="form-control form-control-sm" placeholder="Jumlah" @if(!empty($data)) value="{{$data->usulan_volume}}"  @endif>
            </div>
            <div class="col-md-2">
              <input name="satuan" id='satuan' readonly required="required" autocomplete='off' class="form-control form-control-sm" placeholder="Satuan" @if(!empty($data)) value="{{$data->satuan}}"  @endif>
            </div>
            <span class="label-text col-md-2 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Total <span class='text-red'>*</span></span>
            
            <div class="col-md-4">
              <input name="total" id='total' readonly required="required" autocomplete='off' class="form-control form-control-sm" placeholder="Rp." @if(!empty($data)) value="{{number_format($data->subtotalstring,0,',','.')}}"  @endif>
            </div>
          </div>
          <hr class="m-t-10 m-b-10">
          <div class="no_sk">

          </div>
          <div class="penerima">

            @if($data->kamus_id == 889)
            <div class="no_sk">
              <div class="row mt-2">
                <label class="col-sm-2">No SK </label>
                <div class="col-sm-4">
                  <input readonly="" type="text" placeholder="No SK" name="no_sk" required="" class="form-control"  value="{{ $data->NO_SK }}">
                </div>
              </div>
            </div>
            @endif
            @php
            $no=1;
            $n=0;
            @endphp
            @foreach ($penerima as $rk)
              @if($data->kamus_id== 25 || $data->kamus_id== 26 || $data->kamus_id== 27|| $data->kamus_id==2027|| $data->kamus_id==2028)

              <div class="row mt-2" >
                
                <div class="col-sm-1">
                  <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                </div>
              </div>
              <div class="row mt-2">
                <label class="col-sm-2">Nama Poktan {{$no}}</label>
                <div class="col-sm-4">
                    <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                  <input data-id="{{$rk->penerima_id}}" readonly  type="text" placeholder="Nama Poktan " name="penerima[]" readonly required="" class="form-control" value="{{$rk->penerima_nama}}">
                </div>
                <label class="col-sm-2" align="right">Ketua Poktan {{$no}}</label>
                <div class="col-sm-4">
                  <input data-id="{{$rk->penerima_id}}" readonly  type="text" placeholder="Ketua Poktan " name="ketua[]" required="" class="form-control" value="{{$rk->penerima_ketua}}">
                </div>
                <label class="col-sm-2">SK/BHI {{$no}}</label>
                <div class="col-sm-4">
                  <input data-id="{{$rk->penerima_id}}" readonly  type="text" placeholder="SK/BHI " name="no_sk2[]" readonly required="" class="form-control" value="{{$rk->penerima_sk}}">
                </div>
                <label class="col-sm-2" align="right">Luas {{$no}}</label>
                <div class="col-sm-4">
                    <input data-id="{{$rk->penerima_id}}" readonly type="text" id="vol{{$n}}" value="{{ str_replace('.',',',$rk->penerima_volume) }} " placeholder="Qty "onkeyup="checkKey(this);jumlahvolrab({{$data->usulan_volume}});"  name="vol2[]"  required="" class="form-control">
                </div>

                @php
                $a=str_replace(',','.',$rk->penerima_volume);
                
              @endphp
                <label class="col-sm-2">Nilai Usulan (Rp) {{$no}}</label><div class="col-sm-4">

                    <input data-id="{{$rk->penerima_id}}" readonly type="text" onkeyup="formatangka(this);jumlahvolrab({{$data->usulan_volume}});"   id="rab{{$n}}" data-rab="{{$n}}"  placeholder="Nilai Usulan (Rp) "  required="" class="form-control" value="{{ number_format((float)$rk->penerima_rab,0,',','.') }}">
                    {{-- <input  value="{{ number_format($rk->penerima_rab/$a,0,',','.') }}" type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp){{$no}} " required="" class="form-control"> --}}
                    <input type="hidden"   id="rabb{{$n}}" data-rabb="{{$n}}"  placeholder="RAB " name="rab[]" required="" class="form-control rab3" value="{{ number_format($rk->penerima_rab,0,',','.') }}">
                </div>
                <label class="col-sm-2" align="right">Lokasi {{$no}}</label>
                <div class="col-sm-4">
                  <input data-id="{{$rk->penerima_id}}" readonly  type="text" placeholder="Lokasi " readonly name="lokasi[]" required="" class="form-control" value="{{$rk->penerima_lokasi}}">
                </div>
                <div class="col-sm-4">
                  @if($rk->usulan_status==2 || $rk->usulan_status==4 || $rk->usulan_status==6 || $rk->usulan_status==0)
                  
                  <button type="button" class="btn btn-sm btn-success acc acc d-none  {{$rk->penerima_id}}"  data-id="{{$rk->penerima_id}}">Terima</button>
                  @else
                  <button type="button" class="btn btn-sm btn-danger tolak tolak d-none  {{$rk->penerima_id}}" data-id="{{$rk->penerima_id}}">Tolak</button>
                  @endif
                </div>
              </div>
              @elseif($data->kamus_id== 28)

              <div class="row mt-2"> 
                
                <div class="col-sm-1">
                  <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                </div>
              </div>
              <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
              <div class="row mt-2">
                <label class="col-sm-2">Penerima  {{$no}}</label>
                <div class="col-sm-4">
                  <input data-id="{{$rk->penerima_id}}" readonly  type="text" placeholder="Penerima  {{$no}} " name="penerima[]" readonly required="" class="form-control penerima_form" value="{{$rk->penerima_nama}}">
                </div>
                <label class="col-sm-2" align="right">Lokasi  {{$no}}</label>
                <div class="col-sm-4">
                  <input data-id="{{$rk->penerima_id}}" readonly  type="text" placeholder="Lokasi  {{$no}}" name="lokasi[]" required="" class="form-control" value="{{$rk->penerima_lokasi}}">
                </div><label class="col-sm-2">Jenis Usaha {{$no}}</label>
                <div class="col-sm-4">
                  <input data-id="{{$rk->penerima_id}}" readonly  type="text" placeholder="Jenis Usaha {{$no}}" name="jenis_usaha[]" required="" class="form-control" value="{{$rk->penerima_jenis_usaha}}">
                </div>
                <label class="col-sm-2" align="right">Jenis Sarpras {{$no}}</label>
                <div class="col-sm-4">
                  <input data-id="{{$rk->penerima_id}}" readonly  type="text" placeholder="Jenis Sarpras  {{$no}}" name="sarpras[]" required="" class="form-control" value="{{$rk->penerima_jenis_sarpras}}">
                </div>
                <label class="col-sm-2">NIK  {{$no}}</label>
                <div class="col-sm-2">
                  <input data-id="{{$rk->penerima_id}}" readonly style="font-size:11px;"  type="text" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" placeholder="NIK 1 " name="nik[]" readonly required="" class="form-control nik" value="{{$rk->penerima_nik}}">
                </div>
                <div class="col-sm-2">
                  <input readonly type="text" placeholder="DTKS 1 " name="dtks[]" required="" class="form-control dtks" value="{{$rk->dtks}}">
                </div>
                <label class="col-sm-2" align="right">Nilai Usulan (Rp)  {{$no}}</label>
                <div class="col-sm-4">
                  {{-- <input  type="text" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" placeholder="NIK 1 " name="nik[]" readonly required="" class="form-control " value="{{ number_format($rk->penerima_rab,0,',','.') }}"> --}}
                  <input data-id="{{$rk->penerima_id}}" readonly type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab" value="{{ number_format($rk->penerima_rab,0,',','.') }}">
                </div>
                <div class="col-sm-4">
                  @if($rk->usulan_status==2 || $rk->usulan_status==4 || $rk->usulan_status==6 || $rk->usulan_status==0)
                  
                  <button type="button" class="btn btn-sm btn-success acc acc d-none  {{$rk->penerima_id}}"  data-id="{{$rk->penerima_id}}">Terima</button>
                  @else
                  <button type="button" class="btn btn-sm btn-danger tolak tolak d-none  {{$rk->penerima_id}}" data-id="{{$rk->penerima_id}}">Tolak</button>
                  @endif
                </div>
              </div>
              @elseif($data->kamus_id== 3||$data->kamus_id==2022)

              <div class="row mt-2">
                
                <div class="col-sm-1">
                  <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                </div>
              </div>
              <div class="row mt-2">
                  {{-- <a onclick="return hapus({{$rk->penerima_id}})" class="action-delete "><i class="mi-trash"></i></a> --}}
                <label class="col-sm-2">Penerima {{$no}}  </label>
                @if ($data->kamus_id== 3)
                <div class="col-sm-2">
                  <input data-id="{{$rk->penerima_id}}" readonly  value="{{$rk->penerima_nik}}" style="font-size:11px;" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" maxlength="16" type="text" placeholder="NIK 1" name="nik[]" readonly required="" class="form-control nik">
                </div>
                @endif
                <div class="col-sm-2">
                  <input data-id="{{$rk->penerima_id}}" readonly @if ($data->kamus_id== 3)  onkeypress="return false;" @endif value="{{$rk->penerima_nama}}" style="font-size:11px;" type="text" placeholder="Penerima 1" name="penerima[]" readonly required="" class="form-control penerima_form">
                  <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                </div>
                @if ($data->kamus_id== 3)
                <div class="col-sm-2">
                  <input readonly value="{{$rk->dtks}}" style="font-size:11px;" type="text" placeholder="DTKS " name="dtks[]" required="" class="form-control dtks">
                </div>
                <input style="font-size:11px;" value="{{$rk->IDBDT}}"type="hidden" placeholder="Lokasi '+p+'" name="idbdt[]" class="idbdt">
                @endif
                <div class="col-sm-2">
                  <input data-id="{{$rk->penerima_id}}" readonly  value="{{$rk->penerima_lokasi}}" style="font-size:11px;" type="text" placeholder="Lokasi 1" name="lokasi[]" required="" class="form-control">
                </div>

                <div class="col-sm-2">
                  <input data-id="{{$rk->penerima_id}}" readonly  value="{{ number_format($rk->penerima_rab,0,',','.') }}" onkeyup="formatangka(this);" style="font-size:11px;" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" type="text" placeholder="Nilai Usulan (Rp)Usulan 1" name="rab[]" required="" class="form-control rab">
                </div>
                <div class="col-sm-4">
                  @if($rk->usulan_status==2 || $rk->usulan_status==4 || $rk->usulan_status==6 || $rk->usulan_status==0)
                  
                  <button type="button" class="btn btn-sm btn-success acc acc d-none  {{$rk->penerima_id}}"  data-id="{{$rk->penerima_id}}">Terima</button>
                  @else
                  <button type="button" class="btn btn-sm btn-danger tolak tolak d-none  {{$rk->penerima_id}}" data-id="{{$rk->penerima_id}}">Tolak</button>
                  @endif
                </div>
              </div>
              @elseif($data->kamus_id== 13)
              <div class="row mt-2">
                
                <div class="col-sm-1">
                  <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                </div>
              </div>
              <div class="row mt-2">
                <label class="col-sm-2">Nama Acara {{$no}} </label>
                <div class="col-sm-4">
                  <input  data-id="{{$rk->penerima_id}}" readonly value="{{$rk->penerima_nama}}" type="text" placeholder="Nama Kader {{$no}}" name="penerima[]" readonly required="" class="form-control">
                </div>
                <label class="col-sm-2" align="right">Nilai Usulan (Rp) {{$no}} </label>
                <div class="col-sm-4">
                  <input  data-id="{{$rk->penerima_id}}" readonly value="{{ number_format($rk->penerima_rab,0,',','.') }}" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" maxlength="16" type="text" placeholder="NIK {{$no}}" name="rab[]" required="" class="form-control rab">
                </div>
                <label class="col-sm-2">Lokasi {{$no}} </label>
                <div class="col-sm-4">
                    <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                  <input  data-id="{{$rk->penerima_id}}" readonly value="{{$rk->penerima_lokasi}}" type="text" placeholder="Lokasi " readonly name="lokasi[]" required="" class="form-control">

                </div>
                <div class="col-sm-4">
                  @if($rk->usulan_status==2 || $rk->usulan_status==4 || $rk->usulan_status==6 || $rk->usulan_status==0)
                  
                  <button type="button" class="btn btn-sm btn-success acc acc d-none  {{$rk->penerima_id}}"  data-id="{{$rk->penerima_id}}">Terima</button>
                  @else
                  <button type="button" class="btn btn-sm btn-danger tolak tolak d-none  {{$rk->penerima_id}}" data-id="{{$rk->penerima_id}}">Tolak</button>
                  @endif
                </div>
              </div>
              @elseif($data->kamus_id==2068 || $data->kamus_id== 22)
              <div class="row mt-2">
                
                <div class="col-sm-1">
                  <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                </div>
              </div>
              <div class="row mt-2">
                <label class="col-sm-2">Nama Poktan {{$no}} <sup style="color: red;">*</sup></label>
                <div class="col-sm-4">
                  <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                  <input data-id="{{$rk->penerima_id}}" readonly type="text" placeholder="Nama Poktan " name="penerima[]" readonly required="" class="form-control" value="{{$rk->penerima_nama}}"></div>
                  <label class="col-sm-2" align="right">Ketua Poktan {{$no}} <sup style="color: red;">*</sup></label>
                  <div class="col-sm-4">
                    <input data-id="{{$rk->penerima_id}}" readonly type="text" placeholder="Ketua Poktan " name="ketua[]" required="" class="form-control" value="{{$rk->penerima_ketua}}">
                  </div>
                    <label class="col-sm-2">SK/BHI {{$no}}<sup style="color: red;">*</sup></label>
                    <div class="col-sm-4"><input data-id="{{$rk->penerima_id}}" readonly type="text" placeholder="SK/BHI " name="no_sk2[]" readonly required="" class="form-control" value="{{$rk->penerima_sk}}">
                    </div>
                    
                    <label class="col-sm-2" align="right"><?=$data->kamus_id==2068?"Unit":"Luas/ha"?> {{$no}}<sup style="color: red;">*</sup>
                    </label>
                    <div class="col-sm-4">
                      <input data-id="{{$rk->penerima_id}}" readonly type="text" id="vol{{$n}}" placeholder="Qty" onkeyup="checkKey(this);jumlahpagupon({{count($penerima)}},{{$kamus->kamus_harga}});" name="vol2[]" required="" class="form-control " value="{{ str_replace('.',',',$rk->penerima_volume) }} ">
                    </div>
                    <label class="col-sm-2">           </label>
                      <div class="col-sm-4"><input type="hidden" onkeyup="formatangka(this);jumlahvolrab({{count($penerima)}});" id="rab{{$n}}" data-rab="{{$n}}" placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab" value="{{ str_replace('.',',',$rk->penerima_rab) }}">
                      </div>
                      <label class="col-sm-2" align="right">Lokasi {{$no}}<sup style="color: red;">*</sup>
                      </label>
                      <div class="col-sm-4">
                        <input data-id="{{$rk->penerima_id}}" readonly type="text" placeholder="Lokasi  " name="lokasi[]" required="" class="form-control" value="{{$rk->penerima_lokasi}}">
                      </div>
                      <div class="col-sm-4">
                        @if($rk->usulan_status==2 || $rk->usulan_status==4 || $rk->usulan_status==6 || $rk->usulan_status==0)
                        
                  <button type="button" class="btn btn-sm btn-success acc acc d-none  {{$rk->penerima_id}}"  data-id="{{$rk->penerima_id}}">Terima</button>
                        @else
                        <button type="button" class="btn btn-sm btn-danger tolak tolak d-none  {{$rk->penerima_id}}" data-id="{{$rk->penerima_id}}">Tolak</button>
                        @endif
                      </div>
                    </div>
                    @elseif($data->kamus_id==2071)
                    <div class="row mt-2">
                      
                      <div class="col-sm-1">
                              <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                      </div>
                    </div>
                    <div class="row mt-2">
                      <label class="col-sm-2">Nama Poktan {{$no}} <sup style="color: red;">*</sup></label>
                      <div class="col-sm-4">
                        <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                        <input data-id="{{$rk->penerima_id}}" readonly type="text" placeholder="Nama Poktan " name="penerima[]" readonly required="" class="form-control" value="{{$rk->penerima_nama}}"></div>
                        <label class="col-sm-2" align="right">Ketua Poktan {{$no}} <sup style="color: red;">*</sup></label>
                        <div class="col-sm-4">
                          <input data-id="{{$rk->penerima_id}}" readonly type="text" placeholder="Ketua Poktan " name="ketua[]" required="" class="form-control" value="{{$rk->penerima_ketua}}">
                        </div>
                          <label class="col-sm-2">SK/BHI {{$no}}<sup style="color: red;">*</sup></label>
                          <div class="col-sm-4"><input data-id="{{$rk->penerima_id}}" readonly type="text" placeholder="SK/BHI " name="no_sk2[]" readonly required="" class="form-control" value="{{$rk->penerima_sk}}">
                          </div>
                          <label class="col-sm-2" align="right"><?=$data->kamus_id==2068?"Unit":"Luas/ha"?> {{$no}}<sup style="color: red;">*</sup>
                          </label>
                          <div class="col-sm-4">
                            <input data-id="{{$rk->penerima_id}}" readonly type="text" id="vol{{$n}}" placeholder="Qty" onkeyup="checkKey(this);jumlahpupuk({{count($penerima)}},{{$kamus->kamus_harga}},this);" name="vol2[]" required="" class="form-control " value="{{ str_replace('.',',',$rk->penerima_volume) }} ">
                          </div>
                          <label class="col-sm-2">         Nilai Usulan (Rp) {{$no}}  </label>
                            <div class="col-sm-4"><input type="text" readonly onkeyup="formatangka(this);jumlahvolrab({{count($penerima)}});" id="rab{{$n}}" data-rab="{{$n}}" placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab" value="{{ number_format($rk->penerima_rab,0,',','.') }}">
                            </div>
                            <label class="col-sm-2" align="right">Lokasi {{$no}}<sup style="color: red;">*</sup>
                            </label>
                            <div class="col-sm-4">
                              <input data-id="{{$rk->penerima_id}}" readonly type="text" placeholder="Lokasi  " name="lokasi[]" required="" class="form-control" value="{{$rk->penerima_lokasi}}">
                            </div>
                            <div class="col-sm-4">
                              @if($rk->usulan_status==2 || $rk->usulan_status==4 || $rk->usulan_status==6 || $rk->usulan_status==0)
                              
                  <button type="button" class="btn btn-sm btn-success acc acc d-none  {{$rk->penerima_id}}"  data-id="{{$rk->penerima_id}}">Terima</button>
                              @else
                              <button type="button" class="btn btn-sm btn-danger tolak tolak d-none  {{$rk->penerima_id}}" data-id="{{$rk->penerima_id}}">Tolak</button>
                              @endif
                            </div>
                          </div>
              @elseif($data->kamus_id==906)
              <div class="row mt-2">
                <label class="col-sm-2">Nama Kelompok {{$no}} </label>
                <div class="col-sm-4">
                  <input  value="{{$rk->penerima_nama}}" type="text" placeholder="Nama Kader {{$no}}" name="penerima[]" readonly required="" class="form-control">
                </div>
                <label class="col-sm-2" align="right">Nama Alat {{$no}} </label>
                <div class="col-sm-4">
                  <input  value="{{$rk->penerima_alat}}"  type="text"  name="alat[]" required="" class="form-control">
                </div>
                <label class="col-sm-2">Nilai Usulan (Rp) {{$no}} </label>
                <div class="col-sm-4">
                  <input  value="{{ number_format($rk->penerima_rab,0,',','.') }}" type="text" placeholder="Lokasi " readonly name="rab[]" required="" class="form-control rab2">
                  <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                </div>
                <div class="col-sm-4">
                  @if($rk->usulan_status==2 || $rk->usulan_status==4 || $rk->usulan_status==6 || $rk->usulan_status==0)
                  
                  <button type="button" class="btn btn-sm btn-success acc acc d-none  {{$rk->penerima_id}}"  data-id="{{$rk->penerima_id}}">Terima</button>
                  @else
                  <button type="button" class="btn btn-sm btn-danger tolak tolak d-none  {{$rk->penerima_id}}" data-id="{{$rk->penerima_id}}">Tolak</button>
                  @endif
                </div>
              </div>
              @elseif($data->kamus_id==2034)

              <div class="row mt-2">
                
                <div class="col-sm-1">
                  <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                </div>
              </div>
              <div class="row mt-2">
                <label class="col-sm-2">Nama Kader {{$no}} </label>
                <div class="col-sm-4">
                  <input data-id="{{$rk->penerima_id}}" readonly value="{{$rk->penerima_nama}}" type="text" placeholder="Nama Kader {{$no}}" name="penerima[]" readonly required="" class="form-control">
                  <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                </div>
                <label class="col-sm-2" align="right">NIK {{$no}} </label>
                <div class="col-sm-4">
                  <input data-id="{{$rk->penerima_id}}" readonly value="{{$rk->penerima_nik}}" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" maxlength="16" type="text" placeholder="NIK {{$no}}" name="nik[]" readonly required="" class="form-control nik">
                </div>
                <label class="col-sm-2">Lokasi {{$no}} </label>
                <div class="col-sm-4">
                  <input data-id="{{$rk->penerima_id}}" readonly value="{{$rk->penerima_lokasi}}" type="text" placeholder="Lokasi " readonly name="lokasi[]" required="" class="form-control">
                  <input  type="hidden" value="{{$rk->penerima_rab}}" type="text" placeholder="Lokasi " readonly name="rab[]" required="" class="form-control">
                </div>
                <div class="col-sm-4">
                  @if($rk->usulan_status==2 || $rk->usulan_status==4 || $rk->usulan_status==6 || $rk->usulan_status==0)
                  
                  <button type="button" class="btn btn-sm btn-success acc acc d-none  {{$rk->penerima_id}}"  data-id="{{$rk->penerima_id}}">Terima</button>
                  @else
                  <button type="button" class="btn btn-sm btn-danger tolak tolak d-none  {{$rk->penerima_id}}" data-id="{{$rk->penerima_id}}">Tolak</button>
                  @endif
                </div>
              </div>
              @elseif($data->kamus_id==700)

              @elseif($data->kamus_id==2035)
              {{-- <div class="row mt-2">
                <label class="col-sm-2">Penerima {{$no}} </label>
                <div class="col-sm-4">
                  <input  value="{{$rk->penerima_nama}}" type="text" placeholder="Nama Kader 1" name="penerima[]" readonly required="" class="form-control">
                </div>
                <label class="col-sm-2" align="right">NIK {{$no}} </label>
                <div class="col-sm-4">
                  <input  value="{{$rk->penerima_nik}}" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" maxlength="16" type="text" placeholder="NIK 1" name="nik[]" readonly required="" class="form-control nik">
                </div>
                <label class="col-sm-2">Lokasi {{$no}} </label>
                <div class="col-sm-4">
                  <input  value="{{$rk->penerima_lokasi}}" type="text" placeholder="Lokasi " readonly name="lokasi[]" required="" class="form-control">
                </div>
              </div> --}}
              @elseif($data->isu_id==133)
              <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
              <div class="row mt-2">
                <label class="col-sm-3">Jenis Paud {{$no}}</label>
                <div class="col-sm-2">
                    <select ui-jq="chosen" class="w-full isu form-control" name="jenis_paud[]" required>
                          <option value="" style="color:black">Pilih Jenis PAUD</option>
                          <option value="DESA" <?php  if($rk->penerima_jenis_paud=='DESA') { echo "selected";} ?> style="color:black">DESA</option>
                          <option value="NON DESA" <?php  if($rk->penerima_jenis_paud=='NON DESA') { echo "selected";} ?> style="color:black">NON DESA</option>
                    </select>
                  </div>
              </div>
              <div class="row mt-2">
                <label class="col-sm-3">Nama Paud {{$no}}</label>
                <div class="col-sm-3">
                    <input  type="text" placeholder="Nama Paud" name="penerima[]" readonly class="form-control" value="{{$rk->penerima_nama}}">
                  </div>

                </div>
                <div class="row mt-2">
                  <label class="col-sm-3">No.Ijin Operasional {{$no}}</label>
                  <div class="col-sm-3">
                    <input  type="text" placeholder="No. Ijin Operasional " name="no_sk2[]" readonly class="form-control" value="{{$rk->penerima_sk}}">
                  </div>
                </div>
                <div class="row mt-2">
                  <label class="col-sm-3">Lokasi {{$no}}</label>
                  <div class="col-sm-3">
                    <input  type="text" placeholder="No. Ijin Operasional " name="lokasi[]" class="form-control" value="{{$rk->penerima_lokasi}}">
                  </div>
                </div>
                <div class="row mt-2">
                  <label class="col-sm-3">Nilai Usulan (Rp) {{$no}}</label>
                  <div class="col-sm-3">
                    <input onkeyup="formatangka(this);"   type="text" placeholder="No. Ijin Operasional " name="rab[]" class="form-control rab" value="{{ number_format($rk->penerima_rab,0,',','.') }}">
                  </div>
                </div>
                <div class="row mt-2">
                <div class="col-sm-4">
                  @if($rk->usulan_status==2 || $rk->usulan_status==4 || $rk->usulan_status==6 || $rk->usulan_status==0)
                  
                  <button type="button" class="btn btn-sm btn-success acc acc d-none  {{$rk->penerima_id}}"  data-id="{{$rk->penerima_id}}">Terima</button>
                  @else
                  <button type="button" class="btn btn-sm btn-danger tolak tolak d-none  {{$rk->penerima_id}}" data-id="{{$rk->penerima_id}}">Tolak</button>
                  @endif
                </div>
                </div>
                @elseif($data->isu_id==827 || $data->isu_id==132)
                  @if($data->kamus_id==2045 || $data->kamus_id==2044 || $data->kamus_id==2043 || $data->kamus_id==2042)

                  <div class="row mt-2">
                      <label class="col-sm-2">Penerima {{$no}} </label>
                      <div class="col-sm-4">
                        <input  value="{{$rk->penerima_nama}}" type="text" placeholder="Penerima {{$no}}" name="penerima[]" readonly required="" class="form-control">
                      </div>
                      <label class="col-sm-2" align="right">NO SK Kemenag {{$no}} </label>
                      <div class="col-sm-4">
                        <input  value="{{$rk->penerima_sk}}" type="text" placeholder="NO SK Kemenag {{$no}} " name="no_sk2[]" readonly required="" class="form-control"></div>
                        <label class="col-sm-2">Luas {{$no}} </label>
                        <div class="col-sm-4">
                          {{-- <input  value="{{ str_replace('.',',',$rk->penerima_volume) }} " type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp){{$no}} " name="rab[]" required="" class="form-control rab"> --}}
                        <input type="text" id="vol{{$n}}" value="{{ str_replace('.',',',$rk->penerima_volume) }} " placeholder="Qty "onkeyup="checkKey(this);jumlahvolrab({{$data->usulan_volume}});"  name="vol2[]"  required="" class="form-control">
                        </div>
                        @php
                          $a=str_replace(',','.',$rk->penerima_volume);
                        @endphp
                        <label class="col-sm-2" align="right">Nilai Usulan (Rp) {{$no}} </label>
                        <div class="col-sm-4">
                          <input type="text" onkeyup="formatangka(this);jumlahvolrab({{$data->usulan_volume}});"   id="rab{{$n}}" data-rab="{{$n}}"  placeholder="Nilai Usulan (Rp) "  required="" class="form-control" value="{{ number_format((float)$rk->penerima_rab/(float)$a,0,',','.') }}">
                          {{-- <input  value="{{ number_format($rk->penerima_rab/$a,0,',','.') }}" type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp){{$no}} " required="" class="form-control"> --}}
                          <input type="hidden"   id="rabb{{$n}}" data-rabb="{{$n}}"  placeholder="RAB " name="rab[]" required="" class="form-control rab3" value="{{ number_format($rk->penerima_rab,0,',','.') }}">
                        </div>
                        <label class="col-sm-2" >Lokasi {{$no}} </label>
                        <div class="col-sm-4">
                            <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                          <input  value="{{$rk->penerima_lokasi}}" type="text" placeholder="Lokasi {{$no}} " name="lokasi[]" required="" class="form-control">
                        </div>
                        <div class="col-sm-4">
                          @if($rk->usulan_status==2 || $rk->usulan_status==4 || $rk->usulan_status==6 || $rk->usulan_status==0)
                          
                  <button type="button" class="btn btn-sm btn-success acc acc d-none  {{$rk->penerima_id}}"  data-id="{{$rk->penerima_id}}">Terima</button>
                          @else
                          <button type="button" class="btn btn-sm btn-danger tolak tolak d-none  {{$rk->penerima_id}}" data-id="{{$rk->penerima_id}}">Tolak</button>
                          @endif
                        </div>
                      </div>
                  @else
                  <div class="row mt-2">
                    <label class="col-sm-2">Penerima {{$no}} </label>
                    <div class="col-sm-4">
                      <input  value="{{$rk->penerima_nama}}" type="text" placeholder="Penerima {{$no}}" name="penerima[]" readonly required="" class="form-control">
                    </div>
                    <label class="col-sm-2" align="right">NO SK Kemenag {{$no}} </label>
                    <div class="col-sm-4">
                      <input  value="{{$rk->penerima_sk}}" type="text" placeholder="NO SK Kemenag {{$no}} " name="no_sk2[]" readonly required="" class="form-control"></div>
                      <label class="col-sm-2">Nilai Usulan (Rp) {{$no}} </label>
                      <div class="col-sm-4">
                        <input  value="{{ number_format($rk->penerima_rab,0,',','.') }}" type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp){{$no}} " name="rab[]" required="" class="form-control rab">
                      </div>
                      <label class="col-sm-2" align="right">Lokasi {{$no}} </label>
                      <div class="col-sm-4">
                          <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                        <input  value="{{$rk->penerima_lokasi}}" type="text" placeholder="Lokasi {{$no}} " name="lokasi[]" required="" class="form-control">
                      </div>
                      <div class="col-sm-4">
                        @if($rk->usulan_status==2 || $rk->usulan_status==4 || $rk->usulan_status==6 || $rk->usulan_status==0)
                        
                        <button type="button" class="btn btn-sm btn-success acc acc d-none  {{$rk->penerima_id}}"  data-id="{{$rk->penerima_id}}">Terima</button>
                        @else
                        <button type="button" class="btn btn-sm btn-danger tolak tolak d-none  {{$rk->penerima_id}}" data-id="{{$rk->penerima_id}}">Tolak</button>
                        @endif
                      </div>
                    </div>
                  @endif
                  @elseif($data->kamus_id== 14)
                  <div class="row mt-2">
                    
                    <div class="col-sm-1">
                          <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                    </div>
                  </div>
                  <div class="row mt-2">
                    <label class="col-sm-2">Kegiatan {{$no}}</label>
                    <div class="col-sm-4">
                    <input data-id="{{$rk->penerima_id}}" readonly type="text" class="form-control"  value="{{$rk->penerima_nama}}" placeholder="" name="penerima[]" readonly>
                    </div>
                    <label class="col-sm-2" align="right">Nilai Usulan (Rp) {{$no}}</label>
                    <div class="col-sm-4">
                    <input data-id="{{$rk->penerima_id}}" readonly type="text" class="form-control rab2"  value="{{ number_format($rk->penerima_rab,0,',','.') }}" placeholder="" name="rab[]">
                    <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                    </div>
                    <div class="col-sm-4">
                      @if($rk->usulan_status==2 || $rk->usulan_status==4 || $rk->usulan_status==6 || $rk->usulan_status==0)
                      
                  <button type="button" class="btn btn-sm btn-success acc acc d-none  {{$rk->penerima_id}}"  data-id="{{$rk->penerima_id}}">Terima</button>
                      @else
                      <button type="button" class="btn btn-sm btn-danger tolak tolak d-none  {{$rk->penerima_id}}" data-id="{{$rk->penerima_id}}">Tolak</button>
                      @endif
                    </div>
                  </div>

                  @elseif($data->kamus_id== 11||$data->kamus_id== 12)

                  <div class="row mt-2">
                    
                    <div class="col-sm-1">
                          <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                    </div>
                  </div>
                  <div class="row mt-2">
                    <label class="col-sm-2">Jenis Paud {{$no}} <sup style="color: red;">*</sup></label>
                    <div class="col-sm-2">
                      <select data-id="{{$rk->penerima_id}}" readonly ui-jq="chosen" class="w-full isu form-control" name="jenis_paud[]" required="">
                        <option value="" style="color:black">Pilih Jenis PAUD</option>
                        <option <?php if($rk->penerima_jenis_paud=="DESA") echo "selected";?> value="DESA" style="color:black">DESA</option>
                        <option <?php if($rk->penerima_jenis_paud=="NON DESA") echo "selected";?> value="NON DESA" style="color:black">NON DESA</option>
                      </select>
                    </div>
                  </div>
                  
                  <div class="row mt-2">
                    <label class="col-sm-2">Nama Paud {{$no}}<sup style="color: red;">*</sup></label>
                    <div class="col-sm-3">
                      <input data-id="{{$rk->penerima_id}}" readonly value="{{$rk->penerima_nama}}" type="text" placeholder="Nama Paud" name="penerima[]" readonly class="form-control">
                    </div>
                  </div>
                  <div class="row mt-2">
                    <label class="col-sm-2">No.Ijin Operasional <sup style="color: red;">*</sup></label>
                    <div class="col-sm-3">
                      <input data-id="{{$rk->penerima_id}}" readonly value="{{$rk->penerima_sk}}" type="text" placeholder="No. Ijin Operasional " name="no_sk2[]" readonly class="form-control">
                    </div>
                  </div>
                  <div class="row mt-2">
                    <label class="col-sm-2">Lokasi <sup style="color: red;">*</sup></label>
                    <div class="col-sm-3">
                      <input data-id="{{$rk->penerima_id}}" readonly value="{{$rk->penerima_lokasi}}" type="text" placeholder="Lokasi  " name="lokasi[]" required="" class="form-control">
                    </div>
                  </div>
                  <div class="row mt-2">
                    <label class="col-sm-2">Nilai Usulan (Rp) {{$no}}<sup style="color: red;">*</sup></label>
                    <div class="col-sm-3">
                      <input data-id="{{$rk->penerima_id}}" readonly value="{{ number_format($rk->penerima_rab,0,',','.') }}" type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab">
                    </div>
                  </div>
                  <div class="row mt-2">
                    <div class="col-sm-4">
                      @if($rk->usulan_status==2 || $rk->usulan_status==4 || $rk->usulan_status==6 || $rk->usulan_status==0)
                      
                  <button type="button" class="btn btn-sm btn-success acc acc d-none  {{$rk->penerima_id}}"  data-id="{{$rk->penerima_id}}">Terima</button>
                      @else
                      <button type="button" class="btn btn-sm btn-danger tolak tolak d-none  {{$rk->penerima_id}}" data-id="{{$rk->penerima_id}}">Tolak</button>
                      @endif
                    </div>
                  </div>
                  <hr>
                  <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
              @elseif($data->kamus_id==2098)
                  <div class="row mt-2" >
                      <label class="col-md-2">Nama Poktan  ({{$no}})  <sup style="color: red;">*</sup></label>
                      <div class="col-md-4">
                          
                  <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                      <input type="text"  placeholder="Nama Poktan " name="penerima[]" readonly required="" class="form-control nama" value="{{$rk->penerima_nama}}">
                      </div>
                      <label class="col-md-2" align="right">Ketua Poktan  ({{$no}})  <sup style="color: red;">*</sup></label>
                      <div class="col-md-4">
                      <input type="text"  placeholder="Ketua Poktan " name="ketua[]" required="" class="form-control" value="{{$rk->penerima_ketua}}">
                      </div>
                      <label class="col-md-2" >SK/BHI <sup style="color: red;">*</sup></label>
                      <div class="col-md-4">
                      <input type="text"  placeholder="SK/BHI " name="no_sk2[]" readonly required="" class="form-control" value="{{$rk->penerima_sk}}">
                      </div>
                      <label class="col-md-2" align="right">satuan <sup style="color: red;">*</sup></label>
                      <div class="col-md-4">
                      <input type="text" id="vol{{$no}}"  placeholder="Qty" onkeyup="checkKey(this);" onchange=""  name="vol2[]"  required="" class="form-control vol{{$no}}" value="{{$rk->penerima_volume}}">
                      </div>
                      <label class="col-md-2" >Nilai Usulan (Rp) <sup style="color: red;">*</sup></label>
                      <div class="col-md-4">
                      <input type="text" readonly onkeyup="formatangka(this);jumlahvolrab(vol);"   id="rabi" data-rab="i"  placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab" value="{{$rk->penerima_rab}}">
                      </div>
                      <label class="col-md-2" align="right">Lokasi <sup style="color: red;">*</sup></label>
                      <div class="col-md-4">
                          <input type="text"  placeholder="Lokasi  " name="lokasi[]" required="" class="form-control" value="{{$rk->penerima_lokasi}}">
                      </div>
                      <div class="col-sm-4">
                        @if($rk->usulan_status==2 || $rk->usulan_status==4 || $rk->usulan_status==6 || $rk->usulan_status==0)
                        
                  <button type="button" class="btn btn-sm btn-success acc acc d-none  {{$rk->penerima_id}}"  data-id="{{$rk->penerima_id}}">Terima</button>
                        @else
                        <button type="button" class="btn btn-sm btn-danger tolak tolak d-none  {{$rk->penerima_id}}" data-id="{{$rk->penerima_id}}">Tolak</button>
                        @endif
                      </div>
                      </div><hr>
              @elseif($data->isu_id==913)
                  <div class="row mt-2" >
                  <label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>
                  <div class="col-md-2">
                  <input required type="text"  placeholder="Penerima " readonly name="penerima[]" readonly required="" class="form-control nama"  value="{{$rk->penerima_nama}}">
                  <input required type="hidden"  placeholder="Penerima " readonly name="penerima_id[]" required="" class="form-control nama"  value="{{$rk->penerima_id}}">
                  </div>
                  <label class="col-md-2">NIK <sup style="color: red;">*</sup></label>
                  <div class="col-md-2">
                  <input style="font-size:11px;" onkeypress="return event.charCode >= 48 && event.charCode <= 57" maxlength="16" type="text" placeholder="NIK " name="nik[]" readonly required="" class="form-control nik" value="{{$rk->penerima_nik}}">
                  </div>
                  <label class="col-md-1" align="right">Lokasi <sup style="color: red;">*</sup></label>
                  <div class="col-md-2">
                  <input required type="text"  placeholder="Lokasi " readonly name="lokasi[]" required="" class="form-control"  value="{{$rk->penerima_lokasi}}">
                  <input type="hidden"  placeholder="Lokasi " readonly name="rab[]" class="form-control" value="{{$rk->penerima_rab}}">
                  </div>
                  </div><div class="row">
                  <label class="col-md-2" >koordinat <sup style="color: red;">*</sup></label>
                  <div class="col-md-1">
                  <input readonly type="text" class="lat{{$no}}" readonly placeholder="Latitude " name="lat[]" required="" class="form-control" value="{{$rk->penerima_lat}}">
                  </div>
                  <div class="col-md-1">
                  <input readonly type="text" class="long{{$no}}" readonly placeholder="Longitude " name="long[]" required="" class="form-control" value="{{$rk->penerima_long}}">
                  </div>
                  <div class="col-md-1">
                  <button class="btn btn-primary btn-sm " onclick="return false;" type="button">Pilih Lokasi</button>
                  </div>
                  <div class="col-sm-4">
                    @if($rk->usulan_status==2 || $rk->usulan_status==4 || $rk->usulan_status==6 || $rk->usulan_status==0)
                    
                  <button type="button" class="btn btn-sm btn-success acc acc d-none  {{$rk->penerima_id}}"  data-id="{{$rk->penerima_id}}">Terima</button>
                    @else
                    <button type="button" class="btn btn-sm btn-danger tolak tolak d-none  {{$rk->penerima_id}}" data-id="{{$rk->penerima_id}}">Tolak</button>
                    @endif
                  </div>
                  </div>
              @elseif($data->kamus_id==2090)
              <div class="row mt-2" >
                  <label class="col-md-2">Penerima {{$no}} <sup style="color: red;">*</sup></label>
                  <div class="col-md-2">
                  <input type="hidden"  name="penerima_id[]" value="{{$rk->penerima_id}}">
                  <input type="text"  placeholder="Penerima {{$no}}" name="penerima[]" readonly required="" class="form-control nama" value="{{$rk->penerima_nama}}">
                  </div>
                  <label class="col-md-2" align="right">NO SK Kemenag {{$no}} <sup style="color: red;">*</sup></label>
                  <div class="col-md-2">
                  <input type="text"  placeholder="NO SK Kemenag {{$no}} " name="no_sk2[]" readonly required="" class="form-control" value="{{$rk->penerima_sk}}">
                  </div>
                  <label class="col-md-2" >Nilai Usulan (Rp) {{$no}} <sup style="color: red;">*</sup></label>
                  <div class="col-md-2">
                  <input type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp) {{$no}} " name="rab[]" required="" class="form-control rab" value="{{number_format($rk->penerima_rab,0,',','.')}}">
                  </div>
                  <label class="col-md-2" >Lokasi {{$no}} <sup style="color: red;">*</sup></label>
                  <div class="col-md-2">
                  <input type="text"  placeholder="Lokasi {{$no}} " name="lokasi[]" required="" class="form-control" value="{{$rk->penerima_lokasi}}">
                  </div>
                  <label class="col-md-2">Jenis {{$no}} <sup style="color: red;">*</sup></label>
                  <div class="col-md-2">
                    <select ui-jq="chosen" class="w-full isu form-control" name="jenis[]">
                   <option value="" style="color:black">Pilih Jenis</option>
                   <option value="Pembangunan" @if($rk->penerima_jenis=='Pembangunan') selected @endif style="color:black">Pembangunan</option>
                   <option value="Rehabilitasi" @if($rk->penerima_jenis=='Rehabilitasi') selected @endif style="color:black">Rehabilitasi</option>
                    </select>
                  </div>
                  <div class="col-md-1">
                  <input readonly type="text" class="lat{{$no}}" readonly placeholder="Latitude " value="{{$rk->penerima_lat}}" name="lat[]" required="" class="form-control">
                  </div>
                  <div class="col-md-1">
                  <input readonly type="text" class="long{{$no}}" readonly placeholder="Longitude " value="{{$rk->penerima_long}}" name="long[]" required="" class="form-control">
                  </div>
                  <div class="col-md-1">
                  <button class="btn btn-primary btn-sm " onclick="return false;" type="button">Pilih Lokasi</button>
                  </div>
                  <div class="col-sm-4">
                    @if($rk->usulan_status==2 || $rk->usulan_status==4 || $rk->usulan_status==6 || $rk->usulan_status==0)
                    
                  <button type="button" class="btn btn-sm btn-success acc acc d-none  {{$rk->penerima_id}}"  data-id="{{$rk->penerima_id}}">Terima</button>
                    @else
                    <button type="button" class="btn btn-sm btn-danger tolak tolak d-none  {{$rk->penerima_id}}" data-id="{{$rk->penerima_id}}">Tolak</button>
                    @endif
                  </div>
                  </div><hr>
              @else
              <div class="row mt-2">
                
                <div class="col-sm-1">
                  <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                </div>
              </div>
              <div class="row mt-2">
                <label class="col-sm-2">Penerima {{$no}}</label>
                <div class="col-sm-4">
                <input readonly name="penerima[]" readonly type="text" class="form-control" data-id="{{$rk->penerima_id}}" value="{{$rk->penerima_nama}}" placeholder="" >
                <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                </div>
                <label class="col-sm-2" align="right">Lokasi {{$no}}</label>
                <div class="col-sm-4">
                <input readonly name="lokasi[]" type="text" class="form-control" data-id="{{$rk->penerima_id}}" value="{{$rk->penerima_lokasi}}" placeholder="" >
                <input type="hidden" placeholder="Lokasi " readonly name="rab[]" class="form-control" value="{{ number_format($rk->penerima_rab,0,',','.') }}">
                </div>
              </div>
              <div class="row mt-2">
                <div class="col-sm-4">
                  @if($rk->usulan_status==2 || $rk->usulan_status==4 || $rk->usulan_status==6 || $rk->usulan_status==0)
                  
                  <button type="button" class="btn btn-sm btn-success acc acc d-none  {{$rk->penerima_id}}"  data-id="{{$rk->penerima_id}}">Terima</button>
                  @else
                  <button type="button" class="btn btn-sm btn-danger tolak tolak d-none  {{$rk->penerima_id}}" data-id="{{$rk->penerima_id}}">Tolak</button>
                  @endif
                </div>
              </div>
              @endif
              @php
              $no++;
              $n++;
              @endphp
              <div class="row">
                <label class="col-md-2" >koordinat <sup style="color: red;">*</sup></label>
                <div class="col-md-1">
                <input readonly type="text" class="lat{{$no}}" placeholder="Latitude " name="lat[]" required="" class="form-control" value="{{$rk->penerima_lat}}">
                </div>
                <div class="col-md-1">
                <input readonly type="text" class="long{{$no}}" placeholder="Longitude " name="long[]" required="" class="form-control" value="{{$rk->penerima_long}}">
                </div>
              </div>
            @endforeach
          </div>
          @if($data->tgl_usulan_catatan_kec || $data->tgl_usulan_catatan_kec2 || $data->tgl_usulan_catatan_bidang2 || $data->tgl_usulan_catatan_bidang || $data->tgl_usulan_catatan_opd2 || $data->tgl_usulan_catatan_opd)
          <div class="row mt-5 col-md-10" style="align-content: center;">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>Tanggal</th>
                  <th>Status</th>
                  <th>Keterangan</th>
                </tr>
              </thead>
              <tbody>
                @if($data->usulan_catatan_kec2)
                  <tr>
                    <td>{{date('d M Y ,H:i:s',strtotime($data->tgl_usulan_catatan_kec2))}}</td>
                    <td>Catatan Kecamatan</td>
                    <td>{{$data->usulan_catatan_kec2}}</td>
                  </tr>
                  @endif 
                @if($data->usulan_catatan_kec)
                  <tr>
                    <td>{{date('d M Y ,H:i:s',strtotime($data->tgl_usulan_catatan_kec))}}</td>
                    <td>Diterima Kecamatan</td>
                    <td>{{$data->usulan_catatan_kec}}</td>
                  </tr>
                  @endif
                  
                   @if($data->usulan_catatan_bidang2)
                  <tr>
                    <td>{{date('d M Y ,H:i:s',strtotime($data->tgl_usulan_catatan_bidang2))}}</td>
                    <td>Catatan Bidang</td>
                    <td>{{$data->usulan_catatan_bidang2}}</td>
                  </tr>
                  @endif
                @if($data->usulan_catatan_bidang)
                  <tr>
                    <td>{{date('d M Y ,H:i:s',strtotime($data->tgl_usulan_catatan_bidang))}}</td>
                    <td>Diterima Bidang</td>
                    <td>{{$data->usulan_catatan_bidang}}</td>
                  </tr>
                  @endif
                  
                  
                  @if($data->usulan_catatan_opd2)
                  <tr>
                    <td>{{date('d M Y ,H:i:s',strtotime($data->tgl_usulan_catatan_opd2))}}</td>
                    <td>Catatan OPD</td>
                    <td>{{$data->usulan_catatan_opd2}}</td>
                  </tr>
                  @endif
                @if($data->usulan_catatan_opd)
                  <tr>
                    <td>{{date('d M Y ,H:i:s',strtotime($data->tgl_usulan_catatan_opd))}}</td>
                    <td>Diterima OPD</td>
                    <td>{{$data->usulan_catatan_opd}}</td>
                  </tr>
                  @endif
                
              </tbody>
            </table>
          </div>
          @endif
          <div class="text-right mt-5">
              <button type="button" class="btn btn-sm btn-rounded btn-outline-warning" onclick="location.reload()"><i class="fa fa-chevron-left fs-14 m-r-5"></i> Kembali</button>
             
            @if(Auth::getUser()->level_user==6)
            <button type="submit" class="btn btn-sm btn-rounded btn-primary btn-submit">Simpan <i class="fa fa-save fs-14 m-l-5"></i></button>
            
            
            
            @elseif(Auth::getUser()->level_user==5)
              @if($is_verifikasi)
                @if($data->usulan_status==1) 
                  <button type="button" class="btn btn-sm btn-rounded  btn-outline-danger pull-right" data-toggle="modal" data-target="#form-batalkanProses"><i class="fa fa-times"></i> Batalkan Terima</button>
                @elseif($data->usulan_status==2)
                
                  <button type="button" class="btn btn-sm btn-rounded  btn-outline-success pull-right" data-toggle="modal" data-target="#form-terima"><i class="fa fa-check"></i> Terima</button>
                {{-- <button type="button" class="btn btn-sm btn-rounded  btn-outline-danger pull-right" data-toggle="modal" data-target="#form-batalkan"><i class="fa fa-check"></i> Batalkan Catatan</button> --}}
                @elseif($data->usulan_status==0)
                  <button type="button" class="btn btn-sm btn-rounded  btn-outline-success pull-right" data-toggle="modal" data-target="#form-terima"><i class="fa fa-check"></i> Terima</button>
                  <button type="button" class="btn btn-sm btn-rounded  btn-outline-danger pull-right" data-toggle="modal" data-target="#form-tolak"><i class="fa fa-times"></i> Catatan</button>
                @endif
              @endif

              {{-- level bappeda  --}}
              @elseif(Auth::getUser()->level_user==3)
            
                @if($data->usulan_status==5) 
                <button type="button" class="btn btn-sm btn-rounded  btn-outline-danger pull-right" data-toggle="modal" data-target="#form-batalkanProses"><i class="fa fa-times"></i> Batalkan Terima</button>
                @elseif($data->usulan_status==6)
                <button type="button" class="btn btn-sm btn-rounded  btn-outline-success pull-right" data-toggle="modal" data-target="#form-terima"><i class="fa fa-check"></i> Terima</button>
                @elseif($data->usulan_status==3)
                <button type="button" class="btn btn-sm btn-rounded  btn-outline-success pull-right" data-toggle="modal" data-target="#form-terima"><i class="fa fa-check"></i> Terima</button>
                <button type="button" class="btn btn-sm btn-rounded  btn-outline-danger pull-right" data-toggle="modal" data-target="#form-tolak"><i class="fa fa-times"></i> Catatan</button>
                @endif

                {{-- level pd  --}}
                @elseif(Auth::getUser()->level_user==4)
            
                @if($data->usulan_status==3) 
                <button type="button" class="btn btn-sm btn-rounded  btn-outline-danger pull-right" data-toggle="modal" data-target="#form-batalkanProses"><i class="fa fa-times"></i> Batalkan Terima</button>
                @elseif($data->usulan_status==4)
                <button type="button" class="btn btn-sm btn-rounded  btn-outline-success pull-right" data-toggle="modal" data-target="#form-terima"><i class="fa fa-check"></i> Terima</button>
                @elseif($data->usulan_status==1)
                <button type="button" class="btn btn-sm btn-rounded  btn-outline-success pull-right" data-toggle="modal" data-target="#form-terima"><i class="fa fa-check"></i> Terima</button>
                <button type="button" class="btn btn-sm btn-rounded  btn-outline-danger pull-right" data-toggle="modal" data-target="#form-tolak"><i class="fa fa-times"></i> Catatan</button>
                @endif

            @endif
          </div>

        </div>

        </div>
      </div>
    </form>
  </div>
</div>



<div id="form-terima" class="modal fade" role="dialog">
  <form id="formterima" method="post" action="{{route('verifikasi')}}">
  {{ csrf_field() }}
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Terima Usulan</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
        <div class="row mt-2">
           <label>Keterangan : </label>
            <input type="hidden" name="usulan_id" value="{{$data->usulan_id}}">
            @if (Auth::getUser()->level_user==5)
              <input type="hidden" name="usulan_status" value="1">
              @elseif (Auth::getUser()->level_user==4)
                <input type="hidden" name="usulan_status" value="3">
            @elseif (Auth::getUser()->level_user==3)
              <input type="hidden" name="usulan_status" value="5">
            @endif
            <textarea class="form-control" rows="6" placeholder="Keterangan" name="keterangan" >-</textarea>
        </div>
        </div>
        <div class="modal-footer">
          @if(Auth::getuser()->level_user == 5 || Auth::getuser()->level_user == 3 ||Auth::getuser()->level_user == 4 )
            <button type="submit" class="btn btn-success" name="val" value="acc">Terima</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          @endif
        </div>
      </div>
    </div>
  </form>
  </div>
  <div id="form-batalkan" class="modal fade" role="dialog">
    <form method="post" action="{{route('verifikasi')}}">
    {{ csrf_field() }}
      <input type="hidden" name="backurl" value ="{{redirect()->back()->getTargetUrl()}}">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Batalkan Usulan</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          <div class="modal-body">

            <input type="hidden" name="usulan_id" value="{{$data->usulan_id}}">
            @if (Auth::getUser()->level_user==5)
            <input type="hidden" name="usulan_status" value="0">
            @elseif (Auth::getUser()->level_user==4)
            <input type="hidden" name="usulan_status" value="1">
            @elseif (Auth::getUser()->level_user==3)
            <input type="hidden" name="usulan_status" value="3"> 
             @endif
          </div>
          <div class="modal-footer">
  
            @if(Auth::getuser()->level_user == 5 || Auth::getuser()->level_user == 3 || Auth::getuser()->level_user == 4 )
              <button type="submit" class="btn btn-info">Batalkan</button>
              <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
            @endif
          </div>
        </div>
      </div>
    </form>
    </div>
    <div id="form-batalkanProses" class="modal fade" role="dialog">
      <form method="post" action="{{route('verifikasi')}}">
      {{ csrf_field() }}
        <input type="hidden" name="backurl" value ="{{redirect()->back()->getTargetUrl()}}">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Batalkan Usulan ke Proses</h4>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
              <input type="hidden" name="usulan_id" value="{{$data->usulan_id}}">
              @if (Auth::getUser()->level_user==5)
              <input type="hidden" name="usulan_status" value="0"> 
              @elseif (Auth::getUser()->level_user==4)
              <input type="hidden" name="usulan_status" value="3">
            @elseif (Auth::getUser()->level_user==3)
              <input type="hidden" name="usulan_status" value="1">
            @endif
            </div>
            <div class="modal-footer">
  
              @if(Auth::getuser()->level_user == 5 || Auth::getuser()->level_user == 3 || Auth::getuser()->level_user == 4 )
                <button type="submit" class="btn btn-info">Batalkan</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
              @endif
            </div>
          </div>
        </div>
      </form>
      </div>
      <div id="form-batalkanCatatan" class="modal fade" role="dialog">
        <form method="post" action="{{ url('/') }}/musrenbang/usulan/batalCatatan">
        {{ csrf_field() }}
          <input type="hidden" name="backurl" value ="{{redirect()->back()->getTargetUrl()}}">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h4 class="modal-title">Batalkan Usulan ke Catatan</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
              </div>
              <div class="modal-body">
                <input type="hidden" name="usulan_id" value="{{$data->usulan_id}}">
                @if (Auth::getUser()->level_user==5)
                <input type="hidden" name="usulan_status" value="0">
                @elseif (Auth::getUser()->level_user==4)
                  <input type="hidden" name="usulan_status" value="3">
              @elseif (Auth::getUser()->level_user==3)
                <input type="hidden" name="usulan_status" value="1">
              @endif
              </div>
              <div class="modal-footer">
  
                @if(Auth::getuser()->level_user == 5 || Auth::getuser()->level_user == 3 || Auth::getuser()->level_user == 4 )
                  <button type="submit" class="btn btn-info">Batalkan</button>
                  <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                @endif
              </div>
            </div>
          </div>
        </form>
        </div>
  <div id="form-tolak" class="modal fade" role="dialog">
  <form method="post" action="{{route('verifikasi')}}">
  {{ csrf_field() }}
    <input type="hidden" name="backurl" value ="{{redirect()->back()->getTargetUrl()}}">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Catatan Usulan</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
        <div class="row mt-2">
            <label>Alasan : </label>
            <input type="hidden" name="usulan_id" value="{{$data->usulan_id}}">
            @if (Auth::getUser()->level_user==5)
            <input type="hidden" name="usulan_status" value="2">
            @elseif (Auth::getUser()->level_user==4)
              <input type="hidden" name="usulan_status" value="4">
          @elseif (Auth::getUser()->level_user==3)
            <input type="hidden" name="usulan_status" value="6">
          @endif
            <textarea class="form-control" rows="6" placeholder="Isi Alasan" name="alasan" required></textarea>
        </div>
        </div>
        <div class="modal-footer">
  
          @if(Auth::getuser()->level_user == 5 || Auth::getuser()->level_user == 3 || Auth::getuser()->level_user == 4 )
            <button type="submit" class="btn btn-danger">Catatan</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          @endif
        </div>
      </div>
    </div>
  </form>
  </div>
  <div id="form-ganti" class="modal fade" role="dialog">

      <form method="post" action="">
      {{ csrf_field() }}
        <input type="hidden" name="backurl" value ="{{redirect()->back()->getTargetUrl()}}">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Ganti Usulan</h4>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
            <div class="row mt-2">
                <label>Alasan : </label>
                <input type="hidden" name="usulan_id" value="{{$data->usulan_id}}">
                <textarea class="form-control" rows="6" placeholder="Isi Alasan" name="alasan" required></textarea>
            </div>
            </div>
            <div class="modal-footer">
  
              @if(Auth::getuser()->level_user == 5 || Auth::getuser()->level_user == 6 || Auth::getuser()->level_user == 7 ||Auth::getuser()->level_user == 10)
                <button type="submit" class="btn btn-warning">Ganti</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
              @endif
            </div>
          </div>
        </div>
      </form>
      </div>
<script>
   $(".readonly").keydown(function(e){
    e.preventDefault();
});

$(document).on("click",".acc",function() {
      $(this).hide();
  var sts=0;

  @if(Auth::getUser()->level_user==5)
    sts=1;
  @elseif(Auth::getUser()->level_user==3)
    sts=5;
  @elseif(Auth::getUser()->level_user==4)
    sts=3;
  @endif

var id = $(this).data('id');
$.ajax({
  url:'{{route("verifikasiuser")}}?id='+id+'&sts='+sts,
  method:'get',
  dataType:'json',
  success:function(r){
    if(r.sts=='success'){
      $('.acc'+id).text('Tolak');
      $('.acc'+id).removeClass('btn-success');
      $('.acc'+id).addClass('btn-danger');
      $('.acc'+id).addClass('tolak tolak'+id);
      
      $('.acc'+id).removeClass('acc acc'+id);    
      $('.tolak'+id).show('slow');
      $('#total').val(r.total);
    }
  }
})
})
$(document).on("click",".tolak",function() {
  
  $(this).hide();
  var sts=0;

  @if(Auth::getUser()->level_user==5)
    sts=2;
  @elseif(Auth::getUser()->level_user==3)
    sts=6;
  @elseif(Auth::getUser()->level_user==4)
    sts=4;
  @endif

var id = $(this).data('id');
$.ajax({
  url:'{{route("verifikasiuser")}}?id='+id+'&sts='+sts,
  method:'get',
  dataType:'json',
  success:function(r){
    if(r.sts=='success'){
      $('.tolak'+id).text('Terima');
      $('.tolak'+id).removeClass('btn-danger');
      $('.tolak'+id).addClass('btn-success');
      $('.tolak'+id).addClass('acc acc'+id);   

      $('.tolak'+id).removeClass('tolak tolak'+id);
      $('.acc'+id).show('slow');
      $('#total').val(r.total);
    }
  }
})
})

function myFunction(i) {
  $('#exampleModal').modal('show')
  $('#penerimake').val(i)
  document.getElementById("lat").value = '';
  document.getElementById("lng").value = '';
}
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
          url: "{!!route('saveUsulan')!!}",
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
              location.reload();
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
                  $('#grMail').attr('class','row mt-2 has-error');
                  $('#icon_email').attr('class','iconStatus text-red');
                  $('#icon_email').html('<i class="fa fa-warning"></i>');
                  $('.errorMail').html('Nama Isu Sudah ada');
                  $('#statusMail').val('Exist');
                  disabledBtn();
              }else{
                  $('#grMail').attr('class','row mt-2');
                  $('#icon_email').attr('class','iconStatus text-green');
                  $('#icon_email').html('<i class="fa fa-check-circle"></i>');
                  $('.errorMail').html('');
                  $('#statusMail').val('Ready');
                  disabledBtn();
              }
              });
          
          }else{
          $('#grMail').attr('class','row mt-2');
          $('#icon_email').attr('class','iconStatus');
          $('#icon_email').html('');
          $('.errorMail').html('');
          $('#statusMail').val('Exist');
          disabledBtn();
          }
      }

</script>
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
