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
                                        <table class=" table-bordered table-hover " id="table-dt" style="font-size:12px"
                                            width="100%">
                                            <thead>
                                                <tr>
                                                    <th colspan="5" class="text-center">LAPORAN REALISASI PELAKSANAAN
                                                        <br>ANGGARAN PENDAPATAN DAN
                                                        BELANJA DESA PER sumberdana <br>PEMERINTAH DESA
                                                        {{ $desa->desa_nama }} <br> TAHUN ANGGARAN
                                                        {{ Session::get('TahunAktif') }}

                                                    </th>
                                                </tr>
                                                <tr>
                                                    <th colspan="4">sumberdana : PBK Penerimaan Bantuan Keuangan Kab/Kota
                                                    </th>
                                                    <th colspan="1">Realisasi s.d 31/12/{{ Session::get('TahunAktif') }}
                                                    </th>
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

                                                <tr>
                                                    <th>4.</th>
                                                    <th>PENDAPATAN</th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                                <tr>
                                                    <th>4.2</th>
                                                    <th><span style="padding-left: 20px">Pendapatan Transfer</span></th>

                                                    @php
                                                        $tahun2 = (int) $tahun;
                                                        
                                                        $a = DB::select("SELECT SUM(anggaran) anggaran
                                                                                    FROM s_ta_rab
                                                                                    WHERE kd_desa='$id2' AND kd_rincian like '4.2.5%'");
                                                        
                                                        $pendapatan_anggaran = $a[0]->anggaran;
                                                    @endphp
                                                    <th class="text-right">
                                                        {{ number_format($a[0]->anggaran, 2, ',', '.') }}</th>
                                                    <th class="text-right">

                                                        @php
                                                            $r = DB::select("SELECT * FROM realisasi where tahun=$tahun2
                                                                                        and kd_desa = '$id2'");
                                                            
                                                            $pendapatan_realisasi = $r[0]->realisasi;
                                                            $t1 = $pendapatan_anggaran - $pendapatan_realisasi;
                                                        @endphp
                                                        {{ number_format($r[0]->realisasi, 2, ',', '.') }}
                                                    </th>
                                                    <th class="text-right">
                                                        {{ number_format($a[0]->anggaran - $r[0]->realisasi, 2, ',', '.') }}
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <td>4.2.5</td>
                                                    <td><span style="padding-left: 40px">Bantuan Keuangan
                                                            Kabupaten/Kota</span></td>
                                                    <td class="text-right">
                                                        {{ number_format($a[0]->anggaran, 2, ',', '.') }}</td>
                                                    <td class="text-right">
                                                        {{ number_format($r[0]->realisasi, 2, ',', '.') }}
                                                    </td>
                                                    <td class="text-right">
                                                        {{ number_format($a[0]->anggaran - $r[0]->realisasi, 2, ',', '.') }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th></th>
                                                    <th class="text-center">JUMLAH PENDAPATAN</th>
                                                    <th class="text-right">
                                                        {{ number_format($a[0]->anggaran, 2, ',', '.') }}</th>
                                                    <th class="text-right">
                                                        {{ number_format($r[0]->realisasi, 2, ',', '.') }}
                                                    </th>
                                                    <th class="text-right">
                                                        {{ number_format($a[0]->anggaran - $r[0]->realisasi, 2, ',', '.') }}
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <th>5.</th>
                                                    <th>BELANJA</th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>

                                                @php
                                                    
                                                    $belanja = DB::select("SELECT
                                         a.*, COALESCE(realisasi,0)realisasi
                                        FROM
                                         (SELECT SUBSTRING
                                         ( s_ta_rabrinci.kd_keg, 9, 2 ) kd_bid,
                                         nama_bidang,
                                         SUM ( anggaran ) anggaran
                                        FROM
                                         s_ta_rabrinci
                                         JOIN s_ref_bidang ON SUBSTRING ( s_ta_rabrinci.kd_keg, 9, 2 ) = s_ref_bidang.kd_bid
                                        WHERE
                                         s_ta_rabrinci.kd_desa= '$id2'
                                         AND s_ta_rabrinci.sumberdana= 'PBK'
                                         AND s_ta_rabrinci.kd_rincian LIKE '5.%'
                                        GROUP BY
                                         SUBSTRING ( s_ta_rabrinci.kd_keg, 9, 2 ),
                                         nama_bidang)
    a
                                         left JOIN (
                                         SELECT SUBSTRING
                                         ( s_ta_sppbukti.kd_keg, 9, 2 ) kd_bid,
                                          SUM ( nilai ) realisasi
                                         FROM
                                          s_ta_sppbukti
                                         WHERE
                                          s_ta_sppbukti.kd_desa= '$id2'
                                          AND s_ta_sppbukti.sumberdana= 'PBK'
                                          AND s_ta_sppbukti.kd_rincian LIKE '5.%'
                                        GROUP BY
                                         SUBSTRING ( s_ta_sppbukti.kd_keg, 9, 2 )) b ON a.kd_bid= b.kd_bid");
                                                @endphp
                                                @foreach ($belanja as $b)
                                                    <tr>
                                                        <th><u>{{ $b->kd_bid }}</u></th>
                                                        <th><span
                                                                style="padding-left: 20px"><u>{{ $b->nama_bidang }}</u></span>
                                                        </th>
                                                        <th class="text-right">
                                                            <u>{{ number_format($b->anggaran, 2, ',', '.') }}</u>
                                                        </th>
                                                        <th class="text-right"><u>
                                                                {{ number_format($b->realisasi, 2, ',', '.') }}</u></th>
                                                        <th class="text-right">
                                                            <u>{{ number_format($b->anggaran - $b->realisasi, 2, ',', '.') }}</u>
                                                        </th>
                                                    </tr>

                                                    @php
                                                        $sub = DB::select("SELECT
                                                                                        a.*,
                                                                                        COALESCE ( realisasi, 0 ) realisasi
                                                                                    FROM
                                                                                        (SELECT SUBSTRING
                                                                                            ( s_ta_rabrinci.kd_keg, 9, 5 ) Kd_Sub,
                                                                                            Nama_SubBidang,
                                                                                            SUM ( anggaran ) anggaran
                                                                                        FROM
                                                                                            s_ta_rabrinci
                                                                                            JOIN s_Ref_SubBidang ON SUBSTRING ( s_ta_rabrinci.kd_keg, 9, 6 ) = s_Ref_SubBidang.Kd_Sub
                                                                                        WHERE
                                                                                            s_ta_rabrinci.kd_desa= '$id2'
                                                                                            AND s_ta_rabrinci.sumberdana= 'PBK'
                                                                                            AND s_ta_rabrinci.kd_rincian LIKE '5.%'
                                                                                            AND SUBSTRING ( s_ta_rabrinci.kd_keg, 9, 2 ) = '$b->kd_bid'
                                                                                        GROUP BY
                                                                                            SUBSTRING ( s_ta_rabrinci.kd_keg, 9, 5 ),
                                                                                            Nama_SubBidang)
    a
                                                                                        LEFT JOIN (
                                                                                        SELECT SUBSTRING
                                                                                            ( s_ta_sppbukti.kd_keg, 9, 5 ) Kd_Sub,
                                                                                            SUM ( nilai ) realisasi
                                                                                        FROM
                                                                                            s_ta_sppbukti
                                                                                        WHERE
                                                                                            s_ta_sppbukti.kd_desa= '$id2'
                                                                                            AND s_ta_sppbukti.sumberdana= 'PBK'
                                                                                            AND s_ta_sppbukti.kd_rincian LIKE '5.%'
                                                                                            AND SUBSTRING ( s_ta_sppbukti.kd_keg, 9, 2 ) = '$b->kd_bid'
                                                                                        GROUP BY
                                                                                        SUBSTRING ( s_ta_sppbukti.kd_keg, 9, 5 )) b ON a.Kd_Sub= b.Kd_Sub
                                                                                    ORDER BY
                                                                                        a.Kd_Sub ASC");
                                                    @endphp
                                                    @foreach ($sub as $s)
                                                        <tr>
                                                            <th><u>{{ $s->kd_sub }}</u></th>
                                                            <th><span
                                                                    style="padding-left: 40px"><u>{{ $s->nama_subbidang }}</span></u>
                                                            </th>
                                                            <th class="text-right">
                                                                <u>{{ number_format($s->anggaran, 2, ',', '.') }}</u>
                                                            </th>
                                                            <th class="text-right">
                                                                <u>{{ number_format($s->realisasi, 2, ',', '.') }}</u>
                                                            </th>
                                                            <th class="text-right">
                                                                <u>{{ number_format($s->anggaran - $s->realisasi, 2, ',', '.') }}</u>
                                                            </th>
                                                        </tr>

                                                        @php
                                                            $keg = DB::select("SELECT
                                                                                            a.*, COALESCE(realisasi,0)realisasi
                                                                                        FROM
                                                                                            (SELECT SUBSTRING
                                                                                            ( s_ta_rabrinci.kd_keg, 9, 5 ) Kd_Sub,
                                                                                                SUBSTRING ( s_ta_rabrinci.kd_keg, 9, 9 ) kd_keg,
                                                                                            Nama_Kegiatan,
                                                                                            SUM ( anggaran ) anggaran
                                                                                        FROM
                                                                                            s_ta_rabrinci
                                                                                            JOIN s_Ref_Kegiatan ON SUBSTRING ( s_ta_rabrinci.kd_keg, 9, 9 ) = s_Ref_Kegiatan.ID_Keg
                                                                                        WHERE
                                                                                            s_ta_rabrinci.kd_desa= '$id2'
                                                                                            AND s_ta_rabrinci.sumberdana= 'PBK'
                                                                                            AND s_ta_rabrinci.kd_rincian LIKE '5.%'
                                                                                            AND SUBSTRING ( s_ta_rabrinci.kd_keg, 9, 5 ) = '$s->kd_sub'
                                                                                        GROUP BY
                                                                                            SUBSTRING ( s_ta_rabrinci.kd_keg, 9, 5 ),
                                                                                            SUBSTRING ( s_ta_rabrinci.kd_keg, 9, 9 ),
                                                                                            Nama_Kegiatan)
    a
                                                                                            left JOIN (
                                                                                            SELECT SUBSTRING
                                                                                                ( s_ta_sppbukti.kd_keg, 9, 5 ) Kd_Sub,
                                                                                                SUBSTRING ( s_ta_sppbukti.kd_keg, 9, 9 ) kd_keg,
                                                                                                SUM ( nilai ) realisasi
                                                                                            FROM
                                                                                                s_ta_sppbukti
                                                                                            WHERE
                                                                                                s_ta_sppbukti.kd_desa= '$id2'
                                                                                                AND s_ta_sppbukti.sumberdana= 'PBK'
                                                                                                AND s_ta_sppbukti.kd_rincian LIKE '5.%'
                                                                                            AND SUBSTRING ( s_ta_sppbukti.kd_keg, 9, 5 ) = '$s->kd_sub'
                                                                                        GROUP BY
                                                                                            SUBSTRING ( s_ta_sppbukti.kd_keg, 9, 5 ),
                                                                                            SUBSTRING ( s_ta_sppbukti.kd_keg, 9, 9 )) b ON a.kd_keg= b.kd_keg
                                                                                        ");
                                                        @endphp
                                                        @foreach ($keg as $k)
                                                            <tr>
                                                                <th>{{ $k->kd_keg }}</th>
                                                                <th><span
                                                                        style="padding-left: 60px">{{ $k->nama_kegiatan }}</span>
                                                                </th>
                                                                <th class="text-right">
                                                                    {{ number_format($k->anggaran, 2, ',', '.') }}</th>
                                                                <th class="text-right">
                                                                    {{ number_format($k->realisasi, 2, ',', '.') }}</th>
                                                                <th class="text-right">
                                                                    {{ number_format($k->anggaran - $k->realisasi, 2, ',', '.') }}
                                                                </th>
                                                            </tr>

                                                            @php
                                                                $r2 = DB::select("SELECT
                                                                                            a.*, COALESCE(realisasi,0)realisasi
                                                                                            FROM
                                                                                            (SELECT SUBSTRING
                                                                                            ( s_ta_rabrinci.Kd_Rincian, 1, 4 ) kd_rek,
                                                                                            Nama_Kelompok,
                                                                                            SUM ( anggaran ) anggaran
                                                                                            FROM
                                                                                            s_ta_rabrinci
                                                                                            JOIN s_Ref_Rek2 ON SUBSTRING ( s_ta_rabrinci.Kd_Rincian, 1, 4 ) = s_Ref_Rek2.Kelompok
                                                                                            WHERE
                                                                                            s_ta_rabrinci.kd_desa= '$id2'
                                                                                            AND s_ta_rabrinci.sumberdana= 'PBK'
                                                                                            AND s_ta_rabrinci.kd_rincian LIKE '5.%'
                                                                                            AND SUBSTRING ( s_ta_rabrinci.kd_keg, 9, 9 ) = '$k->kd_keg'
                                                                                            GROUP BY
                                                                                            SUBSTRING ( s_ta_rabrinci.Kd_Rincian, 1, 4 ),
                                                                                            Nama_Kelompok)
    a
                                                                                            left JOIN (
                                                                                            SELECT SUBSTRING
                                                                                            ( s_ta_sppbukti.Kd_Rincian, 1, 4 ) kd_rek,
                                                                                            SUM ( nilai ) realisasi
                                                                                            FROM
                                                                                            s_ta_sppbukti
                                                                                            WHERE
                                                                                            s_ta_sppbukti.kd_desa= '$id2'
                                                                                            AND s_ta_sppbukti.sumberdana= 'PBK'
                                                                                            AND s_ta_sppbukti.kd_rincian LIKE '5.%'
                                                                                            AND SUBSTRING ( s_ta_sppbukti.kd_keg, 9, 9 ) = '$k->kd_keg'
                                                                                            GROUP BY
                                                                                            SUBSTRING ( s_ta_sppbukti.Kd_Rincian, 1, 4 )) b ON a.kd_rek= b.kd_rek");
                                                            @endphp
                                                            @foreach ($r2 as $r2)
                                                                <tr>
                                                                    <th>{{ $r2->kd_rek }}</th>
                                                                    <th><span
                                                                            style="padding-left: 80px">{{ $r2->nama_kelompok }}</span>
                                                                    </th>
                                                                    <th class="text-right">
                                                                        {{ number_format($r2->anggaran, 2, ',', '.') }}
                                                                    </th>
                                                                    <th class="text-right">
                                                                        {{ number_format($r2->realisasi, 2, ',', '.') }}
                                                                    </th>
                                                                    <th class="text-right">
                                                                        {{ number_format($r2->anggaran - $r2->realisasi, 2, ',', '.') }}
                                                                    </th>
                                                                </tr>
                                                                @php
                                                                    $r3 = DB::select("SELECT
                                                                                        a.*, COALESCE(realisasi,0)realisasi
                                                                                        FROM
                                                                                        (SELECT SUBSTRING
                                                                                        ( s_ta_rabrinci.Kd_Rincian, 1, 6 ) kd_rek,
                                                                                        Nama_Jenis,
                                                                                        SUM ( anggaran ) anggaran
                                                                                        FROM
                                                                                        s_ta_rabrinci
                                                                                        JOIN s_Ref_Rek3 ON SUBSTRING ( s_ta_rabrinci.Kd_Rincian, 1, 6 ) = s_Ref_Rek3.Jenis
                                                                                        WHERE
                                                                                        s_ta_rabrinci.kd_desa= '$id2'
                                                                                        AND s_ta_rabrinci.sumberdana= 'PBK'
                                                                                        AND s_ta_rabrinci.kd_rincian LIKE '5.%'
                                                                                        AND SUBSTRING ( s_ta_rabrinci.kd_keg, 9, 9 ) = '$k->kd_keg'
                                                                                        GROUP BY
                                                                                        SUBSTRING ( s_ta_rabrinci.Kd_Rincian, 1, 6 ),
                                                                                        Nama_Jenis)
    a
                                                                                        left JOIN (
                                                                                        SELECT SUBSTRING
                                                                                        ( s_ta_sppbukti.Kd_Rincian, 1, 6 ) kd_rek,
                                                                                        SUM ( nilai ) realisasi
                                                                                        FROM
                                                                                        s_ta_sppbukti
                                                                                        WHERE
                                                                                        s_ta_sppbukti.kd_desa= '$id2'
                                                                                        AND s_ta_sppbukti.sumberdana= 'PBK'
                                                                                        AND s_ta_sppbukti.kd_rincian LIKE '5.%'
                                                                                        AND SUBSTRING ( s_ta_sppbukti.kd_keg, 9, 9 ) = '$k->kd_keg'
                                                                                        GROUP BY
                                                                                        SUBSTRING ( s_ta_sppbukti.Kd_Rincian, 1, 6 )) b ON a.kd_rek= b.kd_rek");
                                                                @endphp
                                                                @foreach ($r3 as $r3)
                                                                    <tr>
                                                                        <th>{{ $r3->kd_rek }}</th>
                                                                        <th><span
                                                                                style="padding-left: 100px">{{ $r3->nama_jenis }}</span>
                                                                        </th>
                                                                        <th class="text-right">
                                                                            {{ number_format($r3->anggaran, 2, ',', '.') }}
                                                                        </th>
                                                                        <th class="text-right">
                                                                            {{ number_format($r3->realisasi, 2, ',', '.') }}
                                                                        </th>
                                                                        <th class="text-right">
                                                                            {{ number_format($r3->anggaran - $r3->realisasi, 2, ',', '.') }}
                                                                        </th>
                                                                    </tr>
                                                                    @php
                                                                        $r4 = DB::select("SELECT a.*, COALESCE(realisasi,0)realisasi FROM (
                                                                                                SELECT SUBSTRING
                                                                                                (s_ta_rabrinci.Kd_Rincian, 1, 9)
    kd_rek,
                                                                                                Nama_Obyek,
                                                                                                SUM ( anggaran ) anggaran
                                                                                                FROM
                                                                                                s_ta_rabrinci
                                                                                                JOIN s_Ref_Rek4 ON SUBSTRING ( s_ta_rabrinci.Kd_Rincian, 1, 9 ) = s_Ref_Rek4.Obyek
                                                                                                WHERE
                                                                                                s_ta_rabrinci.kd_desa= '$id2'
                                                                                                AND s_ta_rabrinci.sumberdana= 'PBK'
                                                                                                AND s_ta_rabrinci.kd_rincian LIKE '5.%'
                                                                                                AND SUBSTRING ( s_ta_rabrinci.kd_keg, 9, 9 ) = '$k->kd_keg'
                                                                                                GROUP BY
                                                                                                SUBSTRING ( s_ta_rabrinci.Kd_Rincian, 1, 9 ),
                                                                                                Nama_Obyek
                                                                                                )a left JOIN (SELECT SUBSTRING
                                                                                                ( s_ta_sppbukti.Kd_Rincian, 1, 9 ) kd_rek,SUM(nilai) realisasi FROM s_ta_sppbukti
                                                                                                WHERE
                                                                                                s_ta_sppbukti.kd_desa= '$id2'
                                                                                                AND s_ta_sppbukti.sumberdana= 'PBK'
                                                                                                AND s_ta_sppbukti.kd_rincian LIKE '5.%'
                                                                                                AND SUBSTRING ( s_ta_sppbukti.kd_keg, 9, 9 ) = '$k->kd_keg'
                                                                                                GROUP BY SUBSTRING
                                                                                                ( s_ta_sppbukti.Kd_Rincian, 1, 9 ))b on a.kd_rek=b.kd_rek");
                                                                    @endphp
                                                                    @foreach ($r4 as $r4)
                                                                        <tr>
                                                                            <td>{{ $r4->kd_rek }}</td>
                                                                            <td><span
                                                                                    style="padding-left: 120px">{{ $r4->nama_obyek }}</span>
                                                                            </td>
                                                                            <td class="text-right">
                                                                                {{ number_format($r4->anggaran, 2, ',', '.') }}
                                                                            </td>
                                                                            <td class="text-right">
                                                                                {{ number_format($r4->realisasi, 2, ',', '.') }}
                                                                            </td>
                                                                            <td class="text-right">
                                                                                {{ number_format($r4->anggaran - $r4->realisasi, 2, ',', '.') }}
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                @endforeach
                                                            @endforeach
                                                        @endforeach
                                                    @endforeach
                                                @endforeach

                                                @php
                                                    $t = DB::select("SELECT SUM
                                                                                (anggaran)
    anggaran
                                                                                FROM
                                                                                s_ta_rabrinci
                                                                                JOIN s_Ref_Rek4 ON SUBSTRING ( s_ta_rabrinci.Kd_Rincian, 1, 9 ) = s_Ref_Rek4.Obyek
                                                                                WHERE
                                                                                s_ta_rabrinci.kd_desa= '$id2'
                                                                                AND s_ta_rabrinci.sumberdana= 'PBK'
                                                                                AND s_ta_rabrinci.kd_rincian LIKE '5.%'");
                                                    $tr = DB::select("SELECT
                                                                                COALESCE ( SUM ( nilai ), 0 ) realisasi
                                                                            FROM s_ta_sppbukti
                                                                            WHERE
                                                                                s_ta_sppbukti.kd_desa= '$id2'
                                                                                AND s_ta_sppbukti.sumberdana= 'PBK'
                                                                                AND s_ta_sppbukti.kd_rincian LIKE '5.%' ");
                                                @endphp
                                                <tr>
                                                    <th></th>
                                                    <th class="text-center"><span style="padding-left: 20px">JUMLAH
                                                            PENDAPATAN</span></th>
                                                    <th class="text-right">
                                                        {{ number_format($t[0]->anggaran, 2, ',', '.') }}</th>
                                                    <th class="text-right">
                                                        {{ number_format($tr[0]->realisasi, 2, ',', '.') }}</th>
                                                    <th class="text-right">
                                                        {{ number_format($t[0]->anggaran - $tr[0]->realisasi, 2, ',', '.') }}
                                                    </th>
                                                </tr>
                                                @php
                                                    $anggaran_belanja = $t[0]->anggaran;
                                                    $anggaran_realisasi = $tr[0]->realisasi;
                                                    $t2 = $t[0]->anggaran - $tr[0]->realisasi;
                                                @endphp
                                                <tr>
                                                    <th></th>
                                                    <th class="text-center"><span style="padding-left: 20px">SURPLUS /
                                                            (DEFISIT) </span></th>
                                                    <th class="text-right">
                                                        {{ $pendapatan_anggaran - $anggaran_belanja < 0? '(' . number_format(-1 * ($pendapatan_anggaran - $anggaran_belanja), 2, ',', '.') . ')': number_format($pendapatan_anggaran - $anggaran_belanja, 2, ',', '.') }}
                                                    </th>
                                                    <th class="text-right">
                                                        {{ $pendapatan_realisasi - $anggaran_realisasi < 0? '(' . number_format(-1 * ($pendapatan_realisasi - $anggaran_realisasi), 2, ',', '.') . ')': number_format($pendapatan_realisasi - $anggaran_realisasi, 2, ',', '.') }}
                                                    </th>
                                                    <th class="text-right">
                                                        {{ $t1 - $t2 < 0? '(' . number_format(-1 * ($t1 - $t2), 2, ',', '.') . ')': number_format($t1 - $t2, 2, ',', '.') }}
                                                    </th>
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
