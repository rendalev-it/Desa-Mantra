@extends('component.layout')

@section('extended_css')
    <link href="//cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
@endsection

@section('content')
    @php
    function rp($numb)
    {
        return number_format($numb, 0, ',', '.');
    }
    @endphp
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

                                <span style=" white-space: nowrap;">
                                    <a class="btn btn-info btn-xs" href="{{ request()->headers->get('referer') }}">
                                        Kembali</a>
                                </span>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="table-responsive">
                                        <table class=" table-bordered table-hover " id="table-dt" style="font-size:12px; color:black;"
                                            width="100%">
                                            <thead>
                                                <tr>
                                                    <th colspan="5" class="text-center">LAPORAN REALISASI PELAKSANAAN
                                                        <br>ANGGARAN PENDAPATAN DAN
                                                        BELANJA DESA PER SUMBERDANA <br>PEMERINTAH DESA
                                                        {{ $desa->desa_nama }} <br> TAHUN ANGGARAN
                                                        {{ app('request')->tahun }}

                                                    </th>
                                                </tr>
                                                <tr>
                                                    <th colspan="4">Sumberdana : PBK Penerimaan Bantuan Keuangan Kab/Kota
                                                    </th>
                                                    <th colspan="1">Realisasi s.d
                                                        {{ date('d/M/') }}{{ app('request')->tahun }}</th>
                                                </tr>
                                                <tr>
                                                    <th width="8%">KODE REK</th>
                                                    <th>URAIAN</th>
                                                    <th>ANGGARAN (Rp)</th>
                                                    <th>REALISASI (Rp)</th>
                                                    <th>LEBIH/KURANG (Rp)</th>
                                                </tr>
                                                <tr>
                                                    <th class="text-center">1</th>
                                                    <th class="text-center">2</th>
                                                    <th class="text-center">3</th>
                                                    <th class="text-center">4</th>
                                                    <th class="text-center">5</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($pendapatan as $i => $item)
                                                    <tr>
                                                        <td><b>{{ $item->kd_akun }}</b></td>
                                                        <td><b>{{ $item->nama_akun }}</b></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                @endforeach
                                                @foreach ($pendapatan as $i => $item)
                                                    <tr>
                                                        <td><b>{{ $item->kd_kelompok }}</b></td>
                                                        <td><b>{{ $item->nama_kelompok }}</b></td>
                                                        <td align="right"><b>{{ rp($item->nilai) }}</b></td>
                                                        <td align="right"><b>{{ rp($r_pendapatan[0]->anggaran) }}</b>
                                                        </td>
                                                        <td align="right">
                                                            <b>{{ rp($item->nilai - $r_pendapatan[0]->anggaran) }}</b>
                                                            <b>{{ rp($item->nama_desa) }}</b>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                @foreach ($pendapatan as $i => $item)
                                                    <tr>
                                                        <td>&nbsp;&nbsp;{{ $item->kd_jenis }}</td>
                                                        <td>&nbsp;&nbsp;{{ $item->nama_jenis }}</td>
                                                        <td align="right"> {{ rp($item->nilai) }}</td>
                                                        <td align="right"> {{ rp($r_pendapatan[0]->anggaran) }}</td>
                                                        <td align="right">
                                                            {{ rp($item->nilai - $r_pendapatan[0]->anggaran) }}</td>
                                                    </tr>
                                                @endforeach
                                                <tr>
                                                    <td><b>5.</b></td>
                                                    <td><b>BELANJA</b></td>
                                                    <td align="right"></b></td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                @foreach ($belanja as $i => $item)
                                                    <tr>
                                                        <td><b>{{ substr($item->kd_bid, 8) }}</b></td>
                                                        <td><b>{{ $item->nama_bid }}</b></td>
                                                        <td align="right"><b> {{ rp($item->nilai) }}<b></td>
                                                     
                                                        @foreach ($r_belanja as $r1)
                                                            @if ($r1->nama_bid == $item->nama_bid)
                                                                <?php $n1 =  $r1->nilai; ?>
                                                            @endif
                                                        @endforeach
                                                        <td align="right">{{ rp($n1) }}</td>
                                                        <td align="right"  @if(($item->nilai - $n1)<0) style="color:red;" @endif>{{ rp($item->nilai - $n1) }}
                                                        </td>

                                                    </tr>
                                                    @foreach ($belanjarinci as $i => $item2)
                                                        @if ($item2->nama_bid == $item->nama_bid)
                                                            <tr>
                                                                <td> &nbsp;&nbsp;<b>{{ substr($item2->kd_keg, 11, 2) }}</b>
                                                                </td>
                                                                <td> &nbsp;&nbsp;<b><u>{{ $item2->nama_sub }}</u></b>
                                                                </td>
                                                                <td align="right">
                                                                    <b<u> {{ rp($item2->nilai) }}</b></b>
                                                                </td>
                                                             @foreach ($r_belanjas as $r2)
                                                                @if ($r2->nama_subbidang == $item2->nama_sub)
                                                                    <?php $n2 =  $r2->nilai; ?>
                                                                @endif
                                                            @endforeach
                                                            <td align="right">{{ rp($n2) }}</td>
                                                            <td align="right"  @if(($item2->nilai - $n2)<0) style="color:red;" @endif>{{ rp($item2->nilai - $n2) }}
                                                            </td>
                                                            </tr>
                                                            @foreach ($kegiatan as $i => $item3)
                                                                @if ($item2->nama_sub == $item3->nama_sub)
                                                                    <tr>
                                                                        <td> &nbsp;&nbsp;&nbsp;{{ substr($item3->kd_keg, 11) }}
                                                                        </td>
                                                                        <td> &nbsp;&nbsp;&nbsp;{{ $item3->nama_keg }}
                                                                        </td>
                                                                        <td align="right"> {{ rp($item3->nilai) }}</td>
                                                                         @foreach ($r_belanjak as $r3)
                                                                            @if ($r3->nama_keg == $item3->nama_keg)
                                                                                <?php $n3 =  $r3->nilai; ?>
                                                                            @endif
                                                                        @endforeach
                                                                        <td align="right">{{ rp($n3) }}</td>
                                                                        <td align="right" @if(($item3->nilai - $n3)<0) style="color:red;" @endif >{{ rp($item3->nilai - $n3) }}
                                                                    </tr>
                                                                    @foreach ($kelompok as $i => $item4)
                                                                        @if ($item3->nama_keg == $item4->nama_keg)
                                                                            <tr>
                                                                                <td> &nbsp;&nbsp;&nbsp;{{ $item4->kd_kelompok }}
                                                                                </td>
                                                                                <td> &nbsp;&nbsp;&nbsp;{{ $item4->nama_kelompok }}
                                                                                </td>
                                                                                <td align="right">
                                                                                    {{ rp($item4->nilai) }}</td>
                                                                                 
                                                                                <td align="right"></td>
                                                                                <td align="right" ></td>
                                                                        
                                                                            </tr>
                                                                            @foreach ($rinci as $i => $item5)
                                                                                @if ($item5->nama_keg == $item4->nama_keg && $item4->nama_kelompok == $item5->nama_kelompok)
                                                                                    <tr>
                                                                                        <td> &nbsp;&nbsp;&nbsp;{{ $item5->kd_rinci }}
                                                                                        </td>
                                                                                        <td> &nbsp;&nbsp;&nbsp;{{ $item5->nama_rinci }}
                                                                                        </td>
                                                                                        <td align="right">
                                                                                            {{ rp($item5->nilai) }}</td>
                                                                                       @foreach ($r_belanjar as $r5)
                                                                                            @if ($r5->nama_rinci == $item5->nama_rinci AND $item5->nama_keg==$r5->nama_keg)
                                                                                                <?php $n5 =  $r5->nilai; ?>
                                                                                            @endif
                                                                                        @endforeach
                                                                                        <td align="right">{{ rp($n5) }}</td>
                                                                                        <td align="right" @if(($item5->nilai - $n5)<0) style="color:red;" @endif >{{ rp($item5->nilai - $n5) }}
                                                                                
                                                                                    </tr>
                                                                                @endif
                                                                            @endforeach
                                                                        @endif
                                                                    @endforeach
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    @endforeach
                                                @endforeach
                                                <tr>
                                                    <td></td>
                                                    <td style="text-align: center;"><b>JUMLAH PENDAPATAN</b></td>
                                                    <td align="right"><b> {{ rp($pendapatan[0]->nilai) }}</b></td>
                                                    <td align="right">0</td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td style="text-align: center;"><b>SURPLUS/(DEFISIT)</b></td>
                                                    <td align="right"><b>0 </b></td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('extended_js')
    <script>
    </script>
@endsection
