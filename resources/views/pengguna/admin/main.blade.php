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
                <button type="button" class="btn btn-sm btn-rounded btn-primary btn-add">
                  <i class="fa fa-plus"></i> &nbsp Tambah {{ $data['title'] }}
                </button>
              </div>

              <div class="col-md-8 col-sm-12 col-xs-12 main-layer panelSearch m-b-10">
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

              <div class="col-md-12 p-0" style="overflow:scroll;">
                  <div class="table-responsive">
                      <table style="min-height: 200px;" class="table table-striped b-t b-light" id="datagrid"></table>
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
      url                   : "{!! route('UserAdminDatagrid') !!}",
      primaryField          : 'id',
      rowNumber             : true,
      rowCheck              : false,
      searchInputElement    : '#search',
      searchFieldElement    : '#search-option',
      pagingElement         : '#paging',
      optionPagingElement   : '#option',
      pageInfoElement       : '#info',
      columns               : [ 
        {field: 'nama', title: 'Nama', editable: false, sortable: true, width: 100, align: 'left', search: true},
        {field: 'username', title: 'Username', editable: false, sortable: true, width: 100, align: 'left', search: true},
       {field: 'status', title: 'Status', sortable: false, width: 150, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return status(rowData, rowIndex);
          }
        },
         {field: 'menu', title: 'Menu', sortable: false, width: 250, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return menu(rowData, rowIndex);
          }
        }
      ]
    });

    $(document).ready(function() {
      datagrid.run();
        
    });

    $('.btn-add').click(function(){
      $('.loading').show();
      $('.main-layer').hide();
      $.post("{!! route('formUserAdmin') !!}").done(function(data){
        if(data.status == 'success'){
          $('.loading').hide();
          $('.other-page').html(data.content).fadeIn();
        } else {
          $('.main-layer').show();
        }
      });
    });

    function menu(rowData, rowIndex) {
      var menu='';
      if(rowData.id!={!!Auth::user()->id!!}){
        if(rowData.is_banned==0){
          menu +='<a onclick="nonActive('+rowIndex+')" class="btn btn-danger btn-sm btn-rounded btn-ket mr-2" href="javascript:void(0);">X Nonaktifkan</a>';
        }else{ 
          menu +='<a onclick="active('+rowIndex+')" class="btn btn-success btn-sm btn-rounded btn-ket mr-2" href="javascript:void(0);"><i class="fa fa-check"></i> Aktifkan</a>';
        }
        menu +='<a onclick="reset('+rowIndex+')" class="btn btn-secondary btn-sm btn-rounded btn-ket mr-2" href="javascript:void(0);"><i class="fa fa-undo"></i> Reset</a>';

      }
         menu += '<a onclick="detail('+rowIndex+')" class="btn btn-primary btn-sm btn-rounded btn-ket mr-2" href="javascript:void(0);"><i class="fa fa-eye"></i> Detail</a>'+
            '<a onclick="updated('+rowIndex+')" class="btn btn-warning btn-sm btn-rounded btn-ket mr-2" href="javascript:void(0);"><i class="fa fa-edit"></i> Edit</a>';
        return menu;
    }
   
   
    function status(rowData, rowIndex) {
      var menu='';
        if(rowData.is_banned==0){
        menu ='<span class="badge badge-success"><i class="fa fa-check"></i></span>';
        }else{
          menu ='<span class="badge badge-warning">X</span>';
       
        }
         return menu;
    }


    function detail(rowIndex){
        var rowData = datagrid.getRowData(rowIndex);
        $('.loading').show();
        $('.main-layer').hide();
        $.post("{!! route('detailUserAdmin') !!}",{id:rowData.id}).done(function(data){
            if(data.status == 'success'){
                $('.loading').hide();
                $('.other-page').html(data.content).fadeIn();
            } else {
                $('.main-layer').show();
            }
        });
    }

    function updated(rowIndex){
        var rowData = datagrid.getRowData(rowIndex);
        $('.loading').show();
        $('.main-layer').hide();
        $.post("{!! route('formUserAdmin') !!}",{id:rowData.id}).done(function(data){
            if(data.status == 'success'){
                $('.loading').hide();
                $('.other-page').html(data.content).fadeIn();
            } else {
                $('.main-layer').show();
            }
        });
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
                $.post("{!! route('deleteUserAdmin') !!}", {id:rowData.id}).done(function(data){
                    if(data.status == 'success'){
                        datagrid.reload();
                        $('.main-layer').show();
                        $('.loading').hide();
                        swal(data.title, data.message, data.type);
                    }else if(data.status == 'error'){
                        datagrid.reload();
                        swal(data.title, data.message, data.type);
                    }
                });
            }
        );
    }

    function nonActive(rowIndex) {
      var rowData = datagrid.getRowData(rowIndex);
      swal(
        {
          title: "Nonaktifkan akun ini?",
          text: "Akun ini akan di Nonaktifkan dan tidak dapat masuk ke dalam sistem!",
          type: "warning",
          showCancelButton: true,
          confirmButtonColor: "#DD6B55",
          confirmButtonText: "Saya yakin!",
          cancelButtonText: "Batal!",
          closeOnConfirm: false
        },
        function(){
          $.post("{!! route('nonActiveUserAdmin') !!}", {id:rowData.id}).done(function(data){
            if(data.status == 'success'){
              datagrid.reload();
              swal("Berhasil !", "Akun berhasil di Nonaktifkan", "success");
            }
          });
        }
      );
    }


    function active(rowIndex) {
      var rowData = datagrid.getRowData(rowIndex);
      swal(
        {
          title: "Aktifkan akun ini?",
          text: "Akun ini akan di Aktifkan dan dapat masuk ke dalam sistem!",
          type: "warning",
          showCancelButton: true,
          confirmButtonColor: "#DD6B55",
          confirmButtonText: "Saya yakin!",
          cancelButtonText: "Batal!",
          closeOnConfirm: false
        },
        function(){
          $.post("{!! route('activeUserAdmin') !!}", {id:rowData.id}).done(function(data){
            if(data.status == 'success'){
              datagrid.reload();
              swal("Berhasil!", "Akun berhasil di Aktifkan", "success");
            }
          });
        }
      );
    }

    function reset(rowIndex) {
      var rowData = datagrid.getRowData(rowIndex);
      swal(
        {
          title: "Reset Password akun ini?",
          text: "Password Akun ini akan di Reset menjadi 'pass' !",
          type: "warning",
          showCancelButton: true,
          confirmButtonColor: "#DD6B55",
          confirmButtonText: "Saya yakin!",
          cancelButtonText: "Batal!",
          closeOnConfirm: false
        },
        function(){
          $.post("{!! route('resetPass') !!}", {id:rowData.id}).done(function(data){
            if(data.status == 'success'){
              datagrid.reload();
              swal("Berhasil!", "Akun berhasil di Reset", "success");
            }
          });
        }
      );
    }
  </script>
@stop
