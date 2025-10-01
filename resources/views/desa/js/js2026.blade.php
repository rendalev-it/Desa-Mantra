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
    $(document).ready(function(){
        getListIsu();
    });

    function getListIsu(){
        $('#isu_id').html('<option value="">Loading...</option>');
        $('#kamus_id').html('<option value="">Loading...</option>');
        $('#isu_id').trigger("chosen:updated");
        $('#kamus_id').trigger("chosen:updated");
       

        $.post("{!! route('getListIsu') !!}").done(function(data) {
            if (data.status == 'success') {
                $('#isu_id').html('<option value="">--Pilih Isu--</option>');
                $('#kamus_id').html('<option value="">--Pilih Kamus--</option>');
                $('.penerima').html('');

                $.each(data.data, function(index, kolom) {
                    if (kolom.is_wajib == 1) {
                        wjb = 1;
                        $('#isu_id').append('<option value="' + kolom.isu_id +
                            '" data-bidang_id="' + kolom.bidang_id +
                            '" style="color:red;">' + kolom.isu_nama + ' (wajib)</option>');
                    } else {
                        $('#isu_id').append('<option value="' + kolom.isu_id + '" data-bidang_id="' + kolom.bidang_id +
                            '">' + kolom
                            .isu_nama + '</option>');
                    }

                })
                $('#isu_id').trigger("chosen:updated");
                $('#kamus_id').trigger("chosen:updated");
            } else {
                $('#isu_id').html('<option value="">--Pilih Isu--</option>');
                $('#kamus_id').html('<option value="">--Pilih Kamus--</option>');
                $('#isu_id').trigger("chosen:updated");
                $('#kamus_id').trigger("chosen:updated");
                $('.penerima').html('');
            }
        });
    }

    $('#isu_id').on('change', function() {
         $('#bidang_id').val($('#isu_id').find(':selected').data('bidang_id'));
        $('#bidang_id').trigger("chosen:updated");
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

    $('#btn-submit').on('click',function(e) {
        $('#btn-submit').hide();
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
            $('#btn-submit').show();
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
 
    $(document).on("change", ".nama", function () {
        if ($(this).val().length < 3) {
            if (!alertShown) { // Cek apakah alert belum ditampilkan
                alert('Panjang penerima harus lebih dari 3 huruf');
                alertShown = true; // Tandai bahwa alert telah ditampilkan
            }
            $(this).val(''); // Kosongkan input
        }
    });
   
   $(document).on("change", ".lokasi", function () {
        if ($(this).val().length < 3) {
            if (!alertShown2) { // Cek apakah alert belum ditampilkan
                alert('Panjang lokasi harus lebih dari 3 huruf');
                alertShown2 = true; // Tandai bahwa alert telah ditampilkan
            }
            $(this).val(''); // Kosongkan input
        }
    });

    // Reset variabel alertShown jika diperlukan, misalnya saat semua input selesai divalidasi
    $(document).on("blur", ".nama", function () {
        alertShown = false; // Reset untuk memungkinkan alert di trigger lagi jika perlu
    });
    $(document).on("blur", ".lokasi", function () {
        alertShown2 = false; // Reset untuk memungkinkan alert di trigger lagi jika perlu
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
            if(kamus==46){
                if($('input[name=vol]').val()>1 ){
                        Alert('Mohon Perhatian',
                                'Maaf, Maksimal 1 desa 1'
                        );
                        $('#total').val('');
                        $('.btn-submit').hide();
                }else{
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
                        '<input required type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control lokasi">' +
                        '<input type="hidden"  placeholder=" " name="rab[]" class="form-control" value="' +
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
                    $('.btn-submit').show();
                }
                         
            }else if(isu==32){

                 $.ajax({
                    type: "post",
                    url: "{!! route('getRT') !!}",
                    success: function(res) {
                        if(kamus==45){
                            if($('input[name=vol]').val()>(res.data.rt*2) ){
                                Alert('Mohon Perhatian',
                                        'Jumlah dasawisma tidak sesuai dengan database sistem, Inputkan dengan Benar'
                                    );
                                    $('#total').val('');
                                    $('.btn-submit').hide();
                            }else{
                                
                                $(".penerima").empty();
                                    var hrg = numberWithCommas(gantiTitikKoma(harga));
                                    $('.btn-submit').show();
                                    for (let i = 0; i < vol; i++) {
                                        var to_append = '<div class="row mt-5" >' +
                                            '<label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>' +
                                            '<div class="col-md-2">' +
                                            '<input required type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                                            '<small style="color:silver">*Contoh : Nama ketua; Nama Dasawisma;</small></div>' +
                                            '<label class="col-md-1" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                                            '<div class="col-md-2">' +
                                            '<input required type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control lokasi"><small  style="color:silver">contoh: dusun Abcd</small>' +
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
                        }else if(kamus==42){
                            if($('input[name=vol]').val()>(res.data.rw) ){
                                    Alert('Mohon Perhatian',
                                            'Jumlah RW tidak sesuai dengan database sistem, Inputkan dengan Benar'
                                        );
                                        $('#total').val('');
                                        $('.btn-submit').hide();
                                }else{
                                    
                                    $(".penerima").empty();
                                        $('.btn-submit').show();
                                        var hrg = numberWithCommas(gantiTitikKoma(harga));
                                        for (let i = 0; i < vol; i++) {
                                            var to_append = '<div class="row mt-5" >' +
                                                '<label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>' +
                                                '<div class="col-md-2">' +
                                                '<input required type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                                                '<small style="color:silver">*Nama Ketua RW</small></div>' +
                                                '<label class="col-md-1" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                                                '<div class="col-md-2">' +
                                                '<input required type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control lokasi"><small  style="color:silver">contoh: RW. 001 Dsn Abcd</small>' +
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
                        }else{
                                if($('input[name=vol]').val()>(res.data.rt) ){
                                    Alert('Mohon Perhatian',
                                            'Jumlah RT tidak sesuai dengan database sistem, Inputkan dengan Benar'
                                        );
                                        $('#total').val('');
                                        $('.btn-submit').hide();
                                }else{
                                    
                                    $(".penerima").empty();
                                        $('.btn-submit').show();
                                        var hrg = numberWithCommas(gantiTitikKoma(harga));
                                        for (let i = 0; i < vol; i++) {
                                            var to_append = '<div class="row mt-5" >' +
                                                '<label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>' +
                                                '<div class="col-md-2">' +
                                                '<input required type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                                                '<small  style="color:silver">Nama Ketua RT</small></div>' +
                                                '<label class="col-md-1" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                                                '<div class="col-md-2">' +
                                                '<input required type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control lokasi">' +
                                                '<small  style="color:silver">contoh: RT. 001 Dsn Abcd</small><input type="hidden"  placeholder="Lokasi " name="rab[]" class="form-control" value="' +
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
                        }
                    }
                })
            }else if (kamus == 49) {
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
                        '"  placeholder="Qty" readonly onkeyup="checkKey(this);jumlahvolrab(' + vol +
                        ');"  name="vol2[]"  required="" class="form-control ">' +
                        '</div>' +
                        '<label class="col-md-2" >Nilai Usulan (Rp) <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text" readonly value="' + harga +
                        '" onchange="formatangka(this);jumlahvolrab(' + vol +
                        ');"   id="rab' + i + '" data-rab="' + i +
                        '"  placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Lokasi  " name="lokasi[]" required="" class="form-control lokasi">' +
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
                        setTimeout(()=>{
                            $(`#vol${i}`).val(1);
                        },200);
                    $('.penerima').append(to_append);
                }
                $('#total').val(numberWithCommas(gantiTitikKoma(harga) * vol));
            }  else if (isu == 35) { //jalan lingkungan
                $(".penerima").empty();
                    var harga = $('#harga').val();
                     for (let i = 0; i < vol; i++) {
                         var to_append = '<div class="row mt-5" >' +
                        '<label class="col-md-2">Penerima ' + (i + 1) +
                        ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Panjang <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text" id="vol' + i +
                        '"  placeholder="Panjang"  onkeyup="checkKey(this);hitungpaving(' + i +
                        ');hitungpaving2('+vol+')"  name="vol2[]"  required="" class="form-control ">' +
                        '</div>' +
                        '<label class="col-md-2" >Subtotal (Rp) <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text" readonly value="' + harga +
                        '" onchange="formatangka(this);"   id="rab' + i + '" data-rab="' + i +
                        '"  placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Lokasi  " name="lokasi[]" required="" class="form-control lokasi">' +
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
                        //$('#total').val(numberWithCommas(gantiTitikKoma(harga) * vol));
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
                        '<input required type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control lokasi">' +
                        '<input type="hidden"  placeholder=" " name="rab[]" class="form-control" value="' +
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

            

            $('#satuan').val();
            $("#kriteria1").fadeIn("fast");
            $.ajax({
                type: "post",
                url: "{!! route('getDetailKamus') !!}",
                data: {
                    kamus_id: id
                },
                success: function(res) {
                     if(res.data[0].kamus_id==46){
                            $('#vol').attr("placeholder","Maksimal 1");
                    }
                    if(res.data[0].isu_id==35){

                        $('#satuan').val("Ruas");
                    }else{
                        $('#satuan').val(res.data[0].kamus_satuan);

                    }
                    $('#harga').val(res.data[0].kamus_harga);
                    if(res.data[0].isu_id==32){
                        $.ajax({
                                type: "post",
                                url: "{!! route('getRT') !!}",
                                success: function(res2) {
                                   if(res.data[0].kamus_id==45){
                                        $('#vol').attr("placeholder","Maksimal "+(res2.data.rt*2));
                                    }else if(res.data[0].kamus_id==42){
                                        $('#vol').attr("placeholder","Maksimal "+(res2.data.rw));
                                    }else{
                                        $('#vol').attr("placeholder","Maksimal "+(res2.data.rt));
                                    }
                                }
                        });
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
    function hitungpaving2(vol) {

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
            var rabb = gantiTitikKoma($("#harga").val());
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

    function hitungpaving(a){
        let subtt = $(`#vol${a}`).val()*$('#harga').val();
       $(`#rab${a}`).val(numberWithCommas(subtt));
    }
</script>
