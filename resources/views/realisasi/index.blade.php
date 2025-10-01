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

                        @slot('title')
                            Cetak Rekap Usulan
                        @endslot

                        <div class="card mt-2 mb-2">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-2">
                                        <label>Tahun</label>
                                        <select id="tahun" class="form-control">
                                            @for ($tahun = 2020; $tahun <= 2020; $tahun++)
                                                <option @if ($tahun == $sestahun) selected @endif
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
                                                        <option @if ($kecamatan_id == $k->id) selected @endif
                                                            value="{{ $k->id }}">{{ $k->kecamatan_nama }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        @else
                                            <select id="kec" class="form-control">
                                                <option value="">Kecamatan</option>
                                                @foreach ($kecamatan as $k)
                                                    <option @if ($kecamatan_id == $k->id) selected @endif
                                                        value="{{ $k->id }}">{{ $k->kecamatan_nama }}</option>
                                                @endforeach
                                            </select>
                                        @endif

                                    </div>
                                    <div class="col-md-4">
                                        <label style="height:15px"> &nbsp;</label>
                                        <a href="{{ url('/realisasi/cetak?kec=' . $kecamatan_id) }}"
                                            class="btn  btn-success btn-sm mt-2 "><i class="fa fa-file-excel-o"></i>
                                            Cetak</a>
                                        <a href="{{ url('/realisasi/cetak2?kec=' . $kecamatan_id) }}"
                                            class="btn  btn-info btn-sm mt-2 "><i class="fa fa-file-excel-o"></i> Realisasi
                                            (%)</a>
                                        <a href="{{ url('/realisasi/cetak3?kec=' . $kecamatan_id) }}"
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
                                    <div class="card-body" style="overflow: auto;">
                                        <table class="table table-hover table-striped table-bordered" id="table"
                                            style="font-size: 12px;">
                                            <thead>
                                                <tr>
                                                    <th rowspan="2" style="text-align: center;">No</th>
                                                    <th rowspan="2" style="text-align: center;">Kecamatan</th>
                                                    <th rowspan="2" style="text-align: center;">Desa</th>
                                                    <th rowspan="2" style="text-align: center;">Usulan (Rp)</th>
                                                    <th rowspan="2" style="text-align: center;">Realisasi Pendapatan (Rp)
                                                    </th>
                                                    <th rowspan="2" style="text-align: center;">Realisasi Belanja (Rp)</th>
                                                    <th colspan="2" style="text-align: center;">Progres Pendapatan</th>
                                                    <th colspan="2" style="text-align: center;">Progres Belanja</th>
                                                    <th rowspan="2" style="text-align: center;">Selisih Pendapatan dg
                                                        Belanja</th>
                                                </tr>
                                                <tr>
                                                    <th style="text-align: center;">Selisih (Rp)</th>
                                                    <th style="text-align: center;">Progres %</th>
                                                    <th style="text-align: center;">Selisih (Rp)</th>
                                                    <th style="text-align: center;">Progres</th>
                                                </tr>

                                            </thead>
                                            <tbody>
                                                @foreach ($desa as $item)
                                                    @if (Auth::getUser()->level_user == 6 and App\Models\Desa::where('id', Auth::getUser()->desa_id)->first()->desa_nama == $item->desa_nama)
                                                        <tr>
                                                            <td>{{ $no++ }}</td>
                                                            <td>{{ $item->kecamatan_nama }}</td>
                                                            <td>{{ $item->desa_nama }}</td>
                                                            <td>
                                                                <a
                                                                    href="{{ route('realisasi.desa', $item->id) }}?tahun={{ app('request')->tahun }}">{{ 'Rp. ' . number_format($item->rab, 2, ',', '.') }}</a>
                                                            </td>
                                                            <td>
                                                                @if ($item->realisasi != 0)
                                                                    <a
                                                                        href="{{ route('realisasi.desa2', [$item->id, $item->desa_kode]) }}?tahun={{ app('request')->tahun }}">{{ 'Rp. ' . number_format($item->realisasi, 2, ',', '.') }}</a>
                                                                @else
                                                                    {{ 'Rp. ' . number_format(0, 2, ',', '.') }}
                                                                @endif
                                                            </td>

                                                            @php
                                                                $tr = DB::select("SELECT
                                                                                                                                                                                                        COALESCE ( SUM ( nilai ), 0 ) realisasi
                                                                                                                                                                                                    FROM s_ta_sppbukti
                                                                                                                                                                                                    WHERE
                                                                                                                                                                                                        s_ta_sppbukti.kd_desa= '$item->desa_id'
                                                                                                                                                                                                        AND s_ta_sppbukti.sumberdana= 'PBK'
                                                                                                                                                                                                        AND s_ta_sppbukti.kd_rincian LIKE '5.%' ");
                                                                if ($item->realisasi != 0) {
                                                                    $belanja = $tr[0]->realisasi;
                                                                } else {
                                                                    $belanja = 0;
                                                                }
                                                            @endphp
                                                            <td>
                                                                @if ($item->realisasi != 0)
                                                                    <a
                                                                        href="{{ route('realisasi.desa2', [$item->id, $item->desa_kode]) }}?tahun={{ app('request')->tahun }}">{{ 'Rp. ' . number_format($belanja, 2, ',', '.') }}</a>
                                                                @else
                                                                    {{ 'Rp. ' . number_format(0, 2, ',', '.') }}
                                                                @endif
                                                            </td>
                                                            <td>
                                                                {{ 'Rp. ' . number_format($item->rab - $item->realisasi, 2, ',', '.') }}
                                                            </td>
                                                            <td>
                                                                @if ($item->realisasi != 0)
                                                                    {{ number_format(($item->realisasi / $item->rab) * 100, 2, ',', '.') }}
                                                                @else
                                                                    {{ number_format(0, 2, ',', '.') }}
                                                                @endif
                                                            </td>
                                                            <td>
                                                                {{ 'Rp. ' . number_format($item->rab - $belanja, 2, ',', '.') }}
                                                            </td>
                                                            <td>
                                                                @if ($item->realisasi != 0)
                                                                    {{ number_format(($belanja / $item->rab) * 100, 2, ',', '.') }}
                                                                @else
                                                                    {{ number_format(0, 2, ',', '.') }}
                                                                @endif
                                                            </td>
                                                            <td>
                                                                {{ 'Rp. ' . number_format($item->realisasi - $belanja, 2, ',', '.') }}
                                                            </td>
                                                        </tr>
                                                    @elseif(Auth::getUser()->level_user != 6)
                                                        <tr>
                                                            <td>{{ $no++ }}</td>
                                                            <td>{{ $item->kecamatan_nama }}</td>
                                                            <td>{{ $item->desa_nama }}</td>
                                                            <td>
                                                                <a
                                                                    href="{{ route('realisasi.desa', $item->id) }}">{{ 'Rp. ' . number_format($item->rab, 2, ',', '.') }}</a>
                                                            </td>
                                                            <td>
                                                                @if ($item->realisasi != 0)
                                                                    <a
                                                                        href="{{ route('realisasi.desa2', [$item->id, $item->desa_kode]) }}?tahun={{ app('request')->tahun }}">{{ 'Rp. ' . number_format($item->realisasi, 2, ',', '.') }}</a>
                                                                @else
                                                                    {{ 'Rp. ' . number_format(0, 2, ',', '.') }}
                                                                @endif
                                                            </td>

                                                            @php
                                                                $tr = DB::select("SELECT
                                                                                                                                                                                                                                                                                                                                COALESCE ( SUM ( nilai ), 0 ) realisasi
                                                                                                                                                                                                                                                                                                                            FROM s_ta_sppbukti
                                                                                                                                                                                                                                                                                                                            WHERE
                                                                                                                                                                                                                                                                                                                                s_ta_sppbukti.kd_desa= '$item->desa_id'
                                                                                                                                                                                                                                                                                                                                AND s_ta_sppbukti.sumberdana= 'PBK'
                                                                                                                                                                                                                                                                                                                                AND s_ta_sppbukti.kd_rincian LIKE '5.%' ");
                                                                if ($item->realisasi != 0) {
                                                                    $belanja = $tr[0]->realisasi;
                                                                } else {
                                                                    $belanja = 0;
                                                                }
                                                            @endphp
                                                            <td>
                                                                @if ($item->realisasi != 0)
                                                                    <a
                                                                        href="{{ route('realisasi.desa2', [$item->id, $item->desa_kode]) }}?tahun={{ app('request')->tahun }}">{{ 'Rp. ' . number_format($belanja, 2, ',', '.') }}</a>
                                                                @else
                                                                    {{ 'Rp. ' . number_format(0, 2, ',', '.') }}
                                                                @endif
                                                            </td>
                                                            <td>
                                                                {{ 'Rp. ' . number_format($item->rab - $item->realisasi, 2, ',', '.') }}
                                                            </td>
                                                            <td>
                                                                @if ($item->realisasi != 0)
                                                                    {{ number_format(($item->realisasi / $item->rab) * 100, 2, ',', '.') }}
                                                                @else
                                                                    {{ number_format(0, 2, ',', '.') }}
                                                                @endif
                                                            </td>
                                                            <td>
                                                                {{ 'Rp. ' . number_format($item->rab - $belanja, 2, ',', '.') }}
                                                            </td>
                                                            <td>
                                                                @if ($item->realisasi != 0)
                                                                    {{ number_format(($belanja / $item->rab) * 100, 2, ',', '.') }}
                                                                @else
                                                                    {{ number_format(0, 2, ',', '.') }}
                                                                @endif
                                                            </td>
                                                            <td>
                                                                {{ 'Rp. ' . number_format($item->realisasi - $belanja, 2, ',', '.') }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            </tbody>
                                        </table>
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

            $('#table').dataTable();
            $('#kec').chosen();
            $('#tahun').chosen();
        });
        $("#kec").on('change', function(e) {
            window.location = "{{ url('realisasi') }}?kec=" + $(this).val() + '&tahun=' + $('#tahun').val();
        });
        $("#tahun").on('change', function(e) {
            window.location = "{{ url('realisasi') }}?kec=" + $('#kec').val() + '&tahun=' + $(this).val();
        });
    </script>
@endsection
