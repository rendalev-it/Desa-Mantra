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
                            <div class="row">
                                <div class="col-md-4 col-sm-4 col-xs-12 form-inline main-layer p-l-10 m-b-10">
                                    <br>
                                </div>

                                <div class="col-md-8 col-sm-8 col-xs-12 main-layer panelSearch m-b-10 d-none">
                                    <div class="form-inline pos-absolute right-10">
                                        <div class="form-group">
                                            <select
                                                class="form-control-sm form-control input-s-sm inline v-middle option-search"
                                                id="search-option">
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <input type="text" class="form-control-sm form-control" placeholder="Search"
                                                id="search">
                                        </div>
                                    </div>
                                </div>
                                <div class='clearfix'></div>

                                <div class="col-md-12 p-0 mt-1">
                                    <div class="table-responsive">
                                        <table class="table table-condensed table-hover" id="datagrid"></table>
                                    </div>
                                    <footer class="panel-footer">
                                        <div class="row">
                                            <div class="col-sm-1 hidden-xs d-none">
                                                <select class="input-sm form-control input-s-sm inline v-middle option-page"
                                                    id="option"></select>
                                            </div>
                                            {{-- <div class="col-sm-3">
                                                <small class=" inline m-t-sm m-b-sm"> </small>
                                            </div> --}}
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
                </div>
            </div>
            <div class="col-12 other-page"></div>
            <div class="col-12 modal-dialog"></div>
        </div>
    </section>
@stop

@section('extended_js')
    <script>
        var datagrid = $("#datagrid").datagrid({
            url: "{!! route('changelog.datagrid') !!}",
            primaryField: 'id',
            rowNumber: false,
            rowCheck: false,
            searchInputElement: '#search',
            searchFieldElement: '#search-option',
            pagingElement: '#paging',
            optionPagingElement: '#option',
            pageInfoElement: '#info',
            columns: [{
                    field: 'Tag',
                    title: 'Versi',
                    sortable: false,
                    width: 50,
                    align: 'center',
                    search: false,
                    rowStyler: function(rowData, rowIndex) {
                        return Tag(rowData, rowIndex);
                    }
                },
                {
                    field: 'tanggal',
                    title: 'Tanggal Update',
                    editable: false,
                    sortable: false,
                    width: 8,
                    align: 'center',
                    search: false
                },
                {
                    field: 'deskripsi',
                    title: 'Keterangan',
                    editable: false,
                    sortable: false,
                    width: 300,
                    align: 'left',
                    search: false
                },
            ]
        });

        $(document).ready(function() {
            datagrid.run();

        });

        $('.btn-add').click(function() {
            $('.loading').show();
            $('.main-layer').hide();
            $.post("{!! route('formchangelog') !!}").done(function(data) {
                if (data.status == 'success') {
                    $('.loading').hide();
                    $('.other-page').html(data.content).fadeIn();
                } else {
                    $('.main-layer').show();
                }
            });
        });

        function Tag(rowData, rowIndex) {
            var str = '<span class="badge badge-success">' + rowData.versi + '</span>';
            return str;
        }
    </script>
@stop
