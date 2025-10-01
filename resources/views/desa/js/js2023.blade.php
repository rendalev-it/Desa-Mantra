@php
$tahun = 2023;
$j = 1;
$sumur = 5;
$spbe = 1;
$bumdes = 1;
$stunting = 1;
$phbn = 1;
@endphp
<script type="text/javascript">
    var wjb = 0;
    $('#bidang_id').chosen();
    $('#isu_id').chosen();
    $('#kamus_id').chosen();
    $('#kamus_harga').maskMoney({
        prefix: '',
        allowNegative: false,
        thousands: '.',
        decimal: ',',
        precision: 0,
        affixesStay: false
    });

    $('#bidang_id').on('change', function() {
        $('#isu_id').html('<option value="">Loading...</option>');
        $('#kamus_id').html('<option value="">Loading...</option>');
        $('#isu_id').trigger("chosen:updated");
        $('#kamus_id').trigger("chosen:updated");
        $.post("{!! route('getListIsu') !!}", {
            bidang_id: $(this).val()
        }).done(function(data) {
            if (data.status == 'success') {
                $('#isu_id').html('<option value="">--Pilih Isu--</option>');
                $('#kamus_id').html('<option value="">--Pilih Kamus--</option>');
                $('.penerima').html('');

                $.each(data.data, function(index, kolom) {
                    if (kolom.is_wajib == 1) {
                        wjb = 1;
                        $('#isu_id').append('<option value="' + kolom.isu_id +
                            '" style="color:red;">' + kolom.isu_nama + ' (wajib)</option>');
                    } else {
                        $('#isu_id').append('<option value="' + kolom.isu_id + '">' + kolom
                            .isu_nama + '</option>');
                    }

                })
                $('#isu_id').trigger("chosen:updated");
            } else {
                $('#isu_id').html('<option value="">--Pilih Isu--</option>');
                $('#kamus_id').html('<option value="">--Pilih Kamus--</option>');
                $('#isu_id').trigger("chosen:updated");
                $('#kamus_id').trigger("chosen:updated");
                $('.penerima').html('');
            }
        });
    });

    $('#isu_id').on('change', function() {
        $('#kamus_id').html('<option value="">Loading...</option>');
        $('#kamus_id').trigger("chosen:updated");
        $.post("{!! route('getListKamus') !!}", {
            isu_id: $(this).val()
        }).done(function(data) {
            if (data.status == 'success') {
                if (data.data.length == 0) {
                    swal({
                        title: "Maaf !",
                        text: "Kamus Pada Isu Ini sudah di Ambil Sebelumnya!!",
                        type: "warning",
                        timer: 2000,
                        showConfirmButton: false
                    });
                    $('#kamus_id').html('');
                } else {
                    $('#kamus_id').html('<option value="">--Pilih Kamus--</option>');

                }
                $.each(data.data, function(index, kolom) {
                    $('#kamus_id').append('<option value="' + kolom.kamus_id + '">' + kolom
                        .kamus_nama + ' ( Rp. ' + numberWithdot(kolom.kamus_harga) + ' / ' +
                        kolom.kamus_satuan + ')</option>');

                })
                $('#kamus_id').trigger("chosen:updated");
            } else {
                $('#kamus_id').html('<option value="">--Pilih Kamus--</option>');

                $('#kamus_id').trigger("chosen:updated");
            }
        });
    });


    function numberWithdot(x) {
        return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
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
                    $('#grMail').attr('class', 'form-group has-error');
                    $('#icon_email').attr('class', 'iconStatus text-red');
                    $('#icon_email').html('<i class="fa fa-warning"></i>');
                    $('.errorMail').html('Nama Isu Sudah ada');
                    $('#statusMail').val('Exist');
                    disabledBtn();
                } else {
                    $('#grMail').attr('class', 'form-group');
                    $('#icon_email').attr('class', 'iconStatus text-green');
                    $('#icon_email').html('<i class="fa fa-check-circle"></i>');
                    $('.errorMail').html('');
                    $('#statusMail').val('Ready');
                    disabledBtn();
                }
            });

        } else {
            $('#grMail').attr('class', 'form-group');
            $('#icon_email').attr('class', 'iconStatus');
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
        } else {
            $('.btn-submit').attr('disabled', true);
        }
    }
</script>
<script>
    $(".readonly").keydown(function(e) {
        e.preventDefault();
    });

    function myFunction(i) {
        $('#exampleModal').modal('show')
        $('#penerimake').val(i)
        document.getElementById("lat").value = '';
        document.getElementById("lng").value = '';
    }
</script>


<script>
    $(document).on("change", ".nama", function() {

        if ($(this).val().length < 3) {
            alert('Panjang Penerima harus lebih 3 huruf');
            $(this).val('');
        }
    });
    $(document).on("change", ".nik", function() {
        $this = $(this)
        var nik = $(this).val();
        if (nik.length != 16) {
            alert('Panjang NIK harus  16 angka');
            $(this).val('');
            $this.closest('.mt-5').find(".penerima_form").val('');
            $this.closest('.mt-5').find(".nik").val('');
            $this.closest('.mt-5').find(".idbdt").val('');
            $this.closest('.mt-5').find(".dtks").val('');
        } else {
            var kamus = $('#kamus_id').find(":selected").val();
            $.ajax({
                type: "get",
                url: "{{ url('/') }}/getdtks/{{ $tahun }}/dtks?nik=" + nik,
                success: function(data) {
                    console.log(kamus + ' ' + data);
                    if (data == 0) {

                        if (kamus == 3 || kamus == 4) {
                            alert('NIK tidak terdaftar di DTKS');
                            $this.closest('.mt-5').find(".penerima_form").val('');
                            $this.closest('.mt-5').find(".nik").val('');
                            $this.closest('.mt-5').find(".idbdt").val('');
                        } else {
                            $this.closest('.mt-5').find(".dtks").val('-');
                        }
                    } else {
                        if (kamus == 3 || kamus == 4) {

                            var elem = document.getElementsByClassName("idbdt");
                            var names = [];
                            for (var i = 0; i < elem.length; ++i) {
                                names.push(elem[i].value);
                            }
                            var myarr = data.split("&");
                            // if(names.includes(myarr[1])){
                            //   alert('IDBDT tidak boleh sama')
                            //   $this.closest('.mt-5').find(".nik").val('');
                            // } else {
                            //   $this.closest('.mt-5').find(".dtks").val('DTKS');
                            //   $this.closest('.mt-5').find(".idbdt").val(myarr[1]);
                            //   $this.closest('.mt-5').find(".penerima_form").val(myarr[0]);
                            // }
                            console.log(myarr[2]);
                            $this.closest('.mt-5').find(".dtks").val('DTKS');
                            $this.closest('.mt-5').find(".idbdt").val(myarr[1]);
                            $this.closest('.mt-5').find(".penerima_form").val(myarr[0]);
                            $this.closest('.mt-5').find(".lokasi_penerima").val(myarr[2]);
                        } else {
                            var myarr = data.split("&");
                            $this.closest('.mt-5').find(".dtks").val('DTKS');
                            $this.closest('.mt-5').find(".penerima_form").val(myarr[0]);
                            $this.closest('.mt-5').find(".lokasi_penerima").val(myarr[2]);

                        }
                    }
                }
            });

        }
    });
    $(document).on("change", ".no_reg", function() {
        $this = $(this)
        var no_reg = $(this).val();
        $.ajax({
            type: "post",
            data: {
                no_reg: no_reg,
            },
            url: "{{ route('getCekKesenian') }}",
            success: function(data) {
                console.log(data);
                if (data.data == null) {
                    Alert('Perhatian', 'kelompok kesenian belum terdaftar')

                } else {
                    $('#nama-organisasi').html(' <i class="fa fa-check"></i> ' + data.data
                        .nama_organisasi);

                }
            }
        });
    });
    $(document).on("change", ".rab3", function() {
        var sum = 0;
        var harga = $('#harga').val();
        var minimal = $('#harga').val();
        if (parseInt(gantiTitikKoma(minimal)) > gantiTitikKoma($(this).val())) {
            alert('Nilai Usulan (Rp) tidak Boleh Kurang Dari Rp' + minimal);
            $(this).val('');
        } else {
            $(".rab3").each(function() {
                sum += +gantiTitikKoma($(this).val());
            });
            $("#total").val(numberWithCommas(sum));
        }
    });
    $(document).on("change", ".rab", function() {
        var sum = 0;
        var harga = $('#harga').val();
        var minimal = $('#minimal').val();
        if (parseInt(gantiTitikKoma(harga)) < gantiTitikKoma($(this).val())) {
            alert('Nilai Usulan (Rp) tidak Boleh Lebih Dari Rp' + harga);
            $(this).val('');
        } else if (parseInt(gantiTitikKoma(minimal)) > gantiTitikKoma($(this).val())) {
            alert('Nilai Usulan (Rp) tidak Boleh Kurang Dari Rp' + minimal);
            $(this).val('');
        } else {
            $(".rab").each(function() {
                sum += +gantiTitikKoma($(this).val());
            });
            $("#total").val(numberWithCommas(sum));
        }
    });
    $(document).on("change", ".rabperdesa", function() {
        var sum = 0;
        var harga = $('#harga').val();
        var minimal = $('#minimal').val();
        if (parseInt(gantiTitikKoma(harga)) < gantiTitikKoma($(this).val())) {
            alert('Nilai Usulan (Rp) tidak Boleh Lebih Dari Rp' + harga);
            $(this).val('');
        } else if (parseInt(gantiTitikKoma(minimal)) > gantiTitikKoma($(this).val())) {
            alert('Nilai Usulan (Rp) tidak Boleh Kurang Dari Rp' + minimal);
            $(this).val('');
        } else {
            $(".rabperdesa").each(function() {
                sum += +gantiTitikKoma($(this).val());
            });
            if (sum > parseInt(gantiTitikKoma(harga))) {
                alert('Total Nilai Usulan (Rp) per Desa tidak Boleh Lebih Dari Rp' + harga);
                $(this).val('');
            } else {
                $("#total").val(numberWithCommas(sum));
            }
        }
    });
    $(document).on("change", ".rab2", function() {
        var sum = 0;
        var harga = $('#harga').val();
        if ($(this).val() > parseInt(gantiTitikKoma(harga))) {
            alert('tidak Boleh Lebih Dari Rp 20.000.000');
            $(this).val('');
        } else {

            $(".rab2").each(function() {
                sum += +gantiTitikKoma($(this).val());
            });
            if (sum > parseInt(gantiTitikKoma(harga))) {
                alert('Total tidak Boleh Lebih Dari Rp 20.000.000');
                $(this).val('');
            } else {
                $("#total").val(numberWithCommas(sum));
            }
        }

    });

    function formatangka(objek) {
        a = objek.value;
        b = a.replace(/[^\d]/g, "");
        c = "";
        panjang = b.length;
        j = 0;
        for (i = panjang; i > 0; i--) {
            j = j + 1;
            if (((j % 3) == 1) && (j != 1)) {
                c = b.substr(i - 1, 1) + "." + c;
            } else {
                c = b.substr(i - 1, 1) + c;
            }
        }
        objek.value = c;
    };

    function gantiTitikKoma(angka) {
        var angka = "" + angka;
        return angka.toString().replace(/\./g, '');
    }

    $(document).ready(function() {
        $('input[name=vol]').change(function() {
            var kamus = $('#kamus_id').find(":selected").val();
            var vol = $('#vol').val();
            var isu = $('#isu_id').val();
            var harga = $('#harga').val();

            $(".penerima").empty();
            var penerima = '';
            $(".no_sk").empty();
            if (kamus == 3 || kamus == 4) {
                $('#minimal').val('4.000.000');
                $(".readonly").keydown(function(e) {
                    e.preventDefault();
                });
                var jml = "{{ $j }}";
                if (kamus == 4) {
                    var jml = 0;
                }
                $(".penerima").empty();
                if (parseInt(vol) < parseInt(jml)) {
                    alert('Volume Minimal ' + jml);
                    $('#vol').val('');
                    $('#total').val('');
                } else if (parseInt(vol) > 29) {
                    alert('Volume Maksimal 29');
                    $('#vol').val('');
                    $('#total').val('');
                } else {
                    var hrg = numberWithCommas(gantiTitikKoma(harga));
                    for (let i = 0; i < vol; i++) {
                        var p = i + 1;
                        var to_append = '<div class="row mt-5" >' +
                            '<label class="col-md-2">Penerima ' + p + '</label>' +
                            '<div class="col-md-2">' +
                            '<input style="font-size:11px;" onkeypress="return event.charCode >= 48 && event.charCode <= 57" maxlength="16" type="text" placeholder="NIK ' +
                            p + '" name="nik[]" required="" class="form-control nik">' +
                            '</div>' +
                            '<div class="col-md-2">' +
                            '<input  style="font-size:11px;" onkeypress="return false;"  type="text" placeholder="Penerima ' +
                            p +
                            '" name="penerima[]" required="" class="readonly form-control penerima_form ">' +
                            '</div>' +
                            '<div class="col-md-2">' +
                            '<input style="font-size:11px;" type="text" placeholder="Lokasi ' + p +
                            '" name="lokasi[]" required="" class="form-control lokasi_penerima">' +
                            '</div>' +
                            '<input style="font-size:11px;" type="hidden" placeholder="Lokasi ' + p +
                            '" name="idbdt[]" class="idbdt">' +
                            '<div class="col-md-2">' +
                            '<input readonly style="font-size:11px;"  type="text" placeholder="STATUS DTKS" name="dtks[]" required="" class="form-control dtks">' +
                            '</div>' +
                            '<div class="col-md-2">' +
                            '<input type="hidden"  placeholder="Lokasi " name="rab[]" class="form-control" value="' +
                            hrg + '">' +
                            '</div>' +
                            '</div><div class="row">' +
                            '<label class="col-md-2"></label>' +
                            '<div class="col-md-1">' +
                            '<input readonly type="text" class="lat' + i +
                            '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<input readonly type="text" class="long' + i +
                            '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                            ')" >pilih Lokasi</span>' +
                            '</div>' +
                            '</div>';
                        $('#total').val(numberWithCommas(gantiTitikKoma(harga) * vol));
                        $('.penerima').append(to_append);

                    }
                }
                //JUT/JITUT
            } else if (kamus == 2022) {
                $('#minimal').val('2.000.000');
                var jml = "{{ $sumur }}";
                $(".penerima").empty();
                if (parseInt(vol) < parseInt(jml)) {
                    alert('Volume Minimal ' + jml);
                    $('#vol').val('');
                    $('#total').val('');
                } else if (parseInt(vol) > 59) {
                    alert('Volume Maksimal 59');
                } else {
                    for (let i = 0; i < vol; i++) {
                        var p = i + 1;
                        var to_append = '<div class="row mt-5" >' +
                            '<label class="col-md-2">Penerima ' + p + '</label>' +
                            '<div class="col-md-3">' +
                            '<input style="font-size:11px;" type="text" placeholder="Penerima ' + p +
                            '" name="penerima[]" required="" class="form-control nama">' +
                            '</div>' +
                            '<div class="col-md-2">' +
                            '<input style="font-size:11px;" type="text" placeholder="Lokasi ' + p +
                            '" name="lokasi[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-2">' +
                            '<input onkeyup="formatangka(this);"  style="font-size:11px;" onkeypress="return event.charCode >= 48 && event.charCode <= 57" type="text" placeholder="Nilai Usulan (Rp) ' +
                            p + '" name="rab[]" required="" class="form-control rab ">' +
                            '</div>' +
                            '</div>';
                        $('#total').val(0);
                        $('.penerima').append(to_append);

                    }
                }
            } else if (kamus == 28) {
                $(".penerima").empty();

                if (vol > 20) {
                    alert('Volume Maksimal 20');
                    $('#total').val('');
                    $('#vol').val('');
                } else {
                    for (let i = 0; i < vol; i++) {
                        var p = i + 1;
                        var to_append = '<div class="row mt-5" >' +
                            '<label class="col-md-2">Penerima ' + p +
                            ' <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-4">' +
                            '<input type="text"  placeholder="Penerima ' + p +
                            ' " name="penerima[]" required="" class="form-control nama">' +
                            '</div>' +
                            '<label class="col-md-2" align="right">Lokasi ' + p +
                            ' <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-4">' +
                            '<input type="text"  placeholder="Lokasi ' + p +
                            '" name="lokasi[]" required="" class="form-control">' +
                            '</div>' +
                            '<label class="col-md-2" >Jenis Usaha' + p +
                            ' <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-4">' +
                            '<input type="text"  placeholder="Jenis Usaha ' + p +
                            '" name="jenis_usaha[]" required="" class="form-control">' +
                            '</div>' +
                            '<label class="col-md-2" align="right">Jenis Sarpras ' + p +
                            '<sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-4">' +
                            '<input type="text"  placeholder="Jenis Sarpras ' + p +
                            '"  name="sarpras[]" required="" class="form-control">' +
                            '</div>' +
                            '<label class="col-md-2" >NIK ' + p +
                            ' <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input style="font-size:11px;" type="text" onkeypress="return event.charCode >= 48 && event.charCode <= 57"  placeholder="NIK ' +
                            p + ' " name="nik[]" required="" class="form-control nik">' +
                            '</div>' +
                            '<div class="col-md-2">' +
                            '<input readonly type="text"  placeholder="Status DTKS ' + p +
                            ' " name="dtks[]" required="" class="form-control dtks">' +
                            '</div>' +
                            '<label class="col-md-2" align="right">Nilai Usulan (Rp) <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-4">' +
                            '<input type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab">' +
                            '</div>' +
                            '<label class="col-md-2" align="right"></label>' +
                            '<div class="col-md-1">' +
                            '<input readonly type="text" class="lat' + i +
                            '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<input readonly type="text" class="long' + i +
                            '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                            ')" >pilih Lokasi</span>' +
                            '</div>' +
                            '</div><hr>';
                        $('.penerima').append(to_append);
                        $('#total').val(0);

                    }
                }
            } else if (kamus == 14) {
                $(".penerima").empty();
                var batas = {{ $phbn }}
                $('#vol').attr('readonly', true);
                $(".penerima").empty();
                $('#vol').val(batas);
                for (let i = 0; i < batas; i++) {
                    var p = i + 1;
                    var to_append = '<div class="row mt-5" >' +
                        '<label class="col-md-2">Kegiatan ' + p +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text"  placeholder="Kegiatan ' + p +
                        '" name="penerima[]" required="" class="form-control nama">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Nilai Usulan (Rp) ' + p +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text"  placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab" onkeyup="formatangka(this);"  style="font-size:11px;" onkeypress="return event.charCode >= 48 && event.charCode <= 57">' +
                        '</div>' +
                        '<label class="col-md-1" align="right">Lokasi ' + p +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-3">' +
                        '<input type="text"  placeholder="Lokasi " name="lokasi[]"  class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="lat' + i +
                        '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="long' + i +
                        '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                        ')" >pilih Lokasi</span>' +
                        '</div>'
                    '</div>';
                    $('.penerima').append(to_append);
                }
            } else if (kamus == 929) {
                $(".penerima").empty();
                for (let i = 0; i < vol; i++) {
                    var p = i + 1;
                    var to_append = '<div class="row mt-5" >' +
                        '<label class="col-md-2">Nama Kelompok ' + p +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Nama Kelompok ' + p +
                        '" name="penerima[]" required="" class="form-control nama">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Nama Alat ' + p +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Nama Alat ' + p +
                        '" name="alat[]" required="" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2" >Nilai Usulan (Rp) ' + p +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab2" onkeyup="formatangka(this);"  style="font-size:11px;" onkeypress="return event.charCode >= 48 && event.charCode <= 57">' +
                        '</div>' +
                        '</div><hr>';
                    $('.penerima').append(to_append);
                }
            } else if (kamus == 2035) {
                $(".penerima").empty();
                total = numberWithCommas(gantiTitikKoma(harga) * vol * 16)
                var hrg = numberWithCommas(gantiTitikKoma(harga) * 16);
                for (let i = 0; i < vol; i++) {
                    var p = i + 1;
                    var to_append = '<input  type="hidden" placeholder="Penerima ' + p +
                        '" name="penerima[]"  class="form-control">' +
                        '<input  onkeypress="return event.charCode >= 48 && event.charCode <= 57" maxlength="16" type="hidden" placeholder="NIK ' +
                        p + '" name="nik[]"  class="form-control nik">' +
                        '<input onkeyup="formatangka(this);"   onkeypress="return event.charCode >= 48 && event.charCode <= 57" type="hidden" placeholder="Nilai Usulan (Rp) ' +
                        p + '" name="rab[]"  class="form-control" value="' + hrg + '">' +
                        '<input type="hidden"  placeholder="Lokasi " name="lokasi[]"  class="form-control">';
                    $('.penerima').append(to_append);
                }
                $('#total').val(total);
            } else if (kamus == 2111) {
                $(".penerima").empty();
                for (let i = 0; i < vol; i++) {
                    var p = i + 1;
                    h = numberWithCommas(gantiTitikKoma(harga));
                    var to_append = '<div class="row mt-5" >' +
                        '<label class="col-md-2">Nama Kader ' + p + ' </label>' +
                        '<div class="col-md-2">' +
                        '<input type="text" placeholder="Nama Kader ' + p +
                        '" name="penerima[]"  class="form-control">' +
                        '</div>' +
                        '<label class="col-md-1" align="right">NIK ' + p + ' </label>' +
                        '<div class="col-md-2">' +
                        '<input onkeypress="return event.charCode >= 48 && event.charCode <= 57" maxlength="16" type="text" placeholder="NIK ' +
                        p + '" name="nik[]"  class="form-control nik">' +
                        '</div>' +
                        '<input onkeyup="formatangka(this);"  onkeypress="return event.charCode >= 48 && event.charCode <= 57" type="hidden" placeholder="Nilai Usulan (Rp) ' +
                        p + '" name="rab[]"  class="form-control" value="' + h + '">' +
                        '<label class="col-md-1">Lokasi ' + p + '</label>' +
                        '<div class="col-md-2">' +
                        '<input type="text"  placeholder="Lokasi " name="lokasi[]"  class="form-control">' +
                        '</div>' +
                        '</div><div class="row">' +
                        '<label class="col-md-2"></label>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="lat' + i +
                        '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="long' + i +
                        '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                        ')" >pilih Lokasi</span>' +
                        '</div>' +
                        '</div><hr>';
                    $('.penerima').append(to_append);
                }
                total = numberWithCommas(gantiTitikKoma(harga) * vol);
                // total=numberWithCommas(gantiTitikKoma(harga)*vol*3);
                $('#total').val(total);
            } else if (kamus == 700) {
                if ($('#vol').val() > 1) {
                    alert('Tidak Boleh Lebih dari 1');
                    $('#vol').val('');

                } else {
                    var to_append = '<div class="row mt-5" >' +
                        '<div class="col-md-4">' +
                        '<input type="hidden"  placeholder="Penerima " name="penerima[]" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-4">' +
                        '<input type="hidden"  placeholder="Lokasi " name="lokasi[]" class="form-control">' +
                        '<input type="hidden"  placeholder="Lokasi " name="rab[]" class="form-control" value="' +
                        harga + '">' +
                        '</div>' +
                        '</div>';
                    $('.penerima').append(to_append);
                    $('#total').val(numberWithCommas(gantiTitikKoma(harga) * vol));
                }
            } else if (kamus == 27) {
                $(".penerima").empty();
                // $('#span_volume').html('Jumlah Penerima');
                for (let i = 0; i < vol; i++) {

                    var to_append = '<div class="row mt-5" >' +
                        '<label class="col-md-2">Nama Poktan ' + (i + 1) +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Nama Poktan " name="penerima[]" required="" class="form-control nama">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Ketua Poktan ' + (i + 1) +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Ketua Poktan " name="ketua[]" required="" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2" >SK/BHI <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="SK/BHI " name="no_sk2[]" required="" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Unit <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text" id="vol' + i +
                        '"  placeholder="Qty" onkeyup="checkKey(this);jumlahvolrab(2);"  name="vol2[]"  required="" class="form-control ">' +
                        '</div>' +
                        '<label class="col-md-2" >Nilai Usulan (Rp) <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text" onkeyup="formatangka(this);jumlahvolrab(' + vol +
                        ');"   id="rab' + i + '" data-rab="' + i +
                        '"  placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Lokasi  " name="lokasi[]" required="" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2" align="right"></label>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="lat' + i +
                        '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="long' + i +
                        '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                        ')" >pilih Lokasi</span>' +
                        '</div>' +
                        '</div><hr>';
                    $('.penerima').append(to_append);
                    $('#total').val(0);


                }
            } else if (kamus == 22) {
                $(".penerima").empty();
                // $('#span_volume').html('Jumlah Penerima');
                for (let i = 0; i < vol; i++) {
                    var harga = $('#harga').val();
                    var to_append = '<div class="row mt-5" >' +
                        '<label class="col-md-2">Nama Poktan ' + (i + 1) +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Nama Poktan " name="penerima[]" required="" class="form-control nama">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Jumlah <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text" id="vol' + i +
                        '"  placeholder="Qty" onkeyup="checkKey(this);jumlahvolrab(' + vol +
                        ');"  name="vol2[]"  required="" class="form-control ">' +
                        '</div>' +
                        '<label class="col-md-2" >Nilai Usulan (Rp) <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text" readonly value="' + harga +
                        '" onkeyup="formatangka(this);jumlahvolrab(' + vol +
                        ');"   id="rab' + i + '" data-rab="' + i +
                        '"  placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Lokasi  " name="lokasi[]" required="" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2" align="right"></label>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="lat' + i +
                        '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="long' + i +
                        '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                        ')" >pilih Lokasi</span>' +
                        '</div>' +
                        '</div><hr>';
                    $('.penerima').append(to_append);
                    $('#total').val(0);


                }
            } else if (kamus == 2029) {
                $(".penerima").empty();
                var harga = gantiTitikKoma($('#harga').val());
                satuan = (kamus == 23) ? "unit" : "Luas/ha";
                // $('#span_volume').html('Jumlah Penerima');
                for (let i = 0; i < vol; i++) {
                    var to_append = '<div class="row mt-5" >' +
                        '<label class="col-md-2">Nama Poktan' + (i + 1) +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text"  placeholder="Nama Poktan " name="penerima[]" required="" class="form-control nama">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Ketua Poktan ' + (i + 1) +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text"  placeholder="Ketua Poktan " name="ketua[]" required="" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2" >SK/BHI <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text"  placeholder="SK/BHI " name="no_sk2[]" required="" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2" >' + satuan +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text" id="vol' + i +
                        '"  placeholder="Qty" onkeyup="checkKey(this);jumlahpagupon(' + vol + ',' +
                        harga + ');"  name="vol2[]"  required="" class="form-control ">' +
                        '</div>' +
                        '<input type="hidden" onkeyup="formatangka(this);jumlahvolrab(' + vol +
                        ');"   id="rab' + i + '" data-rab="' + i +
                        '"  placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab">' +
                        '<label class="col-md-2" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text"  placeholder="Lokasi  " name="lokasi[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="lat' + i +
                        '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="long' + i +
                        '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                        ')" >pilih Lokasi</span>' +
                        '</div>' +
                        '</div><hr>';
                    $('.penerima').append(to_append);
                    $('#total').val(0);


                }
            } else if (kamus == 24) {
                $(".penerima").empty();
                var harga = gantiTitikKoma($('#harga').val());
                satuan = kamus == 23 ? "unit" : "Luas/ha";
                // $('#span_volume').html('Jumlah Penerima');
                for (let i = 0; i < vol; i++) {
                    var to_append = '<div class="row mt-5" >' +
                        '<label class="col-md-2">Nama Poktan ' + (i + 1) +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Nama Poktan " name="penerima[]" required="" class="form-control nama">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Ketua Poktan ' + (i + 1) +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Ketua Poktan " name="ketua[]" required="" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2" >SK/BHI <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="SK/BHI " name="no_sk2[]" required="" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">' + satuan +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text" id="vol' + i +
                        '"  placeholder="Qty" onkeyup="checkKey(this);" onchange="jumlahpupuk(' + vol +
                        ',' + harga +
                        ',this);"  name="vol2[]"  required="" class="form-control volp">' +
                        '</div>' +
                        '<label class="col-md-2" >Nilai Usulan (Rp) <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text" readonly onkeyup="formatangka(this);jumlahvolrab(' + vol +
                        ');"   id="rab' + i + '" data-rab="' + i +
                        '"  placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Lokasi  " name="lokasi[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1 mt-1">' +
                        '<input readonly type="text" class="lat' + i +
                        '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1 mt-1">' +
                        '<input readonly type="text" class="long' + i +
                        '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1 mt-1">' +
                        '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                        ')" >pilih Lokasi</span>' +
                        '</div>'
                    '</div><hr>';
                    $('.penerima').append(to_append);
                    $('#total').val(0);


                }
            } else if (kamus == 2025 || kamus == 2028 || kamus == 2026 || kamus == 2027) {
                for (let i = 0; i < vol; i++) {
                    var to_append = '<div class="row mt-5" >' +
                        '<label class="col-md-2">Nama Poktan ' + (i + 1) +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Nama Poktan " name="penerima[]" required="" class="form-control nama">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Ketua Poktan ' + (i + 1) +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Ketua Poktan " name="ketua[]" required="" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2" >SK/BHI <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="SK/BHI " name="no_sk2[]" required="" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Luas M<sup>2</sup> <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text" id="vol' + i +
                        '"  placeholder="Qty   "onkeyup="checkKey(this);jumlahvolrab(' + vol +
                        ');"  name="vol2[]"  required="" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2" >Nilai Usulan (Rp) <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text" onkeyup="formatangka(this);jumlahvolrab(' + vol +
                        ');"   id="rab' + i + '" data-rab="' + i +
                        '"  placeholder="Nilai Usulan (Rp) "  required="" class="form-control">' +
                        '<input type="hidden"   id="rabb' + i + '" data-rabb="' + i +
                        '"  placeholder="RAB " name="rab[]" required="" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Lokasi  " name="lokasi[]" required="" class="form-control">'
                    '</div>' +
                    '</div><hr>';
                    $('.penerima').append(to_append);
                    $('#total').val(0);

                }
            } else if (kamus == 2042 || kamus == 2043 || kamus == 2044 || kamus == 2045) {
                for (let i = 0; i < vol; i++) {
                    var to_append = '<div class="row mt-5" >' +
                        '<label class="col-md-2">Penerima ' + (i + 1) +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">No SK Kemenag' + (i + 1) +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="No SK Kemenag" name="no_sk2[]" required="" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2" >Luas M<sup>2</sup> <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text" id="vol' + i +
                        '"  placeholder="Qty "onkeyup="checkKey(this);jumlahvolrab(' + vol +
                        ');"  name="vol2[]"  required="" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2"align="right" >Nilai Usulan (Rp) <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text" onkeyup="formatangka(this);jumlahvolrab(' + vol +
                        ');"   id="rab' + i + '" data-rab="' + i +
                        '"  placeholder="Nilai Usulan (Rp) "  required="" class="form-control">' +
                        '<input type="hidden"   id="rabb' + i + '" data-rabb="' + i +
                        '"  placeholder="RAB " name="rab[]" required="" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2" >Lokasi <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Lokasi  " name="lokasi[]" required="" class="form-control">'
                    '</div>' +
                    '</div><hr>';
                    $('.penerima').append(to_append);
                    $('#total').val(0);

                }
            } else if (kamus == 2085 || kamus == 2086) {
                $(".penerima").empty();
                for (let i = 0; i < vol; i++) {
                    var p = i + 1;
                    var to_append = '<div class="row mt-5" >' +
                        '<label class="col-md-2">Jenis Paud ' + p +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<select ui-jq="chosen" class="w-full isu form-control" name="jenis_paud[]" required>' +
                        '      <option value="" style="color:black">Pilih Jenis PAUD</option>' +
                        '      <option value="DESA" style="color:black">DESA</option>' +
                        '      <option value="NON DESA" style="color:black">NON DESA</option>' +
                        '</select>' +
                        '</div>' +
                        '<label class="col-md-2">Nama Paud ' + p +
                        '<sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text"  placeholder="Nama Paud" name="penerima[]" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2">No.Ijin Operasional <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text"  placeholder="No. Ijin Operasional " name="no_sk2[]" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2">Lokasi <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text"  placeholder="Lokasi  " name="lokasi[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="lat' + i +
                        '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="long' + i +
                        '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                        ')" >pilih Lokasi</span>' +
                        '</div>' +
                        '<label class="col-md-2" style=" margin-left: 8%;">Nilai Usulan (Rp) ' + p +
                        '<sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab">' +
                        '</div>' +
                        '</div><hr>';


                    $('.penerima').append(to_append);
                    $('#total').val(0);
                }
            } else if (isu == 17) {
                $(".penerima").empty();
                var hrg = numberWithCommas(gantiTitikKoma(harga) * vol);
                for (let i = 0; i < vol; i++) {
                    var p = i + 1;
                    if (kamus == 16) {

                        var to_append = '<div class="row mt-5" >' +
                            '<label class="col-md-2">Penerima ' + p +
                            ' <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input type="text"  placeholder="Penerima ' + p +
                            '" name="penerima[]" required="" class="form-control nama">' +
                            '</div>' +
                            '<label class="col-md-2" align="right">NO SK Kemenag ' + p +
                            ' <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input type="text"  placeholder="NO SK Kemenag ' + p +
                            ' " name="no_sk2[]" required="" class="form-control">' +
                            '</div>' +
                            '<label class="col-md-2" >Nilai Usulan (Rp) ' + p +
                            ' <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp) ' +
                            p + ' " name="rab[]" required="" class="form-control rab">' +
                            '</div>' +
                            '<label class="col-md-2" >Lokasi ' + p +
                            ' <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input type="text"  placeholder="Lokasi ' + p +
                            ' " name="lokasi[]" required="" class="form-control">' +
                            '</div>' +
                            '<label class="col-md-2">Jenis ' + p +
                            ' <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<select ui-jq="chosen" class="w-full isu form-control" name="jenis[]">' +
                            '      <option value="" style="color:black">Pilih Jenis</option>' +
                            '      <option value="Pembangunan" style="color:black">Pembangunan</option>' +
                            '      <option value="Rehabilitasi" style="color:black">Rehabilitasi</option>' +
                            '</select>' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<input readonly type="text" class="lat' + i +
                            '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<input readonly type="text" class="long' + i +
                            '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                            ')" >pilih Lokasi</span>' +
                            '</div>' +
                            '</div><hr>';
                    } else {

                        var to_append = '<div class="row mt-5" >' +
                            '<label class="col-md-2">Penerima ' + p +
                            ' <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input type="text"  placeholder="Penerima ' + p +
                            '" name="penerima[]" required="" class="form-control nama">' +
                            '</div>' +
                            '<label class="col-md-2" align="right">NO SK Kemenag ' + p +
                            ' <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input type="text"  placeholder="NO SK Kemenag ' + p +
                            ' " name="no_sk2[]" required="" class="form-control">' +
                            '</div>' +
                            '<label class="col-md-2" >Nilai Usulan (Rp) ' + p +
                            ' <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp) ' +
                            p + ' " name="rab[]" required="" class="form-control rab">' +
                            '</div>' +
                            '<label class="col-md-2">Lokasi ' + p +
                            ' <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input type="text"  placeholder="Lokasi ' + p +
                            ' " name="lokasi[]" required="" class="form-control">' +
                            '</div>' +

                            '<label class="col-md-2" align="right">Jenis Sarana ' + p +
                            '<sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input type="text"  placeholder="Jenis Sarana ' + p +
                            '"  name="sarpras[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<input readonly type="text" class="lat' + i +
                            '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<input readonly type="text" class="long' + i +
                            '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                            ')" >pilih Lokasi</span>' +
                            '</div>' +
                            '</div><hr>';
                    }
                    $('.penerima').append(to_append);
                    $('#total').val(0);
                }
            } else if (kamus == 13) {
                $(".penerima").empty();
                var hrg = numberWithCommas(gantiTitikKoma(harga) * vol);
                for (let i = 0; i < vol; i++) {
                    var p = i + 1;
                    var to_append = '<div class="row mt-5" >' +
                        // '<label class="col-md-2">Nama Acara  '+p+' <sup style="color: red;">*</sup></label>'+
                        // '<div class="col-md-2">'+
                        '<label class="col-md-2" align="right">Penerima ' + p +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<input type="text"  placeholder="Nama Penerima  ' + p +
                        '" name="penerima[]"  class="form-control nama col-md-2">' +
                        // '</div>'+
                        '<label class="col-md-2" align="right">Nilai Usulan (Rp) ' + p +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp) ' +
                        p + ' " name="rab[]" required="" class="form-control rabperdesa">' +
                        '</div>' +
                        '<label class="col-md-2" >Lokasi ' + p +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text"  placeholder="Lokasi ' + p +
                        ' " name="lokasi[]" required="" class="form-control">' +
                        '</div></div><div class="row">' +
                        '<label class="col-md-2" >No Register Kelompok Kesenian ' + p +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text"  placeholder="No Register Kelompok Kesenian " name="no_sk2[]" required="" class="form-control no_reg">' +
                        '<small style="color:green" id="nama-organisasi"></small>' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Jenis Sarana ' + p +
                        '<sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text"  placeholder="Jenis Sarana ' + p +
                        '"  name="sarpras[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="lat' + i +
                        '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="long' + i +
                        '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                        ')" >pilih Lokasi</span>' +
                        '</div>'
                    '</div><hr>';
                    $('.penerima').append(to_append);
                    $('#total').val(0);
                }
            } else if (kamus == 12 || kamus == 11) {
                $(".penerima").empty();
                var hrg = numberWithCommas(gantiTitikKoma(harga) * vol);
                for (let i = 0; i < vol; i++) {
                    var p = i + 1;
                    var to_append = '<div class="row mt-5" >' +
                        '<label class="col-md-2">Penerima ' + p +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text"  placeholder="Penerima ' + p +
                        '" name="penerima[]"  class="form-control nama">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Nilai Usulan (Rp) ' + p +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp) ' +
                        p + ' " name="rab[]" required="" class="form-control rab">' +
                        '</div>' +
                        '<label class="col-md-2" >Lokasi ' + p +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text"  placeholder="Lokasi ' + p +
                        ' " name="lokasi[]" required="" class="form-control">' +
                        '</div></div><div class="row mt-1" >' +
                        '<label class="col-md-2" >No ijin Operasional ' + p +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text"  placeholder="No ijin Operasional " name="no_sk2[]" required="" class="form-control">' +
                        '<small style="color:green" id="nama-organisasi"></small>' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Jenis ' + p +
                        '<sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<select name="jenis[]" required="" class="form-control"><option value="DESA">DESA</option><option value="NON DESA">NON DESA</option><select>' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="lat' + i +
                        '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="long' + i +
                        '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                        ')" >pilih Lokasi</span>' +
                        '</div>'
                    '</div><hr>';
                    $('.penerima').append(to_append);
                    $('#total').val(0);
                }
            } else if (kamus == 2067) {

                if (parseInt(vol) > 1) {
                    alert('Volume Maksimal 1');

                    $('#vol').val('');
                    $('#total').val('');
                } else {
                    $(".penerima").empty();
                    var hrg = numberWithCommas(gantiTitikKoma(harga));
                    for (let i = 0; i < vol; i++) {
                        var to_append = '<div class="row mt-5" >' +
                            '<label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-4">' +
                            '<input type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                            '</div>' +
                            '<label class="col-md-2" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-4">' +
                            '<input type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control">' +
                            '<input type="hidden"  placeholder="Lokasi " name="rab[]" class="form-control" value="' +
                            hrg + '">' +
                            '</div>' +
                            '</div>';
                        $('.penerima').append(to_append);
                        $('#total').val(numberWithCommas(gantiTitikKoma(harga) * vol));

                    }
                }

            } else if (kamus == 2130) {
                if (parseInt(vol) > 1) {
                    alert('Volume Maksimal 1');
                    $('#vol').val('');
                    $('#total').val('');
                } else {
                    $(".penerima").empty();
                    var hrg = numberWithCommas(gantiTitikKoma(harga));
                    for (let i = 0; i < vol; i++) {
                        var to_append = '<div class="row mt-5" >' +
                            '<label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input required type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                            '</div>' +
                            '<label class="col-md-2" align="right">Nilai Usulan (Rp) <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rabperdesa">' +
                            '</div>' +
                            '<label class="col-md-1" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input required type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control">' +
                            // '<input type="hidden"  placeholder="Lokasi " name="rab[]" class="form-control" value="'+hrg+'">'+
                            '</div></div><div class="row">' +
                            '<label class="col-md-2" align="right"></label>' +
                            '<div class="col-md-1">' +
                            '<input readonly type="text" class="lat' + i +
                            '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<input readonly type="text" class="long' + i +
                            '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                            ')" >pilih Lokasi</span>' +
                            '</div>' +
                            '</div>';
                        $('.penerima').append(to_append);
                        $('#total').val(numberWithCommas(gantiTitikKoma(harga) * vol));

                    }
                }
            } else if (kamus == 2081) {
                $(".penerima").empty();
                var hrg = numberWithCommas(gantiTitikKoma(harga));
                var harga = gantiTitikKoma($('#harga').val());
                for (let i = 0; i < vol; i++) {
                    var to_append = '<div class="row mt-5" >' +
                        '<label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input required type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                        '</div>' +
                        '<label class="col-md-1" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input required type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control">' +
                        '</div>' +
                        '<label class="col-md-2" > Titik <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input type="text" id="vol' + i +
                        '"  placeholder="Qty" onkeyup="checkKey(this);jumlahpagupon(' + vol + ',' +
                        harga + ');"  name="vol2[]"  required="" class="form-control ">' +
                        '</div>' +
                        '<input type="hidden" onkeyup="formatangka(this);jumlahvolrab(' + vol +
                        ');"   id="rab' + i + '" data-rab="' + i +
                        '"  placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab">' +
                        '</div><div class="form-group" ><label class="col-md-2" align="right"></label><div class="col-md-1">' +
                        '<input readonly type="text" class="lat' + i +
                        '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="long' + i +
                        '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                        ')" >pilih Lokasi</span>' +
                        '</div>' +
                        '</div>';
                    $('.penerima').append(to_append);
                    $('#total').val(numberWithCommas(gantiTitikKoma(harga) * vol));

                }
            } else if (kamus == 2079) {
                if (parseInt(vol) > 1) {
                    alert('Volume Maksimal 1');
                    $('#vol').val('');
                    $('#total').val('');
                } else {
                    $(".penerima").empty();
                    var hrg = numberWithCommas(gantiTitikKoma(harga));
                    for (let i = 0; i < vol; i++) {
                        var to_append = '<div class="row mt-5" >' +
                            '<label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input required type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                            '</div>' +
                            '<label class="col-md-1" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input required type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control">' +
                            '<input type="hidden"  placeholder="Lokasi " name="rab[]" class="form-control brg" value="' +
                            hrg + '">' +
                            '</div>' +
                            '<label class="col-md-1" align="right">Barang <sup style="color: red;">*</sup></label>' +

                            '<input class="form-check-input barang" onclick="barang()" type="checkbox" value="1" name="pc[]">' +
                            '<label class="form-check-label" for="defaultCheck1">' +
                            '  Personal Computer (PC)' +
                            '</label>' +
                            '<input class="form-check-input barang" onclick="barang()" type="checkbox" value="2" name="print[]">' +
                            '<label class="form-check-label" for="defaultCheck1">' +
                            '  Printer ' +
                            '</label>' +
                            '<input class="form-check-input barang" onclick="barang()" type="checkbox" value="3" name="scan[]">' +
                            '<label class="form-check-label" for="defaultCheck1">' +
                            '  Scanner ' +
                            '</label>' +
                            '<input class="form-check-input barang" onclick="barang()" type="checkbox" value="4" name="anjungan[]">' +
                            '<label class="form-check-label" for="defaultCheck1">' +
                            '  Anjungan ' +
                            '</label>' +
                            '</div><div class="row">' +
                            '<label class="col-md-2"></label>' +
                            '<div class="col-md-1">' +
                            '<input readonly type="text" class="lat' + i +
                            '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<input readonly type="text" class="long' + i +
                            '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                            ')" >pilih Lokasi</span>' +
                            '</div>' +
                            '</div>';
                        $('.penerima').append(to_append);
                        $('#total').val(numberWithCommas(gantiTitikKoma(harga) * vol));

                    }
                }
            } else if (kamus == 2123) {
                if (parseInt(vol) < 1) {
                    alert('Volume Minimal 1');
                    $('#vol').val('');
                    $('#total').val('');
                } else {
                    $(".penerima").empty();
                    var hrg = numberWithCommas(gantiTitikKoma(harga));
                    var harga = gantiTitikKoma($('#harga').val());
                    for (let i = 0; i < vol; i++) {
                        var to_append = '<div class="row mt-5" >' +
                            '<label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input required type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                            '</div>' +
                            '<label class="col-md-1" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input required type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control">' +
                            '</div>' +

                            '<label class="col-md-2" > Paket <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input type="text" id="vol' + i +
                            '"  placeholder="Qty" onkeyup="checkKey(this);jumlahpagupon(' + vol + ',' +
                            harga + ');jumlahopt(this,' + i +
                            ')"  name="vol2[]"  required="" class="form-control volopt">' +
                            '</div>' +
                            '<input type="hidden" onkeyup="formatangka(this);jumlahvolrab(' + vol +
                            ');"   id="rab' + i + '" data-rab="' + i +
                            '"  placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab">' +
                            '</div><div class="row">' +
                            '<label class="col-md-2" ></label>' +
                            '<div class="col-md-1">' +
                            '<input readonly type="text" class="lat' + i +
                            '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<input readonly type="text" class="long' + i +
                            '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                            ')" >pilih Lokasi</span>' +
                            '</div>' +
                            '</div>';
                        $('.penerima').append(to_append);
                        $('#total').val(0);

                    }
                }
            } else if (isu == 936) {
                $(".penerima").empty();
                var hrg = numberWithCommas(gantiTitikKoma(harga));
                for (let i = 0; i < vol; i++) {
                    var to_append = '<div class="row mt-5" >' +
                        '<label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input required type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                        '</div>' +
                        '<label class="col-md-2">NIK <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input style="font-size:11px;" onkeypress="return event.charCode >= 48 && event.charCode <= 57" maxlength="16" type="text" placeholder="NIK " name="nik[]" required="" class="form-control nik">' +
                        '</div>' +
                        '<label class="col-md-1" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input required type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control">' +
                        '<input type="hidden"  placeholder="Lokasi " name="rab[]" class="form-control" value="' +
                        hrg + '">' +
                        '</div>' +
                        '</div><div class="row">' +
                        '<label class="col-md-2" align="right"></label>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="lat' + i +
                        '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="long' + i +
                        '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                        ')" >pilih Lokasi</span>' +
                        '</div>' +
                        '</div>';
                    $('.penerima').append(to_append);
                    $('#total').val(numberWithCommas(gantiTitikKoma(harga) * vol));

                }
            } else if (kamus == 2080) {
                if (parseInt(vol) < 5) {
                    alert('Volume Minimal 5');
                    $('#vol').val('');
                    $('#total').val('');
                } else {

                    $(".penerima").empty();
                    var hrg = numberWithCommas(gantiTitikKoma(harga));
                    for (let i = 0; i < vol; i++) {
                        var to_append = '<div class="row mt-5" >' +
                            '<label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input required type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                            '</div>' +
                            '<label class="col-md-1" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                            '<div class="col-md-2">' +
                            '<input required type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control">' +
                            '<input type="hidden"  placeholder="Lokasi " name="rab[]" class="form-control" value="' +
                            hrg + '">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<input readonly type="text" class="lat' + i +
                            '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<input readonly type="text" class="long' + i +
                            '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                            ')" >pilih Lokasi</span>' +
                            '</div>' +
                            '</div>';
                        $('.penerima').append(to_append);
                        $('#total').val(numberWithCommas(gantiTitikKoma(harga) * vol));
                    }
                }
            } else {
                $(".penerima").empty();
                var hrg = numberWithCommas(gantiTitikKoma(harga));
                for (let i = 0; i < vol; i++) {
                    var to_append = '<div class="row mt-5" >' +
                        '<label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input required type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                        '</div>' +
                        '<label class="col-md-1" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-2">' +
                        '<input required type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control">' +
                        '<input type="hidden"  placeholder="Lokasi " name="rab[]" class="form-control" value="' +
                        hrg + '">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="lat' + i +
                        '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="long' + i +
                        '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i +
                        ')" >pilih Lokasi</span>' +
                        '</div>' +
                        '</div>';
                    $('.penerima').append(to_append);
                    $('#total').val(numberWithCommas(gantiTitikKoma(harga) * vol));

                }
            }
        });


        $("#upload").click(function() {
            $("#div1").fadeIn("fast");
            $("#upload").addClass("addGambar");
        });

        $("#isu").change(function(e, params) {
            $('#total').val('');
            $('#vol').val('');
            $('#harga').val('');
            $(".penerima").empty();
            $("#TI").empty();
            $("#sk").empty();
            $('#kamus_id').find('option').remove().end().append('<option>Kamus Usulan</option>');
            var id = $('#isu_id').val();
            console.log(id);
            if (id == 9121) {
                $('#kamus_id').find('option').remove().end().append('<option>Kamus Usulan</option>');
                var to_append =
                    '<div class="row mt-5">' +
                    '  <label class="col-md-2">Tempat Ibadah</label>' +
                    '  <div class="col-md-10">' +
                    '    <select ui-jq="chosen" class="w-full isu form-control" name="tempat_ibadah" id="tempat_ibadah" required>' +
                    '          <option value="" style="color:black">Pilih Tempat Ibadah</option>' +
                    '          <option value="masjid" style="color:black">Masjid / Mushola</option>' +
                    '          <option value="nonmasjid" style="color:black">Non Masjid </option>' +
                    '    </select>' +
                    '  </div>' +
                    '</div>';
                $('#TI').append(to_append);
                $("#tempat_ibadah").change(function(e, params) {
                    $('#kamus_id').find('option').remove().end().append(
                        '<option>Kamus Usulan</option>');
                    var ti = $('#tempat_ibadah').val();
                    $.ajax({
                        type: "get",
                        url: "{{ url('/') }}/musrenbang/{{ $tahun }}/usulan/data/kamus/filter/" +
                            id + "/" + ti,
                        success: function(data) {
                            console.log(data);
                            $('#satuan').val('Satuan');
                            $('#kamus_id').append(data['opt']).trigger(
                                'chosen:updated');
                            if (data['tipe'] == 1 || data['tipe'] == 2) $(
                                    '#div-upload-gambar').fadeIn('fast')
                                .removeClass('hide');

                            else $('#div-upload-gambar').fadeOut('fast').addClass(
                                'hide');

                        }
                    });

                });
            } else {
                $("#TI").empty();
                $('#kamus_id').find('option').remove().end().append('<option>Kamus Usulan</option>');
                $.ajax({
                    type: "get",
                    url: "{{ url('/') }}/musrenbang/{{ $tahun }}/usulan/data/kamus/filter/" +
                        id + "/x",
                    success: function(data) {
                        console.log(data);
                        $('#satuan').val('Satuan');
                        $('#kamus_id').append(data['opt']).trigger('chosen:updated');
                        if (data['tipe'] == 1 || data['tipe'] == 2) $('#div-upload-gambar')
                            .fadeIn('fast').removeClass('hide');

                        else $('#div-upload-gambar').fadeOut('fast').addClass('hide');

                    }
                });
            }
        });
        $("#formUsulan").submit(function() {
            var kamus = $('#kamus_id').find(":selected").val();
            total = 0;
            if (kamus == 2123) {
                $('.volopt').each(function(index, element) {
                    total = total + parseFloat($(element).val());
                });
                if (total < 3) {
                    alert('Total Paket minimal 3 dalam 1 desa')
                    return false;
                }
                return confirm('pastikan data yang dimasukkan valid. yakin?');

            } else if (kamus == 24) {
                $('.volp').each(function(index, element) {
                    total = total + parseFloat($(element).val());
                });
                if (total < 2) {
                    alert('Total Luas minimal 2 ha dalam 1 desa')
                    return false;
                }
                return confirm('pastikan data yang dimasukkan valid. yakin?');

            } else {
                return confirm('pastikan data yang dimasukkan valid. yakin?');
            }
        });
        $("#bidang").change(function(e, params) {
            $('#total').val('');
            $('#vol').val('');
            $('#harga').val('');
            $("#sk").empty();
            $("#TI").empty();
            $(".penerima").empty();
            var id = $('#bidang').val();
            console.log(id);
            $('#kamus_id').find('option').remove().end().append('<option>Kamus Usulan</option>');
            $('#isu_id').find('option').remove().end().append('<option>Isu  Usulan</option>');
            $.ajax({
                type: "get",
                url: "{{ url('/') }}/musrenbang/{{ $tahun }}/usulan/data/isu/filter/" +
                    id + "/6",
                success: function(data) {
                    console.log(data);
                    $('#isu_id').append(data['opt']).trigger('chosen:updated');
                    $('#kamus_id').append(
                            '<option value="" style="color:black">Kamus Usulan</option>')
                        .trigger('chosen:updated');
                    $('#satuan').val('Satuan');
                    // if(data['tipe'] == 1 || data['tipe'] == 2) $('#div-upload-gambar').fadeIn('fast').removeClass('hide');
                    // else $('#div-upload-gambar').fadeOut('fast').addClass('hide');
                }
            });
        });

        $("#kamus_id").change(function(e, params) {
            $('#total').val('');
            $('#vol').val('');
            $('#harga').val('');
            $(".no_sk").empty();
            $(".penerima").empty();
            $('.btn-submit').show();
            var id = $('#kamus_id').val();

            $.ajax({
                type: "post",
                url: "{!! route('getCekJitut') !!}",
                data: {
                    kamus_id: id
                },
                success: function(res) {
                    if (res.message == 'found') {
                        Alert('Mohon Perhatian',
                            'Jika Anda Sudah Mengambil JUT, Maka Anda Tidak dapat mengambil JITUT dan sebaliknya'
                        );

                        $('.btn-submit').hide();
                    }
                }
            })

            $('#satuan').val();
            $("#kriteria1").fadeIn("fast");
            $.ajax({
                type: "post",
                url: "{!! route('getDetailKamus') !!}",
                data: {
                    kamus_id: id
                },
                success: function(res) {
                    // alert(id);
                    if (id == 2025 || id == 2028 || id == 2026 || id == 2027 || id == 24 ||
                        id == 23 || id == 2029) {
                        $('#satuan').val('Kelompok');
                    } else {
                        $('#satuan').val(res.data[0].kamus_satuan);
                    }
                    if (id == 27 || id == 2025 || id == 2028 || id == 2026 || id == 2027) {
                        $('#span_volume').html('Jumlah Penerima');
                    } else if (id == 700) {

                        $('#span_volume').html('Jumlah Kegiatan');
                    } else {
                        $('#span_volume').html('Jumlah Penerima');
                    }

                    if (id == 899 || id == 923 || id == 924 || id == 925 || id == 903 ||
                        id == 926 || id == 927 || id == 934) {
                        $('#satuan').val('Paket');
                    }

                    $('#harga').val(numberWithCommas(res.data[0].kamus_harga));
                    //   $('#kriteria').val(data['kriteria']);
                    var harga = $('#harga').val();
                    var vol = $('#vol').val();
                    $('#vol').attr('readonly', false);
                    if (id == 2080 || id == 2083 || id == 2082) {
                        var jml = 5
                        if (id == 2083 || id == 2082) {
                            var jml = 1;
                            $('#vol').attr('readonly', true);
                        }
                        $('#vol').val(jml);
                        $(".penerima").empty();
                        var hrg = numberWithCommas(gantiTitikKoma(harga));
                        for (let i = 0; i < jml; i++) {
                            var to_append = '<div class="row mt-5" >' +
                                '<label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>' +
                                '<div class="col-md-2">' +
                                '<input required type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                                '</div>' +
                                '<label class="col-md-1" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                                '<div class="col-md-2">' +
                                '<input required type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control">' +
                                '<input type="hidden"  placeholder="Lokasi " name="rab[]" class="form-control" value="' +
                                hrg + '">' +
                                '</div>' +
                                '<div class="col-md-1">' +
                                '<input readonly type="text" class="lat' + i +
                                '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                                '</div>' +
                                '<div class="col-md-1">' +
                                '<input readonly type="text" class="long' + i +
                                '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                                '</div>' +
                                '<div class="col-md-1">' +
                                '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' +
                                i + ')" >pilih Lokasi</span>' +
                                '</div>' +
                                '</div>';
                            $('.penerima').append(to_append);
                            $('#total').val(numberWithCommas(gantiTitikKoma(harga) * jml));

                        }
                    } else if (id == 3) {
                        // alert('')
                        var jml = "{{ $j }}";
                        $('#vol').val(jml);
                        $(".penerima").empty();
                        if (parseInt(vol) < parseInt(jml)) {
                            alert('Volume Minimal ' + jml);
                            $('#vol').val('');
                            $('#total').val('');
                        } else {
                            var hrg = numberWithCommas(gantiTitikKoma(harga));
                            for (let i = 0; i < jml; i++) {
                                var p = i + 1;
                                var to_append = '<div class="row mt-5" >' +
                                    '<label class="col-md-2">Penerima ' + p + '</label>' +
                                    '<div class="col-md-2">' +
                                    '<input style="font-size:11px;" onkeypress="return event.charCode >= 48 && event.charCode <= 57" maxlength="16" type="text" placeholder="NIK ' +
                                    p +
                                    '" name="nik[]" required="" class="form-control nik">' +
                                    '</div>' +
                                    '<div class="col-md-2">' +
                                    '<input  style="font-size:11px;" readonly onkeypress="return false;"  type="text" placeholder="Penerima ' +
                                    p +
                                    '" name="penerima[]" required="" class="readonly form-control penerima_form ">' +
                                    '</div>' +
                                    '<div class="col-md-2">' +
                                    '<input style="font-size:11px;" readonly type="text" placeholder="Lokasi ' +
                                    p +
                                    '" name="lokasi[]" required="" class="form-control lokasi_penerima">' +
                                    '</div>' +
                                    '<input style="font-size:11px;" type="hidden" placeholder="Lokasi ' +
                                    p + '" name="idbdt[]" class="idbdt">' +
                                    '<div class="col-md-2">' +
                                    '<input readonly style="font-size:11px;"  type="text" placeholder="STATUS DTKS" name="dtks[]" required="" class="form-control dtks">' +
                                    '</div>' +
                                    '<div class="col-md-2">' +
                                    '<input type="hidden"  placeholder="Lokasi " name="rab[]" class="form-control" value="' +
                                    hrg + '">' +
                                    '</div>' +
                                    '</div><div class="row">' +
                                    '<label class="col-md-2"></label>' +
                                    '<div class="col-md-1">' +
                                    '<input readonly type="text" class="lat' + i +
                                    '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                                    '</div>' +
                                    '<div class="col-md-1">' +
                                    '<input readonly type="text" class="long' + i +
                                    '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                                    '</div>' +
                                    '<div class="col-md-1">' +
                                    '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' +
                                    i + ')" >pilih Lokasi</span>' +
                                    '</div>' +
                                    '</div>';
                                $('.penerima').append(to_append);
                            }
                            $('#total').val(numberWithCommas(gantiTitikKoma(harga) * jml));
                        }
                    } else if (id == 2084) {
                        $('#vol').attr('readonly', true);
                        $(".penerima").empty();
                        $('#vol').val(1);
                        for (let i = 0; i < 1; i++) {
                            var p = i + 1;
                            h = numberWithCommas(gantiTitikKoma(harga));
                            var to_append = '<div class="row mt-5" >' +
                                '<input type="hidden" placeholder="Nama Kader ' + p +
                                '" name="penerima[]" value="{{ Auth::getUser()->nama }}" class="form-control">' +
                                '<input onkeyup="formatangka(this);"  onkeypress="return event.charCode >= 48 && event.charCode <= 57" type="hidden" placeholder="Nilai Usulan (Rp) ' +
                                p + '" name="rab[]"  class="form-control" value="' + h +
                                '">' +
                                '<label class="col-md-2">Lokasi ' + p + '</label>' +
                                '<div class="col-md-2">' +
                                '<input type="text"  placeholder="Lokasi " name="lokasi[]"  class="form-control">' +
                                '</div>' +
                                '<div class="col-md-1">' +
                                '<input readonly type="text" class="lat' + i +
                                '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                                '</div>' +
                                '<div class="col-md-1">' +
                                '<input readonly type="text" class="long' + i +
                                '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                                '</div>' +
                                '<div class="col-md-1">' +
                                '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' +
                                i + ')" >pilih Lokasi</span>' +
                                '</div>';
                            $('.penerima').append(to_append);
                        }
                        total = numberWithCommas(gantiTitikKoma(harga) * 1);
                        $('#total').val(total);
                    } else if (id == 2089) {

                        @if ($bumdes == 1)
                            var jml=1
                        @else
                            var jml=0;
                            alert('Tidak Bisa Mengusulkan, Desa Belum Terkoneksi')
                        @endif
                        $('#vol').attr('readonly', true);
                        $(".penerima").empty();
                        $('#vol').val(jml);
                        for (let i = 0; i < jml; i++) {
                            var p = i + 1;
                            h = numberWithCommas(gantiTitikKoma(harga));
                            var to_append = '<div class="row mt-5" >' +
                                '<label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>' +
                                '<div class="col-md-2">' +
                                '<input required type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                                '</div>' +
                                '<label class="col-md-2">Lokasi ' + p + '</label>' +
                                '<div class="col-md-2">' +
                                '<input type="text"  placeholder="Lokasi " name="lokasi[]"  class="form-control">' +
                                '</div>' +
                                '<label class="col-md-2" align="right">Nilai Usulan (Rp) ' +
                                p + ' <sup style="color: red;">*</sup></label>' +
                                '<div class="col-md-2">' +
                                '<input type="text" onkeyup="formatangka(this);" placeholder="Nilai Usulan (Rp) ' +
                                p +
                                ' " name="rab[]" required="" class="form-control rab">' +
                                '</div>' +
                                '<label class="col-md-2"></label>' +
                                '<div class="col-md-1">' +
                                '<input readonly type="text" class="lat' + i +
                                '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                                '</div>' +
                                '<div class="col-md-1">' +
                                '<input readonly type="text" class="long' + i +
                                '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                                '</div>' +
                                '<div class="col-md-1">' +
                                '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' +
                                i + ')" >pilih Lokasi</span>' +
                                '</div>';
                            $('.penerima').append(to_append);
                        }
                        total = numberWithCommas(gantiTitikKoma(harga) * 1);
                        $('#total').val(0);

                    } else if (id == 2079 || id == 32) {
                        @if ($spbe == 1)
                            var jml=1
                        @else
                            var jml=0;
                            alert('Tidak Bisa Mengusulkan, Desa Belum Terkoneksi')
                        @endif
                        $('#vol').attr('readonly', true);
                        $(".penerima").empty();
                        $('#vol').val(jml);
                        var hrg = numberWithCommas(gantiTitikKoma(harga));
                        for (let i = 0; i < jml; i++) {
                            if (id == 32) {
                                var to_append = '<div class="row mt-5" >' +
                                    '<label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>' +
                                    '<div class="col-md-2">' +
                                    '<input required type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                                    '</div>' +
                                    '<label class="col-md-1" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                                    '<div class="col-md-2">' +
                                    '<input required type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control">' +
                                    '<input type="hidden"  placeholder="Lokasi " name="rab[]" class="form-control brg" value="' +
                                    hrg + '">' +
                                    '</div>' +
                                    '<div class="col-md-1">' +
                                    '<input readonly type="text" class="lat' + i +
                                    '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                                    '</div>' +
                                    '<div class="col-md-1">' +
                                    '<input readonly type="text" class="long' + i +
                                    '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                                    '</div>' +
                                    '<div class="col-md-1">' +
                                    '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' +
                                    i + ')" >pilih Lokasi</span>' +
                                    '</div>' +
                                    '</div><div class="row"><label class="col-md-1" align="right">Barang <sup style="color: red;">*</sup></label>' +

                                    '<input class="mt-1 barang" id="pc" onclick="barang()" type="checkbox" value="1" name="pc[]">' +
                                    '&nbsp;<label class="" for="defaultCheck1">' +
                                    '  Personal Computer (PC)' +
                                    '</label>' +
                                    '&nbsp;<input class="mt-1 barang" id="print" onclick="barang()" type="checkbox" value="2" name="print[]">' +
                                    '&nbsp;<label class="" for="defaultCheck1">' +
                                    '  Printer ' +
                                    '</label>' +
                                    '&nbsp;<input class="mt-1 barang" id="scan" onclick="barang()" type="checkbox" value="3" name="scan[]">' +
                                    '&nbsp;<label class="" for="defaultCheck1">' +
                                    '  Scanner ' +
                                    '</label>' +
                                    '&nbsp;<input class="mt-1 barang" id="anjungan" onclick="barang()" type="checkbox" value="4" name="anjungan[]">' +
                                    '&nbsp;<label class="" for="defaultCheck1">' +
                                    '  Anjungan ' +
                                    '</label>' +
                                    '</div>';
                            } else {
                                var to_append = '<div class="row mt-5" >' +
                                    '<label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>' +
                                    '<div class="col-md-2">' +
                                    '<input required type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                                    '</div>' +
                                    '<label class="col-md-1" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                                    '<div class="col-md-2">' +
                                    '<input required type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control">' +
                                    '<input type="hidden"  placeholder="Lokasi " name="rab[]" class="form-control brg" value="' +
                                    hrg + '">' +
                                    '</div>' +
                                    '<label class="col-md-1" align="right">Barang <sup style="color: red;">*</sup></label>' +

                                    '<input class="form-check-input barang" onclick="barang()" type="checkbox" value="1" name="barang[]">' +
                                    '<label class="form-check-label" for="defaultCheck1">' +
                                    '  Personal Computer (PC)' +
                                    '</label>' +
                                    '<input class="form-check-input barang" onclick="barang()" type="checkbox" value="2" name="barang[]">' +
                                    '<label class="form-check-label" for="defaultCheck1">' +
                                    '  Printer ' +
                                    '</label>' +
                                    '<input class="form-check-input barang" onclick="barang()" type="checkbox" value="3" name="barang[]">' +
                                    '<label class="form-check-label" for="defaultCheck1">' +
                                    '  Scanner ' +
                                    '</label>' +
                                    '</div><div class="row">' +
                                    '<label class="col-md-2"></label>' +
                                    '<div class="col-md-1">' +
                                    '<input readonly type="text" class="lat' + i +
                                    '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                                    '</div>' +
                                    '<div class="col-md-1">' +
                                    '<input readonly type="text" class="long' + i +
                                    '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                                    '</div>' +
                                    '<div class="col-md-1">' +
                                    '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' +
                                    i + ')" >pilih Lokasi</span>' +
                                    '</div>' +
                                    '</div>';
                            }
                            $('.penerima').append(to_append);
                            $('#total').val(numberWithCommas(gantiTitikKoma(harga) * vol));

                        }
                    } else if (id == 8) {
                        @if ($stunting == 1)
                            var jml=1
                        @else
                            var jml=0;
                        @endif
                        $('#vol').attr('readonly', true);
                        $(".penerima").empty();
                        $('#vol').val(jml);
                        var hrg = numberWithCommas(gantiTitikKoma(harga));
                        for (let i = 0; i < jml; i++) {
                            if (id == 8) {
                                var to_append = '<div class="row mt-5" >' +
                                    '<label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>' +
                                    '<div class="col-md-2">' +
                                    '<input required type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                                    '</div>' +
                                    '<label class="col-md-1" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                                    '<div class="col-md-2">' +
                                    '<input required type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control">' +
                                    '<input type="hidden"  placeholder="Lokasi " name="rab[]" class="form-control brg" value="' +
                                    hrg + '">' +
                                    '</div>' +
                                    '<div class="col-md-1">' +
                                    '<input readonly type="text" class="lat' + i +
                                    '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                                    '</div>' +
                                    '<div class="col-md-1">' +
                                    '<input readonly type="text" class="long' + i +
                                    '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                                    '</div>' +
                                    '<div class="col-md-1">' +
                                    '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' +
                                    i + ')" >pilih Lokasi</span>' +
                                    '</div>' +
                                    '</div>';
                            }
                            $('.penerima').append(to_append);
                            $('#total').val(numberWithCommas(gantiTitikKoma(harga) * jml));

                        }
                    } else if (id == 2115 || id == 15) {
                        $('#vol').attr('readonly', true);
                        $(".penerima").empty();
                        $('#vol').val(1);
                        for (let i = 0; i < 1; i++) {
                            var p = i + 1;
                            var to_append = '<div class="row mt-5" >' +
                                '<label class="col-md-2">Penerima ' + p +
                                ' <sup style="color: red;">*</sup></label>' +
                                '<div class="col-md-2">' +
                                '<input type="text"  placeholder="Penerima ' + p +
                                '" name="penerima[]" required="" class="form-control nama">' +
                                '</div>' +
                                '<label class="col-md-2" align="right">Nilai Usulan (Rp) ' +
                                p + ' <sup style="color: red;">*</sup></label>' +
                                '<div class="col-md-2">' +
                                '<input type="text"  placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab" onkeyup="formatangka(this);"  style="font-size:11px;" onkeypress="return event.charCode >= 48 && event.charCode <= 57">' +
                                '</div>' +
                                '<label class="col-md-2" align="right">Lokasi ' + p +
                                ' <sup style="color: red;">*</sup></label>' +
                                '<div class="col-md-2">' +
                                '<input type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control" >' +
                                '</div>' +
                                '<div class="col-md-1">' +
                                '<input readonly type="text" class="lat' + i +
                                '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                                '</div>' +
                                '<div class="col-md-1">' +
                                '<input readonly type="text" class="long' + i +
                                '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                                '</div>' +
                                '<div class="col-md-1">' +
                                '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' +
                                i + ')" >pilih Lokasi</span>' +
                                '</div>'
                            '</div>';
                            $('.penerima').append(to_append);
                        }
                        total = numberWithCommas(gantiTitikKoma(harga) * 1);
                        $('#total').val(0);

                    } else if (id == 9) {
                        $('#vol').attr('readonly', true);
                        $(".penerima").empty();
                        $('#vol').val(1);
                        for (let i = 0; i < 1; i++) {
                            var p = i + 1;
                            var to_append = '<div class="row mt-5" >' +
                                '<label class="col-md-2">Penerima ' + p +
                                ' <sup style="color: red;">*</sup></label>' +
                                '<div class="col-md-2">' +
                                '<input type="text"  placeholder="Penerima ' + p +
                                '" name="penerima[]" required="" class="form-control nama">' +
                                '</div>' +
                                '<label class="col-md-2" align="right">Lokasi ' + p +
                                ' <sup style="color: red;">*</sup></label>' +
                                '<div class="col-md-2">' +
                                '<input type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control "   style="font-size:11px;" >' +
                                '</div>' + '<div class="col-md-1">' +
                                '<input readonly type="text" class="lat' + i +
                                '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                                '</div>' +
                                '<div class="col-md-1">' +
                                '<input readonly type="text" class="long' + i +
                                '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                                '</div>' +
                                '<div class="col-md-1">' +
                                '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' +
                                i + ')" >pilih Lokasi</span>' +
                                '</div>'
                            '</div>';
                            $('.penerima').append(to_append);
                        }
                        total = numberWithCommas(gantiTitikKoma(harga) * 1);
                        $('#total').val(total);

                    } else if (id == 26 || id == 25) {
                        $('#minimal').val('75.000.000');
                        $(".readonly").keydown(function(e) {
                            e.preventDefault();
                        });
                        // var jml=0;
                        // $(".penerima").empty();
                        // if (parseInt(vol) < parseInt(jml)) {
                        // alert('Volume Minimal '+jml);
                        // $('#vol').val('');
                        $('#total').val('');
                        $('#vol').attr('readonly', true);
                        $(".penerima").empty();
                        $('#vol').val(1);
                        // } else if(parseInt(vol) > 1){
                        //     alert('Tidak Boleh Lebih dari 1');
                        //   $('#vol').val('');
                        //   $('#total').val('');
                        // } else{
                        for (let i = 0; i < 1; i++) {
                            var p = i + 1;
                            var to_append = '<div class="row mt-5" >' +
                                '<label class="col-md-2">Penerima ' + p + '</label>' +
                                '<div class="col-md-2">' +
                                '<input  style="font-size:11px;"  type="text" placeholder="Penerima ' +
                                p +
                                '" name="penerima[]" required="" class=" form-control penerima_form ">' +
                                '</div>' +
                                '<div class="col-md-2">' +
                                '<input style="font-size:11px;" type="text" placeholder="Lokasi ' +
                                p + '" name="lokasi[]" required="" class="form-control">' +
                                '</div>' +
                                '<div class="col-md-2">' +
                                '<input onkeyup="formatangka(this);"  style="font-size:11px;" onkeypress="return event.charCode >= 48 && event.charCode <= 57" type="text" placeholder="Nilai Usulan (Rp) ' +
                                p +
                                '" name="rab[]" required="" class="form-control rab3 ">' +
                                '</div>' +
                                '<div class="col-md-1">' +
                                '<input readonly type="text" class="lat' + i +
                                '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                                '</div>' +
                                '<div class="col-md-1">' +
                                '<input readonly type="text" class="long' + i +
                                '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                                '</div>' +
                                '<div class="col-md-1">' +
                                '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' +
                                i + ')" >pilih Lokasi</span>' +
                                '</div>' +
                                '</div>';
                            $('#total').val(0);
                            $('.penerima').append(to_append);

                        }
                        // }
                    }




                }
            });

        });
        $("#isu").change();






    });

    function numberWithCommas(x) {
        var x = "" + x;
        return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function r_koma(x) {
        var x = "" + x;
        return x.toString().replace(',', '.');
    }

    function barang() {
        var yourArray = []
        var harga = 0;
        if (r_koma($('#total').val()) > 25000000) {
            $('#total').val(0);
        }
        $(".barang:checked").each(function() {
            // yourArray.push($(this).val());

            if ($(this).val() == 1) {
                harga = harga + 10000000
                $("#anjungan").prop("checked", false);
                $("#pc").prop("checked", true);

            }
            if ($(this).val() == 2) {
                harga = harga + 5000000
                $("#anjungan").prop("checked", false);
                $("#print").prop("checked", true);

            }
            if ($(this).val() == 3) {
                harga = harga + 5000000
                $("#anjungan").prop("checked", false);
                $("#scan").prop("checked", true);

            }
            if ($(this).val() == 4) {
                $("#anjungan").prop("checked", true);
                $("#scan").prop("checked", false);
                $("#print").prop("checked", false);
                $("#pc").prop("checked", false);
                harga = 25000000
            }
        });
        $('.brg').val(numberWithCommas(harga))
        $('#total').val(numberWithCommas(harga))
        // for (let i = 0; i < yourArray.length; i++) {
        //   alert(yourArray[i]);
        // }
    }

    function jumlahpupuk(vol, harga, e) {
        if (wjb == 1) {
            if (e.value < 2) {
                alert("Maaf, Jumlah Minimal 2 Hektar");
                e.value = '';
            }
        } else {
            if (e.value < 1) {
                alert("Maaf, Jumlah Minimal 1 Hektar");
                e.value = '';
            }
        }
        var sum = 0;
        for (let i = 0; i < vol; i++) {
            // alert(i);
            var volume = $("#vol" + i).val();
            volume = r_koma(volume);
            if (volume == '' || isNaN(volume)) {
                volume = 0
            }
            var voll = parseFloat(volume);
            // alert('vol'+i+'  = '+vol);
            // alert('vol '+i+'='+vol);
            // alert(volume)
            $("#rab" + i).val(numberWithCommas(harga * volume * 2000))
            var rabb = gantiTitikKoma($("#rab" + i).val());
            // alert('rabb2'+i+'  = '+rabb);
            if (rabb == '' || isNaN(rabb)) {
                rabb = 0;
            }
            // alert('rabb'+i+'  = '+rabb);
            var rab = parseFloat(gantiTitikKoma(rabb));
            $("#rabb" + i).val(Math.round(voll * rab))
            // alert('aa'+vol*rab);
            sum += +parseFloat((Math.round(voll * rab)));
        }
        // alert('SUM = '+sum);

        var total = 0;
        var v = 0;
        $('.volp').each(function(index, element) {
            voll = $(element).val();
            if (voll == '' || isNaN(voll)) {
                voll = 0
            }
            v = v + parseFloat(gantiTitikKoma(voll));
        });

        $('.rab').each(function(index, element) {
            total = total + parseFloat(gantiTitikKoma($(element).val()));
        });
        $("#total").val(numberWithCommas(total));
    }
    // function jumlahopt(a,b) {
    //   var jml=a.value
    //   if(jml<3){
    //     alert('minimal 3 paket')
    //     $("#vol"+b).val('');
    //     $("#rab"+b).val(0);
    //   }
    // }
    function jumlahpagupon(vol, harga) {
        var sum = 0;
        for (let i = 0; i < vol; i++) {
            // alert(i);
            var volume = $("#vol" + i).val();
            volume = r_koma(volume);
            if (volume == '' || isNaN(volume)) {
                volume = 0
            }
            var voll = parseFloat(volume);
            // alert('vol'+i+'  = '+vol);
            // alert('vol '+i+'='+vol);
            $("#rab" + i).val(harga * volume)
            var rabb = gantiTitikKoma($("#rab" + i).val());
            // alert('rabb2'+i+'  = '+rabb);
            if (rabb == '' || isNaN(rabb)) {
                rabb = 0;
            }
            // alert('rabb'+i+'  = '+rabb);
            var rab = parseFloat(gantiTitikKoma(rabb));
            $("#rabb" + i).val(Math.round(voll * rab))
            // alert('aa'+vol*rab);
            sum += +parseFloat((Math.round(voll * rab)));
        }
        // alert('SUM = '+sum);
        var total = 0;
        $('.rab').each(function(index, element) {
            total = total + parseFloat($(element).val());
        });
        $("#total").val(numberWithCommas(total));

    }

    function jumlahvolrab(vol) {
        var sum = 0;
        for (let i = 0; i < vol; i++) {
            // alert(i);
            var volume = $("#vol" + i).val();
            volume = r_koma(volume);
            if (volume == '' || isNaN(volume)) {
                volume = 0
            }
            var voll = parseFloat(volume);
            // alert('vol'+i+'  = '+vol);
            // alert('vol '+i+'='+vol);
            var rabb = gantiTitikKoma($("#rab" + i).val());
            // alert('rabb2'+i+'  = '+rabb);
            if (rabb == '' || isNaN(rabb)) {
                rabb = 0;
            }
            // alert('rabb'+i+'  = '+rabb);
            var rab = parseFloat(gantiTitikKoma(rabb));
            $("#rabb" + i).val(Math.round(voll * rab))
            // alert('aa'+vol*rab);
            sum += +parseFloat((Math.round(voll * rab)));
        }
        // alert('SUM = '+sum);
        $("#total").val(numberWithCommas(sum));

    }

    function checkKey(objek) {
        var clean = objek.value.replace(/[^0-9,]/g, "")
            .replace(/(,.*?),(.*,)?/, "$1");
        // don't move cursor to end if no change
        if (clean !== objek.value) objek.value = clean;
    }
</script>
