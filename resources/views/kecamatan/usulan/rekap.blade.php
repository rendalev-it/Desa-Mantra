@extends('component.layout')

@section('content')
<section class="page--header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-3 col-sm-12 col-xs-12">
        <h2 class="page--title h5">{{ $data['title'] }}</h2>
        <ul class="breadcrumb">
          <li class="breadcrumb-item active"><span>{{ $data['smallTitle'] }}</span></li>
        </ul>
      </div>

      <div class="col-md-2 col-sm-12 col-xs-12">
            <select id="tahun" name="tahun"  class="form-control" onchange="window.location.href='?sts={{app('request')->sts}}&dsi={{app('request')->dsi}}&tahun='+$(this).val()">
              @for ($i = 2020; $i < date('Y')+3; $i++)
                  
              <option  value="{{$i}}"  @if(app('request')->tahun ==$i) selected @endif >{{$i}}</option>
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
              <form action="{{route('usulanRekapPerKecamatan')}}" method="get" id="form-filter">
                <input type="hidden" name="sts" value="{{app('request')->sts}}">
                <input type="hidden" name="tahun" value="{{app('request')->tahun}}">
                <div class="row   ">
                <div class="col-md-1 text-center">
                  <span class="label-text col-form-label text-md-left m-b-0 fs-12 p-r-0 p-l-0">Desa <span class='text-red'>*</span></span>
                  
                </div>
                <div class="col-md-8">
                      <select name="dsi" id="desa_id" class="form-control form-control-sm">
                        
                        <option value="{{base64_encode(0)}}">--Pilih Desa--</option>
                        @foreach ($desa as $d )
                        <option value="{{base64_encode($d->id)}}" @if(base64_encode($d->id)==app('request')->dsi) selected @endif>{{$d->desa_nama}}</option>
                            
                        @endforeach
                      </select>
                </div>
                @if (base64_decode(app('request')->dsi)!=0)
                <div class="col-md-2">
                  <a  class="btn btn-sm btn-rounded btn-primary " href="{{route('proposal')}}?id={{app('request')->dsi}}&tahun={{app('request')->tahun}}" target="_blank">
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
  $('#desa_id').on('change',function(){
    $('#form-filter').submit();
  })
    var datagrid = $("#datagrid").datagrid({
      url                   : "{!!route('usulanPerKecamatanDatagrid')!!}?sts={{base64_decode($_GET['sts'])}}&dsi={{app('request')->dsi}}&tahun={{app('request')->tahun}}",
      primaryField          : 'usulan_id',
      rowNumber             : true,
      rowCheck              : false,
      searchInputElement    : '#search',
      searchFieldElement    : '#search-option',
      pagingElement         : '#paging',
      optionPagingElement   : '#option',
      pageInfoElement       : '#info',
      
      columns               : [
        {field: 'menu', title: 'Aksi', sortable: false, width: 250, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return menu(rowData, rowIndex);
          }
        },
        {field: 'ucWords', title: 'Penerima', sortable: false, width: 250, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return ucWords(rowData, rowIndex);
          }
        },
        // {field: 'nama_penerima', title: 'Penerima', sortable: false, width: 250, align: 'center', search: false}, 
        {field: 'isu_nama', title: 'Isu', editable: false, sortable: true, width: 100, align: 'left', search: true},
        {field: 'kamus_nama', title: 'Usulan', editable: false, sortable: true, width: 100, align: 'left', search: true},
        {field: 'usulan_volume', title: 'Volume', editable: false, sortable: true, width: 100, align: 'left', search: true},
        {field: 'rp', title: 'Total', sortable: false, width: 350, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return rp(rowData, rowIndex);
          }
        },
         {field: 'nama', title: 'Pengusul', editable: false, sortable: true, width: 100, align: 'left', search: true},
        {field: 'status', title: 'Status Approve', sortable: false, width: 250, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return status(rowData, rowIndex);
          }
        },
        {field: 'catatan', title: 'Catatan', editable: false, sortable: true, width: 100, align: 'left', search: true},
      
      ],
      
    });

    $(document).ready(function() {
      datagrid.run();
    });

    function peringatan() {
      swal('Maaf !', 'Tahapan Input usulan sudah selesai', 'warning');
    }

  

    function menu(rowData, rowIndex) {
      var menu='';
      menu += '<a onclick="window.open(\'{{route('cetakpdf')}}?f='+btoa(rowData.usulan_id)+'\')" class="btn btn-secondary btn-sm btn-rounded btn-ket mr-2" href="javascript:void(0);"><i class="fa fa-print"></i> Cetak</a>';
         return menu;
    }

function ucWords(rowData, rowIndex) {
  var str = rowData.nama_penerima;
  str = str.toLowerCase().replace(/\b[a-z]/g, function(letter) {
            return letter.toUpperCase();
        });
return str;
}

  

    function status(rowData, rowIndex) {
      var tag = '';
      if(rowData.usulan_status==100){
        tag += '<span class="badge badge-secondary"><i class="fa fa-archive"></i> Draft</span>';
      }
      if(rowData.usulan_status==3){
        tag += '<span class="badge badge-warning"><i class="fa fa-spinner"></i> OPD</span>';
      }else if(rowData.usulan_status==5){
        tag += '<span class="badge badge-success"><i class="fa fa-check"></i> OPD</span>';
      }else if(rowData.usulan_status==6){
        tag += '<span class="badge badge-warning"> <i class="fa fa-comment-alt"></i> OPD</span>';
      }

      if(rowData.usulan_status==1){
        tag += '<span class="badge badge-warning"><i class="fa fa-spinner"></i> Bidang</span>';
      }else if(rowData.usulan_status==3 ||rowData.usulan_status==5 || rowData.usulan_status==6){
        tag += '<span class="badge badge-success"><i class="fa fa-check"></i> Bidang</span>';
      }else if(rowData.usulan_status==4){
        tag += '<span class="badge badge-warning"> <i class="fa fa-comment-alt"></i> Bidang</span>';
      }

      if(rowData.usulan_status==0){
        tag += '<span class="badge badge-warning"><i class="fa fa-spinner"></i> Kecamatan</span>';
      }
      if(rowData.usulan_status==1||rowData.usulan_status== 3 || rowData.usulan_status==4 ||rowData.usulan_status==5 || rowData.usulan_status==6){
        tag += '<span class="badge badge-success"><i class="fa fa-check"></i> Kecamatan</span>';
      }
      if(rowData.usulan_status==2){
        tag += '<span class="badge badge-warning"> <i class="fa fa-comment-alt"></i> Kecamatan</span>';
      }
      
      

        return tag;
    }
   
    function rp(rowData, rowIndex) {
        var format = 'Rp. '+numberWithdot(rowData.subtotal);
        return format;
    }
   
   
    function deleted(rowIndex){
        var rowData = datagrid.getRowData(rowIndex);
        swal(
            {
                title: "Apa anda yakin menghapus Data ini?",
                text: "Data akan dihapus dari sistem dan tidak dapat dikembalikan!",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Saya yakin!",
                cancelButtonText: "Batal!",
                closeOnConfirm: true
            },
            function(){
                $.post("{!! route('deleteUsulan') !!}", {id:rowData.usulan_id}).done(function(data){
                    if(data.status == 'success'){
                        location.reload();
                        $('.main-layer').show();
                        $('.loading').hide();
                        swal(data.title, data.message, data.type);
                    }else if(data.status == 'error'){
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

    function lihat(rowIndex){
        var rowData = datagrid.getRowData(rowIndex);
        $('.loading').show();
        $('.main-layer').hide();
        $.post("{!!route('formUsulanlihatdesa')!!}",{id:rowData.usulan_id}).done(function(data){
            if(data.status == 'success'){
                $('.loading').hide();
                $('.other-page').html(data.content).fadeIn();
            } else {
                $('.main-layer').show();
            }
        });
    }

  

 

   
  </script>
@stop
