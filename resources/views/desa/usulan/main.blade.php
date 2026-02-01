@extends('component.layout')

@section('content')
<style>
/* 1. Pastikan dropdown keluar dari flow tabel */
.table-responsive .dropdown-menu,
.dataTables_wrapper .dropdown-menu {
    /* position: fixed !important;  */
    z-index: 999999 !important;
    
    /* Trik agar tidak lari ke pojok kiri atas (Reset transform) */
    top: auto !important;
    left: auto !important; 
}
</style>
    <section class="page--header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-3 col-sm-12 col-xs-12">
                    <h2 class="page--title h5">{{ $data['title'] }}</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item active"><span>{{ $data['smallTitle'] }}</span></li>
                    </ul>
                </div>

                <div class="col-md-2 col-sm-12 col-xs-12" style="display: none;">
                    <select id="tahun" name="tahun" class="form-control"
                        onchange="window.location.href='?sts={{ app('request')->sts }}&tahun='+$(this).val()">
                        @for ($i = 2020; $i < date('Y') + 3; $i++)

                            <option value="{{ $i }}" @if ($data['tahunAktif'] == $i) selected
                        @endif >{{ $i }}</option>
                        @endfor
                    </select>
                </div>
            </div>
    </section>

    <section class="main--content">
        <div class="row gutter-20">

            <div class="col-md-12">
                <div class="loading" align="center" style="display:none;">
                    <img src="{!! asset('assets/img/loading.gif') !!}" width="40%">
                </div>

                <div class="main-layer">
                    <div class="">
                        <ul class="nav nav-tabs mb-3">
                            <li>
                                <a href="?sts={{ base64_encode(100) }}" class="py-3 px-3  @if ('100' == base64_decode($_GET['sts'])) bg-primary text-light @else bg-light  @endif  ">
                                    <i class="fa fa-list"></i> Semua Usulan <span
                                        class="badge badge-secondary">{{ $data['jml_draft']+$data['jml_pending'] + $data['jml_diterima'] + $data['jml_catatan'] + $data['jml_tolak'] }}</span>
                                </a>
                            </li>
                            <li>
                                <a href="?sts={{ base64_encode('0') }}" class="py-3 px-3  @if (0 == base64_decode($_GET['sts'])) bg-primary text-light @else bg-light  @endif  ">
                                    <i class="fa fa-spinner"></i> Menunggu Konfirmasi <span
                                        class="badge badge-warning">{{ $data['jml_pending'] }}</span>
                                </a>
                            </li>
                            <li>
                                <a href="?sts={{ base64_encode('1') }}" class="py-3 @if (1 == base64_decode($_GET['sts'])) bg-primary text-light  @else bg-light  @endif px-3 ">
                                    <i class="fa fa-check"></i> Sudah Dikonfirmasi <span
                                        class="badge badge-success">{{ $data['jml_diterima'] }}</span>
                                </a>
                            </li>
                            <li>
                                <a href="?sts={{ base64_encode('2') }}" class="py-3 @if (2 == base64_decode($_GET['sts'])) bg-primary text-light  @else bg-light   @endif px-3 ">
                                    <i class="fa fa-comment-alt"></i> Catatan <span
                                        class="badge badge-info">{{ $data['jml_catatan'] }}</span>
                                </a>
                            </li>
                            <li>
                                <a href="?sts={{ base64_encode('8') }}" class="py-3 @if (8 == base64_decode($_GET['sts'])) bg-primary text-light  @else bg-light   @endif px-3 ">
                                    <i class="fa fa-times"></i> Tolak <span
                                        class="badge badge-danger">{{ $data['jml_tolak'] }}</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="panel">
                        <div class="panel-content panel-main">
                            <div class="row">
                                <div class="col-md-4 col-sm-4 col-xs-12 form-inline main-layer p-l-10 m-b-10">
                                    @if ('100' == base64_decode($_GET['sts']))
                                        @if ($data['is_inputusulan'])
                                            <button type="button" class="btn btn-sm btn-rounded btn-primary btn-add">
                                                <i class="fa fa-plus"></i> &nbsp; {{ $data['title'] }}
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-sm btn-rounded btn-primary disabled"
                                                onclick="peringatan()">
                                                <i class="fa fa-plus"></i> &nbsp; {{ $data['title'] }}
                                            </button>
                                        @endif
                                    @elseif('1' == base64_decode($_GET['sts']))
                                        {{-- <a  class="btn btn-sm btn-rounded btn-primary " href="{{route('proposal')}}?id={{Auth::getUser()->desa_id}}" target="_blank">
                    <i class="fa fa-print"></i> &nbsp; Cetak Proposal
                  </a> --}}
                                        &nbsp;<br>
                                    @else
                                        &nbsp;<br>
                                    @endif
                                </div>

                                <div class="col-md-8 col-sm-8 col-xs-12 main-layer panelSearch m-b-10 d-none">
                                    <div class="form-inline pos-absolute right-10">
                                        <div class="form-group">
                                            <select
                                                class="form-control-sm form-control input-s-sm inline v-middle option-search"
                                                id="search-option">
                                            </select>
                                        </div>
                                        <div class="form-group ">
                                            <input type="text" class="form-control-sm form-control" placeholder="Search"
                                                id="search">
                                        </div>
                                    </div>
                                </div>
                                <div class='clearfix'></div>

                                <div class="col-md-12 p-0">
                                    <table id="data-table" class="display table-bordered table-hover table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Aksi</th>
                                                <th>Penerima</th>
                                                <th>Isu</th>
                                                <th>Usulan</th>
                                                <th>Jml</th>
                                                {{-- <th>Qty</th> --}}
                                                <th>Total</th>
                                                <th>Status Approve</th>
                                                <th>File Pendukung</th>
                                                <th>Catatan</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                                <div class='clearfix'></div>

                            </div>
                        </div>
                    </div>



                </div>
            </div>
            <div class="col-12 other-page"></div>
            <div class="col-12 modal-dialog">
                <div id="form-upload" class="modal fade" role="dialog" style="z-index: 9999;">
                    <form id="formupload" class="form-save" method="post" action="{{ route('verifikasi') }}"
                        enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Upload Data Pendukung</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body" style="margin:8px;">
                                    <div class="row mt-2">
                                        <label>File Pendukung: (termasuk kertas kerja dan persyaratan lainya)</label>
                                        <input type="hidden" name="id">
                                        <input type="file" name="file" accept="application/pdf" class="form-control">
                                        <br>
                                        <small class="text-red">* Type File Harus Berformat .pdf / Maksimal 6 mb</small>
                                        <br>

                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-success btn-upload" name="val"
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

<div id="qr2" style="display: none;"></div>
@section('extended_js')
<script src="{{ asset('js/qrcode.js') }}"></script>
<script type="text/javascript">

      let alertShown = false; // Variabel untuk melacak apakah alert sudah ditampilkan
      let alertShown2 = false; // Variabel untuk melacak apakah alert sudah ditampilkan

        var t = $('#data-table').DataTable({
            "scrollX": true,      // Aktifkan scroll horizontal
            "scrollY": false,
            "pageLength": 5,
            "lengthMenu": [
                [5, 10, 25, 50, 100],
                [5, 10, 25, 50, 100]
            ],
            "processing": true,
            "serverSide": true,
            "autoWidth": false,
            "ajax": {
                "url": "{!! route('usulanDatagrid') !!}?is_mantra=0&is_all=0&sts={{ base64_decode(app('request')->sts) }}&tahun={{ app('request')->tahun }}",
                "type": "POST"
            },
            "columnDefs": [{
                    width: 20,
                    targets: 0
                },
                {
                    width: 80,
                    targets: 1
                },
                {
                    width: 150,
                    targets: 2
                },
                {
                    width: 200,
                    targets: 3
                },
                {
                    width: 250,
                    targets: 4
                },
                {
                    width: 40,
                    targets: 5
                },
                {
                    width: 70,
                    targets: 6
                },

                {
                    width: 120,
                    targets: 7
                },
                {
                    width: 100,
                    targets: 8
                },
                {
                    width: 120,
                    targets: 9
                },
                // { width: 70, targets: 10 },  
                // { width: 100, targets: 11 },
            ],
            // "order": [[ 1, 'asc' ]],
            // "lengthMenu": [[10, 25, 50, -1], [5,10, 25, 50, 100]],
            "columns": [{
                    "data": null,
                    "class": "number",
                    orderable: false,
                    searchable: false
                },
                {
                    "data": "menu",
                    "class": "center",
                    orderable: false,
                    searchable: false
                },
                {
                    "data": "nama_penerima",
                    name: "data_penerima.penerima_nama",
                    orderable: false,
                },
                {
                    "data": "isu_nama",
                    name: "reff_isu.isu_nama"
                },
                {
                    "data": "kamus_nama",
                    name: "kamus_nama"
                },
                {
                    "data": "usulan_volume"
                },
                // { "data": "usulan_qty"  },
                {
                    "data": "nominal",
                    name: "data_usulan.subtotal"
                },
                {
                    "data": "status",
                    searchable: false,
                    orderable: false
                },
                {
                    "data": "file",
                    searchable: false,
                    orderable: false
                },
                {
                    "data": "catatan",
                    searchable: false,
                    orderable: false
                },
            ]
        });



        t.on('draw.dt', function() {
            var PageInfo = $('#data-table').DataTable().page.info();
            t.column(0, {
                page: 'current'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1 + PageInfo.start;
            });
        });


        function peringatan() {
            swal('Maaf !', 'Tahapan Input usulan sudah selesai', 'warning');
        }

        @if ($data['is_inputusulan'])
        
            $('.btn-add').click(function(){
            $('.loading').show();
            $('.main-layer').hide();
            $.post("{!! route('formUsulandesa') !!}").done(function(data){
            if(data.status == 'success'){
            $('.loading').hide();
            $('.other-page').html(data.content).fadeIn();
            } else {
            $('.main-layer').show();
            }
            });
            });
        
        @endif

        function uploadfile(id) {
            $('input[name=id]').val(id);
        }






        function deleted(rowIndex) {
            var rowData = rowIndex;
            swal({
                    title: "Apa anda yakin menghapus Data ini?",
                    text: "Data akan dihapus dari sistem dan tidak dapat dikembalikan!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Saya yakin!",
                    cancelButtonText: "Batal!",
                    closeOnConfirm: true
                },
                function() {
                    $.post("{!! route('deleteUsulan') !!}", {
                        id: rowData
                    }).done(function(data) {
                        if (data.status == 'success') {
                            location.reload();
                            $('.main-layer').show();
                            $('.loading').hide();
                            swal(data.title, data.message, data.type);
                        } else if (data.status == 'error') {
                            location.reload();
                            swal(data.title, data.message, data.type);
                        }
                    });
                }
            );
        }


        function updated(rowIndex) {
            var rowData = rowIndex;
            $('.loading').show();
            $('.main-layer').hide();
            $.post("{!! route('formEditdesa') !!}", {
                id: rowData
            }).done(function(data) {
                if (data.status == 'success') {
                    $('.loading').hide();
                    $('.other-page').html(data.content).fadeIn();
                } else {
                    $('.main-layer').show();
                }
            });
        }


        $('.btn-upload').click(function(e) {
            e.preventDefault();
            $('.btn-upload').html('Please wait...').attr('disabled', true);
            var data = new FormData($('.form-save')[0]);
            $.ajax({
                url: "{!! route('fileusulansave') !!}",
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
                    swal('Waduh !', 'Terjadi Kesalahan, Silahkan Ulangi Kembali!', 'error');
                }
            }).fail(function() {
                swal("MAAF !", "Terjadi Kesalahan, Silahkan Ulangi Kembali !!", "warning");
                $('.btn-upload').html('Simpan <i class="fa fa-save fs-14 m-l-5"></i>').removeAttr(
                    'disabled');
                // location.reload();
            });
        });

        function cetak(rowIndex) {
            var qrDiv = document.getElementById('qr2')
            var qrCode = new QRCode(
                qrDiv,
                {
                    text: '{{url('/').'/view?v='.base64_encode(date('dmYhis'))}}',
                    width: 150,
                    height: 150,
                    onSuccess: (value) => {
                        // console.log('value',value);
                    }
                }
            );
            var src = qrDiv.children[0].toDataURL("image/png");

            var rowData = rowIndex;
            $.ajax({
                    url: "{{route('genqr')}}",
                    type: 'POST',
                    data: {id:rowData,usulan_qr:src},
                }).done(function(data) {
                    window.open('{{route("cetakpdf")}}?f='+btoa(rowData));
                });
        }
    </script>

@stop
