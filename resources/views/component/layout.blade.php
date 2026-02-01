<!DOCTYPE html>
<html dir="ltr" lang="en" class="no-outlines">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $data['title'] }} | Desa Mantra</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="author" content="">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <link rel="icon" type="image/png" href="{{ asset('jombang.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.11.3/datatables.min.css" />

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/perfect-scrollbar.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/horizontal-timeline.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/summernote-bs4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('css/util.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/sweetalert/sweetalert.css') }}">
    <script src="{{ asset('plugins/sweetalert/sweetalert-dev.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/bootstrap-datetimepicker.min.css') }}" />
    {{-- <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css"> --}}
    <link rel="stylesheet" href="{{ asset('css/chosen/chosen.css') }}" />

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

    <style media="screen">
        table.display {
            margin: 0 auto;
            width: 500px;
            clear: both;
            border-collapse: collapse;
            table-layout: fixed;
            word-wrap: break-word;
        }

        tr>th {
            text-align: center;
        }

        tr>td.center {
            text-align: center !important;
        }

        tr>td .right {
            text-align: right;
        }

        div.dataTables_wrapper {
            width: 98%;
            margin: 0 auto;
        }

        /* @import url(https://fonts.googleapis.com/css?family=Dancing+Script|Roboto); */
        body {
            /* font-family: "Open Sans", "Helvetica Neue", Helvetica, Arial, sans-serif;
        font-size: 12px;
        line-height: 21px;
        text-decoration: none solid rgb(87, 87, 87);
        text-align: left;
        vertical-align: middle;
        word-spacing: 0px; */
            font-family: "Nunito Sans", -apple-system, system-ui, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
            font-size: 14px;
            /* font-weight: 700; */
            line-height: 20px;
            text-decoration: none solid rgb(103, 117, 124);
            vertical-align: middle;
            word-spacing: 0px;
        }

        @media only screen and (max-width: 600px) {
            .clearfix {
                margin-bottom: 100px !important;
            }

            .nav-tabs>li {
                margin-top: 20px !important;
            }

            .nav-tabs>li {
                width: 300px !important;
            }
        }


        .btn-ket {
            font-size: 11px !important;
            height: 24px !important;
            padding: 1px 10px !important;
        }

        .blue-gradient {
            background: linear-gradient(40deg, #ffffff, #ffffff) !important;
            /* background: linear-gradient(40deg,#45cafc,#303f9f)!important; */

            ;
        }

        .bluegradient {
            /* background: linear-gradient(10deg,#05c715,#f8ad3c)!important; */
            /* background: linear-gradient(40deg,#45aaaa,#45cafc)!important; */
            color: rgb(255, 255, 255) !important;

            /* background-repeat: repeat-y; */

        }

        .panel,
        .label-text {
            color: #000;
        }


        /*.navbar--header, .sidebar--profile{
            background-color: #303f9f;
       }*/
        .btn {
            border-radius: 5px !important;
        }

        .sidebar {
            background: white !important;
        }

        .sidebar--nav {
            background: white !important;
            color: green !important;

        }

        .sidebar--nav ul ul li {
            border-bottom: 0px !important;
            border-top: 0px !important;
        }

        .aktif {
            color: green !important;
            background: white !important;
        }

        #mydiv {
            position: fixed;
            z-index: 9999;
            /* background-color: #f1f1f1; */
            /* border: 1px solid #d3d3d3; */
            text-align: center;
        }

        #waktu {
            cursor: move;
            width: 100px;
            padding: 10px;
            border-bottom-left-radius: 10px;
            border-bottom-right-radius: 10px;
            z-index: 10;
            background-color: #000000e7;
            color: #fff;
            font-size: 13px;
            text-align: center;
            font-weight: bold;
            opacity: .8;
        }

    </style>
    <style>
        #option {
            padding: 0px !important;
        }

        .button {
            background-color: #1c87c9;
            -webkit-border-radius: 60px;
            border-radius: 60px;
            border: none;
            color: #eeeeee;
            cursor: pointer;
            display: inline-block;
            /* font-family: sans-serif;
         font-size: 20px;
         padding: 10px 10px; */
            text-align: center;
            text-decoration: none;
        }

        @keyframes glowing {
            0% {
                /* background-color: #2ba805; */
                box-shadow: 0 0 5px #0526a8;
            }

            50% {
                /* background-color: #47c720; */
                box-shadow: 0 0 20px #112fda;
            }

            100% {
                /* background-color: #1f7405; */
                box-shadow: 0 0 5px #1505a8;
            }
        }

        .button {
            /* animation: glowing 1300ms infinite; */

        }

        .miniStats--panel:hover {
            /* box-shadow: 0 0 50px #0526a8; */
            box-shadow: rgba(240, 46, 170, 0.4) 0px 5px, rgba(240, 46, 170, 0.3) 0px 10px, rgba(240, 46, 170, 0.2) 0px 15px, rgba(240, 46, 170, 0.1) 0px 20px, rgba(240, 46, 170, 0.05) 0px 25px;
        }


        .aktif {
            /* box-shadow: 0 0 50px #0526a8; */
            box-shadow: rgba(240, 46, 170, 0.4) 0px 5px, rgba(240, 46, 170, 0.3) 0px 10px, rgba(240, 46, 170, 0.2) 0px 15px, rgba(240, 46, 170, 0.1) 0px 20px, rgba(240, 46, 170, 0.05) 0px 25px;
            /* animation: glowing 3700ms infinite !important; */
        }

        @media only screen and (min-width: 900px) {
            .logo-jombang {
                margin-top: -60px;

            }
        }

        @media only screen and (max-width: 900px) {
            .logo-jombang {
                margin-top: -30px;

            }
        }

    </style>
    @yield('extended_css')
    <?php
    
    $jam = date('M d, Y H:i:s');
    error_reporting(0);
    if (Auth::getUser()->level_user == 6) {
        $getkecamatan_id = DB::table('reff_desa')
            ->where('id', Auth::getUser()->desa_id)
            ->first();
        $getkecamatan = DB::table('reff_kecamatan')
            ->where('id', $getkecamatan_id->kecamatan_id)
            ->first();
        $tahapan = DB::table('tahapan')
            ->where('tahapan_jenis', 'input')
            ->where('kecamatan_id', $getkecamatan->id)
            ->first();
        $jadwaldesa = DB::table('jadwal_desa')
            ->where('desa_id', Auth::getUser()->desa_id)
            ->first();
        $now = date('Y-m-d H:i:s');
    
        if (strtotime($tahapan->tgl_akhir) > strtotime($now)) {
            $jam = date('M d, Y H:i:s', strtotime($tahapan->tgl_akhir));
        } elseif (strtotime($jadwaldesa->tgl_akhir) > strtotime($now)) {
            $jam = date('M d, Y H:i:s', strtotime($jadwaldesa->tgl_akhir));
        }
    } elseif (Auth::getUser()->level_user == 5) {
        $tahapan = DB::table('tahapan')
            ->where('tahapan_jenis', 'verifikasi')
            ->where('kecamatan_id', Auth::getUser()->kecamatan_id)
            ->first();
    
        $now = date('Y-m-d H:i:s');
        if ($tahapan) {
            $jam = date('M d, Y H:i:s', strtotime($tahapan->tgl_akhir));
        }
    }
    
    ?>
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Pilih Lokasi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="googleMap" style="width:100%;height:400px;"></div>

                    <form action="" method="post">
                        <input type="text" id="lat" name="lat" value="">
                        <input type="text" id="lng" name="lng" value="">
                        <input type="hidden" id="penerimake" value="">
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Lokasi Penerima Manfaat</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="googleMap2" style="width:100%;height:400px;"></div>

                </div>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    
    <script type="text/javascript">
        // Variabel global
        var marker;
        var mapSelect; // Untuk map pemilihan lokasi
        var mapShow;   // Untuk map menampilkan lokasi

        // Fungsi menampilkan peta (Read Only dengan InfoWindow)
        function initMap(lat, long, p, r, k, d) {
            // Hapus map instance jika sudah ada sebelumnya agar tidak error saat dibuka berulang
            if (mapShow) {
                mapShow.remove();
            }

            // Inisialisasi map di div 'googleMap2'
            mapShow = L.map('googleMap2').setView([lat, long], 17);

            // Tambahkan Tile Layer (OpenStreetMap)
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(mapShow);

            const contentString =
                '<div id="content">' +
                '<div id="siteNotice">' +
                "</div>" +
                '<h4 id="firstHeading" class="firstHeading">' + p + '</h4>' +
                '<div id="bodyContent">' +
                "<h6>Rab : " + r + "</h6>" +
                "<p>" + k + "</p>" +
                "<h6>Lokasi : " + d + "</h6>" +
                "</div>" +
                "</div>";

            // Tambahkan Marker
            const markerShow = L.marker([lat, long]).addTo(mapShow);

            // Tambahkan Popup
            markerShow.bindPopup(contentString);
            
            // Event listener klik marker
            markerShow.on('click', function() {
                this.openPopup();
            });

            // FIX: Leaflet perlu invalidateSize saat modal dibuka agar tile merender dengan benar
            setTimeout(function(){ mapShow.invalidateSize()}, 200);
            
            // Fix tambahan khusus modal bootstrap
            $('#exampleModal2').on('shown.bs.modal', function(){
                setTimeout(function() {
                    mapShow.invalidateSize();
                }, 10);
            });
        }

        // Fungsi menaruh marker saat pemilihan lokasi
        function taruhMarker(peta, posisiTitik) {
            if (marker) {
                // pindahkan marker
                marker.setLatLng(posisiTitik);
            } else {
                // buat marker baru
                marker = L.marker(posisiTitik).addTo(peta);
            }
            
            ke = $('#penerimake').val();
            
            // isi nilai koordinat ke form
            // Di Leaflet, latLng object memiliki properti .lat dan .lng (bukan function)
            document.getElementById("lat").value = posisiTitik.lat;
            document.getElementById("lng").value = posisiTitik.lng;
            $('.lat' + ke).val(posisiTitik.lat);
            $('.long' + ke).val(posisiTitik.lng);
            
            $('#exampleModal').modal('hide');
        }

        // Fungsi inisialisasi peta pemilihan lokasi (Write Mode)
        function initialize() {
            var defaultLat = <?= $getkecamatan_id->desa_lat ? $getkecamatan_id->desa_lat : -7.546839 ?>;
            var defaultLng = <?= $getkecamatan_id->desa_long ? $getkecamatan_id->desa_long : 112.226479 ?>;

            // Jika map sudah ada, tidak perlu init ulang, cukup set view
            if (!mapSelect) {
                mapSelect = L.map('googleMap').setView([defaultLat, defaultLng], 17);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(mapSelect);

                // event listener ketika peta diklik
                mapSelect.on('click', function(e) {
                    taruhMarker(mapSelect, e.latlng);
                });
            } else {
                mapSelect.setView([defaultLat, defaultLng], 17);
            }
            
            // Fix agar peta muncul sempurna di dalam modal
            $('#exampleModal').on('shown.bs.modal', function(){
                setTimeout(function() {
                    mapSelect.invalidateSize();
                }, 10);
            });
        }

        // Jalankan initialize saat window load
        $(window).on('load', function() {
            initialize();
        });
    </script>
</head>

<body @if (app('request')->pivot) class="sidebar-mini" @endif>
    <div class="wrapper">

        @include('component.navbar')

        <aside class="sidebar" data-trigger="scrollbar">
            @include('component.sidebar')
        </aside>

        <main class="main--container">
            <div style=" display: block; margin-left: auto;margin-right: auto;">
                <div id="mydiv" style="display: none;">
                    <div id="waktu">00:00:00</div>
                </div>
            </div>
            @yield('content')

            <footer class="main--footer main--footer-light p-t-15 p-b-15">
                <p>Desa Mantra  &copy; {{date('Y')}} Pemerintah Kabupaten Jombang</p>
            </footer>
        </main>
    </div>

    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.maskMoney.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.sparkline.min.js') }}"></script>
    <script src="{{ asset('assets/js/summernote-bs4.min.js') }}"></script>
    <script src="{{ asset('assets/js/raphael.min.js') }}"></script>
    <script src="{{ asset('assets/js/summernote-bs4.min.js') }}"></script>
    <script src="{{ asset('assets/js/horizontal-timeline.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('js/animate.js') }}"></script>
    <script src="{{ asset('js/validate.js') }}"></script>
    <script src="{{ asset('js/datagrid.js') }}"></script>
    <script src="{{ asset('js/bootstrap-datetimepicker.min.js') }}"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.11.3/datatables.min.js"></script>

    <script src="{{ asset('js/chosen.jquery.min.js') }}"></script>
    <script type="text/javascript">
        $('[data-toggle="tooltip"]').tooltip();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function Kosong() {
            swal({
                title: "SORRY !",
                text: "The Feature can't be Used Yet !!",
                type: "warning",
                timer: 2000,
                showConfirmButton: false
            });
        }

        function Alert(title, contex) {
            swal({
                title: title,
                text: contex,
                type: "warning",
                // timer: 2000,
                showConfirmButton: true
            });
        }

        @if (!empty(Session::get('message')))
            swal({
            title: "{{ Session::get('title') }}",
            text: "{{ Session::get('message') }}",
            type: "{{ Session::get('type') }}",
            timer: 2000,
            showConfirmButton: false
            });
        @endif
    </script>
    @if (Auth::getUser()->level_user == 6 || Auth::getUser()->level_user == 5)
        <script>
            $(document).ready(function() {
                setTimeout(() => {
                    $('#mydiv').show();
                    $('#mydiv').animateCss('bounceInDown');
                }, 1000);

            })

            // Set the date we're counting down to
            var countDownDate = new Date("{!! $jam !!}").getTime();

            // Update the count down every 1 second
            var x = setInterval(function() {

                // Get today's date and time
                var now = new Date().getTime();

                // Find the distance between now and the count down date
                var distance = countDownDate - now;

                // Time calculations for days, hours, minutes and seconds
                var days = Math.floor(distance / (1000 * 60 * 60 * 24));
                var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                var seconds = Math.floor((distance % (1000 * 60)) / 1000);

                // Display the result in the element with id="demo"
                if (days > 0) {
                    document.getElementById("waktu").innerHTML = days + " Hari <br>" + ("0" + hours).slice(-2) + ":" +
                        ("0" + minutes).slice(-2) + ":" + ("0" + seconds).slice(-2) + "";

                } else {
                    document.getElementById("waktu").innerHTML = ("0" + hours).slice(-2) + ":" +
                        ("0" + minutes).slice(-2) + ":" + ("0" + seconds).slice(-2) + "";

                }



                // If the count down is finished, write some text
                if (distance < 0) {
                    clearInterval(x);
                    document.getElementById("waktu").innerHTML = "Selesai";
                }
            }, 1000);
        </script>
    @endif
    <script>
        // Make the DIV element draggable:
        dragElement(document.getElementById("mydiv"));

        function dragElement(elmnt) {
            var pos1 = 0,
                pos2 = 0,
                pos3 = 0,
                pos4 = 0;
            if (document.getElementById(elmnt.id + "header")) {
                // if present, the header is where you move the DIV from:
                document.getElementById(elmnt.id + "header").onmousedown = dragMouseDown;
            } else {
                // otherwise, move the DIV from anywhere inside the DIV:
                elmnt.onmousedown = dragMouseDown;
            }

            function dragMouseDown(e) {
                e = e || window.event;
                e.preventDefault();
                // get the mouse cursor position at startup:
                pos3 = e.clientX;
                pos4 = e.clientY;
                document.onmouseup = closeDragElement;
                // call a function whenever the cursor moves:
                document.onmousemove = elementDrag;
            }

            function elementDrag(e) {
                e = e || window.event;
                e.preventDefault();
                // calculate the new cursor position:
                pos1 = pos3 - e.clientX;
                pos2 = pos4 - e.clientY;
                pos3 = e.clientX;
                pos4 = e.clientY;
                // set the element's new position:
                elmnt.style.top = (elmnt.offsetTop - pos2) + "px";
                elmnt.style.left = (elmnt.offsetLeft - pos1) + "px";
            }

            function closeDragElement() {
                // stop moving when mouse button is released:
                document.onmouseup = null;
                document.onmousemove = null;
            }
        }
    </script>
    @yield('extended_js')


</body>

</html>