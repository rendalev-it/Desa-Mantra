@extends('component.layout')

@section('content')
<div class="panel panel-form">
    <div class="panel-heading panel-add">
        <h3 class="panel-title"><i class="fa fa-plus-square m-r-10"></i> Tambah Changelog</h3>
    </div>
    <div class="panel-content">
        <form class="form-save p-t-10">
          
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">


                    <div class="form-group row m-b-0">
                        <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Versi
                            <span class='text-red'>*</span>
                        </span>
                        <div class="col-md-9">
                            <input type="text" name="versi" id='versi' required="required" autocomplete='off'
                                class="form-control form-control-sm" placeholder="versi" readonly
                                value="v 1.1+{{ $versi }}" >
                        </div>
                    </div>
                    <hr class="m-t-10 m-b-10">
                    <div class="form-group row m-b-0">
                        <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Tanggal
                            <span class='text-red'>*</span>
                        </span>
                        <div class="col-md-9">
                            <input type="datetime-local" name="tanggal" id='tanggal' required="required"
                                autocomplete='off' class="form-control form-control-sm" placeholder="tanggal"
                                >
                        </div>
                    </div>
                    <hr class="m-t-10 m-b-10">
                    <div class="form-group row m-b-0">
                        <span class="label-text col-md-3 col-form-label text-md-right m-b-0 fs-12 p-r-0 p-l-0">Deskripsi
                            <span class='text-red'>*</span>
                        </span>
                        <div class="col-md-9">
                            <input type="text" name="deskripsi" id='deskripsi' required="required" autocomplete='off'
                                class="form-control form-control-sm" placeholder="Deskripsi">
                        </div>
                    </div>
                    <hr class="m-t-10 m-b-10">

                </div>

            </div>
            <hr class="m-t-10 m-b-10">
            <div class="text-right">
                <button type="button" class="btn btn-sm btn-rounded btn-outline-warning btn-cancel"><i
                        class="fa fa-chevron-left fs-14 m-r-5"></i> Kembali</button>
                <button type="submit" class="btn btn-sm btn-rounded btn-primary btn-submit">Simpan <i
                        class="fa fa-save fs-14 m-l-5"></i></button>
            </div>
        </form>
    </div>
</div>
@stop
@section('extended_js')
<script type="text/javascript">
    var onLoad = (function() {
        $('.panel-form').animateCss('fadeInDown');
        // disabledBtn();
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
            url: "{{ route('savechangelog') }}",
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
                    datagrid.reload();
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
</script>
@stop
