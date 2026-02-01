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
   // Helper kecil untuk mempersingkat dan aman dari NaN
function getNum(val) {
    // Pastikan gantiTitikKoma menghasilkan format 1000.00 (titik sebagai desimal)
    // Gunakan parseFloat agar desimal tidak hilang
    return parseFloat(gantiTitikKoma(val)) || 0;
}

// 1. Handler .rab3 (Hanya Cek Minimal)
$(document).on("change", ".rab3", function() {
    var valInput = getNum($(this).val());
    var minimal  = getNum($('#minimal').val()); // PERBAIKAN: Sebelumnya $('#harga').val()
    
    // Cek Minimal
    if (valInput < minimal) {
        alert('Nilai Usulan (Rp) tidak Boleh Kurang Dari Rp ' + numberWithCommas(minimal));
        $(this).val('');
        // Kita set valInput jadi 0 karena sudah dikosongkan agar perhitungan sum di bawah akurat
        valInput = 0; 
    }

    // Hitung Total
    var sum = 0;
    $(".rab3").each(function() {
        sum += getNum($(this).val());
    });
    $("#total").val(numberWithCommas(sum));
});

// 2. Handler .rab (Cek Min & Max per item)
$(document).on("change", ".rab", function() {
    var valInput = getNum($(this).val());
    var harga    = getNum($('#harga').val());   // Max
    var minimal  = getNum($('#minimal').val()); // Min

    if (valInput > harga) {
        alert('Nilai Usulan (Rp) tidak Boleh Lebih Dari Rp ' + numberWithCommas(harga));
        $(this).val('');
    } else if (valInput < minimal) {
        alert('Nilai Usulan (Rp) tidak Boleh Kurang Dari Rp ' + numberWithCommas(minimal));
        $(this).val('');
    }

    // Hitung Total (Selalu hitung ulang loop untuk memastikan akurasi)
    var sum = 0;
    $(".rab").each(function() {
        sum += getNum($(this).val());
    });
    $("#total").val(numberWithCommas(sum));
});

// 3. Handler .rabperdesa (Cek Min, Max per item, & Max Total Akumulasi)
$(document).on("change", ".rabperdesa", function() {
    var valInput = getNum($(this).val());
    var harga    = getNum($('#harga').val()); // Batas Atas Total & Per Item
    var minimal  = getNum($('#minimal').val());

    // Validasi Per Item dulu
    if (valInput > harga) {
        alert('Nilai Usulan (Rp) tidak Boleh Lebih Dari Rp ' + numberWithCommas(harga));
        $(this).val('');
        valInput = 0; // Reset lokal variable
    } else if (valInput < minimal) {
        alert('Nilai Usulan (Rp) tidak Boleh Kurang Dari Rp ' + numberWithCommas(minimal));
        $(this).val('');
        valInput = 0; // Reset lokal variable
    }

    // Hitung Total Sementara
    var sum = 0;
    $(".rabperdesa").each(function() {
        sum += getNum($(this).val());
    });

    // Validasi Total Akumulasi
    if (sum > harga) {
        alert('Total Nilai Usulan (Rp) per Desa tidak Boleh Lebih Dari Rp ' + numberWithCommas(harga));
        $(this).val(''); // Kosongkan input terakhir yang bikin over
        
        // PENTING: Hitung ulang sum setelah dikosongkan agar tampilan #total benar
        sum = 0;
        $(".rabperdesa").each(function() {
            sum += getNum($(this).val());
        });
    }

    $("#total").val(numberWithCommas(sum));
});

// 4. Handler .rab2 (Cek Max per item & Max Total hardcoded/variable)
$(document).on("change", ".rab2", function() {
    var valInput = getNum($(this).val());
    var harga    = getNum($('#harga').val()); // Batas Plafon
    
    // Perbaikan logic: Apakah batasnya 20jt fix atau ikut variable #harga?
    // Di sini saya asumsikan ikut #harga agar dinamis. 
    // Jika memang FIX 20jt, ganti variable 'harga' dengan angka 20000000
    
    if (valInput > harga) {
        alert('Tidak Boleh Lebih Dari Rp ' + numberWithCommas(harga));
        $(this).val('');
        valInput = 0;
    }

    var sum = 0;
    $(".rab2").each(function() {
        sum += getNum($(this).val());
    });

    if (sum > harga) {
        alert('Total tidak Boleh Lebih Dari Rp ' + numberWithCommas(harga));
        $(this).val('');
        
        // PENTING: Hitung ulang sum
        sum = 0;
        $(".rab2").each(function() {
            sum += getNum($(this).val());
        });
    }

    $("#total").val(numberWithCommas(sum));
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
            if(kamus==8){
                if($('input[name=vol]').val()>1 ){
                        Alert('Mohon Perhatian',
                                'Maaf, Maksimal 1 desa 1'
                        );
                        $('#total').val('');
                        $('.btn-submit').hide();
                }
            }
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
                         
            }else if(isu==4 || isu==6){

                 $.ajax({
                    type: "post",
                    url: "{!! route('getRT') !!}",
                    success: function(res) {
                         if(kamus==10){
                            if($('input[name=vol]').val()>(res.data.tps) ){
                                Alert('Mohon Perhatian',
                                        'Jumlah TPS tidak sesuai dengan database sistem, Inputkan dengan Benar'
                                    );
                                    $('#total').val('');
                                    $('.btn-submit').hide();
                            }else{
                                
                                $(".penerima").empty();
                                    var hrg = numberWithCommas(gantiTitikKoma(harga*2));
                                    $('.btn-submit').show();
                                    for (let i = 0; i < vol; i++) {
                                        var to_append = '<div class="row mt-5" >' +
                                            '<label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>' +
                                            '<div class="col-md-2">' +
                                            '<input required type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                                            '<small style="color:silver">*Contoh : Nama TPS;</small></div>' +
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
                                        $('#total').val(numberWithCommas(gantiTitikKoma(harga*2) * vol));

                                    }
                            }
                        }else if(kamus==60){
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
                        }else if(kamus==57){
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
            } else if (isu == 5) { //jalan lingkungan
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
                    if(res.data[0].isu_id==5){

                        $('#satuan').val("Ruas");
                    }else if(res.data[0].kamus_id==10){

                        $('#satuan').val("Tps");
                    }else{
                        $('#satuan').val(res.data[0].kamus_satuan);

                    }
                    $('#harga').val(res.data[0].kamus_harga);
                    if(res.data[0].isu_id==4){
                        $.ajax({
                                type: "post",
                                url: "{!! route('getRT') !!}",
                                success: function(res2) {
                                   if(res.data[0].kamus_id==60){
                                        $('#vol').attr("placeholder","Maksimal "+(res2.data.rt*2));
                                    }else if(res.data[0].kamus_id==57){
                                        $('#vol').attr("placeholder","Maksimal "+(res2.data.rw));
                                    }else{
                                        $('#vol').attr("placeholder","Maksimal "+(res2.data.rt));
                                    }
                                }
                        });
                    }
                    if(res.data[0].isu_id==6){
                        $.ajax({
                                type: "post",
                                url: "{!! route('getRT') !!}",
                                success: function(res2) {
                                   if(res.data[0].kamus_id==10){
                                        $('#vol').attr("placeholder","Maksimal "+(res2.data.tps));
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

    // 1. OPTIMASI: Ambil harga DILUAR loop (cukup sekali baca) agar tidak berat
    // Asumsi: gantiTitikKoma mengubah format "140.000" menjadi angka murni 140000
    var rawHarga = $("#harga").val();
    var harga = parseFloat(gantiTitikKoma(rawHarga)) || 0;

    for (let i = 0; i < vol; i++) {
        // 2. Ambil Volume per baris
        var rawVol = $("#vol" + i).val();
        
        // Bersihkan volume & handle jika kosong/error jadi 0
        var volume = parseFloat(r_koma(rawVol)) || 0;

        // 3. Hitung Subtotal (Hasil masih desimal, misal: 279870.747...)
        var subTotalRaw = volume * harga;

        // 4. PERBAIKAN UTAMA: Bulatkan dulu ke bilangan bulat terdekat
        // 279870.747... menjadi 279871
        var subTotalBulat = Math.round(subTotalRaw);

        // 5. Tampilkan hasil bulat dengan titik ribuan
        $("#rabb" + i).val(numberWithCommas(subTotalBulat));

        // 6. Akumulasi Total
        sum += subTotalBulat;
    }

    // 7. Update Total Akhir
    $("#total").val(numberWithCommas(sum));
}

  function checkKey(objek) {
    var clean = objek.value.replace(/[^0-9.]/g, "") // 1. Hapus selain angka & titik
        .replace(/(\..*?)\..*/g, "$1");             // 2. Cegah titik ganda (double dot)
    
    // don't move cursor to end if no change
    if (clean !== objek.value) objek.value = clean;
}

   function hitungpaving(a) {
    // 1. Ambil nilai, ubah ke angka (Float), dan default ke 0 jika kosong/error
    // parseFloat akan membaca "10.5" sebagai angka desimal yang benar
    let vol = parseFloat($(`#vol${a}`).val()) || 0;
    let harga = parseFloat($('#harga').val()) || 0;

    // 2. Lakukan perkalian
    let subtt = vol * harga;

    // 3. Tampilkan hasil
    // Opsional: Gunakan .toFixed(0) jika ingin membulatkan hasil (tanpa desimal)
    // Asumsi: Anda sudah punya fungsi numberWithCommas
    $(`#rab${a}`).val(numberWithCommas(Math.round(subtt)));
}
</script>
