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

           
          <div class="card mt-2 mb-2">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <label>&nbsp;</label>
                        <select id="sts" class="form-control">
                          <option @if(app('request')->sts==base64_encode(100)) selected @endif value="{{base64_encode(100)}}">Semua Usulan ({{$data['jml_total']}})</option>
                          <option @if(app('request')->sts==base64_encode(1)) selected @endif value="{{base64_encode(1)}}">Menunggu Konfirmasi ({{$data['jml_pending']}})</option>
                          <option @if(app('request')->sts==base64_encode(3)) selected @endif value="{{base64_encode(3)}}">Sudah Dikonfirmasi ({{$data['jml_diterima']}})</option>
                          <option @if(app('request')->sts==base64_encode(4)) selected @endif value="{{base64_encode(4)}}">Catatan ({{$data['jml_catatan']}})</option>
                          <option @if(app('request')->sts==base64_encode(10)) selected @endif value="{{base64_encode(10)}}">Tolak ({{$data['jml_tolak']}})</option>
                        </select>
                    </div>
                   
                    <div class="col-md-4">
                            <label class="mt-1"> &nbsp;</label>
                            <a href="{{route('laporan')}}?sts={{app('request')->sts}}" class="btn btn-sm btn-success" ><i class="fa fa-file-excel"></i> Export</a>
                          </div>
                </div>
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
                      <table style="min-height: 200px;" class="table table-striped b-t b-light table-bordered table-condensed" id="datagrid"></table>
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
  $("#sts").on('change',function(e){
            window.location = "{{ route('lapusulan')}}?sts="+$(this).val();
    });
    var datagrid = $("#datagrid").datagrid({
      url                   : "{!!route('usulanPerOpdDatagrid')!!}?sts={{base64_decode($_GET['sts'])}}",
      primaryField          : 'usulan_id',
      rowNumber             : true,
      rowCheck              : false,
      searchInputElement    : '#search',
      searchFieldElement    : '#search-option',
      pagingElement         : '#paging',
      optionPagingElement   : '#option',
      pageInfoElement       : '#info',
      
      columns               : [
        // {field: 'menu', title: 'Aksi', sortable: false, width: 250, align: 'center', search: false,
        //   rowStyler: function(rowData, rowIndex) {
        //     return menu(rowData, rowIndex);
        //   }
        // },
        {field: 'nama_penerima', title: 'Penerima', sortable: false, width: 300,  align: 'center', search: false}, 
        {field: 'isu_nama', title: 'Isu', editable: false, width: 300, sortable: true,  align: 'left', search: true},
        {field: 'kamus_nama', title: 'Usulan', editable: false, sortable: true, width: 300,  align: 'left', search: true},
        {field: 'usulan_volume', title: 'Volume', editable: false, sortable: true,  align: 'left', search: true},
        {field: 'rp', title: 'Total', sortable: false, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return rp(rowData, rowIndex);
          }
        },
         {field: 'nama', title: 'Pengusul', editable: false, sortable: true,  align: 'left', search: true},
        {field: 'status', title: 'Status Approve', sortable: false, width: 100, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return status(rowData, rowIndex);
          }
        },
        {field: 'catatan', title: 'Catatan', editable: false, sortable: true,  align: 'left', search: true},
      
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
          menu += '<a onclick="lihat('+rowIndex+')" class="btn btn-secondary btn-sm btn-rounded btn-ket mr-2" href="javascript:void(0);"><i class="fa fa-eye"></i> Lihat</a>';
        return menu;
    }
   
   
    function status(rowData, rowIndex) {
      var tag = '';

      if(rowData.usulan_status==3){
        tag += '<span class="badge badge-warning"><i class="fa fa-spinner"></i> OPD</span>';
      }else if(rowData.usulan_status==5){
        tag += '<span class="badge badge-success"><i class="fa fa-check"></i> OPD</span>';
      }else if(rowData.usulan_status==6){
        tag += '<span class="badge badge-warning">Catatan OPD</span>';
      }

      if(rowData.usulan_status==1){
        tag += '<span class="badge badge-warning"><i class="fa fa-spinner"></i> Bidang</span>';
      }else if(rowData.usulan_status==3 ||rowData.usulan_status==5 || rowData.usulan_status==6){
        tag += '<span class="badge badge-success"><i class="fa fa-check"></i> Bidang</span>';
      }else if(rowData.usulan_status==4){
        tag += '<span class="badge badge-warning">Catatan Bidang</span>';
      }

      if(rowData.usulan_status==0){
        tag += '<span class="badge badge-warning"><i class="fa fa-spinner"></i> Verifikasi</span>';
      }
      if(rowData.usulan_status==1||rowData.usulan_status== 3 || rowData.usulan_status==4 ||rowData.usulan_status==5 || rowData.usulan_status==6){
        tag += '<span class="badge badge-success"><i class="fa fa-check"></i> Kecamatan</span>';
      }
      if(rowData.usulan_status==2){
        tag += '<span class="badge badge-warning">Catatan Kecamatan</span>';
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
