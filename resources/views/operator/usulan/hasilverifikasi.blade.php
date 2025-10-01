@extends('component.layout')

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
                            <form action="{{ route('hasilverifikasi') }}" method="get" class="form-filter">
                                <div class="row">
                                    <div class="col-md-12">
                                        <b> Filter </b>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="">Tahun</label>
                                        <select name="tahun" id="" class="form-control select-filter">
                                            @for ($tahun = 2019; $tahun < date('Y') + 4; $tahun++)
                                                <option value="{{ $tahun }}"
                                                    @if (app('request')->tahun == $tahun) selected @endif>
                                                    {{ $tahun }}</option>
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
                                                value="{{ base64_encode(1) }}">Menunggu
                                                Konfirmasi</option>
                                            <option @if (app('request')->sts == base64_encode(3)) selected @endif
                                                value="{{ base64_encode(3) }}">Sudah
                                                Dikonfirmasi </option>
                                            <option @if (app('request')->sts == base64_encode(4)) selected @endif
                                                value="{{ base64_encode(4) }}">Catatan
                                            </option>
                                            <option @if (app('request')->sts == base64_encode(10)) selected @endif
                                                value="{{ base64_encode(10) }}">Tolak
                                            </option>
                                        </select>
                                    </div>
                                    @if (app('request')->sts || app('request')->kec || app('request')->des || app('request')->bid || app('request')->sk)
                                        <div class="col-md-2">
                                            <label class="mt-1"> &nbsp;</label>
                                            <a href="?tahun={{ app('request')->tahun }}&sts=&kec=&des=&bid=&sk="
                                                class="btn btn-sm btn-warning btn-block"><i class="fa fa-undo"></i>
                                                Reset</a>
                                        </div>
                                    @endif
                                    <div class="col-md-2">
                                        <label class="mt-1"> &nbsp;</label>
                                        <a href="{{ route('exporthasilverifikasi') }}?tahun={{ app('request')->tahun }}&sts={{ base64_decode($_GET['sts']) }}&kec={{ $_GET['kec'] }}&des={{ $_GET['des'] }}&bid={{ $_GET['bid'] }}&sk={{ $_GET['sk'] }}"
                                            class="btn btn-sm btn-success"><i class="fa fa-file-excel"></i> Export</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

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

                                <div class="col-md-12 p-0 mt-1" style="overflow:scroll;">
                                    <div class="table-responsive">
                                        <table class="display table table-hover table-condensed" id="datagrid"></table>
                                    </div>

                                </div>
                                <footer class="panel-footer" style="width: 100%;">
                                    <div class="row">
                                        <div class="col-sm-1 hidden-xs">
                                            <select class="input-sm form-control input-s-sm inline v-middle option-page"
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
                                <div class='clearfix'></div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 other-page"></div>
            <div class="col-12 modal-dialog"></div>
        </div>
    </section>
@stop

@section('extended_js')
    <script type="text/javascript">
        $('.select-filter').on('change', function() {
            $('.form-filter').submit();
        })

        var datagrid = $("#datagrid").datagrid({
            url: "{!! route('hasilverifikasiDatagrid') !!}?tahun={{ app('request')->tahun }}&sts={{ base64_decode($_GET['sts']) }}&kec={{ $_GET['kec'] }}&des={{ $_GET['des'] }}&bid={{ $_GET['bid'] }}&sk={{ $_GET['sk'] }}",
            primaryField: 'data_usulan.usulan_id',
            rowNumber: true,
            rowCheck: false,
            itemsPerPage: 2,
            itemsPerPageOption: [2, 5, 10, 20],
            searchInputElement: '#search',
            searchFieldElement: '#search-option',
            pagingElement: '#paging',
            optionPagingElement: '#option',
            pageInfoElement: '#info',
            itemsPerPage: 10,
            columns: [{
                    field: 'isu_nama',
                    title: 'Isu',
                    sortable: false,
                    width: 300,
                    align: 'left',
                    search: true,
                },
                {
                    field: 'kamus_nama',
                    title: 'Kamus',
                    sortable: false,
                    width: 300,
                    align: 'left',
                    search: true
                },
                {
                    field: 'kecamatan_nama',
                    title: 'Kecamatan',
                    editable: false,
                    width: 150,
                    sortable: false,
                    align: 'left',
                    search: true
                },
                {
                    field: 'desa_nama',
                    title: 'Desa',
                    editable: false,
                    width: 150,
                    sortable: false,
                    align: 'left',
                    search: true
                },
                {
                    field: 'vol',
                    title: 'Vol.',
                    editable: false,
                    sortable: false,
                    width: 80,
                    align: 'left',
                    search: false
                },
                {
                    field: 'rab',
                    title: 'RAB',
                    editable: false,
                    sortable: false,
                    width: 200,
                    align: 'left',
                    search: false
                },
                {
                    field: 'skpd_nama',
                    title: 'OPD',
                    editable: false,
                    sortable: false,
                    width: 200,
                    align: 'left',
                    search: true
                }
            ],
            rowDetail: {
                formatter: function(rowData, rowIndex) {
                    return row_detail(rowData, rowIndex);
                },
                onExpandRow: function(rowData, rowIndex) {
                    var datagrid_detail = $("#datagrid-" + rowIndex).datagrid({
                        url: '{{ route('getdetailpenerima') }}?usulan_id=' + rowData.usulan_id,
                        queryParams: {
                            penerima_id: rowData.penerima_id
                        },
                        primaryField: 'penerima_id',
                        rowNumber: true,
                        itemsPerPage: 2,
                        itemsPerPageOption: [2, 5, 10, 20],
                        pagingElement: '#pagination-' + rowIndex,
                        optionPagingElement: '#option-' + rowIndex,
                        pageInfoElement: '#info-' + rowIndex,
                        columns: [{
                                field: 'Status',
                                title: 'Status',
                                editable: false,
                                sortable: false,
                                width: 250,
                                align: 'center',
                                search: false,
                                rowStyler: function(rowData, rowIndex) {
                                    return Status(rowData, rowIndex);
                                }
                            },
                            {
                                field: 'penerima_nama',
                                title: 'Nama Penerima',
                                editable: false,
                                sortable: false,
                                width: 250,
                                align: 'center',
                                search: false
                            },
                            {
                                field: 'penerima_volume',
                                title: 'Vol',
                                editable: false,
                                sortable: false,
                                width: 250,
                                align: 'center',
                                search: false
                            },
                            {
                                field: 'penerima_rab',
                                title: 'Rab',
                                editable: false,
                                sortable: false,
                                width: 250,
                                align: 'center',
                                search: false
                            },
                            {
                                field: 'penerima_lokasi',
                                title: 'Lokasi',
                                editable: false,
                                sortable: false,
                                width: 250,
                                align: 'center',
                                search: false
                            },

                        ]
                    });

                    datagrid_detail.run();
                }
            }
        });

        $(document).ready(function() {
            datagrid.run();
        });


        function isunama(rowData, rowIndex) {
            return '<a href="javacript:void(0)" style="color:blue;"><u>' + rowData.isu_nama + '</u></a>';
        }

        function peringatan() {
            swal('Maaf !', 'Tahapan Input usulan sudah selesai', 'warning');
        }



        function menu(rowData, rowIndex) {
            var menu = '';
            menu += '<a onclick="lihat(' + rowIndex +
                ')" class="btn btn-secondary btn-sm btn-rounded btn-ket mr-2" href="javascript:void(0);"><i class="fa fa-eye"></i> Lihat</a>';
            return menu;
        }



        function Status(rowData, rowIndex) {
            var tag = '';



            if (rowData.usulan_status == 8) {
                tag = '<span class="badge badge-danger"><i class="fa fa-times"></i> Kecamatan</span>';
            } else if (rowData.usulan_status == 10) {
                tag = '<span class="badge badge-danger"><i class="fa fa-times"></i> OPD</span>';
            } else if (rowData.usulan_status == 12) {
                tag = '<span class="badge badge-danger"> <i class="fa fa-times"></i> Bidang</span>';
            } else if (rowData.usulan_status == 1) {
                tag = '<span class="badge badge-success"><i class="fa fa-check"></i> Kecamatan</span>';
            } else if (rowData.usulan_status == 3) {
                tag = '<span class="badge badge-success"> <i class="fa fa-check"></i> OPD</span>';
            } else if (rowData.usulan_status == 5) {
                tag = '<span class="badge badge-success"> <i class="fa fa-check"></i> Bidang</span>';
            } else if (rowData.usulan_status == 2) {
                tag = '<span class="badge badge-warning"> <i class="fa fa-comment"></i> Kecamatan</span>';
            } else if (rowData.usulan_status == 4) {
                tag = '<span class="badge badge-warning"> <i class="fa fa-comment"></i> OPD</span>';
            } else if (rowData.usulan_status == 6) {
                tag = '<span class="badge badge-warning"> <i class="fa fa-comment"></i> Bidang</span>';
            } else if (rowData.usulan_status == 0) {
                tag = '<span class="badge badge-success"> <i class="fa fa-check"></i> OPD</span>';
            }
            return tag;
        }

        function isedit(rowData, rowIndex) {
            var tag = '';
            if (rowData.is_perbarui) {
                tag = '<span class="badge badge-success">Pernah Edit</span>';
            } else {
                tag = '<span class="badge badge-warning">Tidak Pernah Edit</span>';
            }
            return tag;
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
            return (x) ? x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") : '0';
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

        function row_detail(rowData, rowIndex) {
            return "<table class='table table-bordered table-striped' id='datagrid-" + rowIndex + "'></table>" +
                "<div class='row d-none'><div class='col-md-1'>" +
                "<select class='form-control' id='option-" + rowIndex + "'></select>" +
                "</div>" +
                "<div class='col-md-5 text-right'>" +
                "<span id='info-" + rowIndex + "'></span>" +
                "</div>" +
                "<div class='col-md-5'>" +
                "<ul class='pagination pagination-sm no-margin pull-right pagination-main' id='pagination-" + rowIndex +
                "' style='margin-top: 0px;'></ul>" +
                "</div>";
        }
    </script>
@stop
