@extends('component.layout')

@section('extended_css')
    <link rel="stylesheet" href="{!! url('/') !!}/assets/css/morris.min.css">
    <link rel="stylesheet" href="{!! url('/') !!}/assets/css/select2.min.css">
    <link rel="stylesheet" href="{!! url('/') !!}/assets/css/jquery-jvectormap.min.css">
    <link rel="stylesheet" href="{!! url('/') !!}/assets/css/weather-icons.min.css">
    <link rel="stylesheet" href="{!! url('/') !!}/assets/css/dropzone.min.css">
    <link rel="stylesheet" href="{!! url('/') !!}/assets/css/ion.rangeSlider.min.css">
    <link rel="stylesheet" href="{!! url('/') !!}/assets/css/ion.rangeSlider.skinFlat.min.css">
    <link rel="stylesheet" href="{!! url('/') !!}/assets/css/datatables.min.css">
    <link rel="stylesheet" href="{!! url('/') !!}/assets/css/fullcalendar.min.css">

@stop
<?php
$tahunaktif = App\Models\TahunAktif::where('is_aktif', 1)->first()->tahun;
?>
@section('content')
    <section class="page--header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <h3 class="page--title text-center text-dark">Selamat Datang , {{ Auth::getUser()->nama }} di Sistem
                        Desa Mantra</h3>
                </div>
            </div>
        </div>
    </section>

    <section class="main--content grafik">

        <div class="panel main-layer">
            <div class="panel-content panel-main">
                <div class="row">
                    <div class="col-md-12">
                        <form action="{{ route('dashboard', $tahunaktif) }}" method="get" id="form-filter">
                            <input type="hidden" name="sts" value="{{ app('request')->sts }}">
                            <div class="row   ">
                                <div class="col-md-1 text-center">
                                    <span class="label-text col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Tahun
                                    </span>

                                </div>
                                <div class="col-md-2">
                                    <select id="tahun" name="tahun" class="form-control">
                                        @for ($tahun = 2019; $tahun <= date('Y') + 2; $tahun++)

                                            <option value="{{ $tahun }}"
                                                {{ app('request')->tahun == $tahun ? 'selected' : '' }}>
                                                {{ $tahun }}
                                            </option>

                                        @endfor
                                    </select>
                                </div>
                                <div class="col-md-1 text-center">
                                    <span class="label-text col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Kecamatan
                                    </span>

                                </div>
                                <div class="col-md-3">
                                    <select name="dsi" id="desa_id" class="form-control form-control-sm">

                                        <option value="{{ base64_encode(0) }}">::Pilih Kecamatan::</option>
                                        <option @if (app('request')->dsi == 'semua') selected @endif value="semua">Semua Kecamatan</option>
                                        @foreach ($kecamatan as $d)
                                            <option value="{{ base64_encode($d->id) }}" @if (base64_encode($d->id) == app('request')->dsi) selected @endif>
                                                {{ $d->kecamatan_nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-1 text-center">
                                    <span class="label-text col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Status
                                    </span>

                                </div>
                                <div class="col-md-3">
                                    <select name="status" id="status" class="form-control form-control-sm">
                                        <option value="INPUT" @if (app('request')->status == 'INPUT') selected @endif>INPUT</option>
                                        <option value="VERIFIKASI" @if (app('request')->status == 'VERIFIKASI') selected @endif>VERIFIKASI</option>
                                    </select>
                                </div>

                            </div>
                            <hr class="m-t-10 m-b-10">
                        </form>
                        <h4></h4>
                        <figure class="highcharts-figure">
                            <div id="container">
                                <center>Memuat Data....</center>
                            </div>
                        </figure>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="main--content">

        <div class="panel main-layer">
            <div class="panel-content panel-main">
                <div class="row">
                    <div class="col-md-4 col-sm-4 col-xs-12 form-inline main-layer p-l-10 m-b-10">
                        <h4></h4>
                    </div>

                    <div class="col-md-8 col-sm-8 col-xs-12 main-layer panelSearch m-b-10">
                        <div class="form-inline pos-absolute right-10" style="display: none;">
                            <div class="form-group">
                                <select class="form-control-sm form-control input-s-sm inline v-middle option-search"
                                    id="search-option">
                                </select>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control-sm form-control" placeholder="Search" id="search">
                            </div>
                        </div>
                    </div>
                    <div class='clearfix'></div>

                    <div class="col-md-12 p-0" style="overflow:scroll;">
                        <div class="table-responsive">
                            <table style="min-height: 200px;" class="table table-striped b-t b-light" id="datagrid"></table>
                        </div>
                        <footer class="panel-footer">
                            <div class="row">
                                <div class="col-sm-1 hidden-xs">
                                    <select class="input-sm form-control input-s-sm inline v-middle option-page"
                                        id="option"></select>
                                </div>
                                <div class="col-sm-3 text-center">
                                    <small class=" inline m-t-sm m-b-sm"></small>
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
    </section>



@stop

@section('extended_js')
    <script src="{!! url('/') !!}/assets/js/morris.min.js"></script>
    <script src="{!! url('/') !!}/assets/js/select2.min.js"></script>
    <script src="{!! url('/') !!}/assets/js/jquery-jvectormap.min.js"></script>
    <script src="{!! url('/') !!}/assets/js/jquery-jvectormap-world-mill.min.js"></script>

    <script src="{!! url('/') !!}/assets/js/jquery.validate.min.js"></script>
    <script src="{!! url('/') !!}/assets/js/jquery.steps.min.js"></script>
    <script src="{!! url('/') !!}/assets/js/dropzone.min.js"></script>
    <script src="{!! url('/') !!}/assets/js/ion.rangeSlider.min.js"></script>
    <script src="{!! url('/') !!}/assets/js/datatables.min.js"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>

    <script type="text/javascript">
        $(document).ready(function() {

            var nama_kecamatan = $("#desa_id option:selected").text();

            $('#tahun').chosen();
            $('#desa_id').on('change', function() {
                $('#form-filter').submit();
            })
            $('#tahun').on('change', function() {
                $('#form-filter').submit();
            })
            $('#status').on('change', function() {
                $('#form-filter').submit();
            })

            // Array untuk Label X-Axis
            var categories = [];
            // Array untuk Series Data
            var seriesUsulan = [];
            var seriesTotalPagu = [];

            @if (app('request')->dsi != 'semua')
                $.ajax({
                    url: "{!! route('usulanPerDesaSemuaDatagridChart') !!}?dsi={{ app('request')->dsi }}&tahun={{ app('request')->tahun }}",
                    method: 'post',
                    success: function(res) {
                        $.each(res.rows, function(index, kolom) {
                        if(kolom.status=="draft"){
                            var nilaiUsulan = 0;
                            var warnaBar = "";

                            @if (app('request')->status == 'INPUT')
                                nilaiUsulan = kolom.total_semua;
                                warnaBar = "#" + (kolom.total_semua / 8000).toString(16);
                            @elseif (app('request')->status == 'VERIFIKASI')
                                nilaiUsulan = kolom.total_verif;
                                warnaBar = "#" + (kolom.total_semua / 8000).toString(16);
                            @endif

                            // Ambil Total Pagu Langsung
                            var totalPagu = kolom.pagu ? kolom.pagu : 0;

                            // Push Data Total Pagu (Background)
                            seriesTotalPagu.push({
                                y: totalPagu / 1000000,
                                color: 'rgba(158, 158, 158, 0.3)', // Abu-abu transparan
                                dataLabels: {
                                    enabled: true,
                                    align: 'right', 
                                }
                            });

                            // Push Data Usulan (Foreground)
                            seriesUsulan.push({
                                y: nilaiUsulan / 1000000,
                                color: warnaBar
                            });

                            categories.push(kolom.desa_nama);
                        }
                        })
                    
                    }
                }).done(function() {
                    console.log(categories);
                    renderChart(categories, seriesUsulan, seriesTotalPagu, 'PROGRESS {{ app("request")->status }} USULAN KECAMATAN ' + nama_kecamatan);
                    $('.grafik').animateCss('fadeIn');
                    datagrid.run();
                })
            @else
                $.ajax({
                    url: "{!! route('usulanPerKecSemuaDatagrid') !!}?dsi=semua&tahun={{ app('request')->tahun }}",
                    method: 'post',
                    success: function(res) {
                        $.each(res.rows, function(index, kolom) {
                            var nilaiUsulan = 0;
                            
                            @if (app('request')->status == 'INPUT')
                                nilaiUsulan = kolom.total_semua;
                            @elseif (app('request')->status == 'VERIFIKASI')
                                nilaiUsulan = kolom.total_verif;
                            @endif

                            var totalPagu = kolom.pagu ? kolom.pagu : 0;

                            seriesTotalPagu.push({
                                y: totalPagu / 1000000,
                                color: 'rgba(158, 158, 158, 0.3)',
                                dataLabels: {
                                    enabled: true,
                                    align: 'right',
                                }
                            });

                            seriesUsulan.push({
                                y: nilaiUsulan / 1000000,
                                color: '#A52A2A'
                            });

                            categories.push(kolom.kecamatan_nama);
                        })

                    }
                }).done(function() {
                    renderChart(categories, seriesUsulan, seriesTotalPagu, 'PROGRESS {{ app("request")->status }} USULAN SEMUA KECAMATAN');
                    $('.grafik').animateCss('fadeIn');
                    datagrid.run();
                })
            @endif

            // Fungsi Render Chart
            function renderChart(kategori, dataUsulan, dataTotalPagu, judul) {
                Highcharts.chart('container', {
                    chart: {
                        type: 'bar'
                    },
                    title: {
                        text: judul
                    },
                    subtitle: {
                        text: ''
                    },
                    xAxis: {
                        categories: kategori,
                        labels: {
                            style: {
                                fontSize: '8px',
                                color: 'black'
                            }
                        },
                        title: {
                            text: null
                        }
                    },
                    yAxis: {
                        min: 0,
                        title: {
                            text: 'Pagu (Juta)',
                            align: 'high'
                        },
                        labels: {
                            overflow: 'justify'
                        }
                    },
                    tooltip: {
                        valueSuffix: ' Juta',
                        shared: true
                    },
                    plotOptions: {
                        series: {
                            grouping: false, // PENTING: Membuat bar menumpuk (overlap) bukan stack ke samping
                            shadow: false,
                            borderWidth: 0,
                            dataLabels: {
                                enabled: true,
                                format: '{point.y:.2f}'
                            }
                        }
                    },
                    credits: {
                        enabled: false
                    },
                    series: [{
                        name: 'Total Pagu',
                        data: dataTotalPagu,
                        pointPadding: 0, // Agar bar total pagu lebih lebar/penuh
                        pointPlacement: 0
                    }, {
                        name: 'Nilai Usulan',
                        data: dataUsulan,
                        pointPadding: 0.1, // Agar bar usulan sedikit lebih kecil (opsional, untuk efek visual)
                        pointPlacement: 0
                    }]
                });
            }

        });

        @if (app('request')->dsi != 'semua')

            var datagrid = $("#datagrid").datagrid({
                url: "{!! route('usulanPerDesaSemuaDatagrid') !!}?dsi={{ app('request')->dsi }}&tahun={{ app('request')->tahun }}",
                primaryField: 'usulan_id',
                rowNumber: true,
                rowCheck: false,
                searchInputElement: '#search',
                searchFieldElement: '#search-option',
                pagingElement: '#paging',
                optionPagingElement: '#option',
                pageInfoElement: '#info',
                itemsPerPage: 30,
                itemsPerPageOption: [30],
                columns: [{
                        field: 'desa_nama',
                        title: 'Desa',
                        editable: false,
                        sortable: true,
                        width: 100,
                        align: 'left',
                        search: true
                    },
                    {
                        field: 'rp',
                        title: 'Total Semua Usulan',
                        sortable: false,
                        width: 350,
                        align: 'center',
                        search: false,
                        rowStyler: function(rowData, rowIndex) {
                            return rp(rowData, rowIndex);
                        }
                    },
                    {
                        field: 'sisa',
                        title: 'Sisa Pagu',
                        sortable: false,
                        width: 350,
                        align: 'center',
                        search: false,
                        rowStyler: function(rowData, rowIndex) {
                            return sisa(rowData, rowIndex);
                        }
                    },
                    {
                        field: 'rpp',
                        title: 'Usulan Diproses',
                        sortable: false,
                        width: 350,
                        align: 'center',
                        search: false,
                        rowStyler: function(rowData, rowIndex) {
                            return rpp(rowData, rowIndex);
                        }
                    },
                    {
                        field: 'rpt',
                        title: 'Usulan Diterima',
                        sortable: false,
                        width: 350,
                        align: 'center',
                        search: false,
                        rowStyler: function(rowData, rowIndex) {
                            return rpt(rowData, rowIndex);
                        }
                    },
                    {
                        field: 'rpd',
                        title: 'Usulan Dicatatan',
                        sortable: false,
                        width: 350,
                        align: 'center',
                        search: false,
                        rowStyler: function(rowData, rowIndex) {
                            return rpd(rowData, rowIndex);
                        }
                    },
                    {
                        field: 'rpf',
                        title: 'Usulan Ditolak',
                        sortable: false,
                        width: 350,
                        align: 'center',
                        search: false,
                        rowStyler: function(rowData, rowIndex) {
                            return rpf(rowData, rowIndex);
                        }
                    }
                ]
            });

        @else
            var datagrid = $("#datagrid").datagrid({
                url: "{!! route('usulanPerKecSemuaDatagrid') !!}?tahun={{ app('request')->tahun }}",
                primaryField: 'usulan_id',
                rowNumber: true,
                rowCheck: false,
                searchInputElement: '#search',
                searchFieldElement: '#search-option',
                pagingElement: '#paging',
                optionPagingElement: '#option',
                pageInfoElement: '#info',
                itemsPerPage: 30,
                itemsPerPageOption: [30],
                columns: [{
                        field: 'kecamatan_nama',
                        title: 'Kecamatan',
                        editable: false,
                        sortable: true,
                        width: 100,
                        align: 'left',
                        search: true
                    },
                    {
                        field: 'rp',
                        title: 'Total Semua Usulan',
                        sortable: false,
                        width: 350,
                        align: 'center',
                        search: false,
                        rowStyler: function(rowData, rowIndex) {
                            return rp(rowData, rowIndex);
                        }
                    },
                    {
                        field: 'sisa',
                        title: 'Sisa Pagu',
                        sortable: false,
                        width: 350,
                        align: 'center',
                        search: false,
                        rowStyler: function(rowData, rowIndex) {
                            return sisa(rowData, rowIndex);
                        }
                    },
                    {
                        field: 'rpp',
                        title: 'Usulan Diproses',
                        sortable: false,
                        width: 350,
                        align: 'center',
                        search: false,
                        rowStyler: function(rowData, rowIndex) {
                            return rpp(rowData, rowIndex);
                        }
                    },
                    {
                        field: 'rpt',
                        title: 'Usulan Diterima',
                        sortable: false,
                        width: 350,
                        align: 'center',
                        search: false,
                        rowStyler: function(rowData, rowIndex) {
                            return rpt(rowData, rowIndex);
                        }
                    },
                    {
                        field: 'rpd',
                        title: 'Usulan Dicatatan',
                        sortable: false,
                        width: 350,
                        align: 'center',
                        search: false,
                        rowStyler: function(rowData, rowIndex) {
                            return rpd(rowData, rowIndex);
                        }
                    },
                    {
                        field: 'rpf',
                        title: 'Usulan Ditolak',
                        sortable: false,
                        width: 350,
                        align: 'center',
                        search: false,
                        rowStyler: function(rowData, rowIndex) {
                            return rpf(rowData, rowIndex);
                        }
                    }
                ]
            });

        @endif

        function rp(rowData, rowIndex) {
            var jml = (rowData.jml_semua) ? rowData.jml_semua : 0;
            if (rowData.total_semua < rowData.pagu) {
                var usulan = '<span style="color:red;">Rp. ' + numberWithdot(rowData.total_semua) + '</span>';
            } else {
                var usulan = 'Rp. ' + numberWithdot(rowData.total_semua);
            }
            return jml + ' / ' + usulan;
        }


        function rpp(rowData, rowIndex) {
            var jml = (rowData.jml_pending) ? rowData.jml_pending : 0;
            var usulan = 'Rp. ' + numberWithdot(rowData.total_pending);
            return jml + ' / ' + usulan;
        }

        function rpt(rowData, rowIndex) {
            var jml = (rowData.jml_verif) ? rowData.jml_verif : 0;
            var usulan = 'Rp. ' + numberWithdot(rowData.total_verif);
            return jml + ' / ' + usulan;
        }

        function rpd(rowData, rowIndex) {
            var jml = (rowData.jml_catatan) ? rowData.jml_catatan : 0;
            var usulan = 'Rp. ' + numberWithdot(rowData.total_catatan);
            return jml + ' / ' + usulan;
        }

        function rpf(rowData, rowIndex) {
            var jml = (rowData.jml_ditolak) ? rowData.jml_ditolak : 0;
            var usulan = 'Rp. ' + numberWithdot(rowData.total_ditolak);
            return jml + ' / ' + usulan;
        }

        function sisa(rowData, rowIndex) {
            var usulan = 'Rp. ' + numberWithdot(rowData.sisa_pagu);
            return usulan;
        }


        function numberWithdot(x) {
            if (x) {
                return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            } else {
                return 0;
            }
        }
    </script>
@stop
