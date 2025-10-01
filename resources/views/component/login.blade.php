<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Desa Mantra</title>    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="author" content="">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <link rel="icon" type="image/png" href="{{ asset('jombang.png') }}"/>
    <link rel="stylesheet" href="{{ asset('AssetsDesaMantra')}}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('AssetsDesaMantra')}}/css/unicons.css">
    <link rel="stylesheet" href="{{ asset('AssetsDesaMantra')}}/css/owl.carousel.min.css">
    <link rel="stylesheet" href="{{ asset('AssetsDesaMantra')}}/css/owl.theme.default.min.css">

    <!-- MAIN STYLE -->
    <link rel="stylesheet" href="{{ asset('AssetsDesaMantra')}}/css/tooplate-style.css">

    <!-- google font hand  -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Gochi+Hand&display=swap" rel="stylesheet">

<script src="{{ asset('/assets/js/jquery.min.js') }}"> </script>
<link rel="stylesheet" href="{{ asset('/plugins/sweetalert/sweetalert.css') }}">
<script src="{{ asset('/plugins/sweetalert/sweetalert-dev.js') }}"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
<style>
    body {
      background: linear-gradient(135deg, #f8f9fa, #e9ecef);
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }
    .form-login {
      background-color: #ffffff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
    }
    .form-control {
      border: 1px solid #ced4da;
    }
    .form-control:focus {
      border-color: #80bdff;
      box-shadow: 0 0 5px rgba(0, 123, 255, 0.25);
    }
    .input-group-text {
      background-color: #f8f9fa;
    }
    .custom-btn {
      background-color: #007bff;
      color: white;
      border: none;
    }
    .custom-btn:hover {
      background-color: #0056b3;
    }
    body{
    position: relative; /* Memastikan pseudo-element overlay berada di atas elemen ini */
    background-image: url('{{asset("bg.png")}}'); /* Ganti dengan URL gambar Anda */
    background-size: cover; /* Menyesuaikan gambar agar memenuhi elemen */
    background-position: center; /* Posisi gambar di tengah */
    background-repeat: no-repeat; /* Mencegah pengulangan gambar */
    width: 100%; /* Opsional: jika elemen perlu memenuhi lebar */
    height: 100%; /* Opsional: jika elemen perlu memenuhi tinggi */
}
  </style>
</head>
<body>
  <form class="form-login">
    @csrf
    <h3 class="text-center mb-4">Desa Mantra</h3>
    <p>Silahkan Login Untuk Memulai</p>
    <!-- Username Field -->
    <div class="input-group form-group mb-3">
      <div class="input-group-prepend">
        <span class="input-group-text"><i class="uil uil-user"></i></span>
      </div>
      <input type="text" name="username" class="form-control" placeholder="Username" required>
    </div>
    <!-- Password Field -->
    <div class="input-group form-group mb-2">
      <div class="input-group-prepend">
        <span class="input-group-text"><i class="uil uil-unlock-alt"></i></span>
      </div>
      <input type="password" id="login-password" name="password" class="form-control" placeholder="Password" required>
    </div>
    <!-- Show Password Checkbox -->
    <div class="form-check mb-3">
      <input class="form-check-input" type="checkbox" id="show-password" onclick="togglePassword()">
      <label class="form-check-label" for="show-password">Lihat Password</label>
    </div>
    <!-- Login Button -->
    <div class="form-group mt-5">
      <button type="submit" class="btn custom-btn w-100" id="btn-login">Login</button>
    </div>
  </form>

  <!-- Bootstrap JS -->
  <!-- Password Toggle Script -->
  

    <script src="{{ asset('AssetsDesaMantra')}}/js/jquery-3.3.1.min.js"></script>
    <script src="{{ asset('AssetsDesaMantra')}}/js/popper.min.js"></script>
    <script src="{{ asset('AssetsDesaMantra')}}/js/bootstrap.min.js"></script>
    <script src="{{ asset('AssetsDesaMantra')}}/js/Headroom.js"></script>
    <script src="{{ asset('AssetsDesaMantra')}}/js/jQuery.headroom.js"></script>
    <script src="{{ asset('AssetsDesaMantra')}}/js/owl.carousel.min.js"></script>
    <script src="{{ asset('AssetsDesaMantra')}}/js/smoothscroll.js"></script>
    <script src="{{ asset('AssetsDesaMantra')}}/js/custom.js"></script>
    <script src="{{ asset('/assets/js/jquery.validate.min.js') }}"> </script>

    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
    <script>
    function togglePassword() {
      const passwordField = document.getElementById('login-password');
      if (passwordField.type === 'password') {
        passwordField.type = 'text';
      } else {
        passwordField.type = 'password';
      }
    }
  </script>
    <script type="text/javascript">
    // swal({
    //       title: "MAAF !",
    //       text: "sedang terjadi maintenace System !!",
    //       type: "warning",
    //       timer: 100000,
    //       showConfirmButton: false
    //     });
     function gantiSource(src){
       var html = '<iframe width="100%" height="600" src="'+src+'" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
      document.getElementById("vid").innerHTML = html;
    }
   $(document).ready( function () {
   

    // $('#datatable').DataTable({
    //   "columnDefs": [
    //     { "orderable": false, "targets": [0, 1, 2, 3] }
    // ]
    // });
    $('#datatable2').DataTable();
} );
      $.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
      });

      var widthLogoUtama = $('.LogoUtama').width();
      var MarLeft = widthLogoUtama/2;
      $('.LogoUtama').attr('style','margin-left:-'+MarLeft+'px');

      $('#btn-login').click(function(e){
        e.preventDefault();
        $('#btn-login').html('Please wait...').attr('disabled', true);
        var data  = new FormData($('.form-login')[0]);
        $.ajax({
          url: "{{ route('doLogin') }}",
          type: 'POST',
          data: data,
          async: true,
          cache: false,
          contentType: false,
          processData: false
        }).done(function(data){
          $('.form-login').validate(data, 'has-error');
          if(data.status == 'success'){
            window.location.replace("{!! url($data['next_url']) !!}");
            swal('Berhasil !', data.message, 'success');
          } else if(data.status == 'error') {
            $('#btn-login').html('Login').removeAttr('disabled');
            swal('Waduh !', data.message, 'warning');
          } else {
            var n = 0;
            for(key in data){
              if (n == 0) {var dt0 = key;}
              n++;
            }
            $('#btn-login').html('Login').removeAttr('disabled');
            swal('Waduh !', 'Kolom '+dt0+' Tidak Boleh Kosong !!', 'error');
          }
        }).fail(function() {
          swal("MAAF !","Terjadi Kesalahan, Silahkan Ulangi Kembali !!", "warning");
          $('#btn-login').html('Login').removeAttr('disabled');
        });
      });


      function Kosong() {
        swal({
          title: "MAAF !",
          text: "Fitur Belum Bisa Digunakan !!",
          type: "warning",
          timer: 2000,
          showConfirmButton: false
        });
      }

      
    </script>
     <!-- Script Display Password -->
     <script> function myFunction() {
      var x = document.getElementById("login-password");
      if (x.type === "password") {
        x.type = "text";
      } else {
        x.type = "password";
      }
    }
  </script>
  <script>
		$(document).ready(function() {


			// $.get('https://www.cloudflare.com/cdn-cgi/trace', function(data) {
			// 	// Convert key-value pairs to JSON
			// 	// https://stackoverflow.com/a/39284735/452587
			// 	data = data.trim().split('\n').reduce(function(obj, pair) {
			// 		pair = pair.split('=');
			// 		return obj[pair[0]] = pair[1], obj;
			// 	}, {});
			// 	// console.log(data.ip);
			// 	if (sessionStorage.getItem('ip') == '') {
			// 		sessionStorage.setItem('ip', data.ip);
			// 		sessionStorage.setItem('date', '<?= date('Y-m-d') ?>')
			// 	}
			// 	if (sessionStorage.getItem('ip') != '' && sessionStorage.getItem('date') != '<?= date('Y-m-d') ?>') {
          console.log('hayo, mau ngapain?')
					$.get('{{url('/')}}/counter?ip=::1:1', function() {
						}

					)
			// 		sessionStorage.setItem('ip', data.ip);
			// 		sessionStorage.setItem('date', '<?= date('Y-m-d') ?>')
			// 	}
			// });
		})
	</script>
  </body>
</html>
