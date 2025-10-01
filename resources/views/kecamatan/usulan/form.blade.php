<style>
    .switch {
        position: relative;
        display: inline-block;
        width: 40px;
        height: 20px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgb(12, 12, 12);
        -webkit-transition: .4s;
        transition: .4s;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 25px;
        width: 25px;
        left: -2px;
        bottom: -2px;
        background-color: rgb(194, 180, 180);
        -webkit-transition: .4s;
        transition: .4s;
    }

    input:checked+.slider {
        background-color: #4bf321;
    }

    input:focus+.slider {
        box-shadow: 0 0 1px #4bf321;
    }

    input:checked+.slider:before {
        -webkit-transform: translateX(26px);
        -ms-transform: translateX(26px);
        transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
        border-radius: 20px;
        background-color: rgb(248, 35, 35);
    }

    .slider.round:before {
        border-radius: 50%;
    }

</style>

<div class="panel panel-form">

    <div class="panel-heading panel-add">
        <h3 class="panel-title"><i class="fa fa-plus-square m-r-10"></i> Verifikasi {{ $smallTitle }} </h3>
        <span style="float:right"></span>
    </div>

    <div class="panel-content">
        <form class="form-save p-t-10">
            @if (!empty($data))
                <input type="hidden" class="form-control" name="id" value="{{ $data->usulan_id }}">
                <input type="hidden" class="form-control" name="bidang_id" value="{{ $bidang->id }}">
                <input type="hidden" class="form-control" name="kamus_id" value="{{ $kamus->kamus_id }}">
                <input type="hidden" class="form-control" name="isu_id" value="{{ $isu->isu_id }}">
            @endif

            <input type="hidden" class="form-control" placeholder="Harga" id="harga" readonly="">
            <input type="hidden" class="form-control" placeholder="Harga" id="minimal" value="0" readonly="">
            @if (Auth::getUser()->level_user != 6)
                <div class="col-md-12 col-md-6 col-xs-12">
                    <div class="form-group row m-b-0">
                        <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Kecamatan
                            <span class='text-red'>*</span></span>
                        <div class="col-md-10">
                            <input type="text" readonly class="form-control form-control-sm" value="{{ $kecamatan }}"
                                readonly>
                        </div>
                    </div>
                    <hr class="m-t-10 m-b-10">
                    <div class="form-group row m-b-0">
                        <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Desa <span
                                class='text-red'>*</span></span>
                        <div class="col-md-10">
                            <input type="text" readonly class="form-control form-control-sm" value="{{ $desa }}"
                                readonly>
                        </div>
                    </div>
                    <hr class="m-t-10 m-b-10">

                </div>
            @endif
            <div class="col-md-12 col-md-6 col-xs-12 d-none">
                <div class="form-group row m-b-0">
                    <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Bidang <span
                            class='text-red'>*</span></span>
                    <div class="col-md-10">
                        <input type="text" readonly class="form-control form-control-sm"
                            value="{{ $bidang->bidang_nama }}" readonly>
                    </div>
                </div>
                <hr class="m-t-10 m-b-10">

            </div>

            <div class="col-md-12 col-md-6 col-xs-12">
                <div class="form-group row m-b-0">
                    <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Isu Usulan
                        <span class='text-red'>*</span></span>
                    <div class="col-md-10">
                        <input type="text" readonly class="form-control form-control-sm" value="{{ $isu->isu_nama }}"
                            readonly>
                    </div>
                </div>
                <hr class="m-t-10 m-b-10">

            </div>

            <div class="col-md-12 col-md-6 col-xs-12">
                <div class="form-group row m-b-0">
                    <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Kamus Usulan
                        <span class='text-red'>*</span></span>
                    <div class="col-md-10">
                        <input type="text" readonly class="form-control form-control-sm"
                            value="{{ $kamus->kamus_nama }} ( Rp. {{ number_format($kamus->kamus_harga, 0, ',', '.') }} )"
                            readonly>
                    </div>
                </div>
                <hr class="m-t-10 m-b-10">

            </div>

            <div class="col-md-12 col-md-6 col-xs-12">
                <div class="form-group row m-b-0">
                    <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Manfaat <span
                            class='text-red'>*</span></span>
                    <div class="col-md-10">
                        <input name="manfaat" id='manfaat' required="required" autocomplete='off'
                            class="form-control form-control-sm" placeholder="tulis manfaat"
                            @if (!empty($data)) value="{{ $data->manfaat }}" @endif>
                    </div>
                </div>
                <hr class="m-t-10 m-b-10">

            </div>

            <div class="col-md-12 col-md-6 col-xs-12">
                <div class="form-group row m-b-0">
                    <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Jumlah
                        Penerima <span class='text-red'>*</span></span>
                    <div class="col-md-2">
                        <input type="text" readonly readonly
                            onkeypress="return event.charCode >= 48 && event.charCode <= 57" name="vol" id='vol'
                            required="required" autocomplete='off' class="form-control form-control-sm"
                            placeholder="Jumlah" @if (!empty($data))
                        value="{{ $data->usulan_volume }}"
                        @endif>
                    </div>
                    <div class="col-md-2">
                        <input name="satuan" id='satuan' readonly required="required" autocomplete='off'
                            class="form-control form-control-sm" placeholder="Satuan"
                            @if (!empty($data)) value="{{ $data->satuan }}" @endif>
                    </div>
                    <span class="label-text col-md-2 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Total <span
                            class='text-red'>*</span></span>

                    <div class="col-md-4">
                        <input name="total" id='total' readonly required="required" autocomplete='off'
                            class="form-control form-control-sm" placeholder="Rp."
                            @if (!empty($data)) value="{{ number_format($data->subtotalstring, 0, ',', '.') }}" @endif>
                    </div>
                </div>
                <hr class="m-t-10 m-b-10">
                <div class="form-group row m-b-0">
                    <span class="label-text col-md-2 col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">
                        File Pendukung <span class='text-red'>*</span></span>
                    <div class="col-md-2">
                        <a href="{{url('uploads/file/'.$data->usulan_file)}}" target="_blank" class="btn btn-primary" >Lihat File</a>
                    </div>
                </div>
                <hr class="m-t-10 m-b-10">
                <div class="no_sk">

                </div>
                <div class="penerima">


                    @php
                        $no = 1;
                        $n = 0;
                    @endphp
                    @foreach ($penerima as $rk)
                        <input type="hidden" name="penerima_id[]" value="{{ $rk->penerima_id }}">
                        <input type="hidden" id="harga" value="{{ $kamus->kamus_harga }}">
                        <div class="row mt-1 ml-1">
                            <label for="" class="mt-2">Tolak &nbsp; </label>
                            @if ($rk->usulan_status == 0 || $rk->usulan_status == 1 || $rk->usulan_status == 3 || $rk->usulan_status == 5)
                                <label class="switch">
                                    <input value="{{ $rk->penerima_id }}" name="penerima_status[]"
                                        class="usulan_status" type="checkbox" checked >
                                    <span class="slider round"></span>
                                </label>
                            @else
                                <label class="switch">
                                    <input value="{{ $rk->penerima_id }}" name="penerima_status[]"
                                        class="usulan_status2" type="checkbox">
                                    <span class="slider round"></span>
                                </label>
                            @endif
                            <label for="" class="ml-3">Terima</label>
                            @if ($rk->is_perbarui)
                                <label for="" class="ml-3 text-success">Sudah diperbarui</label>
                            @endif
                        </div>
                        @if ($kamus->kamus_id == 11 || $kamus->kamus_id == 12)
                            <div class="row mt-5">
                                <label class="col-md-2">Penerima {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input type="text" readonly placeholder="Penerima {{ $no }}"
                                        value="{{ $rk->penerima_nama }}" name="penerima[]" class="form-control nama">
                                </div>
                                <label class="col-md-2" align="right">Nilai Usulan (Rp) {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input type="text" readonly onkeyup="formatangka(this);"
                                        value="{{ number_format($rk->penerima_rab, 0, ',', '.') }}"
                                        placeholder="Nilai Usulan (Rp) {{ $no }} " name="rab[]" required=""
                                        class="form-control rab">
                                </div>
                                <label class="col-md-2">Lokasi {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input type="text" readonly placeholder="Lokasi {{ $no }} "
                                        value="{{ $rk->penerima_lokasi }}" name="lokasi[]" required=""
                                        class="form-control">
                                </div>
                            </div>
                            <div class="row mt-1">
                                <label class="col-md-2" style="font-size: 10px;">No ijin Operasional
                                    {{ $no }} <sup style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input type="text" readonly placeholder="No ijin Operasional {{ $no }}"
                                        value="{{ $rk->penerima_sk }}" name="no_sk2[]" required=""
                                        class="form-control">
                                    <small style="color:green" id="nama-organisasi"></small>
                                </div>
                                <label class="col-md-2" align="right">Jenis {{ $no }}<sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <select name="jenis[]" required="" class="form-control">
                                        <option value="DESA" @if ($rk->penerima_jenis == 'DESA') selected @endif>DESA
                                        </option>
                                        <option value="NON DESA" @if ($rk->penerima_jenis == 'NON DESA') selected @endif>NON
                                            DESA</option>
                                        <select>
                                </div>

                            </div>
                        @elseif($kamus->kamus_id == 13)
                            <div class="row mt-5">

                                <label class="col-md-2">Penerima {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <input type="text" readonly value="{{ $rk->penerima_nama }}"
                                    placeholder="Nama Penerima  {{ $no }}" name="penerima[]"
                                    class="form-control nama col-md-2">

                                <label class="col-md-2">Nilai Usulan (Rp) {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input type="text" readonly
                                        value="{{ number_format($rk->penerima_rab, 0, ',', '.') }}"
                                        onkeyup="formatangka(this);"
                                        placeholder="Nilai Usulan (Rp) {{ $no }} " name="rab[]" required=""
                                        class="form-control rabperdesa">
                                </div>
                                <label class="col-md-2">Lokasi {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input type="text" readonly value="{{ $rk->penerima_lokasi }}"
                                        placeholder="Lokasi {{ $no }} " name="lokasi[]" required=""
                                        class="form-control">
                                </div>
                            </div>
                            <div class="row">
                                <label class="col-md-2" style="font-size: 10px;">No Register Kelompok Kesenian
                                    {{ $no }} <sup style="color: red;">*</sup></label>
                                <input type="text" readonly placeholder="No Register Kelompok Kesenian "
                                    value="{{ $rk->penerima_sk }}" name="no_sk2[]" required=""
                                    class="form-control no_reg col-md-2">
                                <small style="color:green" id="nama-organisasi"></small>
                                <label class="col-md-2">Jenis Sarana {{ $no }}<sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input type="text" readonly placeholder="Jenis Sarana {{ $no }}"
                                        value="{{ $rk->penerima_jenis }}" name="sarpras[]" required=""
                                        class="form-control">
                                </div>
                            </div>
                        @elseif($kamus->kamus_id == 14 || $kamus->kamus_id == 15 || $kamus->kamus_id == 25 || $kamus->kamus_id == 26)
                            <div class="row mt-5">
                                <label class="col-md-2">Penerima {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input type="text" readonly placeholder="Penerima {{ $no }}"
                                        value="{{ $rk->penerima_nama }}" name="penerima[]"
                                        class="form-control nama">
                                </div>
                                <label class="col-md-2">Nilai Usulan (Rp) {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input type="text" readonly placeholder="Nilai Usulan (Rp) {{ $no }} "
                                        value="{{ number_format($rk->penerima_rab, 0, ',', '.') }}"
                                        onkeyup="formatangka(this);"
                                        placeholder="Nilai Usulan (Rp) {{ $no }} " name="rab[]"
                                        class="form-control rab">
                                </div>
                                <label class="col-md-2">Lokasi {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input type="text" readonly placeholder="Lokasi {{ $no }} "
                                        value="{{ $rk->penerima_lokasi }}" name="lokasi[]" required=""
                                        class="form-control">
                                </div>
                            </div>
                        @elseif($kamus->kamus_id == 16)
                            <div class="row mt-5">
                                <label class="col-md-2">Penerima {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input readonly type="text" @if ($rk->usulan_status == 1 || $rk->usulan_status == 3 || $rk->usulan_status == 5) readonly @endif
                                        placeholder="Penerima {{ $no }}" value="{{ $rk->penerima_nama }}"
                                        name="penerima[]" required="" class="form-control nama">
                                </div>
                                <label class="col-md-2" align="right">NO SK Kemenag {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input readonly type="text" @if ($rk->usulan_status == 1 || $rk->usulan_status == 3 || $rk->usulan_status == 5) readonly @endif
                                        placeholder="NO SK Kemenag {{ $no }} "
                                        value="{{ $rk->penerima_sk }}" name="no_sk2[]" required=""
                                        class="form-control">
                                </div>
                                <label class="col-md-2">Nilai Usulan (Rp) {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input readonly type="text" readonly onkeyup="formatangka(this);"
                                        value="{{ number_format($rk->penerima_rab, 0, ',', '.') }}"
                                        placeholder="Nilai Usulan (Rp) {{ $no }} " name="rab[]" required=""
                                        class="form-control rab">
                                </div>
                                <label class="col-md-2">Lokasi {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input readonly type="text" placeholder="Lokasi {{ $no }} "
                                        @if ($rk->usulan_status == 1 || $rk->usulan_status == 3 || $rk->usulan_status == 5) readonly @endif
                                        value="{{ $rk->penerima_lokasi }}" name="lokasi[]" required=""
                                        class="form-control">
                                </div>
                                <label class="col-md-2">Jenis {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <select ui-jq="chosen" class="w-full isu form-control" name="jenis[]">
                                        <option value="" style="color:black">Pilih Jenis</option>
                                        <option value="Pembangunan"
                                            {{ $rk->penerima_jenis == 'Pembangunan' ? 'selected' : '' }}
                                            style="color:black">Pembangunan</option>
                                        <option value="Rehabilitasi"
                                            {{ $rk->penerima_jenis == 'Rehabilitasi' ? 'selected' : '' }}
                                            style="color:black">Rehabilitasi</option>
                                    </select>
                                </div>
                            </div>;
                        @elseif($kamus->kamus_id == 17)
                            <div class="row mt-5">
                                <label class="col-md-2">Penerima {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input readonly type="text" @if ($rk->usulan_status == 1 || $rk->usulan_status == 3 || $rk->usulan_status == 5) readonly @endif
                                        placeholder="Penerima {{ $no }}" value="{{ $rk->penerima_nama }}"
                                        name="penerima[]" required="" class="form-control nama">
                                </div>
                                <label class="col-md-2" align="right">NO SK Kemenag {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input readonly type="text" @if ($rk->usulan_status == 1 || $rk->usulan_status == 3 || $rk->usulan_status == 5) readonly @endif
                                        placeholder="NO SK Kemenag {{ $no }} "
                                        value="{{ $rk->penerima_sk }}" name="no_sk2[]" required=""
                                        class="form-control">
                                </div>
                                <label class="col-md-2">Nilai Usulan (Rp) {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input readonly type="text" onkeyup="formatangka(this);"
                                        value="{{ number_format($rk->penerima_rab, 0, ',', '.') }}" readonly
                                        placeholder="Nilai Usulan (Rp) {{ $no }} " name="rab[]" required=""
                                        class="form-control rab">
                                </div>
                                <label class="col-md-2">Lokasi {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input readonly type="text" @if ($rk->usulan_status == 1 || $rk->usulan_status == 3 || $rk->usulan_status == 5) readonly @endif
                                        placeholder="Lokasi {{ $no }} " value="{{ $rk->penerima_lokasi }}"
                                        name="lokasi[]" required="" class="form-control">
                                </div>

                                <label class="col-md-2" align="right">Jenis Sarana {{ $no }}<sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input readonly type="text" @if ($rk->usulan_status == 1 || $rk->usulan_status == 3 || $rk->usulan_status == 5) readonly @endif
                                        placeholder="Jenis Sarana {{ $no }}"
                                        value="{{ $rk->penerima_sarpras }}" name="sarpras[]" required=""
                                        class="form-control">
                                </div>

                            </div>;
                        @elseif($kamus->kamus_id == 24)
                            <div class="row mt-5">
                                <label class="col-md-2">Nama Poktan {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input type="text" readonly placeholder="Nama Poktan "
                                        value="{{ $rk->penerima_nama }}" name="penerima[]" required=""
                                        class="form-control nama">
                                </div>
                                <label class="col-md-2" align="right">Ketua Poktan {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input type="text" readonly placeholder="Ketua Poktan "
                                        value="{{ $rk->penerima_ketua }}" name="ketua[]" required=""
                                        class="form-control">
                                </div>
                                <label class="col-md-2">SK/BHI {{ $no }}<sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input type="text" readonly placeholder="SK/BHI " name="no_sk2[]"
                                        value="{{ $rk->penerima_sk }}" required="" class="form-control">
                                </div>
                                <label class="col-md-2">satuan {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input type="text" readonly id="vol{{ $n }}" readonly
                                        value="{{ $rk->penerima_volume }}" placeholder="Qty"
                                        onkeyup="checkKey(this);jumlahpagupon('+vol+','+harga+');" name="vol2[]"
                                        required="" class="form-control ">
                                </div>
                                <input type="hidden" onkeyup="formatangka(this);jumlahvolrab('+vol+');"
                                    id="rab{{ $n }}" data-rab="{{ $n }}"
                                    placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab">
                                <label class="col-md-2" align="right">Lokasi {{ $no }}<sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input type="text" readonly placeholder="Lokasi  " name="lokasi[]"
                                        value="{{ $rk->penerima_lokasi }}" required="" class="form-control">
                                </div>

                            </div>
                        @elseif($kamus->kamus_id == 22)
                            <div class="row mt-5">
                                <label class="col-md-2">Nama Poktan {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-4">
                                    <input type="text" readonly @if ($rk->usulan_status == 1 || $rk->usulan_status == 3 || $rk->usulan_status == 5) readonly @endif
                                        placeholder="Nama Poktan " value="{{ $rk->penerima_nama }}"
                                        name="penerima[]" required="" class="form-control nama">
                                </div>

                                <label class="col-md-2" align="right">Jumlah <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-4">
                                    <input type="text" id="vol{{ $n }}"
                                        value="{{ $rk->penerima_volume }}" readonly placeholder="Qty"
                                        onkeyup="checkKey(this);jumlahvolrab(2);" name="vol2[]" required=""
                                        class="form-control ">
                                </div>
                                <label class="col-md-2">Nilai Usulan (Rp) <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-4">
                                    <input type="text" readonly onkeyup="formatangka(this);jumlahvolrab('+vol+');"
                                        value="{{ number_format($rk->penerima_rab, 0, ',', '.') }}"
                                        id="rab{{ $n }}" data-rab="{{ $n }}"
                                        placeholder="Nilai Usulan (Rp) " name="rab[]" required=""
                                        class="form-control rab">
                                </div>
                                <label class="col-md-2" align="right">Lokasi <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-4">
                                    <input type="text" readonly @if ($rk->usulan_status == 1 || $rk->usulan_status == 3 || $rk->usulan_status == 5) readonly @endif
                                        placeholder="Lokasi " value="{{ $rk->penerima_lokasi }}" name="lokasi[]"
                                        required="" class="form-control">
                                </div>

                            </div>
                        @elseif($kamus->kamus_id == 27)
                            <div class="row mt-5">
                                <label class="col-md-2">Nama Poktan {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-4">
                                    <input type="text" readonly placeholder="Nama Poktan "
                                        value="{{ $rk->penerima_nama }}" name="penerima[]" required=""
                                        class="form-control nama">
                                </div>
                                <label class="col-md-2" align="right">Ketua Poktan {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-4">
                                    <input type="text" readonly placeholder="Ketua Poktan "
                                        value="{{ $rk->penerima_ketua }}" name="ketua[]" required=""
                                        class="form-control">
                                </div>
                                <label class="col-md-2">SK/BHI <sup style="color: red;">*</sup></label>
                                <div class="col-md-4">
                                    <input type="text" readonly placeholder="SK/BHI " name="no_sk2[]"
                                        value="{{ $rk->penerima_sk }}" required="" class="form-control">
                                </div>
                                <label class="col-md-2" align="right">Unit <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-4">
                                    <input type="text" readonly id="vol{{ $n }}"
                                        value="{{ $rk->penerima_volume }}" readonly placeholder="Qty"
                                        onkeyup="checkKey(this);jumlahvolrab(2);" name="vol2[]" required=""
                                        class="form-control ">
                                </div>
                                <label class="col-md-2">Nilai Usulan (Rp) <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-4">
                                    <input type="text" readonly readonly
                                        onkeyup="formatangka(this);jumlahvolrab('+vol+');"
                                        value="{{ number_format($rk->penerima_rab, 0, ',', '.') }}"
                                        id="rab{{ $n }}" data-rab="{{ $n }}"
                                        placeholder="Nilai Usulan (Rp) " name="rab[]" required=""
                                        class="form-control rab">
                                </div>
                                <label class="col-md-2" align="right">Lokasi <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-4">
                                    <input type="text" readonly placeholder="Lokasi  "
                                        value="{{ $rk->penerima_lokasi }}" name="lokasi[]" required=""
                                        class="form-control">
                                </div>

                            </div>
                        @elseif($kamus->kamus_id == 28)
                            <div class="row mt-5">
                                <label class="col-md-2">Penerima {{ $no }}<sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-4">
                                    <input type="text" readonly placeholder="Penerima {{ $no }}"
                                        value="{{ $rk->penerima_nama }}" name="penerima[]" required=""
                                        class="form-control nama">
                                </div>
                                <label class="col-md-2" align="right">Lokasi {{ $no }}<sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-4">
                                    <input type="text" readonly placeholder="Lokasi  {{ $no }}"
                                        value="{{ $rk->penerima_lokasi }}" name="lokasi[]" required=""
                                        class="form-control">
                                </div>
                                <label class="col-md-2">Jenis Usaha {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-4">
                                    <input type="text" readonly placeholder="Jenis Usaha  {{ $no }}"
                                        value="{{ $rk->penerima_jenis }}" name="jenis_usaha[]" required=""
                                        class="form-control">
                                </div>
                                <label class="col-md-2" align="right">Jenis Sarpras {{ $no }}<sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-4">
                                    <input type="text" readonly placeholder="Jenis Sarpras  {{ $no }}"
                                        value="{{ $rk->penerima_sarpras }}" name="sarpras[]" required=""
                                        class="form-control">
                                </div>
                                <label class="col-md-2">NIK {{ $no }}<sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input style="font-size:11px;" value="{{ $rk->penerima_nik }}" type="text"
                                        readonly onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                        placeholder="NIK {{ $no }}" name="nik[]" required=""
                                        class="form-control nik">
                                </div>
                                <div class="col-md-2">
                                    <input readonly type="text" readonly placeholder="Status DTKS {{ $no }}"
                                        value="{{ $rk->is_dtks }}" name="dtks[]" required=""
                                        class="form-control dtks">
                                </div>
                                <label class="col-md-2" align="right">Nilai Usulan (Rp) <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-4">
                                    <input type="text" readonly onkeyup="formatangka(this);"
                                        value="{{ number_format($rk->penerima_rab, 0, ',', '.') }}" readonly
                                        placeholder="Nilai Usulan (Rp) " name="rab[]" required=""
                                        class="form-control rab">
                                </div>
                            </div>
                        @elseif($kamus->kamus_id == 3)
                            <div class="row mt-5">

                                <label class="col-md-2">Penerima {{ $no }}</label>
                                <div class="col-md-2">
                                    <input style="font-size:11px;" value="{{ $rk->penerima_nik }}"
                                        onkeypress="return event.charCode >= 48 && event.charCode <= 57" maxlength="16"
                                        type="text" placeholder="NIK {{ $no }}" name="nik[]" required=""
                                        class="form-control nik">
                                </div>
                                <div class="col-md-2">
                                    <input style="font-size:11px;" onkeypress="return false;"
                                        value="{{ $rk->penerima_nama }}" type="text"
                                        placeholder="Penerima {{ $no }}" name="penerima[]" required=""
                                        class="readonly form-control penerima_form ">
                                </div>
                                <div class="col-md-2">
                                    <input style="font-size:11px;" type="text" value="{{ $rk->penerima_lokasi }}"
                                        placeholder="Lokasi {{ $no }}" name="lokasi[]" required=""
                                        class="form-control penerima_lokasi">
                                </div>
                                <input style="font-size:11px;" type="hidden" placeholder="Lokasi {{ $no }}"
                                    name="idbdt[]" class="idbdt">
                                <div class="col-md-2">
                                    <input readonly style="font-size:11px;" type="text" placeholder="STATUS DTKS"
                                        value="{{ $rk->is_dtks }}" name="dtks[]" required=""
                                        class="form-control dtks">
                                </div>
                                <div class="col-md-2">
                                    <input type="hidden" placeholder="" name="rab[]" class="form-control"
                                        value="{{ $rk->penerima_rab }}">
                                </div>
                            </div>
                        @else
                            <div class="row mt-5">
                                <label class="col-md-2">Penerima {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-2">
                                    <input type="text" readonly placeholder="Penerima {{ $no }}"
                                        value="{{ $rk->penerima_nama }}" name="penerima[]"
                                        class="form-control nama">
                                </div>
                                <label class="col-md-2">Lokasi {{ $no }} <sup
                                        style="color: red;">*</sup></label>
                                <div class="col-md-6">
                                    <input type="text" readonly placeholder="Lokasi {{ $no }} "
                                        value="{{ $rk->penerima_lokasi }}" name="lokasi[]" required=""
                                        class="form-control">
                                </div>
                            </div>
                        @endif

                        @if ($kamus->kamus_id == 32)
                            <div class="row mt-2 mb-2">
                                <input type="hidden" name="sarpras[]" value="{{ $rk->penerima_sarpras }}">
                                <label class="col-md-1">Barang <sup style="color: red;">*</sup></label>
                                <?php
                                $sar = explode(',', $rk->penerima_sarpras);
                                $str = '';
                                for ($i = 0; $i < count($sar); $i++) {
                                    if ($sar[$i] == 1) {
                                        $str .= '<div class="col-md-3">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  <i class="fa fa-check"></i> Personal Computer (PC)
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>';
                                    }
                                    if ($sar[$i] == 2) {
                                        $str .= '
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="col-md-2">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  <i class="fa fa-check"></i> Printer
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>';
                                    }
                                    if ($sar[$i] == 3) {
                                        $str .= '
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="col-md-2">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  <i class="fa fa-check"></i> Scanner
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>';
                                    }
                                    if ($sar[$i] == 4) {
                                        $str .= '
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="col-md-2">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  <i class="fa fa-check"></i> Anjungan
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>';
                                    }
                                }
                                ?>

                                {!! $str !!}
                            </div>
                        @endif
                        <div class="row mt-1">
                            <label class="col-md-2">Koordinat {{ $no }} <sup
                                    style="color: red;">*</sup></label>
                            <div class="col-md-3">
                                <input readonly type="text" readonly placeholder="Latitude "
                                    value="{{ $rk->penerima_lat }}" name="lat[]" required=""
                                    class="form-control form-sm">
                            </div>
                            <div class="col-md-3">
                                <input readonly type="text" readonly placeholder="Longitude "
                                    value="{{ $rk->penerima_long }}" name="long[]" required=""
                                    class="form-control form-sm">
                            </div>
                            <div class="col-md-1">
                                <span class="btn btn-primary pilihpeta"
                                    onclick="myFunction({{ $n }},{{ $rk->penerima_lat }},{{ $rk->penerima_long }},'{{ $rk->penerima_nama }}','{{ number_format($rk->penerima_rab, 0, ',', '.') }}','{{ $kamus->kamus_nama }}','{{ $rk->penerima_lokasi }}')">Lihat</span>
                            </div>
                        </div>
                        <hr>

                        @php
                            $no++;
                            $n++;
                        @endphp
                    @endforeach
                </div>

                @if ($data->tgl_usulan_catatan_kec || $data->tgl_usulan_catatan_kec2 || $data->tgl_usulan_catatan_bidang2 || $data->tgl_usulan_catatan_bidang || $data->tgl_usulan_catatan_opd2 || $data->tgl_usulan_catatan_opd)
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
                                @if ($data->usulan_catatan_kec2)
                                    <tr>
                                        <td>{{ date('d M Y ,H:i:s', strtotime($data->tgl_usulan_catatan_kec2)) }}
                                        </td>
                                        <td>Catatan Kecamatan</td>
                                        <td>{{ $data->usulan_catatan_kec2 }}</td>
                                    </tr>
                                @endif
                                @if ($data->usulan_catatan_kec)
                                    <tr>
                                        <td>{{ date('d M Y ,H:i:s', strtotime($data->tgl_usulan_catatan_kec)) }}
                                        </td>
                                        <td>Diterima Kecamatan</td>
                                        <td>{{ $data->usulan_catatan_kec }}</td>
                                    </tr>
                                @endif

                                @if ($data->usulan_catatan_bidang2)
                                    <tr>
                                        <td>{{ date('d M Y ,H:i:s', strtotime($data->tgl_usulan_catatan_bidang2)) }}
                                        </td>
                                        <td>Catatan Bidang</td>
                                        <td>{{ $data->usulan_catatan_bidang2 }}</td>
                                    </tr>
                                @endif
                                @if ($data->usulan_catatan_bidang)
                                    <tr>
                                        <td>{{ date('d M Y ,H:i:s', strtotime($data->tgl_usulan_catatan_bidang)) }}
                                        </td>
                                        <td>Diterima Bidang</td>
                                        <td>{{ $data->usulan_catatan_bidang }}</td>
                                    </tr>
                                @endif


                                @if ($data->usulan_catatan_opd2)
                                    <tr>
                                        <td>{{ date('d M Y ,H:i:s', strtotime($data->tgl_usulan_catatan_opd2)) }}
                                        </td>
                                        <td>Catatan OPD</td>
                                        <td>{{ $data->usulan_catatan_opd2 }}</td>
                                    </tr>
                                @endif
                                @if ($data->usulan_catatan_opd)
                                    <tr>
                                        <td>{{ date('d M Y ,H:i:s', strtotime($data->tgl_usulan_catatan_opd)) }}
                                        </td>
                                        <td>Diterima OPD</td>
                                        <td>{{ $data->usulan_catatan_opd }}</td>
                                    </tr>
                                @endif

                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="text-right mt-5">
                    <button type="button" class="btn btn-sm btn-rounded btn-outline-warning"
                        onclick="location.reload()"><i class="fa fa-chevron-left fs-14 m-r-5"></i> Kembali</button>

                    @if (Auth::getUser()->level_user == 6)
                        <button type="submit" class="btn btn-sm btn-rounded btn-primary btn-submit">Simpan <i
                                class="fa fa-save fs-14 m-l-5"></i></button>
                    @elseif(Auth::getUser()->level_user == 5)
                        @if ($is_verifikasi)

                            @if ($data->usulan_status == 1)
                                <button type="button" class="btn btn-sm btn-rounded  btn-outline-danger pull-right "
                                    data-toggle="modal" data-target="#form-batalkanProses"><i
                                        class="fa fa-times"></i> Batalkan Terima</button>
                            @elseif($data->usulan_status == 2)
                                <button type="button" class="btn btn-sm btn-rounded  btn-outline-success pull-right"
                                    data-toggle="modal" data-target="#form-terima"><i class="fa fa-check"></i>
                                    Terima</button>
                                {{-- <button type="button" class="btn btn-sm btn-rounded  btn-outline-danger pull-right" data-toggle="modal" data-target="#form-batalkan"><i class="fa fa-check"></i> Batalkan Catatan</button> --}}
                            @elseif($data->usulan_status == 0)
                                <button type="button"
                                    class="btn btn-sm btn-rounded  btn-outline-success pull-right btn-hide"
                                    data-toggle="modal" data-target="#form-terima"><i class="fa fa-check"></i>
                                    Terima</button>
                                <button type="button"
                                    class="btn btn-sm btn-rounded  btn-outline-danger pull-right btn-hide"
                                    data-toggle="modal" data-target="#form-tolak"><i class="fa fa-comment-alt"></i>
                                    Catatan</button>
                                <button type="button"
                                    class="btn btn-sm btn-rounded  btn-outline-danger pull-right btn-show"
                                    data-toggle="modal" data-target="#form-tolakusulan"><i class="fa fa-times"></i>
                                    Tolak</button>
                            @elseif($data->usulan_status == 8)
                                <button type="button" class="btn btn-sm btn-rounded  btn-outline-warning pull-right"
                                    data-toggle="modal" data-target="#form-batalkantolakusulan"><i
                                        class="fa fa-undo"></i> Batalkan Tolak</button>
                            @endif
                        @endif
                        {{-- user opertor --}}
                    @elseif(Auth::getUser()->level_user == 2)
                        <button type="button" class="btn btn-sm btn-rounded  btn-outline-danger pull-right"
                            data-toggle="modal" data-target="#form-tolakusulan"><i class="fa fa-times"></i>
                            Tolak</button>
                        @if ($data->usulan_status == 8 || $data->usulan_status == 10 || $data->usulan_status == 12)
                            <button type="button" class="btn btn-sm btn-rounded  btn-outline-danger pull-right"
                                data-toggle="modal" data-target="#form-pindah"><i class="fa fa-undo"></i>
                                Pindah Ke Catatan</button>
                        @endif
                        {{-- level bappeda --}}
                    @elseif(Auth::getUser()->level_user == 3)
                        @if ($data->usulan_status == 3)
                            <button type="button" class="btn btn-sm btn-rounded  btn-outline-danger pull-right"
                                data-toggle="modal" data-target="#form-kembalikanpd"><i class="fa fa-undo"></i>
                                Kembalikan Ke PD</button>
                        @endif
                        @if ($data->usulan_status == 5)
                            <button type="button" class="btn btn-sm btn-rounded  btn-outline-danger pull-right"
                                data-toggle="modal" data-target="#form-batalkanProses"><i class="fa fa-times"></i>
                                Batalkan Terima</button>
                        @elseif($data->usulan_status == 6)
                            <button type="button" class="btn btn-sm btn-rounded  btn-outline-success pull-right"
                                data-toggle="modal" data-target="#form-terima"><i class="fa fa-check"></i>
                                Terima</button>
                        @elseif($data->usulan_status == 3)
                            <button type="button"
                                class="btn btn-sm btn-rounded  btn-outline-success pull-right btn-hide"
                                data-toggle="modal" data-target="#form-terima"><i class="fa fa-check"></i>
                                Terima</button>
                            <button type="button"
                                class="btn btn-sm btn-rounded  btn-outline-danger pull-right btn-hide"
                                data-toggle="modal" data-target="#form-tolak"><i class="fa fa-comment-alt"></i>
                                Catatan</button>
                            <button type="button"
                                class="btn btn-sm btn-rounded  btn-outline-danger pull-right btn-show"
                                data-toggle="modal" data-target="#form-tolakusulan"><i class="fa fa-times"></i>
                                Tolak</button>
                        @elseif($data->usulan_status == 12)
                            <button type="button" class="btn btn-sm btn-rounded  btn-outline-warning pull-right"
                                data-toggle="modal" data-target="#form-batalkantolakusulan"><i
                                    class="fa fa-undo"></i> Batalkan Tolak</button>
                        @endif

                        {{-- level pd --}}
                    @elseif(Auth::getUser()->level_user == 4)
                        @if ($data->usulan_status == 3)
                            <button type="button" class="btn btn-sm btn-rounded  btn-outline-danger pull-right"
                                data-toggle="modal" data-target="#form-batalkanProses"><i class="fa fa-times"></i>
                                Batalkan Terima</button>
                        @elseif($data->usulan_status == 4)
                            <button type="button" class="btn btn-sm btn-rounded  btn-outline-success pull-right"
                                data-toggle="modal" data-target="#form-terima"><i class="fa fa-check"></i>
                                Terima</button>
                        @elseif($data->usulan_status == 1)
                            <button type="button"
                                class="btn btn-sm btn-rounded  btn-outline-success pull-right btn-hide"
                                data-toggle="modal" data-target="#form-terima"><i class="fa fa-check"></i>
                                Terima</button>
                            <button type="button"
                                class="btn btn-sm btn-rounded  btn-outline-danger pull-right btn-hide"
                                data-toggle="modal" data-target="#form-tolak"><i class="fa fa-comment-alt"></i>
                                Catatan</button>
                            <button type="button"
                                class="btn btn-sm btn-rounded  btn-outline-danger pull-right btn-show"
                                data-toggle="modal" data-target="#form-tolakusulan"><i class="fa fa-times"></i>
                                Tolak</button>
                        @elseif($data->usulan_status == 10)
                            <button type="button" class="btn btn-sm btn-rounded  btn-outline-warning pull-right"
                                data-toggle="modal" data-target="#form-batalkantolakusulan"><i
                                    class="fa fa-undo"></i> Batalkan Tolak</button>
                        @endif

                    @endif
                </div>

            </div>

    </div>
</div>
</form>
</div>
</div>

<div id="form-kembalikanpd" class="modal fade" role="dialog">
    <form id="formterima" method="post" action="{{ route('verifikasi') }}">
        {{ csrf_field() }}
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Kembalikan Ke catatan PD</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body penerima_arr">
                    <div class="row mt-2">
                        <label>Keterangan : </label>
                        <input type="hidden" name="usulan_id" value="{{ $data->usulan_id }}">

                        <input type="hidden" name="usulan_status" value="4">
                        <textarea class="form-control" rows="6" placeholder="Keterangan" name="alasan">-</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    @if (Auth::getuser()->level_user == 5 || Auth::getuser()->level_user == 3 || Auth::getuser()->level_user == 4)
                        <button type="submit" class="btn btn-success" name="val" value="acc">Kembalikan</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>

<div id="form-terima" class="modal fade" role="dialog">
    <form id="formterima" method="post" action="{{ route('verifikasi') }}">
        {{ csrf_field() }}
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">

                    <h4 class="modal-title">Terima Usulan</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body penerima_arr">
                    <div class="alert alert-warning"><strong>Perhatian!!</strong> Pastikan Penerima diterima Atau di
                        tolak dengan menekan tombol Toggle pada setiap penerima</div>
                    <div class="row mt-2">
                        <label>Keterangan : </label>
                        <input type="hidden" name="usulan_id" value="{{ $data->usulan_id }}">
                        @if (Auth::getUser()->level_user == 5)
                            <input type="hidden" name="usulan_status" value="1">
                        @elseif (Auth::getUser()->level_user == 4)
                            <input type="hidden" name="usulan_status" value="3">
                        @elseif (Auth::getUser()->level_user == 3)
                            <input type="hidden" name="usulan_status" value="5">
                        @endif
                        <textarea class="form-control" rows="6" placeholder="Keterangan" name="keterangan">-</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    @if (Auth::getuser()->level_user == 5 || Auth::getuser()->level_user == 3 || Auth::getuser()->level_user == 4)
                        <button type="submit" class="btn btn-success" name="val" value="acc">Terima</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>
<div id="form-batalkan" class="modal fade" role="dialog">
    <form method="post" action="{{ route('verifikasi') }}">
        {{ csrf_field() }}
        <input type="hidden" name="backurl" value="{{ redirect()->back()->getTargetUrl() }}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Batalkan Usulan</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body penerima_arr">

                    <input type="hidden" name="usulan_id" value="{{ $data->usulan_id }}">
                    @if (Auth::getUser()->level_user == 5)
                        <input type="hidden" name="usulan_status" value="0">
                    @elseif (Auth::getUser()->level_user == 4)
                        <input type="hidden" name="usulan_status" value="1">
                    @elseif (Auth::getUser()->level_user == 3)
                        <input type="hidden" name="usulan_status" value="3">
                    @endif
                </div>
                <div class="modal-footer">

                    @if (Auth::getuser()->level_user == 5 || Auth::getuser()->level_user == 3 || Auth::getuser()->level_user == 4)
                        <button type="submit" class="btn btn-info">Batalkan</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>
<div id="form-batalkanProses" class="modal fade" role="dialog">
    <form method="post" action="{{ route('verifikasi') }}">
        {{ csrf_field() }}
        <input type="hidden" name="backurl" value="{{ redirect()->back()->getTargetUrl() }}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Batalkan Usulan ke Proses</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body penerima_arr">
                    <input type="hidden" name="usulan_id" value="{{ $data->usulan_id }}">
                    @if (Auth::getUser()->level_user == 5)
                        <input type="hidden" name="usulan_status" value="0">
                    @elseif (Auth::getUser()->level_user == 4)
                        <input type="hidden" name="usulan_status" value="1">
                    @elseif (Auth::getUser()->level_user == 3)
                        <input type="hidden" name="usulan_status" value="3">
                    @endif
                </div>
                <div class="modal-footer">

                    @if (Auth::getuser()->level_user == 5 || Auth::getuser()->level_user == 3 || Auth::getuser()->level_user == 4)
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
        <input type="hidden" name="backurl" value="{{ redirect()->back()->getTargetUrl() }}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Batalkan Usulan ke Catatan</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body penerima_arr">
                    <input type="hidden" name="usulan_id" value="{{ $data->usulan_id }}">
                    @if (Auth::getUser()->level_user == 5)
                        <input type="hidden" name="usulan_status" value="0">
                    @elseif (Auth::getUser()->level_user == 4)
                        <input type="hidden" name="usulan_status" value="3">
                    @elseif (Auth::getUser()->level_user == 3)
                        <input type="hidden" name="usulan_status" value="1">
                    @endif
                </div>
                <div class="modal-footer">

                    @if (Auth::getuser()->level_user == 5 || Auth::getuser()->level_user == 3 || Auth::getuser()->level_user == 4)
                        <button type="submit" class="btn btn-info">Batalkan</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>
<div id="form-tolak" class="modal fade" role="dialog">
    <form method="post" action="{{ route('verifikasi') }}">
        {{ csrf_field() }}
        <input type="hidden" name="backurl" value="{{ redirect()->back()->getTargetUrl() }}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Catatan Usulan</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row mt-2">
                        <label>Alasan : </label>
                        <input type="hidden" name="usulan_id" value="{{ $data->usulan_id }}">
                        @if (Auth::getUser()->level_user == 5)
                            <input type="hidden" name="usulan_status" value="2">
                        @elseif (Auth::getUser()->level_user == 4)
                            <input type="hidden" name="usulan_status" value="4">
                        @elseif (Auth::getUser()->level_user == 3)
                            <input type="hidden" name="usulan_status" value="6">
                        @endif
                        <textarea class="form-control" rows="6" placeholder="Isi Alasan" name="alasan" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">

                    @if (Auth::getuser()->level_user == 5 || Auth::getuser()->level_user == 3 || Auth::getuser()->level_user == 4)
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
        <input type="hidden" name="backurl" value="{{ redirect()->back()->getTargetUrl() }}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Ganti Usulan</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row mt-2">
                        <label>Alasan : </label>
                        <input type="hidden" name="usulan_id" value="{{ $data->usulan_id }}">
                        <textarea class="form-control" rows="6" placeholder="Isi Alasan" name="alasan" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">

                    @if (Auth::getuser()->level_user == 5 || Auth::getuser()->level_user == 6 || Auth::getuser()->level_user == 7 || Auth::getuser()->level_user == 10)
                        <button type="submit" class="btn btn-warning">Ganti</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>
<div id="form-pindah" class="modal fade" role="dialog">

    <form method="post" action="{{ route('verifikasi') }}">
        {{ csrf_field() }}
        <input type="hidden" name="backurl" value="{{ redirect()->back()->getTargetUrl() }}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Pindah Usulan Ke Catatan</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body penerima_arr">
                    <div class="row mt-2">
                        <input type="hidden" name="usulan_id" value="{{ $data->usulan_id }}">
                        @if ($data->usulan_status == 8)
                            <input type="hidden" name="usulan_status" value="2">
                        @elseif($data->usulan_status == 10)
                            <input type="hidden" name="usulan_status" value="4">
                        @elseif($data->usulan_status == 12)
                            <input type="hidden" name="usulan_status" value="6">
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning">Pindah</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </form>
</div>

<div id="form-tolakusulan" class="modal fade" role="dialog">

    <form method="post" action="{{ route('verifikasi') }}">
        {{ csrf_field() }}
        <input type="hidden" name="backurl" value="{{ redirect()->back()->getTargetUrl() }}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tolak Usulan</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body penerima_arr">
                    <div class="row mt-2">
                        <label>Alasan : </label>
                        <input type="hidden" name="usulan_id" value="{{ $data->usulan_id }}">
                        @if (Auth::getUser()->level_user == 5)
                            <input type="hidden" name="usulan_status" value="8">
                        @elseif (Auth::getUser()->level_user == 4 || Auth::getUser()->level_user == 2)
                            <input type="hidden" name="usulan_status" value="10">
                        @elseif (Auth::getUser()->level_user == 3)
                            <input type="hidden" name="usulan_status" value="12">
                        @endif
                        <textarea class="form-control" rows="6" placeholder="Isi Alasan" name="alasan" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning">Tolak</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </form>
</div>

<div id="form-batalkantolakusulan" class="modal fade" role="dialog">

    <form method="post" action="{{ route('verifikasi') }}">
        {{ csrf_field() }}
        <input type="hidden" name="backurl" value="{{ redirect()->back()->getTargetUrl() }}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Batalkan Tolak Usulan</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body penerima_arr">
                    <div class="row mt-2" style="display: none;">
                        <label>Alasan : </label>
                        <input type="hidden" name="usulan_id" value="{{ $data->usulan_id }}">
                        @if (Auth::getUser()->level_user == 5)
                            <input type="hidden" name="usulan_status" value="0">
                        @elseif (Auth::getUser()->level_user == 4)
                            <input type="hidden" name="usulan_status" value="1">
                        @elseif (Auth::getUser()->level_user == 3)
                            <input type="hidden" name="usulan_status" value="3">
                        @endif
                        <textarea class="form-control" rows="6" placeholder="Isi Alasan" name="alasan"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning">Batalkan Tolak</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </form>
</div>
<script>
    var stsTolak = 0;
    var stsTerima = 0;

    @if (Auth::getUser()->level_user == 5)
        stsTolak=8;
        stsTerima=1;
    @elseif(Auth::getUser()->level_user == 3)
        stsTolak=12;
        stsTerima=5;
    @elseif(Auth::getUser()->level_user == 4)
        stsTolak=10;
        stsTerima=3;
    @endif
    @if (Auth::getUser()->level_user == 2)
        stsTolak=10;
    @endif
    $(".usulan_status").each(function() {
        $this = $(this);
        var html = '<input class="penerima' + $this.val() + '" type="hidden" name="penerima_id[]" value="' +
            $this.val() + '">' +
            '<input class="usulan_status' + $this.val() + '" type="hidden" name="penerima_status[]" value="' +
            stsTerima + '">';
        $('.penerima_arr').append(html)
    });
    $(".usulan_status2").each(function() {
        $this = $(this);
        var html = '<input class="penerima' + $this.val() + '" type="hidden" name="penerima_id[]" value="' +
            $this.val() + '">' +
            '<input class="usulan_status' + $this.val() + '" type="hidden" name="penerima_status[]" value="' +
            stsTerima + '">';
        $('.penerima_arr').append(html)
    });

    var jmlTolak = 0;
    $('.btn-show').hide();
    $('.btn-hide').hide();

    $('.usulan_status').on('change', function() {


        var $this = $(this);
        var i = 0;
        if (!this.checked) {
            jmlTolak++;
            $('.usulan_status' + $this.val()).val(stsTolak);
            $('.btn-hide').hide();
            $('.btn-show').show();

        } else {
            $('.usulan_status' + $this.val()).val(stsTerima);
            jmlTolak--;

        }


        if (jmlTolak == 0) {
            $('.btn-hide').show();
            $('.btn-show').hide();
        }


        console.log(jmlTolak);

    });

    $('.usulan_status2').on('change', function() {


        var $this = $(this);
        var i = 0;
        if (!this.checked) {
            jmlTolak++;
            $('.usulan_status' + $this.val()).val(stsTolak);
            $('.btn-hide').hide();
            $('.btn-show').show();

        } else {
            $('.usulan_status' + $this.val()).val(stsTerima);
            jmlTolak--;

        }


        if (jmlTolak == 0) {
            $('.btn-hide').hide();
            $('.btn-show').show();
        }
        if (jmlTolak < 0) {
            $('.btn-hide').show();
            $('.btn-show').hide();
        }

    });

    $(".readonly").keydown(function(e) {
        e.preventDefault();
    });

    $(document).on("click", ".acc", function() {
        $(this).hide();
        var sts = 0;

        @if (Auth::getUser()->level_user == 5)
            sts=1;
        @elseif(Auth::getUser()->level_user == 3)
            sts=5;
        @elseif(Auth::getUser()->level_user == 4)
            sts=3;
        @endif

        var id = $(this).data('id');
        $.ajax({
            url: '{{ route('verifikasiuser') }}?id=' + id + '&sts=' + sts,
            method: 'get',
            dataType: 'json',
            success: function(r) {
                if (r.sts == 'success') {
                    $('.acc' + id).text('Tolak');
                    $('.acc' + id).removeClass('btn-success');
                    $('.acc' + id).addClass('btn-danger');
                    $('.acc' + id).addClass('tolak tolak' + id);

                    $('.acc' + id).removeClass('acc acc' + id);
                    $('.tolak' + id).show('slow');
                    $('#total').val(r.total);
                }
            }
        })
    })
    $(document).on("click", ".tolak", function() {

        $(this).hide();
        var sts = 0;

        @if (Auth::getUser()->level_user == 5)
            sts=2;
        @elseif(Auth::getUser()->level_user == 3)
            sts=6;
        @elseif(Auth::getUser()->level_user == 4)
            sts=4;
        @endif

        var id = $(this).data('id');
        $.ajax({
            url: '{{ route('verifikasiuser') }}?id=' + id + '&sts=' + sts,
            method: 'get',
            dataType: 'json',
            success: function(r) {
                if (r.sts == 'success') {
                    $('.tolak' + id).text('Terima');
                    $('.tolak' + id).removeClass('btn-danger');
                    $('.tolak' + id).addClass('btn-success');
                    $('.tolak' + id).addClass('acc acc' + id);

                    $('.tolak' + id).removeClass('tolak tolak' + id);
                    $('.acc' + id).show('slow');
                    $('#total').val(r.total);
                }
            }
        })
    })

    function myFunction(i, lat, long, p, r, k, d) {
        $('#exampleModal2').modal('show');
        initMap(lat, long, p, r, k, d);
    }
    var onLoad = (function() {
        $('.panel-form').animateCss('fadeInDown');
    })();



    $('.btn-cancel').click(function(e) {
        e.preventDefault();
        $('.panel-form').animateCss('fadeOutUp');
        $('.other-page').fadeOut(function() {
            $('.other-page').empty();
            $('.main-layer').fadeIn();
        });
    });

    $('.btn-submit').click(function(e) {
        e.preventDefault();
        $('.btn-submit').html('Please wait...').attr('disabled', true);
        var data = new FormData($('.form-save')[0]);
        $.ajax({
            url: "{!! route('saveUsulan') !!}",
            type: 'POST',
            data: data,
            async: true,
            cache: false,
            contentType: false,
            processData: false
        }).done(function(data) {
            $('.form-save').validate(data, 'has-error');
            if (data.status == 'success') {
                swal("Success !", data.message, "success");
                $('.other-page').fadeOut(function() {
                    $('.other-page').empty();
                    $('.main-layer').fadeIn();
                    location.reload();
                });
            } else if (data.status == 'error') {
                $('.btn-submit').html('Simpan <i class="fa fa-save fs-14 m-l-5"></i>').removeAttr(
                    'disabled');
                swal('Waduh !', data.message, 'warning');
            } else {
                var n = 0;
                for (key in data) {
                    if (n == 0) {
                        var dt0 = key;
                    }
                    n++;
                }
                $('.btn-submit').html('Simpan <i class="fa fa-save fs-14 m-l-5"></i>').removeAttr(
                    'disabled');
                swal('Waduh !', 'Kolom ' + dt0 + ' Tidak Boleh Kosong !!', 'error');
            }
        }).fail(function() {
            swal("MAAF !", "Terjadi Kesalahan, Silahkan Ulangi Kembali !!", "warning");
            $('.btn-submit').html('Simpan <i class="fa fa-save fs-14 m-l-5"></i>').removeAttr(
                'disabled');
        });
    });


    function cekBidang() {
        var isu_nama = $('#isu_nama').val();
        if (isu_nama != '') {

            $.post("{!! route('getIsu') !!}", {
                isu_nama: isu_nama
            }).done(function(data) {
                if (data.status == 'success') {
                    $('#grMail').attr('class', 'row mt-2 has-error');
                    $('#icon_email').attr('class', 'iconStatus text-red');
                    $('#icon_email').html('<i class="fa fa-warning"></i>');
                    $('.errorMail').html('Nama Isu Sudah ada');
                    $('#statusMail').val('Exist');
                    disabledBtn();
                } else {
                    $('#grMail').attr('class', 'row mt-2');
                    $('#icon_email').attr('class', 'iconStatus text-green');
                    $('#icon_email').html('<i class="fa fa-check-circle"></i>');
                    $('.errorMail').html('');
                    $('#statusMail').val('Ready');
                    disabledBtn();
                }
            });

        } else {
            $('#grMail').attr('class', 'row mt-2');
            $('#icon_email').attr('class', 'iconStatus');
            $('#icon_email').html('');
            $('.errorMail').html('');
            $('#statusMail').val('Exist');
            disabledBtn();
        }
    }
</script>
<script>
    $(document).ready(function() {
        $(window).keydown(function(event) {
            if (event.keyCode == 13) {
                event.preventDefault();
                return false;
            }
        });
    });
</script>
