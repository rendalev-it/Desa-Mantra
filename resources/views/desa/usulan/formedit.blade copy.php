
<div class="panel panel-form">

    <div class="panel-heading panel-add">
      <h3 class="panel-title" ><i class="fa fa-plus-square m-r-10"></i> Form {{$smallTitle}} </h3>
      <span style="float:right">Usulan Maksimal : Rp. {{number_format($batas_usulan,0,',','.')}}</span> 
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
            <div class="form-group row m-b-0">
              <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Kecamatan <span class='text-red'>*</span></span>
              <div class="col-md-10">
                  <input type="text" class="form-control form-control-sm" value="{{$kecamatan}}" readonly>
              </div>
            </div>
            <hr class="m-t-10 m-b-10">
            <div class="form-group row m-b-0">
              <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Desa <span class='text-red'>*</span></span>
              <div class="col-md-10">
                  <input type="text" class="form-control form-control-sm" value="{{$desa}}" readonly>
              </div>
            </div>
            <hr class="m-t-10 m-b-10">
  
          </div>
          @endif
          <div class="col-md-12 col-md-6 col-xs-12">
            <div class="form-group row m-b-0">
              <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Bidang <span class='text-red'>*</span></span>
              <div class="col-md-10">
                  <input type="text" class="form-control form-control-sm" value="{{$bidang->bidang_nama}}" readonly>
              </div>
            </div>
            <hr class="m-t-10 m-b-10">
  
          </div>
  
          <div class="col-md-12 col-md-6 col-xs-12">
            <div class="form-group row m-b-0">
              <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Isu Usulan <span class='text-red'>*</span></span>
              <div class="col-md-10">
                <input type="text" class="form-control form-control-sm" value="{{$isu->isu_nama}}" readonly>
              </div>
            </div>
            <hr class="m-t-10 m-b-10">
  
          </div>
          
          <div class="col-md-12 col-md-6 col-xs-12">
            <div class="form-group row m-b-0">
              <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Kamus Usulan <span class='text-red'>*</span></span>
              <div class="col-md-10">
                <input type="text" class="form-control form-control-sm" value="{{$kamus->kamus_nama}}" readonly>
              </div>
            </div>
            <hr class="m-t-10 m-b-10">
  
          </div>
  
          <div class="col-md-12 col-md-6 col-xs-12">
            <div class="form-group row m-b-0">
              <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Manfaat <span class='text-red'>*</span></span>
              <div class="col-md-10">
                <input name="manfaat" id='manfaat'  required="required" autocomplete='off' class="form-control form-control-sm" placeholder="tulis manfaat" @if(!empty($data)) value="{{$data->manfaat}}"  @endif>
              </div>
            </div>
            <hr class="m-t-10 m-b-10">
  
          </div>
         
          <div class="col-md-12 col-md-6 col-xs-12">
            <div class="form-group row m-b-0">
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
                <div class="form-group">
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
                @if($data->kamus_id==2024 || $data->kamus_id==2025 || $data->kamus_id==2026|| $data->kamus_id==2027|| $data->kamus_id==2028)

                <div class="form-group">
                  <label class="col-sm-2">Edit Penerima  {{$no}} ?</label>
                  <div class="col-sm-1">
                    <input type="checkbox" class="edit-penerima" data-id="{{$rk->penerima_id}}" value="{{$rk->penerima_id}}">
                    <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-sm-2">Nama Poktan {{$no}}</label>
                  <div class="col-sm-4">
                      <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                    <input data-id="{{$rk->penerima_id}}" readonly  type="text" placeholder="Nama Poktan " name="penerima[]" required="" class="form-control" value="{{$rk->penerima_nama}}">
                  </div>
                  <label class="col-sm-2" align="right">Ketua Poktan {{$no}}</label>
                  <div class="col-sm-4">
                    <input data-id="{{$rk->penerima_id}}" readonly  type="text" placeholder="Ketua Poktan " name="ketua[]" required="" class="form-control" value="{{$rk->penerima_ketua}}">
                  </div>
                  <label class="col-sm-2">SK/BHI {{$no}}</label>
                  <div class="col-sm-4">
                    <input data-id="{{$rk->penerima_id}}" readonly  type="text" placeholder="SK/BHI " name="no_sk2[]" required="" class="form-control" value="{{$rk->penerima_sk}}">
                  </div>
                  <label class="col-sm-2" align="right">Luas {{$no}}</label>
                  <div class="col-sm-4">
                      <input data-id="{{$rk->penerima_id}}" readonly type="text" id="vol{{$n}}" value="{{ str_replace('.',',',$rk->penerima_volume) }} " placeholder="Qty "onkeyup="checkKey(this);jumlahvolrab({{$data->usulan_volume}});"  name="vol2[]"  required="" class="form-control">
                  </div>
                  @php
                  $a=str_replace(',','.',$rk->penerima_volume);
                @endphp
                  <label class="col-sm-2">Nilai Usulan (Rp) {{$no}}</label><div class="col-sm-4">

                      <input data-id="{{$rk->penerima_id}}" readonly type="text" onkeyup="formatangka(this);jumlahvolrab({{$data->usulan_volume}});"   id="rab{{$n}}" data-rab="{{$n}}"  placeholder="Nilai Usulan (Rp) "  required="" class="form-control" value="{{ number_format((float)$rk->penerima_rab/(float)$a,0,',','.') }}">
                      {{-- <input  value="{{ number_format($rk->penerima_rab/$a,0,',','.') }}" type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp){{$no}} " required="" class="form-control"> --}}
                      <input type="hidden"   id="rabb{{$n}}" data-rabb="{{$n}}"  placeholder="RAB " name="rab[]" required="" class="form-control rab3" value="{{ number_format($rk->penerima_rab,0,',','.') }}">
                  </div>
                  <label class="col-sm-2" align="right">Lokasi {{$no}}</label>
                  <div class="col-sm-4">
                    <input data-id="{{$rk->penerima_id}}" readonly  type="text" placeholder="Lokasi " name="lokasi[]" required="" class="form-control" value="{{$rk->penerima_lokasi}}">
                  </div>
                </div>
                @elseif($data->kamus_id==2023)

                <div class="form-group">
                  <label class="col-sm-2">Edit Penerima  {{$no}} ?</label>
                  <div class="col-sm-1">
                    <input type="checkbox" class="edit-penerima" data-id="{{$rk->penerima_id}}" value="{{$rk->penerima_id}}">
                    <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                  </div>
                </div>
                <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                <div class="form-group">
                  <label class="col-sm-2">Penerima  {{$no}}</label>
                  <div class="col-sm-4">
                    <input data-id="{{$rk->penerima_id}}" readonly  type="text" placeholder="Penerima  {{$no}} " name="penerima[]" required="" class="form-control penerima_form" value="{{$rk->penerima_nama}}">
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
                    <input data-id="{{$rk->penerima_id}}" readonly style="font-size:11px;"  type="text" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" placeholder="NIK 1 " name="nik[]" required="" class="form-control nik" value="{{$rk->penerima_nik}}">
                  </div>
                  <div class="col-sm-2">
                    <input readonly type="text" placeholder="DTKS 1 " name="dtks[]" required="" class="form-control dtks" value="{{$rk->dtks}}">
                  </div>
                  <label class="col-sm-2" align="right">Nilai Usulan (Rp)  {{$no}}</label>
                  <div class="col-sm-4">
                    {{-- <input  type="text" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" placeholder="NIK 1 " name="nik[]" required="" class="form-control " value="{{ number_format($rk->penerima_rab,0,',','.') }}"> --}}
                    <input data-id="{{$rk->penerima_id}}" readonly type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab" value="{{ number_format($rk->penerima_rab,0,',','.') }}">
                  </div>
                </div>
                @elseif($data->kamus_id== 3||$data->kamus_id==2022)

                <div class="form-group">
                  <label class="col-sm-2">Edit Penerima  {{$no}} ?</label>
                  <div class="col-sm-1">
                    <input type="checkbox" class="edit-penerima" data-id="{{$rk->penerima_id}}" value="{{$rk->penerima_id}}">
                    <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                  </div>
                </div>
                <div class="form-group">
                    {{-- <a onclick="return hapus({{$rk->penerima_id}})" class="action-delete "><i class="mi-trash"></i></a> --}}
                  <label class="col-sm-2">Penerima {{$no}}  </label>
                  @if ($data->kamus_id== 3)
                  <div class="col-sm-2">
                    <input data-id="{{$rk->penerima_id}}" readonly  value="{{$rk->penerima_nik}}" style="font-size:11px;" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" maxlength="16" type="text" placeholder="NIK 1" name="nik[]" required="" class="form-control nik">
                  </div>
                  @endif
                  <div class="col-sm-2">
                    <input data-id="{{$rk->penerima_id}}" readonly @if ($data->kamus_id== 3)  onkeypress="return false;" @endif value="{{$rk->penerima_nama}}" style="font-size:11px;" type="text" placeholder="Penerima 1" name="penerima[]" required="" class="form-control penerima_form">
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
                </div>
                @elseif($data->kamus_id==13)
                <div class="form-group">
                  <label class="col-sm-2">Edit Penerima  {{$no}} ?</label>
                  <div class="col-sm-1">
                    <input type="checkbox" class="edit-penerima" data-id="{{$rk->penerima_id}}" value="{{$rk->penerima_id}}">
                    <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-sm-2">Nama Acara {{$no}} </label>
                  <div class="col-sm-4">
                    <input  data-id="{{$rk->penerima_id}}" readonly value="{{$rk->penerima_nama}}" type="text" placeholder="Nama Kader {{$no}}" name="penerima[]" required="" class="form-control">
                  </div>
                  <label class="col-sm-2" align="right">Nilai Usulan (Rp) {{$no}} </label>
                  <div class="col-sm-4">
                    <input  data-id="{{$rk->penerima_id}}" readonly value="{{ number_format($rk->penerima_rab,0,',','.') }}" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" maxlength="16" type="text" placeholder="NIK {{$no}}" name="rab[]" required="" class="form-control rab">
                  </div>
                  <label class="col-sm-2">Lokasi {{$no}} </label>
                  <div class="col-sm-4">
                      <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                    <input  data-id="{{$rk->penerima_id}}" readonly value="{{$rk->penerima_lokasi}}" type="text" placeholder="Lokasi " name="lokasi[]" required="" class="form-control">

                  </div>
                </div>
                @elseif($data->kamus_id==2068 || $data->kamus_id== 22)
                <div class="form-group">
                  <label class="col-sm-2">Edit Penerima  {{$no}} ?</label>
                  <div class="col-sm-1">
                    <input type="checkbox" class="edit-penerima" data-id="{{$rk->penerima_id}}" value="{{$rk->penerima_id}}">
                    <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-sm-2">Nama Poktan {{$no}} <sup style="color: red;">*</sup></label>
                  <div class="col-sm-4">
                    <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                    <input data-id="{{$rk->penerima_id}}" readonly type="text" placeholder="Nama Poktan " name="penerima[]" required="" class="form-control" value="{{$rk->penerima_nama}}"></div>
                    <label class="col-sm-2" align="right">Ketua Poktan {{$no}} <sup style="color: red;">*</sup></label>
                    <div class="col-sm-4">
                      <input data-id="{{$rk->penerima_id}}" readonly type="text" placeholder="Ketua Poktan " name="ketua[]" required="" class="form-control" value="{{$rk->penerima_ketua}}">
                    </div>
                      <label class="col-sm-2">SK/BHI {{$no}}<sup style="color: red;">*</sup></label>
                      <div class="col-sm-4"><input data-id="{{$rk->penerima_id}}" readonly type="text" placeholder="SK/BHI " name="no_sk2[]" required="" class="form-control" value="{{$rk->penerima_sk}}">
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
                      </div>
                      @elseif($data->kamus_id==2071)
                      <div class="form-group">
                        <label class="col-sm-2">Edit Penerima  {{$no}} ?</label>
                        <div class="col-sm-1">
                          <input type="checkbox" class="edit-penerima" data-id="{{$rk->penerima_id}}" value="{{$rk->penerima_id}}">
                          <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-sm-2">Nama Poktan {{$no}} <sup style="color: red;">*</sup></label>
                        <div class="col-sm-4">
                          <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                          <input data-id="{{$rk->penerima_id}}" readonly type="text" placeholder="Nama Poktan " name="penerima[]" required="" class="form-control" value="{{$rk->penerima_nama}}"></div>
                          <label class="col-sm-2" align="right">Ketua Poktan {{$no}} <sup style="color: red;">*</sup></label>
                          <div class="col-sm-4">
                            <input data-id="{{$rk->penerima_id}}" readonly type="text" placeholder="Ketua Poktan " name="ketua[]" required="" class="form-control" value="{{$rk->penerima_ketua}}">
                          </div>
                            <label class="col-sm-2">SK/BHI {{$no}}<sup style="color: red;">*</sup></label>
                            <div class="col-sm-4"><input data-id="{{$rk->penerima_id}}" readonly type="text" placeholder="SK/BHI " name="no_sk2[]" required="" class="form-control" value="{{$rk->penerima_sk}}">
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
                            </div>
                @elseif($data->kamus_id==906)
                <div class="form-group">
                  <label class="col-sm-2">Nama Kelompok {{$no}} </label>
                  <div class="col-sm-4">
                    <input  value="{{$rk->penerima_nama}}" type="text" placeholder="Nama Kader {{$no}}" name="penerima[]" required="" class="form-control">
                  </div>
                  <label class="col-sm-2" align="right">Nama Alat {{$no}} </label>
                  <div class="col-sm-4">
                    <input  value="{{$rk->penerima_alat}}"  type="text"  name="alat[]" required="" class="form-control">
                  </div>
                  <label class="col-sm-2">Nilai Usulan (Rp) {{$no}} </label>
                  <div class="col-sm-4">
                    <input  value="{{ number_format($rk->penerima_rab,0,',','.') }}" type="text" placeholder="Lokasi " name="rab[]" required="" class="form-control rab2">
                    <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                  </div>
                </div>
                @elseif($data->kamus_id==2034)

                <div class="form-group">
                  <label class="col-sm-2">Edit Penerima  {{$no}} ?</label>
                  <div class="col-sm-1">
                    <input type="checkbox" class="edit-penerima" data-id="{{$rk->penerima_id}}" value="{{$rk->penerima_id}}">
                    <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-sm-2">Nama Kader {{$no}} </label>
                  <div class="col-sm-4">
                    <input data-id="{{$rk->penerima_id}}" readonly value="{{$rk->penerima_nama}}" type="text" placeholder="Nama Kader {{$no}}" name="penerima[]" required="" class="form-control">
                    <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                  </div>
                  <label class="col-sm-2" align="right">NIK {{$no}} </label>
                  <div class="col-sm-4">
                    <input data-id="{{$rk->penerima_id}}" readonly value="{{$rk->penerima_nik}}" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" maxlength="16" type="text" placeholder="NIK {{$no}}" name="nik[]" required="" class="form-control nik">
                  </div>
                  <label class="col-sm-2">Lokasi {{$no}} </label>
                  <div class="col-sm-4">
                    <input data-id="{{$rk->penerima_id}}" readonly value="{{$rk->penerima_lokasi}}" type="text" placeholder="Lokasi " name="lokasi[]" required="" class="form-control">
                    <input  type="hidden" value="{{$rk->penerima_rab}}" type="text" placeholder="Lokasi " name="rab[]" required="" class="form-control">
                  </div>
                </div>
                @elseif($data->kamus_id==700)

                @elseif($data->kamus_id==2035)
                {{-- <div class="form-group">
                  <label class="col-sm-2">Penerima {{$no}} </label>
                  <div class="col-sm-4">
                    <input  value="{{$rk->penerima_nama}}" type="text" placeholder="Nama Kader 1" name="penerima[]" required="" class="form-control">
                  </div>
                  <label class="col-sm-2" align="right">NIK {{$no}} </label>
                  <div class="col-sm-4">
                    <input  value="{{$rk->penerima_nik}}" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" maxlength="16" type="text" placeholder="NIK 1" name="nik[]" required="" class="form-control nik">
                  </div>
                  <label class="col-sm-2">Lokasi {{$no}} </label>
                  <div class="col-sm-4">
                    <input  value="{{$rk->penerima_lokasi}}" type="text" placeholder="Lokasi " name="lokasi[]" required="" class="form-control">
                  </div>
                </div> --}}
                @elseif($data->isu_id==12)
                <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                <div class="form-group">
                  <label class="col-sm-3">Jenis Paud {{$no}}</label>
                  <div class="col-sm-2">
                      <select ui-jq="chosen" class="w-full isu form-control" name="jenis_paud[]" required>
                            <option value="" style="color:black">Pilih Jenis PAUD</option>
                            <option value="DESA" <?php  if($rk->penerima_jenis_paud=='DESA') { echo "selected";} ?> style="color:black">DESA</option>
                            <option value="NON DESA" <?php  if($rk->penerima_jenis_paud=='NON DESA') { echo "selected";} ?> style="color:black">NON DESA</option>
                      </select>
                    </div>
                </div>
                <div class="form-group">
                  <label class="col-sm-3">Nama Paud {{$no}}</label>
                  <div class="col-sm-3">
                      <input  type="text" placeholder="Nama Paud" name="penerima[]" class="form-control" value="{{$rk->penerima_nama}}">
                    </div>

                  </div>
                  <div class="form-group">
                    <label class="col-sm-3">No.Ijin Operasional {{$no}}</label>
                    <div class="col-sm-3">
                      <input  type="text" placeholder="No. Ijin Operasional " name="no_sk2[]" class="form-control" value="{{$rk->penerima_sk}}">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-3">Lokasi {{$no}}</label>
                    <div class="col-sm-3">
                      <input  type="text" placeholder="No. Ijin Operasional " name="lokasi[]" class="form-control" value="{{$rk->penerima_lokasi}}">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-3">Nilai Usulan (Rp) {{$no}}</label>
                    <div class="col-sm-3">
                      <input onkeyup="formatangka(this);"   type="text" placeholder="No. Ijin Operasional " name="rab[]" class="form-control rab" value="{{ number_format($rk->penerima_rab,0,',','.') }}">
                    </div>
                  </div>
                  @elseif($data->isu_id==827 || $data->isu_id==132)
                    @if($data->kamus_id==2045 || $data->kamus_id==2044 || $data->kamus_id==2043 || $data->kamus_id==2042)

                    <div class="form-group">
                        <label class="col-sm-2">Penerima {{$no}} </label>
                        <div class="col-sm-4">
                          <input  value="{{$rk->penerima_nama}}" type="text" placeholder="Penerima {{$no}}" name="penerima[]" required="" class="form-control">
                        </div>
                        <label class="col-sm-2" align="right">NO SK Kemenag {{$no}} </label>
                        <div class="col-sm-4">
                          <input  value="{{$rk->penerima_sk}}" type="text" placeholder="NO SK Kemenag {{$no}} " name="no_sk2[]" required="" class="form-control"></div>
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
                        </div>
                    @else
                    <div class="form-group">
                      <label class="col-sm-2">Penerima {{$no}} </label>
                      <div class="col-sm-4">
                        <input  value="{{$rk->penerima_nama}}" type="text" placeholder="Penerima {{$no}}" name="penerima[]" required="" class="form-control">
                      </div>
                      <label class="col-sm-2" align="right">NO SK Kemenag {{$no}} </label>
                      <div class="col-sm-4">
                        <input  value="{{$rk->penerima_sk}}" type="text" placeholder="NO SK Kemenag {{$no}} " name="no_sk2[]" required="" class="form-control"></div>
                        <label class="col-sm-2">Nilai Usulan (Rp) {{$no}} </label>
                        <div class="col-sm-4">
                          <input  value="{{ number_format($rk->penerima_rab,0,',','.') }}" type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp){{$no}} " name="rab[]" required="" class="form-control rab">
                        </div>
                        <label class="col-sm-2" align="right">Lokasi {{$no}} </label>
                        <div class="col-sm-4">
                            <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                          <input  value="{{$rk->penerima_lokasi}}" type="text" placeholder="Lokasi {{$no}} " name="lokasi[]" required="" class="form-control">
                        </div>
                      </div>
                    @endif
                    @elseif($data->kamus_id== 2039)
                    <div class="form-group">
                      <label class="col-sm-2">Edit Penerima  {{$no}} ?</label>
                      <div class="col-sm-1">
                        <input type="checkbox" class="edit-penerima" data-id="{{$rk->penerima_id}}" value="{{$rk->penerima_id}}">
                        <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="col-sm-2">Kegiatan {{$no}}</label>
                      <div class="col-sm-4">
                      <input data-id="{{$rk->penerima_id}}" readonly type="text" class="form-control"  value="{{$rk->penerima_nama}}" placeholder="" name="penerima[]">
                      </div>
                      <label class="col-sm-2" align="right">Nilai Usulan (Rp) {{$no}}</label>
                      <div class="col-sm-4">
                      <input data-id="{{$rk->penerima_id}}" readonly type="text" class="form-control rab2"  value="{{ number_format($rk->penerima_rab,0,',','.') }}" placeholder="" name="rab[]">
                      <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                      </div>
                    </div>

                    @elseif($data->kamus_id== 2036||$data->kamus_id== 2037)

                    <div class="form-group">
                      <label class="col-sm-2">Edit Penerima  {{$no}} ?</label>
                      <div class="col-sm-1">
                        <input type="checkbox" class="edit-penerima" data-id="{{$rk->penerima_id}}" value="{{$rk->penerima_id}}">
                        <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="col-sm-2">Jenis Paud {{$no}} <sup style="color: red;">*</sup></label>
                      <div class="col-sm-2">
                        <select data-id="{{$rk->penerima_id}}" readonly ui-jq="chosen" class="w-full isu form-control" name="jenis_paud[]" required="">
                          <option value="" style="color:black">Pilih Jenis PAUD</option>
                          <option <?php if($rk->penerima_jenis_paud=="DESA") echo "selected";?> value="DESA" style="color:black">DESA</option>
                          <option <?php if($rk->penerima_jenis_paud=="NON DESA") echo "selected";?> value="NON DESA" style="color:black">NON DESA</option>
                        </select>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="col-sm-2">Nama Paud {{$no}}<sup style="color: red;">*</sup></label>
                      <div class="col-sm-3">
                        <input data-id="{{$rk->penerima_id}}" readonly value="{{$rk->penerima_nama}}" type="text" placeholder="Nama Paud" name="penerima[]" class="form-control">
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="col-sm-2">No.Ijin Operasional <sup style="color: red;">*</sup></label>
                      <div class="col-sm-3">
                        <input data-id="{{$rk->penerima_id}}" readonly value="{{$rk->penerima_sk}}" type="text" placeholder="No. Ijin Operasional " name="no_sk2[]" class="form-control">
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="col-sm-2">Lokasi <sup style="color: red;">*</sup></label>
                      <div class="col-sm-3">
                        <input data-id="{{$rk->penerima_id}}" readonly value="{{$rk->penerima_lokasi}}" type="text" placeholder="Lokasi  " name="lokasi[]" required="" class="form-control">
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="col-sm-2">Nilai Usulan (Rp) {{$no}}<sup style="color: red;">*</sup></label>
                      <div class="col-sm-3">
                        <input data-id="{{$rk->penerima_id}}" readonly value="{{ number_format($rk->penerima_rab,0,',','.') }}" type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab">
                      </div>
                    </div>
                    <hr>
                    <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                @elseif($data->kamus_id==2098)
                    <div class="row mt-5" >
                        <label class="col-md-2">Nama Poktan  ({{$no}})  <sup style="color: red;">*</sup></label>
                        <div class="col-md-4">
                            
                    <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                        <input type="text"  placeholder="Nama Poktan " name="penerima[]" required="" class="form-control nama" value="{{$rk->penerima_nama}}">
                        </div>
                        <label class="col-md-2" align="right">Ketua Poktan  ({{$no}})  <sup style="color: red;">*</sup></label>
                        <div class="col-md-4">
                        <input type="text"  placeholder="Ketua Poktan " name="ketua[]" required="" class="form-control" value="{{$rk->penerima_ketua}}">
                        </div>
                        <label class="col-md-2" >SK/BHI <sup style="color: red;">*</sup></label>
                        <div class="col-md-4">
                        <input type="text"  placeholder="SK/BHI " name="no_sk2[]" required="" class="form-control" value="{{$rk->penerima_sk}}">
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
                        </div><hr>
                @elseif($data->isu_id==913)
                    <div class="row mt-5" >
                    <label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>
                    <div class="col-md-2">
                    <input required type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama"  value="{{$rk->penerima_nama}}">
                    <input required type="hidden"  placeholder="Penerima " name="penerima_id[]" required="" class="form-control nama"  value="{{$rk->penerima_id}}">
                    </div>
                    <label class="col-md-2">NIK <sup style="color: red;">*</sup></label>
                    <div class="col-md-2">
                    <input style="font-size:11px;" onkeypress="return event.charCode >= 48 && event.charCode <= 57" maxlength="16" type="text" placeholder="NIK " name="nik[]" required="" class="form-control nik" value="{{$rk->penerima_nik}}">
                    </div>
                    <label class="col-md-1" align="right">Lokasi <sup style="color: red;">*</sup></label>
                    <div class="col-md-2">
                    <input required type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control"  value="{{$rk->penerima_lokasi}}">
                    <input type="hidden"  placeholder="Lokasi " name="rab[]" class="form-control" value="{{$rk->penerima_rab}}">
                    </div>
                    </div><div class="row">
                    <label class="col-md-2" align="right"></label>
                    <div class="col-md-1">
                    <input readonly type="text" class="lat{{$no}}" placeholder="Latitude " name="lat[]" required="" class="form-control" value="{{$rk->penerima_lat}}">
                    </div>
                    <div class="col-md-1">
                    <input readonly type="text" class="long{{$no}}" placeholder="Longitude " name="long[]" required="" class="form-control" value="{{$rk->penerima_long}}">
                    </div>
                    <div class="col-md-1">
                    <span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction('{{$no}}')" >pilih Lokasi</span>
                    </div>
                    </div>
                @elseif($data->kamus_id==2090)
                <div class="row mt-5" >
                    <label class="col-md-2">Penerima {{$no}} <sup style="color: red;">*</sup></label>
                    <div class="col-md-2">
                    <input type="hidden"  name="penerima_id[]" value="{{$rk->penerima_id}}">
                    <input type="text"  placeholder="Penerima {{$no}}" name="penerima[]" required="" class="form-control nama" value="{{$rk->penerima_nama}}">
                    </div>
                    <label class="col-md-2" align="right">NO SK Kemenag {{$no}} <sup style="color: red;">*</sup></label>
                    <div class="col-md-2">
                    <input type="text"  placeholder="NO SK Kemenag {{$no}} " name="no_sk2[]" required="" class="form-control" value="{{$rk->penerima_sk}}">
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
                    <input readonly type="text" class="lat{{$no}}" placeholder="Latitude " value="{{$rk->penerima_lat}}" name="lat[]" required="" class="form-control">
                    </div>
                    <div class="col-md-1">
                    <input readonly type="text" class="long{{$no}}" placeholder="Longitude " value="{{$rk->penerima_long}}" name="long[]" required="" class="form-control">
                    </div>
                    <div class="col-md-1">
                    <span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction('{{$no}}')" >pilih Lokasi</span>
                    </div>
                    </div><hr>
                @else
                <div class="row">
               
                  <label class="col-md-2">Edit Penerima {{$no}} ?</label>
                  <div class="col-md-1">
                    <input type="checkbox" class="edit-penerima" data-id="{{$rk->penerima_id}}" value="{{$rk->penerima_id}}">
                    <input type="hidden" name="edit[]"  data-edit="{{$rk->penerima_id}}" value="0">
                  </div>
               
                  <label class="col-md-2">Penerima {{$no}}</label>
                  <div class="col-md-2">
                  <input readonly name="penerima[]" type="text" class="form-control" data-id="{{$rk->penerima_id}}" value="{{$rk->penerima_nama}}" placeholder="" >
                  <input type="hidden" value="{{$rk->penerima_id}}"  required="" class="form-control" name="penerima_id[]">
                  </div>
                  <label class="col-md-1" align="right">Lokasi {{$no}}</label>
                  <div class="col-md-2">
                  <input readonly name="lokasi[]" type="text" class="form-control" data-id="{{$rk->penerima_id}}" value="{{$rk->penerima_lokasi}}" placeholder="" >
                  <input type="hidden" placeholder="Lokasi " name="rab[]" class="form-control" value="{{ number_format($rk->penerima_rab,0,',','.') }}">
                  </div>
               
                </div>
                @endif
                @php
                $no++;
                $n++;
                @endphp
                <div class="row"> 
                  <label class="col-md-2">Koordinat {{$n}}</label>
                  <div class="col-md-1">
                    <input readonly type="text" class="lat{{$n}}" placeholder="Latitude " value="{{$rk->penerima_lat}}" name="lat[]" required="" class="form-control">
                  </div>
                  <div class="col-md-1">
                    <input readonly type="text" class="long{{$n}}" placeholder="Longitude "  value="{{$rk->penerima_long}}" name="long[]" required="" class="form-control">
                  </div>
                  <div class="col-md-1">
                    <span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction({{$n}})" >pilih Lokasi</span>
                  </div>
                </div>
              @endforeach
            </div>
            <div class="text-right">
                <button type="button" class="btn btn-sm btn-rounded btn-outline-warning btn-cancel"><i class="fa fa-chevron-left fs-14 m-r-5"></i> Kembali</button>
              <button type="submit" class="btn btn-sm btn-rounded btn-primary btn-submit">Simpan <i class="fa fa-save fs-14 m-l-5"></i></button>
            
            </div>
  
          </div>
  
          </div>
        </div>
      </form>
    </div>
  </div>

<script>
     $(".readonly").keydown(function(e){
      e.preventDefault();
  });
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
   <script>
    function hapus(id){
        var token         = $('#token').val();
        var u             ="{{$data->usulan_id}}";
        var total         =$('#total').val();
        $.confirm({
            title: 'Hapus Data!',
            content: 'Yakin hapus data?',
            buttons: {
                Ya: {
                    btnClass: 'btn-danger',
                    action: function(){
                      $.ajax({
                          url: "{{ url('/') }}/musrenbang/ 3/penerima/delete",
                          type: "POST",
                          data: {'_token'         : token,
                                'id'              : id,
                                'u'              : u,
                                },
                          success: function(msg){
                              // $.alert(msg);
                              alert(total);
                              // $('.table').DataTable().ajax.reload();
                            }
                      });
                    }
                },
                Tidak: function () {
                }
            }
        });
      }
      function checkKey(objek) {
        var clean = objek.value.replace(/[^0-9,]/g, "")
                               .replace(/(,.*?),(.*,)?/, "$1");
        // don't move cursor to end if no change
        if (clean !== objek.value) objek.value = clean;
    }
    function jumlahpupuk(vol,harga,e){
        var sum = 0;
        for (let i = 0; i < vol; i++) {
          // alert(i);
          var volume=$("#vol"+i).val();
          volume = r_koma(volume);
          if(volume==''||isNaN(volume)){
            volume=0
          }
          var voll   =parseFloat(volume);
          // alert('vol'+i+'  = '+vol);
          // alert('vol '+i+'='+vol);
          // alert(volume)
          $("#rab"+i).val(numberWithCommas(harga*volume*2000))
          var rabb=gantiTitikKoma($("#rab"+i).val());
          // alert('rabb2'+i+'  = '+rabb);
          if(rabb==''||isNaN(rabb)){
            rabb=0;
          }
          // alert('rabb'+i+'  = '+rabb);
          var rab   =parseFloat(gantiTitikKoma(rabb));
          $("#rabb"+i).val(Math.round(voll*rab))
          // alert('aa'+vol*rab);
          sum += +parseFloat((Math.round(voll*rab)));
        }
        // alert('SUM = '+sum);
    
        var total = 0;
        var v = 0;
        $('.volp').each(function (index, element) {
          voll=$(element).val();
          if(voll==''||isNaN(voll)){
            voll=0
          }
            v = v + parseFloat(gantiTitikKoma(voll));
        });
        if(v>35){
          alert('Maksimal 35 Hektar');
    
          $(e).closest('.form-group').find(".rab").val(0);
          $(e).closest('.form-group').find(".volp").val(0);
        }
        $('.rab').each(function (index, element) {
            total = total + parseFloat(gantiTitikKoma($(element).val()));
        });
      $("#total").val(numberWithCommas(total));
    }
    function jumlahpagupon(vol,harga){
        var sum = 0;
        for (let i = 0; i < vol; i++) {
          // alert(i);
          var volume=$("#vol"+i).val();
          volume = r_koma(volume);
          if(volume==''||isNaN(volume)){
            volume=0
          }
          var voll   =parseFloat(volume);
          // alert('vol'+i+'  = '+vol);
          // alert('vol '+i+'='+vol);
          $("#rab"+i).val(harga*volume)
          var rabb=gantiTitikKoma($("#rab"+i).val());
          // alert('rabb2'+i+'  = '+rabb);
          if(rabb==''||isNaN(rabb)){
            rabb=0;
          }
          // alert('rabb'+i+'  = '+rabb);
          var rab   =parseFloat(gantiTitikKoma(rabb));
          $("#rabb"+i).val(Math.round(voll*rab))
          // alert('aa'+vol*rab);
          sum += +parseFloat((Math.round(voll*rab)));
        }
        // alert('SUM = '+sum);
        var total = 0;
        $('.rab').each(function (index, element) {
            total = total + parseFloat($(element).val());
        });
      $("#total").val(numberWithCommas(total));
    
    }
      function jumlahvolrab(vol){
         var vol=$('#vol').val();
          var sum = 0;
          for (let i = 0; i < vol; i++) {
            // alert(vol);
            var volume=$("#vol"+i).val();
            volume = r_koma(volume);
            if(volume==''||isNaN(volume)){
              volume=0
            }
            // alert(volume);
            var voll   =parseFloat(volume);
            // alert('vol'+i+'  = '+vol);
            // alert('vol '+i+'='+vol);
            var rabb=gantiTitikKoma($("#rab"+i).val());
            // alert('rabb2'+i+'  = '+rabb);
            if(rabb==''||isNaN(rabb)){
              rabb=0;
            }
            // alert('rabb'+i+'  = '+rabb);
            var rab   =parseFloat(gantiTitikKoma(rabb));
            $("#rabb"+i).val(Math.round(voll*rab))
            // alert('aa'+vol*rab);
            sum += +parseFloat((Math.round(voll*rab)));
          }
          // alert('SUM = '+sum);
        $("#total").val(numberWithCommas(sum));
    
      }
      function formatangka(objek) {
         a = objek.value;
         b = a.replace(/[^\d]/g,"");
         c = "";
         panjang = b.length;
         j = 0;
         for (i = panjang; i > 0; i--) {
           j = j + 1;
           if (((j % 3) == 1) && (j != 1)) {
             c = b.substr(i-1,1) + "." + c;
           } else {
             c = b.substr(i-1,1) + c;
           }
         }
         objek.value = c;
      };
      function gantiTitikKoma(angka){
             var angka= "" +angka;
          return angka.toString().replace(/\./g,'');
        }
        function numberWithCommas(x) {
             var x= "" +x;
        return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
           function r_koma(x) {
             var x= "" +x;
        return x.toString().replace(',', '.');
    }
    $(document).on("change", ".edit-penerima", function() {
      if($(this).is(':checked')){
        $("[data-id='"+$(this).data("id")+"']").attr("readonly", false);
        $("[data-edit='"+$(this).data("id")+"']").val(1);
      } else {
        $("[data-id='"+$(this).data("id")+"']").attr("readonly", true);
        $("[data-edit='"+$(this).data("id")+"']").val(0);
      }
    })
    $(document).on("change", ".nik", function() {
            $this=$(this)
          var nik=$(this).val();
          if (nik.length != 16) {
            alert('Panjang NIK harus  16 angka');
            $(this).val('');
            $this.closest('.form-group').find(".penerima_form").val('');
            $this.closest('.form-group').find(".nik").val('');
            $this.closest('.form-group').find(".idbdt").val('');
            $this.closest('.form-group').find(".dtks").val('');
          }else{
            var kamus = $('#kamus').find(":selected").val();
            $.ajax({
              type  : "get",
              url   : "{{ url('/') }}/musrenbang/ 3/dtks/"+nik,
              success : function (data) {
                console.log(data);
                if(data==0){
                  if(kamus== 3){
                    alert('NIK tidak terdaftar di DTKS');
                    $this.closest('.form-group').find(".penerima_form").val('');
                    $this.closest('.form-group').find(".nik").val('');
                    $this.closest('.form-group').find(".idbdt").val('');
                  } else {
                    $this.closest('.form-group').find(".dtks").val('-');
                  }
                } else {
                  if(kamus== 3){
    
                    var elem = document.getElementsByClassName("idbdt");
                    var names = [];
                    for (var i = 0; i < elem.length; ++ i) {
                      names.push(elem[i].value);
                    }
                    var myarr = data.split("&");
                    if(names.includes(myarr[1])){
                      alert('IDBDT tidak boleh sama')
                      $this.closest('.form-group').find(".nik").val('');
                    } else {
                      $this.closest('.form-group').find(".dtks").val('DTKS');
                      $this.closest('.form-group').find(".idbdt").val(myarr[1]);
                      $this.closest('.form-group').find(".penerima_form").val(myarr[0]);
                    }
                  } else {
                    var myarr = data.split("&");
                    $this.closest('.form-group').find(".dtks").val('DTKS');
                    $this.closest('.form-group').find(".penerima_form").val(myarr[0]);
                  }
                }
              }
            });
    
          }
        });
      $(document).on("change", ".rab", function() {
        var sum = 0;
        var harga= $('#harga').val();
        if(parseInt(gantiTitikKoma(harga))<gantiTitikKoma($(this).val()))
        {
          alert('Nilai Usulan (Rp) tidak Boleh Lebih Dari Rp'+harga);
          $(this).val('');
        } else {
          $(".rab").each(function(){
              sum += +gantiTitikKoma($(this).val());
          });
          $("#total").val(numberWithCommas(sum));
        }
    });
        $(document).ready(function(){
            $("#upload").click(function(){
                $("#div1").fadeIn("fast");
            });
    
            $("#upload1").click(function(){
                $("#div2").fadeIn("fast");
            });
    
            var id  = $('#isu').val();
            $.ajax({
                  type  : "get",
                  url   : "{{ url('/') }}/musrenbang/ 3/usulan/data/kamus/"+id,
                  success : function (data) {
                    $('#kamus').append(data['opt']).trigger('chosen:updated');
                    if(data['tipe'] == 1) $('#div-upload-gambar').fadeIn('fast').removeClass('hide');
                    else $('#div-upload-gambar').fadeOut('fast').addClass('hide');
                  }
            });
    
            $("#formterima").on("submit",function(e){
              e.preventDefault();
              $("#formsubmit input[name='prioritas']").val($("#formterima select[name='prioritas']").val());
              $("#formsubmit input[name='keterangan']").val($("#formterima textarea[name='keterangan']").val());
              $("#formsubmit").submit()
            });
            $("#formbatal").on("submit",function(e){
              e.preventDefault();
              // $("#formsubmit input[name='prioritas']").val($("#formbatal select[name='prioritas']").val());
              // $("#formsubmit input[name='keterangan']").val($("#formbatal textarea[name='keterangan']").val());
              $("#formsubmit").submit()
            });
    
        });
        $(document).on("change", ".rab2", function() {
        var sum = 0;
        var harga= $('#harga').val();
        if($(this).val()>parseInt(gantiTitikKoma(harga))){
          alert('tidak Boleh Lebih Dari Rp 20.000.000');
          $(this).val('');
        } else {
    
          $(".rab2").each(function(){
              sum += +gantiTitikKoma($(this).val());
          });
          if(sum > parseInt(gantiTitikKoma(harga))){
            alert('Total tidak Boleh Lebih Dari Rp 20.000.000');
            $(this).val('');
          } else {
            $("#total").val(numberWithCommas(sum));
          }
        }
    
    });
        $('input[name=vol]').change(function() {
          var vol=$('#vol').val();
          var harga=$('#harga').val();
          var kamus="{{$data->kamus_id}}";
          var isu="{{$data->isu_id}}";
          var n="{{$n}}";
          var vol=vol-n;
          if(kamus==2035) {
            $(".penerima").empty();
            var hrg= numberWithCommas(gantiTitikKoma(harga)*16);
            for (let i = 0; i < vol; i++) {
              var p=i+1;
              var to_append='<input  type="hidden" placeholder="Penerima '+p+'" name="penerima[]"  class="form-control">'
                          +'<input  onkeypress="return event.charCode >= 48 && event.charCode <= 57" maxlength="16" type="hidden" placeholder="NIK '+p+'" name="nik[]"  class="form-control nik">'
                          +'<input onkeyup="formatangka(this);"   onkeypress="return event.charCode >= 48 && event.charCode <= 57" type="hidden" placeholder="Nilai Usulan (Rp) '+p+'" name="rab[]"  class="form-control" value="'+hrg+'">'
                          +'<input type="hidden"  placeholder="Lokasi " name="lokasi[]"  class="form-control">';
              $('.penerima').append(to_append);}
              $('#total').val(numberWithCommas(gantiTitikKoma(harga)*vol*16));
          } else   if (kamus ==  3) {
        var jml=4
        $(".penerima").empty();
          for (let i = 0; i < vol; i++) {
        var p=parseInt(n)+1;
        var to_append='<div class="form-group">'
                      +'<label class="col-sm-2">Penerima '+p+'</label>'
                      +'<div class="col-sm-3">'
                      +'<input style="font-size:11px;" type="text" placeholder="Penerima '+p+'" name="penerima[]" required="" class="form-control">'
                      +'<input style="font-size:11px;" type="hidden" placeholder="Penerima '+p+'" name="penerima_id[]" class="form-control">'
                      +'</div>'
                      +'<div class="col-sm-2">'
                      +'<input style="font-size:11px;" type="text" placeholder="Lokasi '+p+'" name="lokasi[]" required="" class="form-control">'
                      +'</div>'
                      +'<input style="font-size:11px;" type="hidden" placeholder="Lokasi '+p+'" name="idbdt[]" class="idbdt">'
                      +'<div class="col-sm-2">'
                      +'<input style="font-size:11px;" onkeypress="return event.charCode >= 48 && event.charCode <= 57" maxlength="16" type="text" placeholder="NIK '+p+'" name="nik[]" required="" class="form-control nik">'
                      +'</div>'
                      +'<div class="col-sm-3">'
                      +'<input onkeyup="formatangka(this);"  style="font-size:11px;" onkeypress="return event.charCode >= 48 && event.charCode <= 57" type="text" placeholder="Nilai Usulan (Rp) '+p+'" name="rab[]" required="" class="form-control rab ">'
                      +'</div>'
                      +'</div>';
          $('#total').val(0);
        $('.penerima').append(to_append);
      n++;
      }
    
      sum=0;
      $(".rab").each(function(){
              sum += +gantiTitikKoma($(this).val());
          });
          $("#total").val(numberWithCommas(sum));
      }else if(kamus==2034){
            $(".penerima").empty();
            var hrg=numberWithCommas(gantiTitikKoma(harga)*vol);
            for (let i = 0; i < vol; i++) {
        var p=parseInt(n)+1;
          var to_append='<div class="form-group">'
                      +'<label class="col-sm-2">Nama Kader '+p+' </label>'
                      +'<div class="col-sm-4">'
                      +'<input type="text" placeholder="Nama Kader '+p+'" name="penerima[]"  class="form-control">'
                      +'<input style="font-size:11px;" type="hidden" placeholder="Penerima '+p+'" name="penerima_id[]" class="form-control">'
                      +'</div>'
                      +'<label class="col-sm-2" align="right">NIK '+p+' </label>'
                      +'<div class="col-sm-4">'
                      +'<input onkeypress="return event.charCode >= 48 && event.charCode <= 57" maxlength="16" type="text" placeholder="NIK '+p+'" name="nik[]"  class="form-control nik">'
                      +'</div>'
                      +'<input onkeyup="formatangka(this);"  onkeypress="return event.charCode >= 48 && event.charCode <= 57" type="hidden" placeholder="Nilai Usulan (Rp) '+p+'" name="rab[]"  class="form-control" value="'+harga+'">'
                      +'<label class="col-sm-2">Lokasi '+p+'</label>'
                      +'<div class="col-sm-4">'
                      +'<input type="text"  placeholder="Lokasi " name="lokasi[]"  class="form-control">'
                      +'</div>'
                      +'</div><hr>';
          $('.penerima').append(to_append);
          n++;
          }
          $('#total').val(numberWithCommas(gantiTitikKoma(harga)*$('#vol').val()));
      } else if(kamus==2039){
        $(".penerima").empty();
        for (let i = 0; i < vol; i++) {
        var p=parseInt(n)+1;
          var to_append='<div class="form-group" >'+
                      '<label class="col-sm-2">Kegiatan '+p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="Kegiatan '+p+'" name="penerima[]" required="" class="form-control">'+
                      '<input style="font-size:11px;" type="hidden" placeholder="Penerima '+p+'" name="penerima_id[]" class="form-control">'+
                      '</div>'+
                      '<label class="col-sm-2" align="right">Nilai Usulan (Rp) '+p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab2" onkeyup="formatangka(this);"  style="font-size:11px;" onkeypress="return event.charCode >= 48 && event.charCode <= 57">'+
                      '</div>'+
                      '</div>';
          $('.penerima').append(to_append);
          n++}
          sum=0;
      $(".rab2").each(function(){
              sum += +gantiTitikKoma($(this).val());
          });
          // alert($('.rab2').val());
          $("#total").val(numberWithCommas(sum));
      } else if(kamus==2038){
        $(".penerima").empty();
        var hrg=numberWithCommas(gantiTitikKoma(harga)*vol);
        for (let i = 0; i < vol; i++) {
        var p=parseInt(n)+1;
          var to_append='<div class="form-group" >'+
                      '<label class="col-sm-2">Nama Acara  '+p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="Nama Acara  '+p+'" name="penerima[]" required="" class="form-control">'+
                      '<input style="font-size:11px;" type="hidden" placeholder="Penerima '+p+'" name="penerima_id[]" class="form-control">'+
                      '</div>'+
                      '<label class="col-sm-2" align="right">Nilai Usulan (Rp) '+p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp) '+p+' " name="rab[]" required="" class="form-control rab">'+
                      '</div>'+
                      '<label class="col-sm-2" >Lokasi '+p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="Lokasi '+p+' " name="lokasi[]" required="" class="form-control">'+
                      '</div>'+
                      '</div><hr>';
          $('.penerima').append(to_append);
          $('#total').val(0);
          n++
      }
      sum=0;
      $(".rab").each(function(){
              sum += +gantiTitikKoma($(this).val());
          });
          // alert($('.rab2').val());
          $("#total").val(numberWithCommas(sum));
      } else if(kamus==906){
        $(".penerima").empty();
        for (let i = 0; i < vol; i++) {
        var p=parseInt(n)+1;
          var to_append='<div class="form-group" >'+
                      '<label class="col-sm-2">Nama Kelompok '+p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="Nama Kelompok '+p+'" name="penerima[]" required="" class="form-control">'+
                      '</div>'+
                      '<label class="col-sm-2" align="right">Nama Alat '+p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="Nama Alat '+p+'" name="alat[]" required="" class="form-control">'+
                      '</div>'+
                      '<input style="font-size:11px;" type="hidden" placeholder="Penerima '+p+'" name="penerima_id[]" class="form-control">'+
                      '<label class="col-sm-2" >Nilai Usulan (Rp) '+p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab2" onkeyup="formatangka(this);"  style="font-size:11px;" onkeypress="return event.charCode >= 48 && event.charCode <= 57">'+
                      '</div>'+
                      '</div><hr>';
          $('.penerima').append(to_append);n++}
    
      sum=0;
      $(".rab2").each(function(){
              sum += +gantiTitikKoma($(this).val());
          });
          // alert($('.rab2').val());
          $("#total").val(numberWithCommas(sum));
      } else if(kamus==899 || kamus==900|| kamus==901|| kamus==902|| kamus==903|| kamus==904|| kamus==905|| kamus==911){
         for (let i = 0; i < vol; i++) {
        var p=parseInt(n)+1;
          var to_append='<div class="form-group" >'+
                      '<label class="col-sm-2">Penerima '+ p +' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control">'+
                      '</div>'+
                      '<label class="col-sm-2" align="right">No SK Kemenag'+ p +' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="No SK Kemenag" name="no_sk2[]" required="" class="form-control">'+
                      '</div>'+
                      '<input style="font-size:11px;" type="hidden" placeholder="Penerima '+p+'" name="penerima_id[]" class="form-control">'+
                      '<label class="col-sm-2" >Luas M<sup>2</sup> <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text" id="vol'+n+'"  placeholder="Qty "onkeyup="checkKey(this);jumlahvolrab('+vol+');"  name="vol2[]"  required="" class="form-control">'+
                      '</div>'+
                      '<label class="col-sm-2"align="right" >Nilai Usulan (Rp) <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text" onkeyup="formatangka(this);jumlahvolrab('+vol+');"   id="rab'+n+'" data-rab="'+n+'"  placeholder="Nilai Usulan (Rp) "  required="" class="form-control">'+
                      '<input type="hidden"   id="rabb'+n+'" data-rabb="'+n+'"  placeholder="RAB " name="rab[]" required="" class="form-control rab3">'+
                      '</div>'+
                      '<label class="col-sm-2" >Lokasi <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'
                      +'<input type="text"  placeholder="Lokasi  " name="lokasi[]" required="" class="form-control">'
                      '</div>'+
                      '</div><hr>';
          $('.penerima').append(to_append);
          $('#total').val(0);
    
        }
        sum=0;
      $(".rab3").each(function(){
              sum += +gantiTitikKoma($(this).val());
          });
          // alert($('.rab2').val());
          $("#total").val(numberWithCommas(sum));
      } else if(isu==131 || isu==132){
        $(".penerima").empty();
        var hrg=numberWithCommas(gantiTitikKoma(harga)*vol);
        for (let i = 0; i < vol; i++) {
        var p=parseInt(n)+1;
          var to_append='<div class="form-group" >'+
                      '<label class="col-sm-2">Penerima '+p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="Penerima '+p+'" name="penerima[]" required="" class="form-control">'+
                      '</div>'+
                      '<label class="col-sm-2" align="right">NO SK Kemenag '+p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="NO SK Kemenag '+p+' " name="no_sk2[]" required="" class="form-control">'+
                      '</div>'+
                      '<label class="col-sm-2" >Nilai Usulan (Rp) '+p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp) '+p+' " name="rab[]" required="" class="form-control rab">'+
                      '</div>'+
                      '<label class="col-sm-2" align="right">Lokasi '+p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="Lokasi '+p+' " name="lokasi[]" required="" class="form-control">'+
                      '</div>'+
                      '<input style="font-size:11px;" type="hidden" placeholder="Penerima '+p+'" name="penerima_id[]" class="form-control">'+
                      '</div><hr>';
          $('.penerima').append(to_append);
          $('#total').val(0);
          n++
      }
      sum=0;
      $(".rab").each(function(){
              sum += +gantiTitikKoma($(this).val());
          });
          // alert($('.rab2').val());
          $("#total").val(numberWithCommas(sum));
      }
      else if(kamus==2037 || kamus==2036){
        $(".penerima").empty();
        for (let i = 0; i < vol; i++) {
        var p=parseInt(n)+1;
        var to_append='<div class="form-group" >'
                      +'<label class="col-sm-3">Jenis Paud '+p+' <sup style="color: red;">*</sup></label>'
                      +'<input style="font-size:11px;" type="hidden" placeholder="Penerima '+p+'" name="penerima_id[]" class="form-control">'
                      +'<div class="col-sm-2">'
                        +'<select ui-jq="chosen" class="w-full isu form-control" name="jenis_paud[]" required>'
                        +'      <option value="" style="color:black">Pilih Jenis PAUD</option>'
                        +'      <option value="DESA" style="color:black">DESA</option>'
                        +'      <option value="NON DESA" style="color:black">NON DESA</option>'
                        +'</select>'
                      +'</div>'
                      +'</div>'
                      +'<div class="form-group" >'
                      +'<label class="col-sm-3">Nama Paud '+p+'<sup style="color: red;">*</sup></label>'
                      +'<div class="col-sm-3">'
                      +'<input type="text"  placeholder="Nama Paud" name="penerima[]" class="form-control">'
                      +'</div>'
                      +'</div>'
                      +'<div class="form-group" >'
                      +'<label class="col-sm-3">No.Ijin Operasional <sup style="color: red;">*</sup></label>'
                      +'<div class="col-sm-3">'
                      +'<input type="text"  placeholder="No. Ijin Operasional " name="no_sk2[]" class="form-control">'
                      +'</div>'
                      +'</div>'
                      +'<div class="form-group" >'
                      +'<label class="col-sm-3">Lokasi <sup style="color: red;">*</sup></label>'
                      +'<div class="col-sm-3">'
                      +'<input type="text"  placeholder="Lokasi  " name="lokasi[]" required="" class="form-control">'
                      +'</div>'
                      +'</div>'
                      +'<div class="form-group" >'
                      +'<label class="col-sm-3">Nilai Usulan (Rp) '+p+'<sup style="color: red;">*</sup></label>'
                      +'<div class="col-sm-3">'
                      +'<input type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab">'
                      +'</div>'
                      +'</div><hr>';
    
    
          $('.penerima').append(to_append);
          $('#total').val(0);
        }
      sum=0;
      $(".rab").each(function(){
              sum += +gantiTitikKoma($(this).val());
          });
          // alert($('.rab2').val());
          $("#total").val(numberWithCommas(sum));
      } else if(kamus==2023) {
        $(".penerima").empty();
    
        if (vol > 20) {
        alert('Volume Maksimal 20');
        $('#total').val('');
        $('#vol').val('');
        } else{
          for (let i = 0; i < vol; i++) {
        var p=parseInt(n)+1;
          var to_append='<div class="form-group" >'+
                      '<label class="col-sm-2">Penerima '+p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="Penerima '+p+' " name="penerima[]" required="" class="form-control">'+
                      '</div>'+
                      '<input style="font-size:11px;" type="hidden" placeholder="Penerima '+p+'" name="penerima_id[]" class="form-control">'+
                      '<label class="col-sm-2" align="right">Lokasi '+p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="Lokasi '+p+'" name="lokasi[]" required="" class="form-control">'+
                      '</div>'+
                      '<label class="col-sm-2" >Jenis Usaha'+p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="Jenis Usaha '+p+'" name="jenis_usaha[]" required="" class="form-control">'+
                      '</div>'+
                      '<label class="col-sm-2" align="right">Jenis Sarpras '+p+'<sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="Jenis Sarpras '+p+'"  name="sarpras[]" required="" class="form-control">'+
                      '</div>'+
                      '<label class="col-sm-2" >NIK '+p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-2">'+
                      '<input style="font-size:11px;" type="text" onkeypress="return event.charCode >= 48 && event.charCode <= 57"  placeholder="NIK '+p+' " name="nik[]" required="" class="form-control nik">'+
                      '</div>'+
                      '<div class="col-sm-2">'+
                      '<input readonly type="text"  placeholder="Status DTKS '+p+' " name="dtks[]" required="" class="form-control dtks">'+
                      '</div>'+
                      '<label class="col-sm-2" align="right">Nilai Usulan (Rp) <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab">'+
                      '</div>'+
                      '</div>';
          $('.penerima').append(to_append);
          $('#total').val(0);
    
        }
    
      sum=0;
      $(".rab").each(function(){
              sum += +gantiTitikKoma($(this).val());
          });
          // alert($('.rab2').val());
          $("#total").val(numberWithCommas(sum));
        }
      } else if(kamus==2024){
        $(".penerima").empty();
         // $('#span_volume').html('Jumlah Penerima');
        for (let i = 0; i < vol; i++) {
    
        var p=parseInt(n)+1;
          var to_append='<div class="form-group" >'+
              '<input style="font-size:11px;" type="hidden" placeholder="Penerima '+p+'" name="penerima_id[]" class="form-control">'+
                      '<label class="col-sm-2">Nama Poktan '+ p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="Nama Poktan " name="penerima[]" required="" class="form-control">'+
                      '</div>'+
                      '<label class="col-sm-2" align="right">Ketua Poktan '+ p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="Ketua Poktan " name="ketua[]" required="" class="form-control">'+
                      '</div>'+
                      '<label class="col-sm-2" >SK/BHI <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="SK/BHI " name="no_sk2[]" required="" class="form-control">'+
                      '</div>'+
                      '<label class="col-sm-2" align="right">Unit <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text" id="vol'+n+'"  placeholder="Qty "onkeyup="checkKey(this);jumlahvolrab(2);"  name="vol2[]"  required="" class="form-control ">'+
                      '</div>'+
                      '<label class="col-sm-2" >Nilai Usulan (Rp) <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text" onkeyup="formatangka(this);jumlahvolrab('+vol+');"   id="rab'+n+'" data-rab="'+n+'"  placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab3">'+
                      '</div>'+
                      '<label class="col-sm-2" align="right">Lokasi <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'
                      +'<input type="text"  placeholder="Lokasi  " name="lokasi[]" required="" class="form-control">'
                      '</div>'+
                      '</div><hr>';
          $('.penerima').append(to_append);
          $('#total').val(0);
    
    
        }
    
        sum=0;
      $(".rab3").each(function(){
              sum += +gantiTitikKoma($(this).val());
          });
          // alert($('.rab2').val());
          $("#total").val(numberWithCommas(sum));
      }else if(kamus==2025 || kamus==2026|| kamus==2027|| kamus==2028){
         for (let i = 0; i < vol; i++) {
    
        var p=parseInt(n)+1;
          var to_append='<div class="form-group" >'+
              '<input style="font-size:11px;" type="hidden" placeholder="Penerima '+p+'" name="penerima_id[]" class="form-control">'+
                      '<label class="col-sm-2">Nama Poktan '+ p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="Nama Poktan " name="penerima[]" required="" class="form-control">'+
                      '</div>'+
                      '<label class="col-sm-2" align="right">Ketua Poktan '+ p+' <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="Ketua Poktan " name="ketua[]" required="" class="form-control">'+
                      '</div>'+
                      '<label class="col-sm-2" >SK/BHI <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text"  placeholder="SK/BHI " name="no_sk2[]" required="" class="form-control">'+
                      '</div>'+
                      '<label class="col-sm-2" align="right">Luas M<sup>2</sup> <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text" id="vol'+n+'"  placeholder="Qty   "onkeyup="checkKey(this);jumlahvolrab('+vol+');"  name="vol2[]"  required="" class="form-control">'+
                      '</div>'+
                      '<label class="col-sm-2" >Nilai Usulan (Rp) <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'+
                      '<input type="text" onkeyup="formatangka(this);jumlahvolrab('+vol+');"   id="rab'+n+'" data-rab="'+n+'"  placeholder="Nilai Usulan (Rp) "  required="" class="form-control">'+
                      '<input type="hidden"   id="rabb'+n+'" data-rabb="'+n+'"  placeholder="RAB " name="rab[]" required="" class="form-control rab3">'+
                      '</div>'+
                      '<label class="col-sm-2" align="right">Lokasi <sup style="color: red;">*</sup></label>'+
                      '<div class="col-sm-4">'
                      +'<input type="text"  placeholder="Lokasi  " name="lokasi[]" required="" class="form-control">'
                      '</div>'+
                      '</div><hr>';
          $('.penerima').append(to_append);
          $('#total').val(0);
    
        }
    
        sum=0;
      $(".rab3").each(function(){
              sum += +gantiTitikKoma($(this).val());
          });
          // alert($('.rab2').val());
          $("#total").val(numberWithCommas(sum));
      }
        });
        </script>