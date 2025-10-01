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
                <a  class="btn btn-sm btn-rounded btn-primary " href="{{route('cetakmapping')}}" target="_blank">
                  <i class="fa fa-print"></i> &nbsp; Cetak Mapping
                </a>
                @if (Auth::getUser()->level_user==1)
                <button type="button" class="btn btn-sm btn-rounded btn-primary btn-add">
                  <i class="fa fa-plus"></i> &nbsp {{ $data['title'] }}
                </button>
                @else
                <br>
                @endif
              </div>

              <div class="col-md-8 col-sm-8 col-xs-12 main-layer panelSearch m-b-10">
                  <div class="form-inline pos-absolute right-10">
                      {{-- <div class="form-group">
                          <select class="form-control-sm form-control input-s-sm inline v-middle option-search" id="search-option">
                          </select>
                      </div>
                      <div class="form-group">
                          <input type="text" class="form-control-sm form-control" placeholder="Search" id="search">
                      </div> --}}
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
                              <h6 class="text-muted inline m-t-sm m-b-sm" >Total :@if (!empty(number_format($data['total'],0,',','.')))
                                {{number_format($data['total'],0,',','.')}}
                              @endif </h6>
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
      url                   : "{!!route('getmappingdatagrid')!!}",
      primaryField          : 'isu_id',
      rowNumber             : true,
      rowCheck              : false,
      searchInputElement    : '#search',
      searchFieldElement    : '#search-option',
      pagingElement         : '#paging',
      optionPagingElement   : '#option',
      pageInfoElement       : '#info',
      columns               : [
        {field: 'isu_nama', title: 'Desa Mantra', editable: false, sortable: true, width: 100, align: 'left', search: true},
        {field: 'siskeudes', title: 'Siskeudes', editable: false, sortable: true, width: 100, align: 'left', search: true},
        {field: 'anggaran', title: 'Anggaran', editable: false, sortable: true, width: 100, align: 'left', search: true},
      ]
    });

    $(document).ready(function() {
      datagrid.run();
    });

    $('.btn-add').click(function(){
      $('.loading').show();
      $('.main-layer').hide();
      $.post("{!!route('formIsu')!!}").done(function(data){
        if(data.status == 'success'){
          $('.loading').hide();
          $('.other-page').html(data.content).fadeIn();
        } else {
          $('.main-layer').show();
        }
      });
    });

    function menu(rowData, rowIndex) {
        var menu = '<a onclick="updated('+rowIndex+')" class="btn btn-warning btn-sm btn-rounded btn-ket mr-2" href="javascript:void(0);"><i class="fa fa-edit"></i> Edit</a>';
        return menu;
    }
   
    function wajib(rowData, rowIndex) {
      
      var tag = '';
      if(rowData.is_wajib==0 || rowData.is_wajib==null){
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
        $.post("{!!route('formIsu')!!}",{id:rowData.isu_id}).done(function(data){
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
