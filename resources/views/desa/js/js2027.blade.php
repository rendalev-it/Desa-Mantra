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
    // --- Global Variables ---
    var wjb = 0;
    

    // --- Init Plugins ---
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

    // --- Helper Functions Formatter ---
    function numberWithdot(x) {
        return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
    
    function numberWithCommas(x) {
        var x = "" + x;
        return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function gantiTitikKoma(angka) {
        // Menghilangkan titik (ribuan) agar bisa dihitung
        var angka = "" + angka;
        return angka.toString().replace(/\./g, '');
    }

    function r_koma(x) {
        // Mengubah koma menjadi titik (untuk desimal JS)
        var x = "" + x;
        return x.toString().replace(',', '.');
    }
    
    function getNum(val) {
        return parseFloat(gantiTitikKoma(val)) || 0;
    }

    // --- AJAX Functions ---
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

                if(data.data){ // Safety check
                    $.each(data.data, function(index, kolom) {
                        if (kolom.is_wajib == 1) {
                            wjb = 1;
                            $('#isu_id').append('<option value="' + kolom.isu_id +
                                '" data-bidang_id="' + kolom.bidang_id +
                                '" style="color:red;">' + kolom.isu_nama + ' (wajib)</option>');
                        } else {
                            $('#isu_id').append('<option value="' + kolom.isu_id + '" data-bidang_id="' + kolom.bidang_id +
                                '">' + kolom.isu_nama + '</option>');
                        }
                    });
                }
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
                if (data.data && data.data.length == 0) {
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
                
                if(data.data){
                    $.each(data.data, function(index, kolom) {
                        $('#kamus_id').append('<option value="' + kolom.kamus_id + '">' + kolom
                            .kamus_nama + ' ( Rp. ' + numberWithdot(kolom.kamus_harga) + ' / ' +
                            kolom.kamus_satuan + ')</option>');
                    });
                }
                $('#kamus_id').trigger("chosen:updated");
            } else {
                $('#kamus_id').html('<option value="">--Pilih Kamus--</option>');
                $('#kamus_id').trigger("chosen:updated");
            }
        });
    });

    // --- UI Animations & Submit ---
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
            // Note: .validate is not standard jQuery unless plugin exists, kept as requested
            try { $('.form-save').validate(data, 'has-error'); } catch(e){} 
            
            if (data.status == 'success') {
                swal("Success !", data.message, "success");
                $('.other-page').fadeOut(function() {
                    $('.other-page').empty();
                    $('.main-layer').fadeIn();
                    location.reload();
                });
            } else if (data.status == 'error') {
                $('.btn-submit').html('Simpan <i class="fa fa-save fs-14 m-l-5"></i>').removeAttr('disabled');
                swal('Waduh !', data.message, 'warning');
            } else {
                var dt0 = '';
                var n = 0;
                for (var key in data) { // Fix: var key
                    if (n == 0) {
                        dt0 = key;
                    }
                    n++;
                }
                $('.btn-submit').html('Simpan <i class="fa fa-save fs-14 m-l-5"></i>').removeAttr('disabled');
                swal('Waduh !', 'Kolom ' + dt0 + ' Tidak Boleh Kosong !!', 'error');
            }
        }).fail(function() {
            swal("MAAF !", "Terjadi Kesalahan, Silahkan Ulangi Kembali !!", "warning");
            $('.btn-submit').html('Simpan <i class="fa fa-save fs-14 m-l-5"></i>').removeAttr('disabled');
        });
    });

    // --- Validation Functions ---
    function cekBidang() {
        var isu_nama = $('#isu_nama').val();
        if (isu_nama != '') {
            $.post("{!! route('getIsu') !!}", {
                isu_nama: isu_nama
            }).done(function(data) {
                if (data.status == 'success') {
                    $('#grMail').attr('class', 'form-group has-error');
                    $('#icon_email').attr('class', 'iconStatus text-red').html('<i class="fa fa-warning"></i>');
                    $('.errorMail').html('Nama Isu Sudah ada');
                    $('#statusMail').val('Exist');
                    disabledBtn();
                } else {
                    $('#grMail').attr('class', 'form-group');
                    $('#icon_email').attr('class', 'iconStatus text-green').html('<i class="fa fa-check-circle"></i>');
                    $('.errorMail').html('');
                    $('#statusMail').val('Ready');
                    disabledBtn();
                }
            });
        } else {
            $('#grMail').attr('class', 'form-group');
            $('#icon_email').attr('class', 'iconStatus').html('');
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
        // Check element exist before access
        if(document.getElementById("lat")) document.getElementById("lat").value = '';
        if(document.getElementById("lng")) document.getElementById("lng").value = '';
    }

    // --- Validation Event Handlers ---
    $(document).on("change", ".nama", function () {
        if ($(this).val().length < 3) {
            if (!alertShown) {
                alert('Panjang penerima harus lebih dari 3 huruf');
                alertShown = true;
            }
            $(this).val('');
        }
    });
   
   $(document).on("change", ".lokasi", function () {
        if ($(this).val().length < 3) {
            if (!alertShown2) {
                alert('Panjang lokasi harus lebih dari 3 huruf');
                alertShown2 = true;
            }
            $(this).val('');
        }
    });

    $(document).on("blur", ".nama", function () { alertShown = false; });
    $(document).on("blur", ".lokasi", function () { alertShown2 = false; });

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
                        var myarr = data.split("&");
                        if (kamus == 3 || kamus == 4) {
                            $this.closest('.mt-5').find(".dtks").val('DTKS');
                            $this.closest('.mt-5').find(".idbdt").val(myarr[1]);
                            $this.closest('.mt-5').find(".penerima_form").val(myarr[0]);
                            $this.closest('.mt-5').find(".lokasi_penerima").val(myarr[2]);
                        } else {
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
            data: { no_reg: no_reg },
            url: "{{ route('getCekKesenian') }}",
            success: function(data) {
                if (data.data == null) {
                    Alert('Perhatian', 'kelompok kesenian belum terdaftar')
                } else {
                    $('#nama-organisasi').html(' <i class="fa fa-check"></i> ' + data.data.nama_organisasi);
                }
            }
        });
    });

    // --- RAB Validation Handlers (Corrected) ---
    // 1. Handler .rab3 (Cek Minimal)
    $(document).on("change", ".rab3", function() {
        var valInput = getNum($(this).val());
        var minimal  = getNum($('#minimal').val()); 
        if (valInput < minimal) {
            alert('Nilai Usulan (Rp) tidak Boleh Kurang Dari Rp ' + numberWithCommas(minimal));
            $(this).val('');
            valInput = 0; 
        }
        var sum = 0;
        $(".rab3").each(function() { sum += getNum($(this).val()); });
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
        var sum = 0;
        $(".rab").each(function() { sum += getNum($(this).val()); });
        $("#total").val(numberWithCommas(sum));
    });

    // 3. Handler .rabperdesa
    $(document).on("change", ".rabperdesa", function() {
        var valInput = getNum($(this).val());
        var harga    = getNum($('#harga').val()); 
        var minimal  = getNum($('#minimal').val());

        if (valInput > harga) {
            alert('Nilai Usulan (Rp) tidak Boleh Lebih Dari Rp ' + numberWithCommas(harga));
            $(this).val('');
            valInput = 0; 
        } else if (valInput < minimal) {
            alert('Nilai Usulan (Rp) tidak Boleh Kurang Dari Rp ' + numberWithCommas(minimal));
            $(this).val('');
            valInput = 0; 
        }

        var sum = 0;
        $(".rabperdesa").each(function() { sum += getNum($(this).val()); });

        if (sum > harga) {
            alert('Total Nilai Usulan (Rp) per Desa tidak Boleh Lebih Dari Rp ' + numberWithCommas(harga));
            $(this).val(''); 
            sum = 0;
            $(".rabperdesa").each(function() { sum += getNum($(this).val()); });
        }
        $("#total").val(numberWithCommas(sum));
    });

    // 4. Handler .rab2
    $(document).on("change", ".rab2", function() {
        var valInput = getNum($(this).val());
        var harga    = getNum($('#harga').val()); 
        
        if (valInput > harga) {
            alert('Tidak Boleh Lebih Dari Rp ' + numberWithCommas(harga));
            $(this).val('');
            valInput = 0;
        }

        var sum = 0;
        $(".rab2").each(function() { sum += getNum($(this).val()); });

        if (sum > harga) {
            alert('Total tidak Boleh Lebih Dari Rp ' + numberWithCommas(harga));
            $(this).val('');
            sum = 0;
            $(".rab2").each(function() { sum += getNum($(this).val()); });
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


    $(document).ready(function() {
        // --- DYNAMIC FORM GENERATION ---
        $('input[name=vol]').change(function() {
            var kamus = $('#kamus_id').find(":selected").val();
            var vol = parseInt($('#vol').val()) || 0; // Fix: Parse Int agar loop jalan
            var isu = $('#isu_id').val();
            var harga = $('#harga').val();

            $(".penerima").empty();
            var penerima = '';
            $(".no_sk").empty();
            
            if(kamus==8 || kamus==46){
                if(vol > 1 ){
                    Alert('Mohon Perhatian', 'Maaf, Maksimal 1 desa 1');
                    $('#total').val('');
                    $('.btn-submit').hide();
                } else if(kamus==46){ // Logic for kamus 46 if valid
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
                            '<input type="hidden"  placeholder=" " name="rab[]" class="form-control" value="' + hrg + '">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<input readonly type="text" class="lat' + i + '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<input readonly type="text" class="long' + i + '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i + ')" >pilih Lokasi</span>' +
                            '</div>' +
                            '</div>';
                        $('.penerima').append(to_append);
                        $('#total').val(numberWithCommas(gantiTitikKoma(harga) * vol));
                    }   
                    $('.btn-submit').show();
                }
            } else if(isu==4 || isu==6){
                $.ajax({
                    type: "post",
                    url: "{!! route('getRT') !!}",
                    success: function(res) {
                         // --- LOGIC CHECKS ---
                         var isError = false;
                         if(kamus==10 && vol != res.data.tps) {
                             Alert('Mohon Perhatian', 'Jumlah TPS tidak sesuai dengan database sistem, Inputkan dengan Benar');
                             isError = true;
                         } else if(kamus==60 && vol > (res.data.rt*2)) {
                             Alert('Mohon Perhatian', 'Jumlah dasawisma tidak sesuai dengan database sistem, Inputkan dengan Benar');
                             isError = true;
                         } else if(kamus==57 && vol > res.data.rw) {
                             Alert('Mohon Perhatian', 'Jumlah RW tidak sesuai dengan database sistem, Inputkan dengan Benar');
                             isError = true;
                         } else if(kamus!=10 && kamus!=60 && kamus!=57 && vol > res.data.rt) {
                              Alert('Mohon Perhatian', 'Jumlah RT tidak sesuai dengan database sistem, Inputkan dengan Benar');
                              isError = true;
                         }

                         if(isError){
                             $('#total').val('');
                             $('.btn-submit').hide();
                         } else {
                             $(".penerima").empty();
                             $('.btn-submit').show();
                             var multiplier = (kamus==10) ? 2 : 1; // Kamus 10 uses price*2 based on your logic
                             var hrg = numberWithCommas(gantiTitikKoma(harga)*multiplier);
                             var note = "";
                             var place = "Penerima";
                             if(kamus==10) {
                                place="Nama TPS"
                             }
                             if(kamus==10) note = ' <small style="color:silver">*Contoh :Nama TPS</small>';
                             else if(kamus==60) note = '<small style="color:silver">*Contoh : Nama ketua; Nama Dasawisma;</small>';
                             else if(kamus==57) note = '<small style="color:silver">*Nama Ketua RW</small>';
                             else note = '<small  style="color:silver">Nama Ketua RT</small>';

                             for (let i = 0; i < vol; i++) {
                                 var to_append = '<div class="row mt-5" >' +
                                     '<label class="col-md-2">Penerima <sup style="color: red;">*</sup></label>' +
                                     '<div class="col-md-2">' +
                                     '<input required type="text"  placeholder="'+place+' " name="penerima[]" required="" class="form-control nama">' +
                                     note + '</div>' +
                                     '<label class="col-md-1" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                                     '<div class="col-md-2">' +
                                     '<input required type="text"  placeholder="Lokasi " name="lokasi[]" required="" class="form-control lokasi"><small  style="color:silver">contoh: Lokasi/Dusun</small>' +
                                     '<input type="hidden"  placeholder="Lokasi " name="rab[]" class="form-control" value="' + hrg + '">' +
                                     '</div>' +
                                     '<div class="col-md-1">' +
                                     '<input readonly type="text" class="lat' + i + '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                                     '</div>' +
                                     '<div class="col-md-1">' +
                                     '<input readonly type="text" class="long' + i + '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                                     '</div>' +
                                     '<div class="col-md-1">' +
                                     '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i + ')" >pilih Lokasi</span>' +
                                     '</div>' +
                                     '</div>';
                                 $('.penerima').append(to_append);
                             }
                             $('#total').val(numberWithCommas(gantiTitikKoma(harga) * multiplier * vol));
                         }
                    }
                })
            } else if (isu == 5) { // JALAN LINGKUNGAN (Fixed Loop Logic)
                $(".penerima").empty();
                // var harga = $('#harga').val(); // Duplicate declaration removed
                for (let i = 0; i < vol; i++) {
                    // Fix: Passing correct ID and safe string concatenation
                    var to_append = '<div class="row mt-5" >' +
                        '<label class="col-md-2">Penerima ' + (i + 1) + ' <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Penerima " name="penerima[]" required="" class="form-control nama">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Panjang <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text" id="vol' + i + '"  placeholder="Panjang"  onkeyup="checkKey(this);hitungpaving(' + i + ');hitungpaving2('+vol+')"  name="vol2[]"  required="" class="form-control ">' +
                        '</div>' +
                        '<label class="col-md-2" >Subtotal (Rp) <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text" readonly value="' + harga + '" onchange="formatangka(this);"   id="rab' + i + '" data-rab="' + i + '"  placeholder="Nilai Usulan (Rp) " name="rab[]" required="" class="form-control rab">' +
                        '</div>' +
                        '<label class="col-md-2" align="right">Lokasi <sup style="color: red;">*</sup></label>' +
                        '<div class="col-md-4">' +
                        '<input type="text"  placeholder="Lokasi  " name="lokasi[]" required="" class="form-control lokasi">' +
                        '</div>' +
                        '<label class="col-md-2" align="right"></label>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="lat' + i + '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="long' + i + '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i + ')" >pilih Lokasi</span>' +
                        '</div>' +
                        '</div><hr>';
                    $('.penerima').append(to_append);
                }
            } else { // DEFAULT BLOCK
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
                        '<input type="hidden"  placeholder=" " name="rab[]" class="form-control" value="' + hrg + '">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="lat' + i + '" placeholder="Latitude " name="lat[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<input readonly type="text" class="long' + i + '" placeholder="Longitude " name="long[]" required="" class="form-control">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<span class="btn btn-primary pilihpeta btn-sm" onclick="myFunction(' + i + ')" >pilih Lokasi</span>' +
                        '</div>' +
                        '</div>';
                    $('.penerima').append(to_append);
                    $('#total').val(numberWithCommas(gantiTitikKoma(harga) * vol));
                }
            }
        });

        // --- OTHER HANDLERS ---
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
                    $('#kamus_id').find('option').remove().end().append('<option>Kamus Usulan</option>');
                    var ti = $('#tempat_ibadah').val();
                    $.ajax({
                        type: "get",
                        url: "{{ url('/') }}/musrenbang/{{ $tahun }}/usulan/data/kamus/filter/" + id + "/" + ti,
                        success: function(data) {
                            $('#satuan').val('Satuan');
                            $('#kamus_id').append(data['opt']).trigger('chosen:updated');
                            if (data['tipe'] == 1 || data['tipe'] == 2) $('#div-upload-gambar').fadeIn('fast').removeClass('hide');
                            else $('#div-upload-gambar').fadeOut('fast').addClass('hide');
                        }
                    });
                });
            } else {
                $("#TI").empty();
                $('#kamus_id').find('option').remove().end().append('<option>Kamus Usulan</option>');
                $.ajax({
                    type: "get",
                    url: "{{ url('/') }}/musrenbang/{{ $tahun }}/usulan/data/kamus/filter/" + id + "/x",
                    success: function(data) {
                        $('#satuan').val('Satuan');
                        $('#kamus_id').append(data['opt']).trigger('chosen:updated');
                        if (data['tipe'] == 1 || data['tipe'] == 2) $('#div-upload-gambar').fadeIn('fast').removeClass('hide');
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
                    // Fix: Clean number format before parse
                    total = total + parseFloat(gantiTitikKoma($(element).val()));
                });
                if (total < 3) {
                    alert('Total Paket minimal 3 dalam 1 desa')
                    return false;
                }
                return confirm('pastikan data yang dimasukkan valid. yakin?');
            } else if (kamus == 24) {
                $('.volp').each(function(index, element) {
                    // Fix: Clean number format before parse
                    total = total + parseFloat(gantiTitikKoma($(element).val()));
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
            $('#kamus_id').find('option').remove().end().append('<option>Kamus Usulan</option>');
            $('#isu_id').find('option').remove().end().append('<option>Isu  Usulan</option>');
            $.ajax({
                type: "get",
                url: "{{ url('/') }}/musrenbang/{{ $tahun }}/usulan/data/isu/filter/" + id + "/6",
                success: function(data) {
                    $('#isu_id').append(data['opt']).trigger('chosen:updated');
                    $('#kamus_id').append('<option value="" style="color:black">Kamus Usulan</option>').trigger('chosen:updated');
                    $('#satuan').val('Satuan');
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
                data: { kamus_id: id },
                success: function(res) {
                    if (res.data && res.data[0]) {
                        var d = res.data[0];
                        if(d.kamus_id==46) $('#vol').attr("placeholder","Maksimal 1");
                        
                        if(d.isu_id==5) $('#satuan').val("Ruas");
                        else if(d.kamus_id==10) $('#satuan').val("Tps");
                        else $('#satuan').val(d.kamus_satuan);
                        
                        $('#harga').val(d.kamus_harga);

                        if(d.isu_id==4){
                            $.ajax({
                                type: "post",
                                url: "{!! route('getRT') !!}",
                                success: function(res2) {
                                    if(d.kamus_id==60) $('#vol').attr("placeholder","Maksimal "+(res2.data.rt*2));
                                    else if(d.kamus_id==57) $('#vol').attr("placeholder","Maksimal "+(res2.data.rw));
                                    else $('#vol').attr("placeholder","Maksimal "+(res2.data.rt));
                                }
                            });
                        }
                        if(d.isu_id==6){
                             $.ajax({
                                type: "post",
                                url: "{!! route('getRT') !!}",
                                success: function(res2) {
                                   if(d.kamus_id==10) $('#vol').attr("placeholder","Maksimal "+(res2.data.tps));
                                }
                            });
                        }
                    }
                }
            });
        });
        
        $("#isu").change();
    });

    // --- Calculation Functions ---
    // (Logic: Barang, Pupuk, Pagupon, VolRab)
    function barang() {
        var harga = 0;
        if (getNum(r_koma($('#total').val())) > 25000000) {
            $('#total').val(0);
        }
        $(".barang:checked").each(function() {
            var val = $(this).val();
            if (val == 1) {
                harga = harga + 10000000;
                $("#anjungan").prop("checked", false);
                $("#pc").prop("checked", true);
            }
            if (val == 2) {
                harga = harga + 5000000;
                $("#anjungan").prop("checked", false);
                $("#print").prop("checked", true);
            }
            if (val == 3) {
                harga = harga + 5000000;
                $("#anjungan").prop("checked", false);
                $("#scan").prop("checked", true);
            }
            if (val == 4) {
                $("#anjungan").prop("checked", true);
                $("#scan").prop("checked", false);
                $("#print").prop("checked", false);
                $("#pc").prop("checked", false);
                harga = 25000000;
            }
        });
        $('.brg').val(numberWithCommas(harga))
        $('#total').val(numberWithCommas(harga))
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
            var volume = $("#vol" + i).val();
            volume = r_koma(volume); // "2,5" -> "2.5"
            if (volume == '' || isNaN(volume)) volume = 0;
            
            var voll = parseFloat(volume);
            
            // Harga Pupuk x 2000 (Subsidi?)
            $("#rab" + i).val(numberWithCommas(harga * volume * 2000));
            
            var rabb = gantiTitikKoma($("#rab" + i).val());
            if (rabb == '' || isNaN(rabb)) rabb = 0;
            
            var rab = parseFloat(rabb);
            
            // Logic original somewhat confusing here (vol * total_price?), keeping as is but ensuring no NaN
            // Usually price per unit * vol. 
            $("#rabb" + i).val(Math.round(voll * rab)); 
            sum += +parseFloat((Math.round(voll * rab)));
        }

        var total = 0;
        $('.rab').each(function(index, element) {
            total = total + parseFloat(gantiTitikKoma($(element).val()) || 0);
        });
        $("#total").val(numberWithCommas(total));
    }

    function jumlahpagupon(vol, harga) {
        var sum = 0;
        for (let i = 0; i < vol; i++) {
            var volume = $("#vol" + i).val();
            volume = r_koma(volume);
            if (volume == '' || isNaN(volume)) volume = 0;
            
            var voll = parseFloat(volume);
            $("#rab" + i).val(harga * volume);
            
            var rabb = gantiTitikKoma($("#rab" + i).val());
            if (rabb == '' || isNaN(rabb)) rabb = 0;
            
            var rab = parseFloat(rabb);
            $("#rabb" + i).val(Math.round(voll * rab));
            sum += +parseFloat((Math.round(voll * rab)));
        }
        var total = 0;
        $('.rab').each(function(index, element) {
            total = total + parseFloat($(element).val() || 0);
        });
        $("#total").val(numberWithCommas(total));
    }

    function jumlahvolrab(vol) {
        var sum = 0;
        for (let i = 0; i < vol; i++) {
            var volume = $("#vol" + i).val();
            volume = r_koma(volume);
            if (volume == '' || isNaN(volume)) volume = 0;
            
            var voll = parseFloat(volume);
            var rabb = gantiTitikKoma($("#rab" + i).val());
            if (rabb == '' || isNaN(rabb)) rabb = 0;
            
            var rab = parseFloat(rabb);
            $("#rabb" + i).val(Math.round(voll * rab));
            sum += +parseFloat((Math.round(voll * rab)));
        }
        $("#total").val(numberWithCommas(sum));
    }

    // --- New Optimized Functions (Requested) ---
    function checkKey(objek) {
        var clean = objek.value.replace(/[^0-9.]/g, "")
            .replace(/(\..*?)\..*/g, "$1"); // Cegah double dot
        if (clean !== objek.value) objek.value = clean;
    }

    function hitungpaving(a) {
        // Ambil nilai volume baris ke-a (sudah difilter checkKey: "2.5")
        let vol = parseFloat($(`#vol${a}`).val()) || 0;
        // Ambil harga (format "100.000" -> 100000)
        let harga = parseFloat(gantiTitikKoma($('#harga').val())) || 0;

        let subtt = vol * harga;
        // Set ke input Subtotal baris ini
        $(`#rab${a}`).val(numberWithCommas(Math.round(subtt)));
    }

    function hitungpaving2(vol) {
        var sum = 0;
        var rawHarga = $("#harga").val();
        var harga = parseFloat(gantiTitikKoma(rawHarga)) || 0;

        for (let i = 0; i < vol; i++) {
            var rawVol = $("#vol" + i).val();
            var volume = parseFloat(r_koma(rawVol)) || 0; // Use r_koma if input has commas? Or standard dot? 
            // Since checkKey allows dots, we assume standard float. If comma used, r_koma handles it.
            
            var subTotalRaw = volume * harga;
            var subTotalBulat = Math.round(subTotalRaw);
            
            // Note: #rab{i} is usually updated by hitungpaving(a), here we sum up.
            sum += subTotalBulat;
        }
        $("#total").val(numberWithCommas(sum));
    }
</script>