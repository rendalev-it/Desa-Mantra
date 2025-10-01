@extends('component.layout')

@section('content')
    <section class="page--header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-3 col-sm-12 col-xs-12">
                    <h2 class="page--title h5">{{ $data['title'] }}</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item active"><span>{{ $data['smallTitle'] }} </span></li>
                    </ul>
                </div>

                <div class="col-md-2 col-sm-12 col-xs-12">
                    <select id="tahun" name="tahun" class="form-control"
                        onchange="window.location.href='?sts={{ app('request')->sts }}&dsi={{ app('request')->dsi }}&kci={{ app('request')->kci }}&tahun='+$(this).val()">
                        @for ($i = 2020; $i < date('Y') + 3; $i++)
                            <option value="{{ $i }}" @if (app('request')->tahun == $i) selected @endif>
                                {{ $i }}</option>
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
                <div class=" main-layer">

                    <div class="panel">
                        <div class="panel-content panel-main">
                            <form action="{{ route('usulanRekapPerKecamatanop') }}" method="get" id="form-filter">
                                <input type="hidden" name="sts" value="{{ app('request')->sts }}">
                                <input type="hidden" name="tahun" value="{{ app('request')->tahun }}">
                                <div class="row   ">
                                    <div class="col-md-1 text-center">
                                        <span
                                            class="label-text col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Kecamatan
                                        </span>
                                    </div>
                                    <div class="col-md-4">
                                        <select name="kci" id="kecamatan_id" class="form-control form-control-sm">
                                            {{-- @if (app('request')->kci == base64_encode(0)) --}}
                                            <option value="{{ base64_encode(0) }}">--Pilih Kecamatan--</option>
                                            {{-- @endif --}}
                                            @foreach ($kecamatan as $d)
                                                <option value="{{ base64_encode($d->id) }}"
                                                    @if (base64_encode($d->id) == app('request')->kci) selected @endif>
                                                    {{ $d->kecamatan_nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-1 text-center">
                                        <span class="label-text col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Desa
                                        </span>
                                    </div>
                                    <div class="col-md-4">
                                        <select name="dsi" id="desa_id" class="form-control form-control-sm">

                                            <option value="{{ base64_encode(0) }}">--Pilih Desa--</option>
                                            @foreach ($desa as $d)
                                                <option value="{{ base64_encode($d->id) }}"
                                                    @if (base64_encode($d->id) == app('request')->dsi) selected @endif>
                                                    {{ $d->desa_nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @if (base64_decode(app('request')->dsi) != 0)
                                        <div class="col-md-2">
                                            <a class="btn btn-sm btn-rounded btn-primary "
                                                href="{{ route('proposal') }}?id={{ app('request')->dsi }}&tahun={{ app('request')->tahun }}"
                                                target="_blank">
                                                <i class="fa fa-print"></i> &nbsp; Cetak Proposal
                                            </a>
                                        </div>
                                    @endif
                                </div>
                                <hr class="m-t-10 m-b-10">
                            </form>
                        </div>
                    </div>

                    <div class="">
                        <ul class="nav nav-tabs mb-3">
                            <li>
                                <a href="?sts={{ base64_encode(100) }}&dsi={{ app('request')->dsi }}&kci={{ app('request')->kci }}"
                                    class="py-3 px-3  @if ('100' == base64_decode($_GET['sts'])) bg-primary text-light @else bg-light @endif  ">
                                    <i class="fa fa-list"></i> Semua Usulan <span
                                        class="badge badge-secondary">{{ $data['jml_pending'] + $data['jml_diterima'] + $data['jml_catatan'] + $data['jml_tolak'] }}</span>
                                </a>
                            </li>
                            <li>
                                <a href="?sts={{ base64_encode('0') }}&dsi={{ app('request')->dsi }}&kci={{ app('request')->kci }}"
                                    class="py-3 px-3  @if (0 == base64_decode($_GET['sts'])) bg-primary text-light @else bg-light @endif  ">
                                    <i class="fa fa-spinner"></i> Menunggu Konfirmasi <span
                                        class="badge badge-warning">{{ $data['jml_pending'] }}</span>
                                </a>
                            </li>
                            <li>
                                <a href="?sts={{ base64_encode('1') }}&dsi={{ app('request')->dsi }}&kci={{ app('request')->kci }}"
                                    class="py-3 @if (1 == base64_decode($_GET['sts'])) bg-primary text-light  @else bg-light @endif px-3 ">
                                    <i class="fa fa-check"></i> Sudah Dikonfirmasi <span
                                        class="badge badge-success">{{ $data['jml_diterima'] }}</span>
                                </a>
                            </li>
                            <li>
                                <a href="?sts={{ base64_encode('2') }}&dsi={{ app('request')->dsi }}&kci={{ app('request')->kci }}"
                                    class="py-3 @if (2 == base64_decode($_GET['sts'])) bg-primary text-light  @else bg-light @endif px-3 ">
                                    <i class="fa fa-comment-alt"></i> Catatan <span
                                        class="badge badge-danger">{{ $data['jml_catatan'] }}</span>
                                </a>
                            </li>
                            <li>
                                <a href="?sts={{ base64_encode('12') }}&dsi={{ app('request')->dsi }}&kci={{ app('request')->kci }}"
                                    class="py-3 @if (12 == base64_decode($_GET['sts'])) bg-primary text-light  @else bg-light @endif px-3 ">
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

                                    &nbsp;<br>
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
                                        <table class="table table-condensed table-bordered" id="datagrid"></table>
                                    </div>
                                    <footer class="panel-footer">
                                        <div class="row">
                                            <div class="col-sm-1 hidden-xs">
                                                <select class="input-sm form-control input-s-sm inline v-middle option-page"
                                                    id="option"></select>
                                            </div>
                                            <div class="col-sm-3 text-center">
                                                <small class="text-muted inline m-t-sm m-b-sm" id="info"></small>
                                            </div>
                                            <div class="col-sm-3 text-center">
                                                <small class=" inline m-t-sm m-b-sm text-muted"><b>Nilai Usulan <span
                                                            id="nu"></span> : Rp.
                                                        {{ number_format($data['total_usulan'], 0, ',', '.') }}</b>
                                                </small>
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
            </div>
            <div id="form-hapus" class="modal fade" role="dialog">
                <form method="post" action="{{ route('deleteUsulan') }}">
                    {{ csrf_field() }}

                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Catatan</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <div class="row mt-2">
                                    <label>Alasan : </label>
                                    <input type="hidden" name="id" id="id_usulan">
                                    <textarea class="form-control" rows="6" placeholder="Isi Alasan" id="alasan"
                                        name="alasan" required></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">

                                @if (Auth::getuser()->level_user == 2)
                                    <button type="button" class="btn btn-danger" id="dell">Hapus</button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-12 other-page"></div>
            <div class="col-12 modal-dialog"></div>
        </div>
    </section>
@stop

<div id="qr2" style="display: none;"></div>
@section('extended_js')
<script src="{{ asset('js/qrcode.js') }}"></script>
    <?php if(base64_decode(app('request')->dsi)==0){
  ?>
    <script>
        var kec = $("#kecamatan_id option:selected").text();
        $('#nu').html('Kecamatan ' + kec);
    </script>
    <?php
}else{
  ?>
    <script>
        var des = $("#desa_id option:selected").text();
        $('#nu').html('Desa ' + des);
    </script>
    <?php
}
?>
    <script type="text/javascript">
        $('#desa_id').chosen();
        $('#kecamatan_id').chosen();
        $('#desa_id').on('change', function() {
            $('#form-filter').submit();
        })
        $('#kecamatan_id').on('change', function() {
            $('#desa_id').val('{{ base64_encode(0) }}').change();
            $('#form-filter').submit();
        })
        var datagrid = $("#datagrid").datagrid({
            url: "{!! route('usulanPerKecamatanDatagridOp') !!}?sts={{ base64_decode($_GET['sts']) }}&dsi={{ app('request')->dsi }}&tahun={{ app('request')->tahun }}&kci={{ app('request')->kci }}",
            primaryField: 'usulan_id',
            rowNumber: true,
            rowCheck: false,
            searchInputElement: '#search',
            searchFieldElement: '#search-option',
            pagingElement: '#paging',
            optionPagingElement: '#option',
            pageInfoElement: '#info',

            columns: [{
                    field: 'menu',
                    title: 'Aksi',
                    sortable: false,
                    width: 250,
                    align: 'center',
                    search: false,
                    rowStyler: function(rowData, rowIndex) {
                        return menu(rowData, rowIndex);
                    }
                },
                {
                    field: 'ucWords',
                    title: 'Penerima',
                    sortable: false,
                    width: 250,
                    align: 'center',
                    search: false,
                    rowStyler: function(rowData, rowIndex) {
                        return ucWords(rowData, rowIndex);
                    }
                },
                // {field: 'nama_penerima', title: 'Penerima', sortable: false, width: 250, align: 'center', search: false}, 
                {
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
                    title: 'Usulan',
                    editable: false,
                    sortable: true,
                    width: 100,
                    align: 'left',
                    search: true
                },
                {
                    field: 'usulan_volume',
                    title: 'Volume',
                    editable: false,
                    sortable: true,
                    width: 100,
                    align: 'left',
                    search: true
                },
                {
                    field: 'rp',
                    title: 'Total',
                    sortable: false,
                    width: 350,
                    align: 'center',
                    search: false,
                    rowStyler: function(rowData, rowIndex) {
                        return rp(rowData, rowIndex);
                    }
                },
                {
                    field: 'nama',
                    title: 'Pengusul',
                    editable: false,
                    sortable: true,
                    width: 100,
                    align: 'left',
                    search: true
                },
                {
                    field: 'status',
                    title: 'Status Approve',
                    sortable: false,
                    width: 250,
                    align: 'center',
                    search: false,
                    rowStyler: function(rowData, rowIndex) {
                        return status(rowData, rowIndex);
                    }
                },
                {
                    field: 'catatan',
                    title: 'Catatan',
                    editable: false,
                    sortable: true,
                    width: 100,
                    align: 'left',
                    search: true
                },

            ],

        });

        $(document).ready(function() {
            datagrid.run();
        });

        function peringatan() {
            swal('Maaf !', 'Tahapan Input usulan sudah selesai', 'warning');
        }



        function menu(rowData, rowIndex) {
            var menu = '';
            menu += '<a onclick="lihat(' + rowIndex +
                ')" class="btn btn-warning btn-sm btn-rounded btn-ket mr-2 mt-1" href="javascript:void(0);"><i class="fa fa-eye"></i> Lihat</a>';

            menu += '<a onclick="cetak('+rowData.usulan_id+')" class="mt-1 btn btn-secondary btn-sm btn-rounded btn-ket " href="javascript:void(0);"><i class="fa fa-print"></i> Cetak</a>';
            menu += '<a onclick="hapus(' + rowData.usulan_id +
                ')" data-toggle="modal" data-target="#form-hapus" class="btn btn-danger btn-sm btn-rounded btn-ket mt-2" href="javascript:void(0);"><i class="fa fa-trash"></i> Hapus</a>';
            // if (rowData.usulan_file_ba) {
            //     menu +=
            //         '<a  class="mt-2 btn btn-primary btn-sm btn-rounded btn-ket mr-2" target="_blank" href="{{ url('uploads/ba') }}/' +
            //         rowData.usulan_file_ba + '"><i class="fa fa-file"></i> File</a>';
            // }
            return menu;
        }

        function ucWords(rowData, rowIndex) {
            var str = rowData.nama_penerima;
            str = str.toLowerCase().replace(/\b[a-z]/g, function(letter) {
                return letter.toUpperCase();
            });
            return str;
        }

        function hapus(id) {
            $('#id_usulan').val(id);
        }
        $('#dell').on('click', function() {
            $.post("{!! route('deleteUsulan') !!}", {
                id: $('#id_usulan').val(),
                alasan: $('#alasan').val()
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
        })

        function status(rowData, rowIndex) {
            var tag = '';

            if (rowData.usulan_status == 8) {
                tag += '<span class="badge badge-danger"><i class="fa fa-times"></i> Kecamatan</span>';
            }
            if (rowData.usulan_status == 10) {
                tag += '<span class="badge badge-danger"><i class="fa fa-times"></i> OPD</span>';
            }
            if (rowData.usulan_status == 12) {
                tag += '<span class="badge badge-danger"> <i class="fa fa-times"></i> Bidang</span>';
            }

            if (rowData.usulan_status == 3) {
                tag += '<span class="badge badge-warning"><i class="fa fa-spinner"></i> Bidang</span>';
            } else if (rowData.usulan_status == 5) {
                tag += '<span class="badge badge-success"><i class="fa fa-check"></i> Bidang</span>';
            } else if (rowData.usulan_status == 6) {
                tag += '<span class="badge badge-warning"> <i class="fa fa-comment-alt"></i> Bidang</span>';
            }
            if (rowData.usulan_status == 1) {
                tag += '<span class="badge badge-warning"><i class="fa fa-spinner"></i> OPD</span>';
            } else if (rowData.usulan_status == 5 || rowData.usulan_status == 3) {
                tag += '<span class="badge badge-success"><i class="fa fa-check"></i> OPD</span>';
            } else if (rowData.usulan_status == 4) {
                tag += '<span class="badge badge-warning"> <i class="fa fa-comment-alt"></i> OPD</span>';
            }

            if (rowData.usulan_status == 0) {
                tag += '<span class="badge badge-warning"><i class="fa fa-spinner"></i> Kecamatan</span>';
            }
            if (rowData.usulan_status == 1 || rowData.usulan_status == 3 || rowData.usulan_status == 4 || rowData
                .usulan_status == 5 || rowData.usulan_status == 6) {
                tag += '<span class="badge badge-success"><i class="fa fa-check"></i> Kecamatan</span>';
            }
            if (rowData.usulan_status == 2) {
                tag += '<span class="badge badge-warning"> <i class="fa fa-comment-alt"></i> Kecamatan</span>';
            }



            return tag;
        }

        function rp(rowData, rowIndex) {
            var format = 'Rp. ' + numberWithdot(rowData.subtotal);
            return format;
        }


        function deleted(rowIndex) {
            var rowData = datagrid.getRowData(rowIndex);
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
                        id: rowData.usulan_id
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

        function numberWithdot(x) {
            return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function lihat(rowIndex) {
            var rowData = datagrid.getRowData(rowIndex);
            $('.loading').show();
            $('.main-layer').hide();
            $.post("{!! route('formUsulanlihatdesa') !!}", {
                id: rowData.usulan_id
            }).done(function(data) {
                if (data.status == 'success') {
                    $('.loading').hide();
                    $('.other-page').html(data.content).fadeIn();
                } else {
                    $('.main-layer').show();
                }
            });
        }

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
