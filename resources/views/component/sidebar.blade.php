@php
$tahunaktif = App\Models\TahunAktif::where('is_aktif', '1')->first()->tahun;
@endphp
<style>
    .sidebar--nav > ul > ul > li > ul > li > a:hover,
    .sidebar--nav > ul > ul > li > ul > li > a.active {
        color: orange;
        font-weight: bold;
    }
</style>

<div class="sidebar--nav">
    <ul>

        <ul style="border-top: white;">
           
                <h3 class="h6 widget--title" style="padding: 20px 0px 10px 20px;">Beranda</h3>
                <li <?php if ($data['submn_active'] == 'dashboard') {
    echo "class='active'";
} ?>>
                    <a href="{{ route('dashboard', $tahunaktif) }}?tahun={{ $tahunaktif }}">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
       

            {{-- user desa --}}
            @if (Auth::getUser()->level_user == 6)
                <h3 class="h6 widget--title" style="padding: 20px 0px 10px 20px;">Desa Mantra</h3>
                <li <?php if ($data['submn_active'] == 'usulan') {
    echo "class='active'";
} ?>>

                    <a href="{{ route('usulan') }}?sts={{ base64_encode(100) }}">
                        <i class="fas fa-edit"></i>
                        <span>Input Usulan</span>
                    </a>

                </li>
                <li <?php if ($data['submn_active'] == 'rekap') {
    echo "class='active'";
} ?>>
                    <a href="{{ route('rekap') }}?sts={{ base64_encode(100) }}">
                        <i class="fas fa-file"></i>
                        <span>Rekap Usulan</span>
                    </a>
                </li>
                <li <?php if ($data['submn_active'] == 'kamus Usulan') {
    echo "class='active'";
} ?>>
                    <a href="{{ route('getkamus') }}">
                        <i class="fas fa-book"></i>
                        <span>Kamus Usulan</span>
                    </a>
                </li>
                <li <?php if ($data['submn_active'] == 'mapping') {
    echo "class='active'";
} ?> class="d-none">
                    <a href="{{ route('getmapping') }}">
                        <i class="fa fa-map-signs"></i>
                        <span>Mapping</span>
                    </a>
                </li>
                <li <?php if ($data['submn_active'] == 'dtks') {
    echo "class='active'";
} ?> class="d-none">
                    <a href="{{ route('getdtks') }}">
                        <i class="fa fa-address-card"></i>
                        <span>DTKS</span>
                    </a>
                </li>
                <li <?php if ($data['submn_active'] == 'file') {
    echo "class='active'";
} ?>  class="d-none">
                    <a href="{{ route('file') }}">
                        <i class="fas fa-download"></i>
                        <span>Download Form</span>
                    </a>
                </li>
                {{-- <li <?php if ($data['submn_active'] == 'serah-terima') {
    echo "class='active'";
} ?>>
                    <a href="{{ route('serah-terima') }}">
                        <i class="fas fa-file"></i>
                        <span>Form Serah Terima</span>
                    </a>
                </li> --}}
            @endif
            {{-- user kecamatan --}}
            @if (Auth::getUser()->level_user == 5)
                <h3 class="h6 widget--title" style="padding: 20px 0px 10px 20px;">DESA MANTRA</h3>
                <li <?php if ($data['submn_active'] == 'kecamatan') {
    echo "class='active'";
} ?>>
                    <a
                        href="{{ route('usulanPerKecamatan') }}?sts={{ base64_encode(100) }}&tahun={{ $tahunaktif }}">
                        <i class="fas fa-check"></i>
                        <span>Verifikasi Usulan</span>
                    </a>
                </li>
                <li <?php if ($data['submn_active'] == 'rekap') {
    echo "class='active'";
} ?>>
                    <a
                        href="{{ route('usulanRekapPerKecamatan') }}?sts={{ base64_encode(100) }}&dsi={{ base64_encode(0) }}&tahun={{ $tahunaktif }}">
                        <i class="fas fa-file"></i>
                        <span>Rekap Usulan</span>
                    </a>
                </li>
            @endif

            {{-- user opd --}}
            @if (Auth::getUser()->level_user == 4)
                <h3 class="h6 widget--title" style="padding: 20px 0px 10px 20px;">DESA MANTRA</h3>
                <li <?php if ($data['submn_active'] == 'opd') {
    echo "class='active'";
} ?>>
                    <a href="{{ route('usulanPerOpd') }}?sts=MTAw&kci=MA==&dsi=MA==">
                        <i class="fas fa-check"></i>
                        <span>Verifikasi Usulan</span>
                    </a>
                </li>
 @if (Auth::getUser()->skpd_id == 47)
                <li <?php if ($data['submn_active'] == 'verifsektor') {
    echo "class='active'";

} ?> >
                    <a href="{{route('verif.sektor')}}">
                        <i class="fa fa-map-signs"></i>
                        <span>Verifikasi Sektor</span>
                    </a>
                </li>

@endif
                <li <?php if ($data['submn_active'] == 'ba') {
    echo "class='active'";
} ?>>
                    <a href="{{ route('uploadba') }}">
                        <i class="fas fa-upload"></i>
                        <span>Upload BA Verifikasi</span>
                    </a>
                </li>
            @endif




            {{-- @if (Auth::getUser()->level_user == 2) --}}
            <?php
            
            $kec = '';
            $des = '';
            $sk = '';
            if (Auth::getUser()->level_user == 4) {
                $sk = Auth::getUser()->skpd_id;
            }
            
            if (Auth::getUser()->level_user == 5) {
                $kec = Auth::getUser()->kecamatan_id;
            }
            
            if (Auth::getUser()->level_user == 6) {
                $des = Auth::getUser()->desa_id;
                $kec = Auth::getUser()->kecamatan_id;
            }
            
            ?>
            {{-- user bidang / Bappeda --}}

            @if (Auth::getUser()->level_user == 3)
                <h3 class="h6 widget--title" style="padding: 20px 0px 10px 20px;">DESA MANTRA</h3>
                <li <?php if ($data['submn_active'] == 'bidang') {
    echo "class='active'";
} ?>>

                    <a href="{{ route('usulanPerBidang') }}?sts={{ base64_encode(100) }}">
                        <i class="fas fa-check"></i>
                        <span>Verifikasi Usulan </span>
                    </a>
                </li>

                 

                <li <?php if ($data['submn_active'] == 'ba') {
    echo "class='active'";
} ?>>
                    <a href="{{ route('uploadba') }}">
                        <i class="fas fa-file"></i>
                        <span>Berita Acara Verifikasi</span>
                    </a>
                </li>
            @endif
            @if (Auth::getUser()->level_user == 2 || Auth::getUser()->level_user == 4 || Auth::getUser()->level_user == 3)
                <li @if ($data['mn_active'] == 'laporan') class='active is-dropdown open' @else class="is-dropdown" @endif
                    style="border-top: white;">
                    <a href="javascript:void(0)">
                        <i class="fa fa-file"></i>
                        <span>Laporan</span>
                    </a>
                    <ul>
                        <li>
                            <a href="{{ route('lapusulanop') }}?tahun={{ $tahunaktif }}&sts=&kec={{ $kec }}&des={{ $des }}&bid=&sk={{ $sk }}"
                                <?php if ($data['submn_active'] == 'lapusulan') {
                                    echo "class='active'";
                                } ?>><i class="fa fa-check-square"></i> Usulan <sup>(Per
                                    Usulan)</sup></a>
                        </li>
                        <li>
                            <a href="{{ route('lappenerimaop') }}?tahun={{ $tahunaktif }}&sts=&kec={{ $kec }}&des={{ $des }}&bid=&sk={{ $sk }}"
                                <?php if ($data['submn_active'] == 'lappenerima') {
                                    echo "class='active'";
                                } ?>><i class="fa fa-check-square"></i> Usulan <sup>(Per
                                    Penerima)</sup></a>
                        </li>
                        @if (Auth::user()->level_user == 3 || Auth::user()->level_user == 4 || Auth::user()->level_user == 2)
                            <li>
                                <a href="{{ route('laporantolak') }}?tahun={{ $tahunaktif }}&sts=&kec={{ $kec }}&des={{ $des }}&bid=&sk={{ $sk }}"
                                    <?php if ($data['submn_active'] == 'laporantolak') {
                                        echo "class='active'";
                                    } ?>><i class="fa fa-check-square"></i> Usulan Ditolak</a>

                                <a href="{{ route('hasilverifikasi') }}?tahun={{ $tahunaktif }}&sts=&kec={{ $kec }}&des={{ $des }}&bid=&sk={{ $sk }}"
                                    <?php if ($data['submn_active'] == 'hasilverifikasi') {
                                        echo "class='active'";
                                    } ?>> <i class="fa fa-check-square"></i> Hasil Verifikasi</a>

                            </li>
                        @endif
                    </ul>
                </li>
            @endif
            {{-- @endif --}}


            {{-- user bidang / Bappeda --}}
           

            @if (Auth::getUser()->level_user == 2 || Auth::getUser()->level_user == 1)
                <li @if ($data['mn_active'] == 'monitoring') class='active is-dropdown open' @else class="is-dropdown" @endif
                    style="border-top: white;">
                    <a href="javascript:void(0)">
                        <i class="fa fa-desktop"></i>
                        <span>Monitoring</span>
                    </a>
                    <ul>
                      
                        <li>
                            <a href="{{ route('realisasinew') }}?tahun={{ $tahunaktif }}&kec={{ Auth::getUser()->level_user == 5 || Auth::getUser()->level_user == 6 ? Auth::getUser()->kecamatan_id : '' }}"
                                <?php if ($data['submn_active'] == 'realisasinew') {
                                    echo "class='active'";
                                } ?>><i class="fa fa-check-square"></i>Lihat Realisasi</a>
                        </li>
                    </ul>
                </li>
            @endif

            @include('component.sidebar.admin')
            @include('component.sidebar.operator')


            @if (Auth::getUser()->level_user == 4)
                <li style="display: none;"
                    @if ($data['mn_active'] == 'laporan') class='active is-dropdown open' @else class="is-dropdown" @endif
                    style="border-top: white;">
                    <a href="javascript:void(0)">
                        <i class="fa fa-file"></i>
                        <span>Laporan</span>
                    </a>
                    <ul>
                        <li>
                            <a href="{{ route('lapusulan') }}?sts={{ base64_encode('100') }}"
                                <?php if ($data['submn_active'] == 'lapusulan') {
                                    echo "class='active'";
                                } ?>><i class="fa fa-check-square"></i> Usulan</a>
                        </li>
                    </ul>
                </li>
            @endif

            {{-- user opd --}}
            @if (Auth::getUser()->level_user == 4)
                
            @endif

 
            @if (Auth::getUser()->level_user == 99)
                <h3 class="h6 widget--title" style="padding: 20px 0px 10px 20px;">Menu</h3>
                <li <?php if ($data['submn_active'] == 'buat usulan') {
    echo "class='active'";
} ?>>
                    <a href="{!! route('pengajuan', [date('Y'), 'APBD']) !!}?sts={{ base64_encode('semua') }}">
                        <i class="fa fa-plus"></i>
                        <span>Buat Usulan</span>
                    </a>
                </li>
            @endif

            @if (Auth::getUser()->level_user == 2 || Auth::getUser()->level_user == 1)
                <li @if ($data['mn_active'] == 'changelog') class='active' @else class="" @endif style="border-top: white;">
                    <a href="{{ route('changelog') }}">
                        <i class="fa fa-history"></i>
                        <span>Changelog</span>
                    </a>
                </li>
            @endif
        </ul>
        </li>
    </ul>
</div>
