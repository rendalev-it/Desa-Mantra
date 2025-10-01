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

@section('content')
  <section class="page--header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12">
          <h3 class="page--title text-center text-dark">Selamat Datang , {{Auth::getUser()->nama}} di Sistem Jombang Desa Mantra</h3>
        </div>
      </div>
    </div>
  </section>

  <section class="main--content grafik">
   
    <div class="panel main-layer">
      <div class="panel-content panel-main">
        <div class="row">
          <div class="col-md-12">
           <h4></h4>
           <figure class="highcharts-figure">
            <div id="container"><center>Memuat Data....</center></div>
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
                      <select class="form-control-sm form-control input-s-sm inline v-middle option-search" id="search-option">
                      </select>
                  </div>
                  <div class="form-group">
                      <input type="text" class="form-control-sm form-control" placeholder="Search" id="search">
                  </div>
              </div>
          </div>
          <div class='clearfix'></div>

          <div  class="col-md-12 p-0" style="overflow:scroll;">
              <div class="table-responsive">
                  <table style="min-height: 200px;" class="table table-striped b-t b-light" id="datagrid"></table>
              </div>
              <footer class="panel-footer">
                  <div class="row">
                      <div class="col-sm-1 hidden-xs">
                          <select class="input-sm form-control input-s-sm inline v-middle option-page" id="option"></select>
                      </div>
                      <div class="col-sm-3 text-center">
                          <small class=" inline m-t-sm m-b-sm"></small>
                      </div>
                      <div class="col-sm-3 text-center">
                          <small class="text-muted inline m-t-sm m-b-sm" id="info"></small>
                      </div>
                      <div class="col-sm-5 text-right text-center-xs">
                          <ul class="pagination pagination-sm justify-content-center float-r m-t-0 m-b-0" id="paging"></ul>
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
  var namaDesaDraft = [];
var paguUsulanDraft = [];
var namaDesaMenunggu = [];
var paguUsulanMenunggu = [];

$.ajax({
  url: "{!!route('usulanPerDesaSemuaDatagridChart')!!}",
  method: 'post',
  success: function(res) {
    $.each(res.rows, function(index, kolom) {
      if (kolom.status === 'draft') {
        paguUsulanDraft.push(kolom.total_semua / 1000000);
        namaDesaDraft.push(kolom.desa_nama);
      } else if (kolom.status === 'menunggu konfirmasi') {
        paguUsulanMenunggu.push(kolom.total_semua / 1000000);
        namaDesaMenunggu.push(kolom.desa_nama);
      }
    });
  }
}).done(function() {
  Highcharts.chart('container', {
    chart: {
      type: 'bar'
    },
    title: {
      text: 'Progress Usulan Per Desa'
    },
    subtitle: {
      text: 'Kecamatan {!!ucWords(strtolower($kecamatan))!!}'
    },
    xAxis: {
      categories: namaDesaDraft.concat(namaDesaMenunggu), // Gabungkan kategori dari kedua status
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
      valueSuffix: ' Juta'
    },
    plotOptions: {
      bar: {
        dataLabels: {
          enabled: true
        }
      }
    },
    series: [{
      name: 'Usulan Draft',
      data: paguUsulanDraft,
      color: '#434348' // Warna untuk status draft
    }, {
      name: 'Usulan Menunggu Konfirmasi',
      data: paguUsulanMenunggu,
      color: '#7cb5ec' // Warna untuk status menunggu konfirmasi 
    }],
    credits: {
      enabled: false
    }
  });

  $('.grafik').animateCss('bounceIn');
    datagrid.run();
  });

});



var datagrid = $("#datagrid").datagrid({
      url                   : "{!!route('usulanPerDesaSemuaDatagrid')!!}",
      primaryField          : 'usulan_id',
      rowNumber             : true,
      rowCheck              : false,
      searchInputElement    : '#search',
      searchFieldElement    : '#search-option',
      pagingElement         : '#paging',
      optionPagingElement   : '#option',
      pageInfoElement       : '#info',
      itemsPerPage			: 30,
			itemsPerPageOption 		: [30],
      columns               : [
        {field: 'desa_nama', title: 'Desa', editable: false, sortable: true, width: 100, align: 'left', search: true},
        {field: 'rp', title: 'Total Semua Usulan', sortable: false, width: 350, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return rp(rowData, rowIndex);
          }
        },
        {field: 'sisa', title: 'Sisa Pagu', sortable: false, width: 350, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return sisa(rowData, rowIndex);
          }
        },
        {field: 'rpp', title: 'Usulan Diproses', sortable: false, width: 350, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return rpp(rowData, rowIndex);
          }
        },
        {field: 'rpt', title: 'Usulan Diterima', sortable: false, width: 350, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return rpt(rowData, rowIndex);
          }
        },
        {field: 'rpd', title: 'Usulan Dicatatan', sortable: false, width: 350, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return rpd(rowData, rowIndex);
          }
        },
        {field: 'rpf', title: 'Usulan Ditolak', sortable: false, width: 350, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return rpf(rowData, rowIndex);
          }
        }
      ]
    });


    function rp(rowData, rowIndex) {
      var jml = (rowData.jml_semua)?rowData.jml_semua:0;
        var usulan = 'Rp. '+numberWithdot(rowData.total_semua);
        return jml+' / '+usulan;
    }
   
   
    function rpp(rowData, rowIndex) {
      var jml = (rowData.jml_pending)?rowData.jml_pending:0;
        var usulan = 'Rp. '+numberWithdot(rowData.total_pending);
        return jml+' / '+usulan;
    }
   
    function rpt(rowData, rowIndex) {
      var jml = (rowData.jml_verif)?rowData.jml_verif:0;
        var usulan = 'Rp. '+numberWithdot(rowData.total_verif);
        return jml+' / '+usulan;
    }
   
    function rpd(rowData, rowIndex) {
      var jml = (rowData.jml_catatan)?rowData.jml_catatan:0;
        var usulan = 'Rp. '+numberWithdot(rowData.total_catatan);
        return jml+' / '+usulan;
    }
    function rpf(rowData, rowIndex) {
      var jml = (rowData.jml_tolak)?rowData.jml_tolak:0;
        var usulan = 'Rp. '+numberWithdot(rowData.total_ditolak);
        return jml+' / '+usulan;
    }
   
    function sisa(rowData, rowIndex) {
        var usulan = 'Rp. '+numberWithdot(rowData.sisa_pagu);
        return usulan;
    }
   

    function numberWithdot(x) {
      if(x){
        return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
      }else{
        return 0;
      }
    }
  </script>

@stop
