@extends('component.layout')
@section('extended_css')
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
            background-color: rgba(134, 122, 122, 0.956);
            -webkit-transition: .4s;
            transition: .4s;
        }

        input:checked+.slider {
            background-color: #0b86d3;
        }

        input:focus+.slider {
            box-shadow: 0 0 1px #0b86d3;
        }

        input:checked+.slider:before {
            -webkit-transform: translateX(26px);
            -ms-transform: translateX(26px);
            transform: translateX(26px);
        }

        /* Rounded sliders */
        .slider.round {
            border-radius: 20px;
            background-color: rgb(248, 213, 35);
        }

        .slider.round:before {
            border-radius: 50%;
        }

    </style>
    <link rel="stylesheet" href="{{ asset('css/pivot.css') }}" />
@endsection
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
                <div class="col-md-2">

                    @if (app('request')->pivot)
                        <div class="row mt-1 ml-1">
                            <label for="" class="mt-2">Pivot &nbsp; </label>
                            <label class="switch">
                                <input value="0" name="" class="swit1" type="checkbox">
                                <span class="slider round"></span>
                            </label>
                            <label for="" class="mt-2 ml-2"> &nbsp; Table</label>
                        </div>
                    @else
                        <div class="row mt-1 ml-1">
                            <label for="" class="mt-2">Pivot &nbsp; </label>
                            <label class="switch">
                                <input value="1" name="" class="swit2" type="checkbox" checked>
                                <span class="slider round"></span>
                            </label>
                            <label for="" class="mt-2 ml-2"> &nbsp; Table</label>
                        </div>
                    @endif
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
                <div class=" main-layer">



                    <?php
          $disabled ='';
          $disabledsk ='';
          $disabledkec ='';
          
          if (Auth::getUser()->level_user==6) {
            $disabled ='disabled';
            if(app('request')->kec!=Auth::getUser()->kecamatan_id || app('request')->des!=Auth::getUser()->desa_id ){
            ?>
                    <script>
                        swal('Peringatan', 'Anda tidak boleh mengakses user selain anda', 'error');
                        setTimeout(() => {
                            window.location.href = '{{ url('/') }}';
                        }, 3000);
                    </script>
                    <?php
          }
          }
          if (Auth::getUser()->level_user==5) {
            $disabledkec ='disabled';
            if(app('request')->kec!=Auth::getUser()->kecamatan_id ){
            ?>
                    <script>
                        swal('Peringatan', 'Anda tidak boleh mengakses user selain anda', 'error');
                        setTimeout(() => {
                            window.location.href = '{{ url('/') }}';
                        }, 3000);
                    </script>
                    <?php
          }
          }
          if (Auth::getUser()->level_user==4) {
            $disabledsk ='disabled';
            if(app('request')->sk!=Auth::getUser()->skpd_id ){
            ?>
                    <script>
                        swal('Peringatan', 'Anda tidak boleh mengakses user selain anda', 'error');
                        setTimeout(() => {
                            window.location.href = '{{ url('/') }}';
                        }, 3000);
                    </script>
                    <?php
          }
          }
           ?>
                    <div class="card mt-2 mb-2">
                        <div class="card-body">
                            <form action="{{ route('lappenerimaop') }}" method="get" class="form-filter">
                                <input type="hidden" name="pivot" value="{{ app('request')->pivot }}">
                                <div class="row">
                                    <div class="col-md-12">
                                        <b> Filter </b>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="">Tahun</label>
                                        <select name="tahun" id="" class="form-control select-filter">
                                            @for ($tahun = 2019; $tahun < date('Y') + 4; $tahun++)
                                                <option value="{{ $tahun }}"
                                                    @if (app('request')->tahun == $tahun) selected @endif>{{ $tahun }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="">Kecamatan</label>
                                        <select name="kec" id="" class="form-control select-filter">
                                            <option value="" {{ $disabled }}{{ $disabledkec }}>::Semua::</option>
                                            @foreach ($kecamatan as $kec)
                                                <option value="{{ $kec->id }}"
                                                    @if (app('request')->kec == $kec->id) selected @else {{ $disabled }}{{ $disabledkec }} @endif>
                                                    {{ $kec->kecamatan_nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="">Desa</label>
                                        <select name="des" id="" class="form-control select-filter">
                                            <option value="" {{ $disabled }}>::Semua::</option>
                                            @foreach ($desa as $des)
                                                <option value="{{ $des->id }}"
                                                    @if (app('request')->des == $des->id) selected @else {{ $disabled }} @endif>
                                                    {{ $des->desa_nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="">Bidang</label>
                                        <select name="bid" id="" class="form-control select-filter">
                                            <option value="">::Semua::</option>
                                            @foreach ($bidang as $bid)
                                                <option value="{{ $bid->id }}"
                                                    @if (app('request')->bid == $bid->id) selected @endif>
                                                    {{ $bid->bidang_nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="">Perangkat Daerah</label>
                                        <select name="sk" id="" class="form-control select-filter">
                                            <option value="" {{ $disabledsk }}>::Semua::</option>
                                            @foreach ($skpd as $sk)
                                                <option value="{{ $sk->id }}"
                                                    @if (app('request')->sk == $sk->id) selected @else {{ $disabledsk }} @endif>
                                                    {{ $sk->skpd_nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Status</label>
                                        <select id="sts" name="sts" class="form-control select-filter">
                                            <option @if (app('request')->sts == '') selected @endif value="">Semua Usulan
                                            </option>
                                            <option @if (app('request')->sts == base64_encode(1)) selected @endif
                                                value="{{ base64_encode(1) }}">Menunggu Konfirmasi</option>
                                            <option @if (app('request')->sts == base64_encode(3)) selected @endif
                                                value="{{ base64_encode(3) }}">Sudah Dikonfirmasi </option>
                                            <option @if (app('request')->sts == base64_encode(4)) selected @endif
                                                value="{{ base64_encode(4) }}">Catatan</option>
                                            <option @if (app('request')->sts == base64_encode(10)) selected @endif
                                                value="{{ base64_encode(10) }}">Tolak </option>
                                        </select>
                                    </div>
                                    @if (app('request')->sts || app('request')->kec || app('request')->des || app('request')->bid || app('request')->sk)
                                        <div class="col-md-2">
                                            <label class="mt-1"> &nbsp;</label>
                                            <a href="?sts=&kec=&des=&bid=&sk=" class="btn btn-sm btn-warning btn-block"><i
                                                    class="fa fa-undo"></i> Reset</a>
                                        </div>
                                    @endif
                                    <div class="col-md-2">
                                        <label class="mt-1"> &nbsp;</label>
                                        <a href="{{ route('exportpenerimaPerOp') }}?tahun={{ app('request')->tahun }}&sts={{ base64_decode($_GET['sts']) }}&kec={{ $_GET['kec'] }}&des={{ $_GET['des'] }}&bid={{ $_GET['bid'] }}&sk={{ $_GET['sk'] }}"
                                            class="btn btn-sm btn-success"><i class="fa fa-file-excel"></i> Export</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    @if (!app('request')->pivot)
                        <div class="panel">
                            <div class="panel-content panel-main">
                                <div class="row">
                                    <div class="col-md-4 col-sm-4 col-xs-12 form-inline main-layer p-l-10 m-b-10">
                                        <br class="mt-2">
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
                                            <table style="min-height: 200px;"
                                                class="table table-striped b-t b-light table-bordered table-condensed"
                                                id="datagrid"></table>
                                        </div>
                                        <footer class="panel-footer">
                                            <div class="row">
                                                <div class="col-sm-1 hidden-xs">
                                                    <select
                                                        class="input-sm form-control input-s-sm inline v-middle option-page"
                                                        id="option"></select>
                                                </div>
                                                <div class="col-sm-3 text-center">
                                                    <small class=" inline m-t-sm m-b-sm"> </small>
                                                </div>
                                                <div class="col-sm-3 text-center">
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
                    @else
                        <div class="panel" style="overflow: auto; ">
                            <div class="panel panel-content" id="output"></div>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-12 other-page"></div>
            <div class="col-12 modal-dialog"></div>
        </div>
    </section>
@stop

@section('extended_js')
    <script src="{{ asset('js/pivot.js') }}"></script>
    <script>
        $('.swit2').on('change', function() {
            window.location.href =
                '?tahun={{ app('request')->tahun }}&sts={{ base64_decode($_GET['sts']) }}&kec={{ $_GET['kec'] }}&des={{ $_GET['des'] }}&bid={{ $_GET['bid'] }}&sk={{ $_GET['sk'] }}&pivot=1';
        });
        $('.swit1').on('change', function() {
            window.location.href =
                '?tahun={{ app('request')->tahun }}&sts={{ base64_decode($_GET['sts']) }}&kec={{ $_GET['kec'] }}&des={{ $_GET['des'] }}&bid={{ $_GET['bid'] }}&sk={{ $_GET['sk'] }}&pivot=0';
        });
        $('.select-filter').on('change', function() {
            $('.form-filter').submit();
        });
    </script>
    @if (app('request')->pivot)
        <script stype="text/javascript">
            $(function() {
                var derivers = $.pivotUtilities.derivers;
                $("#output").html('<center>Loading...</center>');
                $.getJSON(
                    "{!! route('usulanPerpenerimaPivot') !!}?tahun={{ app('request')->tahun }}&sts={{ base64_decode($_GET['sts']) }}&kec={{ $_GET['kec'] }}&des={{ $_GET['des'] }}&bid={{ $_GET['bid'] }}&sk={{ $_GET['sk'] }}",
                    function(mps) {
                        $("#output").pivotUI(mps, {
                            rows: ["kecamatan_nama", "desa_nama"],
                            cols: ["usulan_status"],
                            aggregatorName: "Integer Sum",
                            vals: ["penerima_rab"],
                            rendererName: "Heatmap"
                        });
                    });
            });
        </script>
    @else
        <script type="text/javascript">
            $('.select-filter').on('change', function() {
                $('.form-filter').submit();
            })

            var datagrid = $("#datagrid").datagrid({
                url: "{!! route('usulanPerpenerimaDatagrid') !!}?tahun={{ app('request')->tahun }}&sts={{ base64_decode($_GET['sts']) }}&kec={{ $_GET['kec'] }}&des={{ $_GET['des'] }}&bid={{ $_GET['bid'] }}&sk={{ $_GET['sk'] }}",
                primaryField: 'usulan_id',
                rowNumber: true,
                rowCheck: false,
                searchInputElement: '#search',
                searchFieldElement: '#search-option',
                pagingElement: '#paging',
                optionPagingElement: '#option',
                pageInfoElement: '#info',

                columns: [
                    // {field: 'menu', title: 'Aksi', sortable: false, width: 250, align: 'center', search: false,
                    //   rowStyler: function(rowData, rowIndex) {
                    //     return menu(rowData, rowIndex);
                    //   }
                    // },
                    {
                        field: 'penerima_nik',
                        title: 'NIK',
                        sortable: false,
                        width: 300,
                        align: 'center',
                        search: false
                    },
                    {
                        field: 'penerima_nama',
                        title: 'Nama',
                        sortable: false,
                        width: 300,
                        align: 'left',
                        search: false
                    },
                    {
                        field: 'penerima_lokasi',
                        title: 'Alamat',
                        sortable: false,
                        width: 300,
                        align: 'left',
                        search: false
                    },
                    {
                        field: 'isu_nama',
                        title: 'Isu',
                        editable: false,
                        width: 300,
                        sortable: true,
                        align: 'left',
                        search: true
                    },
                    {
                        field: 'kamus_nama',
                        title: 'Usulan',
                        editable: false,
                        sortable: true,
                        width: 300,
                        align: 'left',
                        search: true
                    },
                    // {field: 'penerima_volume', title: 'Volume', editable: false, sortable: true,  align: 'left', search: true},
                    {
                        field: 'vol',
                        title: 'Volume',
                        sortable: false,
                        align: 'center',
                        search: false,
                        rowStyler: function(rowData, rowIndex) {
                            return vol(rowData, rowIndex);
                        }
                    },
                    {
                        field: 'rp',
                        title: 'Usulan (Rp)',
                        sortable: false,
                        align: 'center',
                        search: false,
                        rowStyler: function(rowData, rowIndex) {
                            return rp(rowData, rowIndex);
                        }
                    },
                    {
                        field: 'srp',
                        title: 'Sub Total',
                        sortable: false,
                        align: 'center',
                        search: false,
                        rowStyler: function(rowData, rowIndex) {
                            return srp(rowData, rowIndex);
                        }
                    },
                    {
                        field: 'desa_nama',
                        title: 'Desa',
                        editable: false,
                        sortable: true,
                        align: 'left',
                        search: true
                    },
                    {
                        field: 'kecamatan_nama',
                        title: 'Kecamatan',
                        editable: false,
                        sortable: true,
                        align: 'left',
                        search: true
                    },
                    {
                        field: 'bidang_nama',
                        title: 'Bidang',
                        editable: false,
                        sortable: true,
                        align: 'left',
                        search: true
                    },
                    {
                        field: 'status',
                        title: 'Status Approve',
                        sortable: false,
                        width: 100,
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
                        align: 'left',
                        search: true
                    },
                    {
                        field: 'skpd_nama',
                        title: 'OPD',
                        editable: false,
                        sortable: true,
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
                    ')" class="btn btn-secondary btn-sm btn-rounded btn-ket mr-2" href="javascript:void(0);"><i class="fa fa-eye"></i> Lihat</a>';
                return menu;
            }


            function status(rowData, rowIndex) {
                var tag = '';



                if (rowData.usulan_status == 8) {
                    tag += '<span class="badge badge-danger"><i class="fa fa-times"></i> Kecamatan</span>';
                } else if (rowData.usulan_status == 10) {
                    tag += '<span class="badge badge-danger"><i class="fa fa-times"></i> OPD</span>';
                } else if (rowData.usulan_status == 12) {
                    tag += '<span class="badge badge-danger"> <i class="fa fa-times"></i> Bidang</span>';
                }

                if (rowData.usulan_status == 3) {
                    tag += '<span class="badge badge-warning"><i class="fa fa-spinner"></i> Bidang</span>';
                } else if (rowData.usulan_status == 5) {
                    tag += '<span class="badge badge-success"><i class="fa fa-check"></i> Bidang</span>';
                } else if (rowData.usulan_status == 4) {
                    tag += '<span class="badge badge-warning"> <i class="fa fa-comment-alt"></i> Bidang</span>';
                }

                if (rowData.usulan_status == 1) {
                    tag += '<span class="badge badge-warning"><i class="fa fa-spinner"></i> OPD</span>';
                } else if (rowData.usulan_status == 3 || rowData.usulan_status == 5 || rowData.usulan_status == 6 || rowData
                    .usulan_status == 12) {
                    tag += '<span class="badge badge-success"><i class="fa fa-check"></i> OPD</span>';
                } else if (rowData.usulan_status == 4) {
                    tag += '<span class="badge badge-warning"> <i class="fa fa-comment-alt"></i> OPD</span>';
                }
                if (rowData.usulan_status == 0) {
                    tag += '<span class="badge badge-warning"><i class="fa fa-spinner"></i> Kecamatan</span>';
                }
                if (rowData.usulan_status == 1 || rowData.usulan_status == 3 || rowData.usulan_status == 4 || rowData
                    .usulan_status == 5 || rowData.usulan_status == 6 || rowData.usulan_status == 10 || rowData.usulan_status ==
                    12) {
                    tag += '<span class="badge badge-success"><i class="fa fa-check"></i> Kecamatan</span>';
                }
                if (rowData.usulan_status == 2) {
                    tag += '<span class="badge badge-warning"> <i class="fa fa-comment-alt"></i> Kecamatan</span>';
                }



                return tag;
            }

            function rp(rowData, rowIndex) {
                var format = 'Rp. ' + numberWithdot(rowData.penerima_rab);
                return format;
            }

            function srp(rowData, rowIndex) {
                var volu = (rowData.penerima_volume) ? rowData.penerima_volume : 1;
                var format = 'Rp. ' + numberWithdot(rowData.penerima_rab * volu);
                return format;
            }


            function vol(rowData, rowIndex) {
                var format = (rowData.penerima_volume) ? rowData.penerima_volume : 1;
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
                return (x) ? x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") : 0;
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
        </script>
    @endif
@stop
