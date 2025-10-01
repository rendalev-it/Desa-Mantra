@extends('component.layout')

@section('extended_css')
@stop

@section('content')
    <section class="page--header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6">
                    <h2 class="page--title h5">{{ $data['title'] }}</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item active"><span>{{ $data['smallTitle'] }}</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="main--content">
        <div class="row gutter-20">
            <div class="col-md-12">
                <div class="loading" align="center" style="display:none;">
                    <img src="{!! asset('assets/img/loading.gif') !!}" width="40%">
                </div>

                <div class="panel main-layer">
                    <div class="panel-content panel-main">
                        <div class="row">
                            <div class="col-md-4 col-sm-4 col-xs-12 form-inline main-layer p-l-10 m-b-10">
                                <br>
                            </div>

                            <div class="col-md-8 col-sm-8 col-xs-12 main-layer panelSearch m-b-10">
                                <div class="form-inline pos-absolute right-10">
                                    <div class="form-group">
                                        <select
                                            class="form-control-sm form-control input-s-sm inline v-middle option-search"
                                            id="search-option">
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control-sm form-control" placeholder="Search"
                                            id="search">
                                    </div>
                                </div>
                            </div>
                            <div class='clearfix'></div>

                            <div class="col-md-12 p-0" style="overflow:scroll;">
                                <div class="table-responsive">
                                    <table style="min-height: 200px;" class="table table-striped b-t b-light" id="datagrid">
                                    </table>
                                </div>
                                <footer class="panel-footer">
                                    <div class="row">
                                        <div class="col-sm-1 hidden-xs">
                                            <select class="input-sm form-control input-s-sm inline v-middle option-page"
                                                id="option"></select>
                                        </div>
                                        <div class="col-sm-6 text-center">
                                            <small class="text-muted inline m-t-sm m-b-sm" id="info"></small>
                                        </div>
                                        <div class="col-sm-5 text-right text-center-xs">
                                            <ul class="pagination pagination-sm justify-content-center float-r m-t-0 m-b-0"
                                                id="paging"></ul>
                                        </div>
                                    </div>
                                </footer>
                            </div>
                            <div class='clearfix'></div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 other-page"></div>
            <div class="col-12 modal-dialog">
                <div id="form-upload" class="modal fade" role="dialog" style="z-index: 9999;">
                    <form id="formupload" class="form-save" method="post" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Upload Data BA Hasil Verifikasi</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <div class="row mt-2">
                                        <label>File Pendukung: </label>
                                        <input type="hidden" name="id">
                                        <input type="file" name="file" accept="application/pdf" class="form-control">
                                        <br>
                                        <small class="text-red">* Type File Harus Berformat .pdf</small>
                                        <br>

                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-success btn-upload" name="val"
                                        value="acc">Upload</button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>

                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@stop

@section('extended_js')
    <script type="text/javascript">
        $('.btn-upload').click(function(e) {
            e.preventDefault();
            $('.btn-upload').html('Please wait...').attr('disabled', true);
            var data = new FormData($('.form-save')[0]);
            $.ajax({
                url: "{!! route('filesaveba') !!}",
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
                    $('.btn-upload').html('Simpan <i class="fa fa-save fs-14 m-l-5"></i>').removeAttr(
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
                    $('.btn-upload').html('Simpan <i class="fa fa-save fs-14 m-l-5"></i>').removeAttr(
                        'disabled');
                    swal('Waduh !', 'Kolom ' + dt0 + ' Tidak Boleh Kosong !!', 'error');
                }
            }).fail(function() {
                swal("MAAF !", "Terjadi Kesalahan, Silahkan Ulangi Kembali !!", "warning");
                $('.btn-upload').html('Simpan <i class="fa fa-save fs-14 m-l-5"></i>').removeAttr(
                    'disabled');
                location.reload();
            });
        });

        var datagrid = $("#datagrid").datagrid({
            url: "{!! route('datagridba') !!}",
            primaryField: 'kamus_id',
            rowNumber: true,
            rowCheck: false,
            searchInputElement: '#search',
            searchFieldElement: '#search-option',
            pagingElement: '#paging',
            optionPagingElement: '#option',
            pageInfoElement: '#info',
            columns: [{
                    field: 'isu_nama',
                    title: 'Isu',
                    editable: false,
                    sortable: true,
                    width: 100,
                    align: 'left',
                    search: true
                },
                {
                    field: 'kamus_nama',
                    title: 'Kamus',
                    editable: false,
                    sortable: true,
                    width: 100,
                    align: 'left',
                    search: true
                },
                {
                    field: 'kamus_tahun',
                    title: 'Tahun',
                    editable: false,
                    sortable: true,
                    width: 100,
                    align: 'center',
                    search: true
                },
                {

                    field: 'menu',
                    @if (Auth::getUser()->level_user == 4)
                        title: 'Menu',
                    @else
                        title: 'File',
                    @endif
                    sortable: false,
                    width: 50,
                    align: 'center',
                    search: false,
                    rowStyler: function(rowData, rowIndex) {
                        return menu(rowData, rowIndex);
                    }
                }
            ]
        });

        $(document).ready(function() {
            datagrid.run();
        });

        $('.btn-add').click(function() {
            $('.loading').show();
            $('.main-layer').hide();
            $.post("{!! route('formTahapan') !!}").done(function(data) {
                if (data.status == 'success') {
                    $('.loading').hide();
                    $('.other-page').html(data.content).fadeIn();
                } else {
                    $('.main-layer').show();
                }
            });
        });

        function menu(rowData, rowIndex) {
            var menu = "";
            @if (Auth::getUser()->level_user == 4)
                menu = '<a onclick="uploadfile(' + rowData.kamus_id +')" \
                    class="mt-2 btn btn-warning btn-sm btn-rounded btn-ket mr-2" data-toggle="modal" data-target="#form-upload" \
                    href="javascript:void(0)"><i class="fa fa-upload"></i>\
                    Upload</a>';
            @endif
            if (rowData.file_ba) {
                menu +=
                    '<a  class="mt-2 btn btn-primary btn-sm btn-rounded btn-ket mr-2" target="_blank" href="{{ url('uploads/ba') }}/' +
                    rowData.file_ba + '"><i class="fa fa-file"></i> File</a>';

            }
            return menu;
        }

        function uploadfile(id) {
            $('input[name=id]').val(id);
        }

        function wajib(rowData, rowIndex) {

            var tag = '';
            if (rowData.is_wajib == 0) {
                tag = '<span class="badge badge-secondary">Tidak Wajib</span>';
            } else {
                tag = '<span class="badge badge-danger">Wajib</span>';
            }
            return tag;
        }


        function updated(rowIndex) {
            var rowData = datagrid.getRowData(rowIndex);
            $('.loading').show();
            $('.main-layer').hide();
            $.post("{!! route('formTahapan') !!}", {
                id: rowData.tahapan_id
            }).done(function(data) {
                if (data.status == 'success') {
                    $('.loading').hide();
                    $('.other-page').html(data.content).fadeIn();
                } else {
                    $('.main-layer').show();
                }
            });
        }



        function deleted(rowIndex) {
            var rowData = datagrid.getRowData(rowIndex);
            swal({
                    title: "Hapus Data ini?",
                    text: "Data ini akan di Hapus !",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Saya yakin!",
                    cancelButtonText: "Batal!",
                    closeOnConfirm: false
                },
                function() {
                    $.post("{!! route('deleteTahapan') !!}", {
                        id: rowData.tahapan_id
                    }).done(function(data) {
                        if (data.status == 'success') {
                            swal("Berhasil !", "Data berhasil di Hapus", "success");
                            location.reload();
                        }
                    });
                }
            );
        }
    </script>
@stop
