@extends('component.layout')

@section('extended_css')
    <link href="//cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
@endsection

@section('content')
    <div class="content-wrapper">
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

        <!-- Main content -->
        <section class="content mt-2 mb-2">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                Usulan Desa Mantra Desa {{ ucwords(strtolower($desa->desa_nama)) }} Kecamatan
                                {{ ucwords(strtolower($desa->kecamatan_nama)) }}
                                <a class="btn btn-info btn-xs " href="{{ request()->headers->get('referer') }}">
                                    Kembali</a>

                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">

                                <div class="row">
                                    <div class="table-responsive">
                                        <table class="table table-striped- table-bordered table-hover table-checkable"
                                            id="table-dt" style="font-size:12px" widht="100%">
                                            <thead>
                                                <tr>
                                                    <th class="text-center" width="5%">No</th>
                                                    <th class="text-center" width="20%">Penerima</th>
                                                    <th class="text-center" width="15%">Isu <br>Usulan</th>
                                                    <th class="text-center" width="10%">Volume</th>
                                                    <th class="text-center" width="10%">Total</th>
                                                    <th class="text-center" width="10%">Pengusul</th>
                                                    <th class="text-center" width="10%">Status Approval</th>
                                                    <th class="text-center" width="10%">Tgl Perubahan</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="4" style="text-align:right"> Total: </th>
                                                    <th class="text-right">
                                                        {{ 'Rp. ' . number_format($total[0]->rab, 0, '.', ',') }}</th>
                                                    <th colspan="3"></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @slot('footer')
                        @endslot
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('extended_js')
    <script src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script>
        $(function() {
            var table1 = $('#table-dt').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ url('monitoringba/datatables') }}?pengusul={{ $id }}&tahun={{ app('request')->tahun }}",
                },
                columns: [
                    // { data: 'action', name: 'action' , searchable:false, orderable:false, className: "text-center" },
                    {
                        data: 'penerima',
                        name: 'penerima'
                    },
                    {
                        data: 'penerima',
                        name: 'penerima'
                    },
                    {
                        data: 'usulan',
                        name: 'usulan'
                    },
                    {
                        data: 'usulan_volume',
                        name: 'usulan_volume'
                    },
                    {
                        data: 'total',
                        name: 'total',
                        className: "text-right"
                    },
                    {
                        data: 'pengusul',
                        name: 'pengusul'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'tgl_update',
                        name: 'tgl_update'
                    },
                ],
                aLengthMenu: [
                    [10, 30, 50, 75, -1],
                    [10, 30, 50, 75, "Semua"]
                ],
                iDisplayLength: 10,
                "searching": false
            });
            table1.on('draw.dt', function() {
                var info = table1.page.info();
                table1.column(0, {
                    search: 'applied',
                    order: 'applied',
                    page: 'applied'
                }).nodes().each(function(cell, i) {
                    cell.innerHTML = i + 1 + info.start;
                });
            });
            var dataArr = [];
            $(".filter").on('change', function(e) {
                var newUrl =
                    "{{ url('monitoringba/datatables') }}?pengusul={{ $id }}&tahun={{ app('request')->tahun }}"
                $('#table-dt').DataTable().ajax.url(newUrl).load()
            })
        });
    </script>
@endsection
