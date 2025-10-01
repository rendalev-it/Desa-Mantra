@extends('component.layout')

@section('extended_css')
@stop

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

        <div class="panel main-layer">
          <div class="panel-content panel-main">
            <div class="row">
              <div class="col-md-4 col-sm-4 col-xs-12 form-inline main-layer p-l-10 m-b-10">
                @if(Auth::getUser()->level_user==1)
                <button type="button" class="btn btn-sm btn-rounded btn-primary btn-add">
                  <i class="fa fa-plus"></i> &nbsp {{ $data['title'] }}
                </button>
                @else 
                &nbsp;
                <br>
                @endif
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
                      <table  class="table table-striped b-t b-light" id="datagrid"></table>
                  </div>
                  <footer class="panel-footer">
                      <div class="row">
                          <div class="col-sm-1 hidden-xs">
                              <select class="input-sm form-control input-s-sm inline v-middle option-page" id="option"></select>
                          </div>
                          <div class="col-sm-6 text-center">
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
      <div class="col-12 other-page"></div>
      <div class="col-12 modal-dialog"></div>
    </div>
  </section>
@stop

@section('extended_js')
  <script type="text/javascript">
    var datagrid = $("#datagrid").datagrid({
      @if(Auth::getUser()->level_user==1)
      url                   : "{!!route('kamusDatagrid')!!}",
      @else
      url                   : "{!!route('getkamusDatagrid')!!}",
      @endif
      primaryField          : 'kamus_id',
      rowNumber             : true,
      rowCheck              : false,
      searchInputElement    : '#search',
      searchFieldElement    : '#search-option',
      pagingElement         : '#paging',
      optionPagingElement   : '#option',
      pageInfoElement       : '#info',
						itemsPerPage			: 10,
						itemsPerPageOption 		: [10, 15, 20],
      columns               : [
       //{field: 'bidang_nama', title: 'Bidang', class"d-none", editable: false, sortable: true, width: 100, align: 'left', search: true},
       {field: 'isu_nama', title: 'Isu', editable: false, sortable: true, width: 100, align: 'left', search: true},
       {field: 'kamus_nama', title: 'Nama Kamus', editable: false, sortable: true, width: 100, align: 'left', search: true},
       {field: 'kamus_tahun', title: 'Tahun ', editable: false, sortable: true, width: 100, align: 'left', search: true},
       ,
         {field: 'harga', title: 'Harga', sortable: false, width: 250, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return harga(rowData, rowIndex);
          }
        },
        {field: 'kewenangan', title: '', sortable: false, width: 250, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return kewenangan(rowData, rowIndex);
          }
        },
         {field: 'kamus_satuan', title: 'Satuan', editable: false, sortable: true, width: 100, align: 'left', search: true},
     @if(Auth::getUser()->level_user==1)
     /* {field: 'kamus_batasan_min', title: 'Batas Min', editable: false, sortable: true, width: 100, align: 'left', search: true},
      {field: 'kamus_batasan_max', title: 'Batas Max', editable: false, sortable: true, width: 100, align: 'left', search: true},*/
     @endif
      {field: 'skpd_nama', title: 'OPD', editable: false, sortable: true, width: 100, align: 'left', search: true},
      @if(Auth::getUser()->level_user==1)
        ,
         {field: 'menu', title: 'Menu', sortable: false, width: 250, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return menu(rowData, rowIndex);
          }
        }
      @endif
      ]
    });

    $(document).ready(function() {
      datagrid.run();
    });

    $('.btn-add').click(function(){
      $('.loading').show();
      $('.main-layer').hide();
      $.post("{!!route('formKamus')!!}").done(function(data){
        if(data.status == 'success'){
          $('.loading').hide();
          $('.other-page').html(data.content).fadeIn();
        } else {
          $('.main-layer').show();
        }
      });
    });

    function menu(rowData, rowIndex) {
        var menu = '<a onclick="updated('+rowIndex+')" class="btn btn-warning btn-sm btn-rounded btn-ket mr-2 mt-1" href="javascript:void(0);"><i class="fa fa-edit"></i> Edit</a>';
         menu += '<a onclick="deleted('+rowIndex+')" class="btn btn-danger btn-sm btn-rounded btn-ket mr-2 mt-1" href="javascript:void(0);"><i class="fa fa-trash"></i> Hapus</a>';
        return menu;
    }
   
    function harga(rowData, rowIndex) {
        var format = 'Rp. '+numberWithdot(rowData.kamus_harga);
        return format;
    }
    function kewenangan(rowData, rowIndex) {
        var format = (rowData.bkk)?'<span class="badge badge-info"> Desa</span>':'<span class="badge badge-success"> Kabupaten</span>';
        return format;
    }
   
    function numberWithdot(x) {
        return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
    function wajib(rowData, rowIndex) {
      
      var tag = '';
      if(rowData.is_wajib==0){
        tag = '<span class="badge badge-secondary">Tidak Wajib</span>';
      }else{
        tag = '<span class="badge badge-danger">Wajib</span>';
      }
        return tag;
    }


    function updated(rowIndex){
        var rowData = datagrid.getRowData(rowIndex);
        $('.loading').show();
        $('.main-layer').hide();
        $.post("{!!route('formKamus')!!}",{id:rowData.kamus_id}).done(function(data){
            if(data.status == 'success'){
                $('.loading').hide();
                $('.other-page').html(data.content).fadeIn();
            } else {
                $('.main-layer').show();
            }
        });
    }

  

    function deleted(rowIndex) {
      var rowData = datagrid.getRowData(rowIndex);
      swal(
        {
          title: "Hapus Data ini?",
          text: "Data ini akan di Hapus !",
          type: "warning",
          showCancelButton: true,
          confirmButtonColor: "#DD6B55",
          confirmButtonText: "Saya yakin!",
          cancelButtonText: "Batal!",
          closeOnConfirm: false
        },
        function(){
          $.post("{!! route('deleteKamus') !!}", {id:rowData.kamus_id}).done(function(data){
            if(data.status == 'success'){
              swal("Berhasil !", "Data berhasil di Hapus", "success");
              location.reload();
            }
          });
        }
      );
    }

   
  </script>
@stop
