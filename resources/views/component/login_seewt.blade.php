<!DOCTYPE html>
<html dir="ltr" lang="en" class="no-outlines">

  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $data['title'] }} | Jombang Desa Mantra </title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="author" content="">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <link rel="icon" type="image/png" href="{{ asset('/uploads/.gif') }}"/>
    {{-- <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700%7CMontserrat:400,500"> --}}
    <link rel="stylesheet" href="{{ asset('/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/jquery-ui.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/perfect-scrollbar.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/morris.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/jquery-jvectormap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/horizontal-timeline.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/weather-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/dropzone.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/ion.rangeSlider.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/ion.rangeSlider.skinFlat.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/fullcalendar.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('/plugins/sweetalert/sweetalert.css') }}">
    <script src="{{ asset('/plugins/sweetalert/sweetalert-dev.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('/css/util.css') }}">

   @include('component.css')
   <?php 
$quote= [
   ['Cinta itu keikhlasan, tak ada paksaan ataupun rasa pelampiasan', 'B.J. Habibie'],
   ['Cinta tidak berupa tatapan satu sama lain, tetapi memandang ke luar bersama ke arah yang sama','B.J. Habibie'],
  ['Kegagalan hanya terjadi bila kita menyerah', 'B.J. Habibie'],
   ['Ketika seseorang menghina kamu, itu adalah sebuah pujian bahwa selama ini mereka menghabiskan banyak waktu untuk memikirkan kamu, bahkan ketika kamu tidak memikirkan mereka' , 'B.J.Habibie'],
   ['Tak perlu yang sempurna, cukup temukan orang yang selalu membuatmu bahagia dan berarti lebih dari siapapun' , 'B.J.Habibie'],
   ['Salah satu kunci kebahagiaan adalah menggunakan uangmu untuk pengalaman bukan untuk keinginan' , 'B.J.Habibie'],
   ['Kekurangan terhadap pasangan mejadi sesuatu yang membuat hubungan seharusnya lebih melengkapi' , 'B.J.Habibie'],
   ['Masa lalu saya adalah milik saya, masa lalu kamu adalah milik kamu, tapi masa depan adalah milik kita' , 'B.J.Habibie'],
   ['Walaupun raga telah terpisahkan oelh kematian, namun cinta sejati tetap akan tersimpan secara abadi di relung hati' , 'B.J.Habibie'],
   ['Nafsu hanya akan membawa kebahagiaan sesaat. Tetapi, cinta yang tulus dan sejati akan memberikan kebahagiaan yang sebenarnya' , 'B.J.Habibie'],
   ['Seseorang yang luar biasa itu sederhana dalam ucapannya, tetapi hebat dalam tindakannya' , 'Anonymous'],
   ['Jangan takut akan perubahan. Kita mungkin kehilangan sesuatu yang baik, namun kita akan peroleh sesuatu yang lebih baik lagi' , 'Anonymous'],
   ['Saat seseorang mencintaimu, mereka tak harus mengatakannya. Kamu akan tahu dari cara mereka memperlakukanmu' , 'Anonymous'],
   ['Sadar akan kekurangan lebih baik daripada bangga akan kelebihan' , 'Anonymous'],
];
$rand=rand((count($quote)-1),0);
?>
  </head>
  <body>
    <div class="quote"><i style="font-size: 48px;">"</i>
      {{$quote[$rand][0]}}<i style="font-size: 48px;">"</i>
      <br>
      <br>
      <small>_{{$quote[$rand][1]}}</small>
    </div>
    <div class="container-fluid">
    <div id="clouds">
      <div class="cloud x1"></div>
      <!-- Time for multiple clouds to dance around -->
      <div class="cloud x2"></div>
      <div class="cloud x3"></div>
      <div class="cloud x4"></div>
      <div class="cloud x5"></div>
    </div>
   <div class="panda" style="margin-top: -250px;">
      <div class="ear"></div>
      <div class="face">
        <div class="eye-shade"></div>
        <div class="eye-white">
          <div class="eye-ball"></div>
        </div>
        <div class="eye-shade rgt"></div>
        <div class="eye-white rgt">
          <div class="eye-ball"></div>
        </div>
        <div class="nose"></div>
        <div class="mouth"></div>
      </div>
      <div class="body"> </div>
      <div class="foot">
        <div class="finger"></div>
      </div>
      <div class="foot rgt">
        <div class="finger"></div>
      </div>
    </div>
    <form class="form-login" autocomplete="off" >
      <div class="hand"></div>
      <div class="hand rgt"></div>
      <div style="display: block;"><h3><span>Login  </span>  <a href="javascript:void(0)" style="font-size: 12px;"  data-toggle="modal" data-target="#form-batalkanProses">Lihat Jadwal</a>
      </h3></div>
      <div class="form-group">
        <input required="required" name="username" class="form-control"/>
        <label class="form-label">Username    </label>
      </div>
      <div class="form-group">
        <input id="password" name="password" type="password" required="required" class="form-control"/>
        <label class="form-label">Password</label>
        <p class="alert" id="alert"></p>
        <button class="btn" id="btn-login">Login </button>
        <button type="button" class="btn" id="btn-lupa">Lupa Password? </button>
       <br>
      </div>
    </form>

    <form class="form-lupa" autocomplete="off" style="display: none;">
      <div class="hand"></div>
      <div class="hand rgt"></div>
      <h1>Lupa Password</h1>
      <div class="form-group">
        <input required="required" name="username" class="form-control"/>
        <label class="form-label">Username    </label>
      </div>
      <div class="form-group">
        <input id="password" name="desa_telp" type="text" required="required" class="form-control"/>
        <label class="form-label">Nomor Hp Lurah</label>
        <p class="alert" id="alert"></p>
        <button type="button" class="btn" id="btn-reset">Reset</button>
        <button type="button" class="btn" id="btn-batal">Tutup</button>
       <br>
      </div>
    </form>
  </div>


  <footer style="color:white; position: relative; padding-left:10px;">
&copy; 2021 Sistem Jombang Berkarakter dan Berdaya Saing made With <span style="color: red; font-size:16px;">&#x2764;</span>
  </footer>
  <div id="form-batalkanProses" class="modal " role="dialog" >
      <div class="modal-dialog" style="z-index: 999" >
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Jadwal Input Usulan Desa Mantra</h4>
          </div>
          <div class="modal-body">
           <table class="table table-bordered">
             <thead style="font-weight: bold;" align="center">
               <tr>
                 <th>No</th>
                 <th>Kecamatan</th>
                 <th>Jadwal</th>
               </tr>
             </thead>
             <tbody>
               @foreach ($data['jadwal'] as $i=>$kec)
               <tr>
                 <td>{{++$i}}</td>
                 <td>{{$kec->kecamatan_nama}}</td>
                 <td>{{date('d M Y H:i',strtotime($kec->tgl_awal))}} - {{date('d M Y H:i',strtotime($kec->tgl_akhir))}}</td>
               </tr>
               @endforeach
             </tbody>
           </table>
          </div>
          <div class="modal-footer"  >
              <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
          
          </div>
        </div>
      </div>
    </div>

    <script src="{{ asset('/assets/js/jquery.min.js') }}"> </script>
    <script src="{{ asset('/assets/js/jquery-ui.min.js') }}"> </script>
    <script src="{{ asset('/assets/js/bootstrap.bundle.min.js') }}"> </script>
    <script src="{{ asset('/assets/js/perfect-scrollbar.min.js') }}"> </script>
    <script src="{{ asset('/assets/js/jquery.sparkline.min.js') }}"> </script>
    <script src="{{ asset('/assets/js/raphael.min.js') }}"> </script>
    <script src="{{ asset('/assets/js/morris.min.js') }}"> </script>
    <script src="{{ asset('/assets/js/select2.min.js') }}"> </script>
    <script src="{{ asset('/assets/js/jquery-jvectormap.min.js') }}"> </script>
    <script src="{{ asset('/assets/js/jquery-jvectormap-world-mill.min.js') }}"> </script>
    <script src="{{ asset('/assets/js/horizontal-timeline.min.js') }}"> </script>
    <script src="{{ asset('/assets/js/jquery.validate.min.js') }}"> </script>
    <script src="{{ asset('/assets/js/jquery.steps.min.js') }}"> </script>
    <script src="{{ asset('/assets/js/dropzone.min.js') }}"> </script>
    <script src="{{ asset('/assets/js/ion.rangeSlider.min.js') }}"> </script>
    <script src="{{ asset('/assets/js/datatables.min.js') }}"> </script>
    <script src="{{ asset('/assets/js/main.js') }}"> </script>
    <script src="{{ asset('/js/animate.js') }}"></script>
    <script src="{{ asset('/js/validate.js') }}"></script>
    
    <script type="text/javascript">
    $('#btn-lupa').on('click',function () {
      $('.form-login').hide();
      $('.form-lupa').show();
    })
    $('#btn-batal').on('click',function () {
      $('.form-login').show();
      $('.form-lupa').hide();
    })
    $("#password").focusin(function () {
      $(".form-login").addClass("up");
    });
$("#password").focusout(function () {
  $(".form-login").removeClass("up");
});

// Panda Eye move
$(document).on("mousemove", function (event) {
  var dw = $(document).width() / 15;
  var dh = $(document).height() / 15;
  var x = event.pageX / dw;
  var y = event.pageY / dh;
  $(".eye-ball").css({
    width: x,
    height: y
  });
});

// validation

// $(".btn").click(function () {
  
// });

      $.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
      });

      var widthLogoUtama = $('.LogoUtama').width();
      var MarLeft = widthLogoUtama/2;
      $('.LogoUtama').attr('style','margin-left:-'+MarLeft+'px');

      $('#btn-login').click(function(e){
        $('#alert').html("Tunggu Sebentar Ya..");
        $("form").addClass("wrong-entry");
        e.preventDefault();
        $('.btn-save').html('Please wait...').attr('disabled', true);
        var data  = new FormData($('.form-login')[0]);
        $.ajax({
          url: "{{ route('doLogin') }}",
          type: 'POST',
          data: data,
          async: true,
          cache: false,
          contentType: false,
          processData: false,
        
        }).done(function(data){
          $("form").removeClass("wrong-entry");
          $('.form-login').validate(data, 'has-error');
          if(data.status == 'success'){
            // swal('Berhasil !', data.message, 'success');
            $('#alert').html("Yey!! Berhasil....");
            $("form").addClass("wrong-entry");
              setTimeout(function () {
                $("form").removeClass("wrong-entry");
            window.location.replace("{!! url($data['next_url']) !!}");
              }, 3000);
          } else if(data.status == 'error') {
            $('#btn-login').html('Login').removeAttr('disabled');
            // swal('Waduh !', data.message, 'warning');
            
          $('#alert').html("username / Password Salah!!");
            $("form").addClass("wrong-entry");
              setTimeout(function () {
                $("form").removeClass("wrong-entry");
              }, 3000);
          } else {
            var n = 0;
            for(key in data){
              if (n == 0) {var dt0 = key;}
              n++;
            }
            $('#btn-login').html('Login').removeAttr('disabled');
          $('#alert').html("username / Password Salah!!");
            // swal('Waduh !', 'Kolom '+dt0+' Tidak Boleh Kosong !!', 'error');
            $("form").addClass("wrong-entry");
              setTimeout(function () {
                $("form").removeClass("wrong-entry");
              }, 3000);
          }
        }).fail(function() {
          // swal("MAAF !","Terjadi Kesalahan, Silahkan Ulangi Kembali !!", "warning");
          $('#alert').html("username / Password Salah!!");
          $("form").addClass("wrong-entry");
            setTimeout(function () {
              $("form").removeClass("wrong-entry");
            }, 3000);
          $('#btn-login').html('Login').removeAttr('disabled');
        });
      });
     
      $('#btn-reset').click(function(e){
        e.preventDefault();
        $('.btn-save').html('Please wait...').attr('disabled', true);
        var data  = new FormData($('.form-lupa')[0]);
        $.ajax({
          url: "{{ route('doReset') }}",
          type: 'POST',
          data: data,
          async: true,
          cache: false,
          contentType: false,
          processData: false,
        
        }).done(function(data){
          if(data.status == 'success'){
            swal({
              title: "Perhatian !",
              text: 'Password Anda Sekarang '+data.message,
              type: "warning",
              showConfirmButton: true
            }, function () {
            location.reload()
          }
          );
          }
        })
      });


      function Kosong() {
        swal({
          title: "MAAF !",
          text: "Fitur Belum Bisa Digunakan !!",
          type: "warning",
          timer: 2000,
          showConfirmButton: false,
         
        });
      }

      
    </script>
  </body>
</html>
