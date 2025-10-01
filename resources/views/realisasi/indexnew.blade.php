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
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">



                        <div class="card mt-2 mb-2">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-2">
                                        <label>Tahun</label>
                                        <select id="tahun" class="form-control">
                                            @for ($tahun = 2021; $tahun <= date('Y') + 2; $tahun++)
                                                <option @if ($tahun == app('request')->tahun) selected @endif
                                                    value="{{ $tahun }}">{{ $tahun }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Kecamatan</label>
                                        @if (Auth::getUser()->level_user == 5 || Auth::getUser()->level_user == 6)
                                            <select id="kec" class="form-control">
                                                @foreach ($kecamatan as $k)
                                                    @if (Auth::getUser()->kecamatan_id == $k->id)
                                                        <option @if (app('request')->kec == $k->id) selected @endif
                                                            value="{{ $k->id }}">{{ $k->kecamatan_nama }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        @else
                                            <select id="kec" class="form-control">
                                                <option value="">Kecamatan</option>
                                                @foreach ($kecamatan as $k)
                                                    <option @if (app('request')->kec == $k->id) selected @endif
                                                        value="{{ $k->id }}">{{ $k->kecamatan_nama }}</option>
                                                @endforeach
                                            </select>
                                        @endif

                                    </div>
                                     <div class="col-md-4">
                                        <label style="height:15px"> &nbsp;</label>
                                        <a href="{{ url('/realisasi/cetaknew' ) }}?tahun={{ app('request')->tahun }}&kec={{ app('request')->kec }}"
                                            class="btn  btn-success btn-sm mt-2 "><i class="fa fa-file-excel-o"></i>
                                            Cetak</a>
                                        <a href="{{ url('/realisasi/cetak2new') }}?tahun={{ app('request')->tahun }}&kec={{ app('request')->kec }}"
                                            class="btn  btn-info btn-sm mt-2 "><i class="fa fa-file-excel-o"></i> Realisasi
                                            (%)</a>
                                        <a href="{{ url('/realisasi/cetak3new') }}?tahun={{ app('request')->tahun }}&kec={{ app('request')->kec }}"
                                            class="btn  btn-warning btn-sm mt-2 "><i class="fa fa-file-excel-o"></i>
                                            Realisasi</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <!-- /.card-header -->
                                    <div class="card-body" style="overflow: auto;" id="tabelmonitoring">

                                    </div>
                                    <!-- /.card-body -->
                                </div>
                                <!-- /.card -->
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
        $(document).ready(function() {
            $.ajax({
                url: '{{ route('gettabmon') }}?tahun={{ app('request')->tahun }}&kec={{ app('request')->kec }}',
                method: 'post',
                beforeSend: function() {
                    $('#tabelmonitoring').html("<center>Loading...</center>");
                },
                success: function(res) {
                    $('#tabelmonitoring').html(res);
                }
            }).done(function() {
                $('#table').dataTable();
            })


            $('#kec').chosen();
            $('#tahun').chosen();

        });
        $("#kec").on('change', function(e) {
            window.location = "{{ url('realisasinew') }}?kec=" + $(this).val() + '&tahun=' + $('#tahun').val();
        });
        $("#tahun").on('change', function(e) {
            window.location = "{{ url('realisasinew') }}?kec=" + $('#kec').val() + '&tahun=' + $(this).val();
        });
    </script>
@endsection
