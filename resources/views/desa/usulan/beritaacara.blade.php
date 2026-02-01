<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Acara</title>
    
    <style>
        @font-face {
            font-family: 'Bookman Old Style';
            font-weight: normal;
            font-style: normal;
        }
        body {
            font-family: "Bookman Old Style", serif !important;
            font-size: 11px;
        }
        /* Style untuk Tabel agar rapi */
        table { border-collapse: collapse; width: 100%; }
        th, td { padding: 4px; vertical-align: top; }
        
        /* CSS Page Break */
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>

    {{-- LOOP 1: PER KECAMATAN --}}
    @foreach($groupedData as $nama_kecamatan => $desa_list)
        
        {{-- LOOP 2: PER DESA --}}
        @foreach($desa_list as $nama_desa => $jenis_usulan)
            
            <div class="teacherPage">
                <!-- KOP / JUDUL -->
                <table width="100%" border="0">
                    <tr>
                        <td style="font-size: 17px; text-align:center; font-weight:bold;">BERITA ACARA</td>
                    </tr>
                </table>
                <hr>
                
                <!-- INFO WILAYAH -->
                <table width="50%" border="0">
                    <tr>
                        <td width="100">Kecamatan</td>
                        <td>: {{ $nama_kecamatan }}</td>
                    </tr>
                    <tr>
                        <td>Desa</td>
                        <td>: {{ $nama_desa }}</td>
                    </tr>
                </table>
                <br>

               {{-- BAGIAN BODY TABEL (Contoh untuk Usulan Wajib) --}}
                <div style="font-weight: bold; margin-bottom: 5px;">A. Usulan Wajib</div>
                <table width="100%" border="1" cellpadding="3" cellspacing="0">
                    <thead>
                        <tr style="background-color: #f0f0f0;">
                            <th width="5%">No</th>
                            <th>Uraian Kegiatan / Kamus Usulan</th>
                            <th width="15%">Volume</th>
                            <th width="20%">Biaya (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $grandTotalWajib = 0; 
                            $no = 1; 
                        @endphp

                        @if(isset($jenis_usulan['wajib']))
                            
                            {{-- LOOP 1: BERDASARKAN NAMA KAMUS --}}
                            @foreach($jenis_usulan['wajib'] as $kamus_nama => $items)
                                
                                @php
                                    // Hitung Subtotal per Kamus menggunakan Collection Laravel
                                    $subTotalKamus = collect($items)->sum('penerima_rab');
                                    $subTotalVolume = collect($items)->sum('penerima_volume');
                                    $grandTotalWajib += $subTotalKamus;
                                @endphp

                                {{-- BARIS INDUK (NAMA KAMUS) --}}
                                <tr style="background-color: #fafafa;">
                                    <td style="text-align: center; font-weight:bold;">{{ $no++ }}</td>
                                    <td style="font-weight:bold;">
                                        {{ $kamus_nama }}
                                    </td>
                                    <td style="text-align: center;">{{  $subTotalVolume }}</td> {{-- Volume dikosongkan di baris judul --}}
                                    <td style="text-align: right; font-weight:bold;">
                                        {{-- Opsi: Tampilkan total per kamus di sini --}}
                                        {{ number_format($subTotalKamus, 0, ',', '.') }}
                                    </td>
                                </tr>

                                {{-- LOOP 2: RINCIAN PENERIMA/LOKASI --}}
                                @foreach($items as $detail)
                                    <tr style="display:none;">
                                        <td></td> {{-- Kosongkan No --}}
                                        <td style="padding-left: 20px;">
                                            <div style="font-size: 11px;">
                                                &bull; Lokasi: {{ $detail->penerima_lokasi }}
                                            </div>
                                            <div style="font-size: 10px; color: #555; font-style: italic;">
                                                Manfaat: {{ $detail->manfaat }}
                                            </div>
                                        </td>
                                        <td style="text-align: center; font-size: 11px;">
                                            {{ $detail->penerima_volume }}
                                        </td>
                                        <td style="text-align: right; font-size: 11px;">
                                            {{ number_format($detail->penerima_rab, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach

                            @endforeach
                            {{-- END LOOP KAMUS --}}

                        @else
                            <tr><td colspan="4" style="text-align:center">Tidak ada usulan wajib</td></tr>
                        @endif
                    </tbody>
                    <tfoot>
                        <tr style="background-color: #eee;">
                            <td colspan="3" style="text-align:right; font-weight:bold;">Grand Total Usulan Wajib</td>
                            <td style="text-align:right; font-weight:bold;">
                                Rp. {{ number_format($grandTotalWajib, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
                <br>
                {{-- BAGIAN BODY TABEL (Contoh untuk Usulan Wajib) --}}
                <div style="font-weight: bold; margin-bottom: 5px;">B. Usulan Pilihan</div>
                <table width="100%" border="1" cellpadding="3" cellspacing="0">
                    <thead>
                        <tr style="background-color: #f0f0f0;">
                            <th width="5%">No</th>
                            <th>Uraian Kegiatan / Kamus Usulan</th>
                            <th width="15%">Volume</th>
                            <th width="20%">Biaya (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $grandTotalPilihan = 0; 
                            $no = 1; 
                        @endphp

                        @if(isset($jenis_usulan['pilihan']))
                            
                            {{-- LOOP 1: BERDASARKAN NAMA KAMUS --}}
                            @foreach($jenis_usulan['pilihan'] as $kamus_nama => $items)
                                
                                @php
                                    // Hitung Subtotal per Kamus menggunakan Collection Laravel
                                    $subTotalKamus = collect($items)->sum('penerima_rab');
                                    $subTotalVolume = collect($items)->sum('penerima_volume');
                                    $grandTotalPilihan += $subTotalKamus;
                                @endphp

                                {{-- BARIS INDUK (NAMA KAMUS) --}}
                                <tr style="background-color: #fafafa;">
                                    <td style="text-align: center; font-weight:bold;">{{ $no++ }}</td>
                                    <td style="font-weight:bold;">
                                        {{ $kamus_nama }}
                                    </td>
                                    <td style="text-align: center;">{{  round($subTotalVolume,2) }}</td> {{-- Volume dikosongkan di baris judul --}}
                                    <td style="text-align: right; font-weight:bold;">
                                        {{-- Opsi: Tampilkan total per kamus di sini --}}
                                        {{ number_format($subTotalKamus, 0, ',', '.') }}
                                    </td>
                                </tr>

                                {{-- LOOP 2: RINCIAN PENERIMA/LOKASI --}}
                                @foreach($items as $detail)
                                    <tr >
                                        <td></td> {{-- Kosongkan No --}}
                                        <td style="padding-left: 20px;">
                                            <div style="font-size: 11px;">
                                                &bull; Lokasi: {{ $detail->penerima_lokasi }}
                                            </div>
                                            <div style="font-size: 10px; color: #555; font-style: italic;">
                                                Manfaat: {{ $detail->manfaat }}
                                            </div>
                                        </td>
                                        <td style="text-align: center; font-size: 11px;">
                                            {{ round($detail->penerima_volume,2) }}
                                        </td>
                                        <td style="text-align: right; font-size: 11px;">
                                            {{ number_format($detail->penerima_rab, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach

                            @endforeach
                            {{-- END LOOP KAMUS --}}

                        @else
                            <tr><td colspan="4" style="text-align:center">Tidak ada usulan wajib</td></tr>
                        @endif
                    </tbody>
                    <tfoot>
                        <tr style="background-color: #eee;">
                            <td colspan="3" style="text-align:right; font-weight:bold;">Grand Total Usulan Pilihan</td>
                            <td style="text-align:right; font-weight:bold;">
                                Rp. {{ number_format($grandTotalPilihan, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>


              

            </div>

            {{-- PAGE BREAK --}}
            {{-- Berikan page break kecuali untuk halaman terakhir --}}
            @if( !($loop->parent->last && $loop->last) )
                <div class="page-break"></div>
            @endif

        @endforeach 
        {{-- End Loop Desa --}}

    @endforeach 
    {{-- End Loop Kecamatan --}}

</body>
</html>