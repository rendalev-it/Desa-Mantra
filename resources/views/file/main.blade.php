@extends('component.layout')

@section('extended_css')
@stop

@section('content')
  <section class="page--header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-6">
          @if (Auth::getUser()->level_user==1)
          <h2 class="page--title h5">{{ $data['title'] }}</h2>
          @else 
          
          <h2 class="page--title h5">Download Form</h2>
          @endif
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
                @if (Auth::getUser()->level_user==1)
                  <button type="button" class="btn btn-sm btn-rounded btn-primary btn-add">
                    <i class="fa fa-plus"></i> &nbsp; Tambah File
                  </button>
                @else
                    <br class="mt-4">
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
      url                   : "{!!route('fileDatagrid')!!}",
      primaryField          : 'file_id',
      rowNumber             : true,
      rowCheck              : false,
      searchInputElement    : '#search',
      searchFieldElement    : '#search-option',
      pagingElement         : '#paging',
      optionPagingElement   : '#option',
      pageInfoElement       : '#info',
      columns               : [
        {field: 'nama_file', title: 'Nama File', editable: false, sortable: true, width: 100, align: 'left', search: true},
        @if (Auth::getUser()->level_user==1)
        {field: 'tahun', title: 'Tahun', editable: false, sortable: true, width: 100, align: 'left', search: true},
        @endif
        {field: 'files', title: 'File', sortable: false, width: 250, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return files(rowData, rowIndex);
          }
        },
        @if (Auth::getUser()->level_user==1)
        {field: 'tindakan', title: 'Tindakan', sortable: false, width: 250, align: 'center', search: false,
          rowStyler: function(rowData, rowIndex) {
            return tindakan(rowData, rowIndex);
          }
        }
        @endif
      ]
    });

    $(document).ready(function() {
      datagrid.run();
    });
    @if (Auth::getUser()->level_user==1)
    $('.btn-add').click(function(){
      $('.loading').show();
      $('.main-layer').hide();
      $.post("{!!route('formfile')!!}").done(function(data){
        if(data.status == 'success'){
          $('.loading').hide();
          $('.other-page').html(data.content).fadeIn();
        } else {
          $('.main-layer').show();
        }
      });
    });
   @endif
    
    function files(rowData, rowIndex) {
      var tag='';
        tag = '<a download href="{!!url('/uploads/file') !!}/'+rowData.file+'" class="btn btn-secondary btn-sm btn-rounded btn-ket mr-2" ><i class="fa fa-download"></i> Download</a>';
        return tag;
    }
    
    function tindakan(rowData, rowIndex) {
      var menu='';
        menu = '<a onclick="updated('+rowData.file_id+')" class="btn btn-warning btn-sm btn-rounded btn-ket mr-2" href="javascript:void(0);"><i class="fa fa-edit"></i> Edit</a>';
        menu += '<a onclick="updated('+rowData.file_id+')" class="btn btn-danger btn-sm btn-rounded btn-ket mr-2" href="javascript:void(0);"><i class="fa fa-trash"></i> Hapus</a>';
        return menu;
    }
    
    function numberWithdot(x) {
        return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function updated(id){
        $('.loading').show();
        $('.main-layer').hide();
        $.post("{!!route('formfile')!!}",{id:id}).done(function(data){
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
