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

          <div class="panel">
            <div class="panel-content panel-main">
              <form action="{{route('usulankurang200')}}" method="get" id="form-filter">
                <input type="hidden" name="sts" value="{{app('request')->sts}}">
                <div class="row   ">
                <div class="col-md-1 text-center">
                  <span class="label-text col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Kecamatan </span>  
                </div>
                <div class="col-md-4">
                      <select name="kci" id="kecamatan_id" class="form-control form-control-sm">
                        @if(app('request')->kci==base64_encode(0))
                        <option value="{{base64_encode(0)}}">--Pilih Kecamatan--</option>
                        @endif
                        @foreach ($kecamatan as $d )
                        <option value="{{base64_encode($d->id)}}" @if(base64_encode($d->id)==app('request')->kci) selected @endif>{{$d->kecamatan_nama}}</option>
                            
                        @endforeach
                      </select>
                </div>
                <div class="col-md-2 col-sm-12 col-xs-12">
                      <select id="tahun" name="tahun"  class="form-control" >
                        @for ($i = 2020; $i < date('Y')+3; $i++)
                            
                        <option  value="{{$i}}"  @if(app('request')->tahun ==$i) selected @endif >{{$i}}</option>
                        @endfor
                      </select>
              </div>
                <div class="col-md-1 text-center" style="display: none;">
                  <span class="label-text col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Desa </span>  
                </div>
                <div class="col-md-4" style="display: none;">
                      <select name="dsi" id="desa_id" class="form-control form-control-sm">
                        
                        <option value="{{base64_encode(0)}}">--Pilih Desa--</option>
                        @foreach ($desa as $d )
                        <option value="{{base64_encode($d->id)}}" @if(base64_encode($d->id)==app('request')->dsi) selected @endif>{{$d->desa_nama}}</option>
                            
                        @endforeach
                      </select>
                </div>
                @if (base64_decode(app('request')->dsi)!=0)
                <div class="col-md-2">
                  <a  class="btn btn-sm btn-rounded btn-primary " href="{{route('proposal')}}?id={{base64_decode(app('request')->dsi)}}" target="_blank">
                    <i class="fa fa-print"></i> &nbsp; Cetak Proposal
                  </a>
                </div>
                @endif
                </div>
                <hr class="m-t-10 m-b-10">
              </form>
            </div>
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
                      <table  class="table table-condensed table-bordered" id="datagrid"></table>
                  </div>
                  <footer class="panel-footer">
                      <div class="row">
                          <div class="col-sm-1 hidden-xs">
                              <select class="input-sm form-control input-s-sm inline v-middle option-page" id="option"></select>
                          </div>
                          <div class="col-sm-3 text-center">
                              <small class=" inline m-t-sm m-b-sm"> </small>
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
      </div>
      </div>
      <div class="col-12 other-page"></div>
      <div class="col-12 modal-dialog"></div>
    </div>
  </section>
@stop

@section('extended_js')
  <script type="text/javascript">
  $('#desa_id').chosen();
  $('#kecamatan_id').chosen();
  $('#desa_id').on('change',function(){
    $('#form-filter').submit();
  })
  $('#tahun').on('change',function(){
    $('#form-filter').submit();
  })
  $('#kecamatan_id').on('change',function(){
    $('#desa_id').val('{{base64_encode(0)}}').change();
    $('#form-filter').submit();
  })
  var datagrid = $("#datagrid").datagrid({
      url                   : "{!!route('usulanPerBidangDatagridoperator')!!}?kci={{app('request')->kci}}&tahun={{app('request')->tahun}}",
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
        {field: 'jml_semua', title: 'jumlah Usulan', sortable: false, width: 350, align: 'center', search: false
        },
        {field: 'pgu', title: 'Pagu', sortable: false, width: 350, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return pgu(rowData, rowIndex);
          }
        },
        {field: 'rp', title: 'Total Semua Usulan', sortable: false, width: 350, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return rp(rowData, rowIndex);
          }
        },
        {field: 'sisa', title: 'Kurang', sortable: false, width: 350, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return sisa(rowData, rowIndex);
          }
        }
      ]
    });


    function rp(rowData, rowIndex) {
        var usulan = 'Rp. '+numberWithdot(rowData.total_semua);
        return usulan;
    }
    function pgu(rowData, rowIndex) {
        var usulan = 'Rp. '+numberWithdot(rowData.pagu);
        return usulan;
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
   
    function sisa(rowData, rowIndex) {
        var usulan = '<span style="color:red;">Rp. '+numberWithdot(rowData.sisa_pagu)+'</span>';
        return usulan;
    }
   

    function numberWithdot(x) {
      if(x){
        return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
      }else{
        return 0;
      }
    }
    $(document).ready(function() {
      datagrid.run();
    });

    function peringatan() {
      swal('Maaf !', 'Tahapan Input usulan sudah selesai', 'warning');
    }

  

    function menu(rowData, rowIndex) {
      var menu='';
      menu += '<a onclick="window.open(\'{{route('cetakpdf')}}?f='+btoa(rowData.usulan_id)+'\')" class="btn btn-secondary btn-sm btn-rounded btn-ket " href="javascript:void(0);"><i class="fa fa-print"></i> Cetak</a>';
      menu += '&nbsp;<a onclick="deleted('+rowIndex+')" class="btn btn-danger btn-sm btn-rounded btn-ket mt-2" href="javascript:void(0);"><i class="fa fa-trash"></i> Hapus</a>';
         
         return menu;
    }

function ucWords(rowData, rowIndex) {
  var str = rowData.nama_penerima;
  str = str.toLowerCase().replace(/\b[a-z]/g, function(letter) {
            return letter.toUpperCase();
        });
return str;
}

  

   
  </script>
@stop
