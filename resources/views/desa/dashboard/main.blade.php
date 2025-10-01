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
          <h3 class="page--title text-center text-dark">Selamat Datang , {{Auth::getUser()->nama}} Kecamatan <?= App\Models\Kecamatan::where('id',Auth::getUser()->kecamatan_id)->first()->kecamatan_nama?></h3>
        </div>

      </div>
    </div>
  </section>

  <section class="main--content">
   
    <div class="panel main-layer">
      <div class="panel-content panel-main">
        
       <div class="row">
          <div class="col-md-12">
            <form action="{{ route('dashboard', $tahunaktif )}}" method="get" id="form-filter">
              <input type="hidden" name="sts" value="{{app('request')->sts}}">
              <div class="row   ">
              <div class="col-md-1 text-center">
                <span class="label-text col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Tahun </span>
                
              </div>
              <div class="col-md-2">
                <select id="tahun" name="tahun" class="form-control">
                  @for ($tahun = 2019 ; $tahun <= date('Y')+2; $tahun++)
                  <option value="{{$tahun}}" {{(app('request')->tahun==$tahun)? 'selected' : '' }}>{{$tahun}}</option>
                      @endfor
              </select>
              </div>
              </div>
              <hr class="m-t-10 m-b-10">
            </form>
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
           <h4> Resume Usulan Per Tahun</h4>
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
{{-- highchart  --}}
  <script src="https://code.highcharts.com/highcharts.js"></script>
  <script src="https://code.highcharts.com/modules/exporting.js"></script>
  <script src="https://code.highcharts.com/modules/export-data.js"></script>
  <script src="https://code.highcharts.com/modules/accessibility.js"></script>

  <script type="text/javascript">

$('#tahun').chosen();

  $('#tahun').on('change',function(){
    $('#form-filter').submit();
  })

var datagrid = $("#datagrid").datagrid({
      url                   : "{!!route('usulanSemuaDatagrid')!!}",
      primaryField          : 'usulan_id',
      rowNumber             : true,
      rowCheck              : false,
      searchInputElement    : '#search',
      searchFieldElement    : '#search-option',
      pagingElement         : '#paging',
      optionPagingElement   : '#option',
      pageInfoElement       : '#info',
      columns               : [
        {field: 'usulan_tahun', title: 'Tahun', editable: false, sortable: true, width: 100, align: 'left', search: true},
        {field: 'rp', title: 'Total Semua Usulan', sortable: false, width: 350, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return rp(rowData, rowIndex);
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
        }
      ]
    });

    $(document).ready(function() {
      datagrid.run();

var namaUsulan=[];
var paguUsulan=[];
$.ajax({
  url:"{!!route('usulanPerDesaSemuaGraph')!!}?tahun={{app('request')->tahun}}",
  method:'post',
  success:function(res){
    $.each(res.rows,function (index, kolom) {
      namaUsulan.push(kolom.kamus_nama)
      paguUsulan.push({y:kolom.total/1000000,color:"#BBDEFB"})
    })
   
  }
}).done(

function () {
  console.log(paguUsulan);  
      Highcharts.chart('container', {
  chart: {
    type: 'bar',
  
  },
  title: {
    text: 'Progress Usulan Per Usulan'
  },
  subtitle: {
    text: ''
  },
  xAxis: {
    categories: namaUsulan,
    title: {
      text: null
    }
  },
  yAxis: {
    min: 0,
    title: {
      text: 'pagu (juta)',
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
 
  credits: {
    enabled: false
  },
  series: [ {
    name: 'Nilai Usulan',
    data: paguUsulan,
  }]
});
});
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
        var usulan = 'Rp. '+numberWithdot(rowData.total_ditolak);
        return jml+' / '+usulan;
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
