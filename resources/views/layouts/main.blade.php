<!DOCTYPE html>

<html lang="es">

  <head>

    <title>@yield('Titulo')</title>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    

    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700&display=swap" rel="stylesheet">



    <link rel="stylesheet" href="{{ asset('skillhunt/css/open-iconic-bootstrap.min.css') }}">

    <link rel="stylesheet" href="{{ asset('skillhunt/css/animate.css') }}">

    

    <link rel="stylesheet" href="{{ asset('skillhunt/css/owl.carousel.min.css') }}">

    <link rel="stylesheet" href="{{ asset('skillhunt/css/owl.theme.default.min.css') }}">

    <link rel="stylesheet" href="{{ asset('skillhunt/css/magnific-popup.css') }}">



    <link rel="stylesheet" href="{{ asset('skillhunt/css/aos.css') }}">



    <link rel="stylesheet" href="{{ asset('skillhunt/css/ionicons.min.css') }}">



    <link rel="stylesheet" href="{{ asset('skillhunt/css/bootstrap-datepicker.css') }}">

    <link rel="stylesheet" href="{{ asset('skillhunt/css/jquery.timepicker.css') }}">



    

    <link rel="stylesheet" href="{{ asset('skillhunt/css/flaticon.css') }}">

    <link rel="stylesheet" href="{{ asset('skillhunt/css/icomoon.css') }}">

    <link rel="stylesheet" href="{{ asset('skillhunt/css/style.css') }}">



    <!-- our project just needs Font Awesome Solid + Brands -->

	  <link rel="stylesheet" href="{{ asset('fontawesome/css/fontawesome.css') }}">

	  <link rel="stylesheet" href="{{ asset('fontawesome/css/brands.css') }}">

	  <link rel="stylesheet" href="{{ asset('fontawesome/css/solid.css') }}">



  </head>

  <body>

    @php

      $link_whatsapp = 'https://wa.me/591'.$app_setting->whatsapp.'?text=Hola, estoy interesado en registrarme, deseo mas información.';

    @endphp	



      <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">

        <div class="container-fluid px-md-4 ">

          <a class="navbar-brand" href="{{ url('./') }}">

              <span class="float-left"> <img src="{{ asset('uploads/logos/'  . $app_setting->logo_image) }}" alt="logo mercopaz" id="brand-logo"></span>

              @yield('Titulo')

          </a>

          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">

            <span class="oi oi-menu"></span> Menu

          </button>



          <div class="collapse navbar-collapse" id="ftco-nav">

            <ul class="navbar-nav ml-auto">

              <li class="nav-item active"><a href="{{ route('index') }}" class="nav-link">Inicio</a></li>

              <li class="nav-item"><a href="./#busca-encuentra" class="nav-link">Busca y encuentra</a></li>

              <li class="nav-item"><a href="./#negocios-registrados" class="nav-link">Negocios</a></li>

              <li class="nav-item"><a href="./#ultimos-avisos" class="nav-link">Avisos</a></li>

              <li class="nav-item"><a href="./#contacto" class="nav-link">Contacto</a></li>

              <li class="nav-item cta mr-md-1"><a href="javascript:void(0)" class="nav-link" data-toggle="modal" data-target="#modal-suscripcion">Registrate</a></li>

              <!-- <li class="nav-item cta cta-colored"><a href="job-post.html" class="nav-link">Want a Job</a></li> -->



            </ul>

          </div>

        </div>

      </nav>

    <!-- END nav -->

    

    @yield('content')



    <footer class="ftco-footer ftco-bg-dark ftco-section" id="contacto">

      <div class="container">

        <div class="row mb-5">

            <div class="col-md">

             <div class="ftco-footer-widget mb-4">

              <h2 class="ftco-heading-2">@yield('Titulo')</h2>

              <p>@yield('descripcion_negocio')</p>

              <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-3">

                @if (!empty($app_setting->twitter_url))

                  <li class="ftco-animate"><a href="{{$app_setting->twitter_url}}"><span class="icon-twitter"></span></a></li>

                @endif

                @if (!empty($app_setting->facebook_url))

                  <li class="ftco-animate"><a href="{{$app_setting->facebook_url}}" target="_blank"><span class="icon-facebook"></span></a></li>

                @endif

                @if (!empty($app_setting->instagram_url))

                  <li class="ftco-animate"><a href="{{$app_setting->instagram_url}}"><span class="icon-instagram"></span></a></li>

                @endif

              </ul>

            </div>

          </div>

          <div class="col-md">

            <div class="ftco-footer-widget mb-4">

              <h2 class="ftco-heading-2">Categorias</h2>

              <ul class="list-unstyled">

                @if ( count($categories6) > 0 )

                  @foreach ( $categories6 as $categoria )

                  <li><a href="#" class="pb-1 d-block">{{ $categoria->name }}</a></li>

                  @endforeach

                @endif

                <!-- <li><a href="#" class="pb-1 d-block">Browse Candidates</a></li>

                <li><a href="#" class="pb-1 d-block">Post a Job</a></li>

                <li><a href="#" class="pb-1 d-block">Employer Listing</a></li>

                <li><a href="#" class="pb-1 d-block">Resume Page</a></li>

                <li><a href="#" class="pb-1 d-block">Dashboard</a></li>

                <li><a href="#" class="pb-1 d-block">Job Packages</a></li> -->

              </ul>

            </div>

          </div>

          <div class="col-md">

            <div class="ftco-footer-widget mb-4 ml-md-4">

              <h2 class="ftco-heading-2">Ciudades</h2>

              <ul class="list-unstyled">

                @if ( count($cities6) > 0 )

                  @foreach ( $cities6 as $ciudad )

                  <li><a href="#" class="pb-1 d-block">{{ $ciudad->name }}</a></li>

                  @endforeach

                @endif

                <!-- <li><a href="#" class="pb-1 d-block">Browse Jobs</a></li>

                <li><a href="#" class="pb-1 d-block">Submit Resume</a></li>

                <li><a href="#" class="pb-1 d-block">Dashboard</a></li>

                <li><a href="#" class="pb-1 d-block">Browse Categories</a></li>

                <li><a href="#" class="pb-1 d-block">My Bookmarks</a></li>

                <li><a href="#" class="pb-1 d-block">Candidate Listing</a></li> -->

              </ul>

            </div>

          </div>

          <div class="col-md">

            <div class="ftco-footer-widget mb-3 ml-md-3">

              <!-- <h2 class="ftco-heading-2">Ciudades</h2> -->

              <!-- <ul class="list-unstyled">

                <li><a href="#" class="pb-1 d-block">My Account</a></li>

                <li><a href="#" class="pb-1 d-block">Sign In</a></li>

                <li><a href="#" class="pb-1 d-block">Create Account</a></li>

                <li><a href="#" class="pb-1 d-block">Checkout</a></li>

              </ul> -->

            </div>

          </div>

          <div class="col-md">

            <div class="ftco-footer-widget mb-5">

                <h2 class="ftco-heading-2">Contactanos</h2>

                <div class="block-23 mb-3">

                  <ul>

                    @if (!empty($app_setting->address))

                      <li><span class="icon icon-map-marker"></span><span class="text"> {{$app_setting->address}} </span></li>

                    @endif

                      @if (!empty($app_setting->telephones))

                    <li><span class="icon icon-phone"></span><span class="text"> {{$app_setting->telephones}} </span></li>

                    @endif

                    @if (!empty($app_setting->whatsapp))

                      <li><span class="icon icon-whatsapp"></span><a href="{{$link_whatsapp}}"><span class="text"> {{$app_setting->whatsapp}} </span></a></li>

                    @endif

                    @if (!empty($app_setting->email))

                      <li><span class="icon icon-envelope"></span><a href="mailto:{{$app_setting->email}}" target="_blank"><span class="text"> {{$app_setting->email}} </span></a></li>

                    @endif

                  </ul>

                </div>

            </div>

          </div>

        </div>

        <div class="row">

          <div class="col-md-12 text-center">



            <p>
              <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
              &copy;<script>document.write(new Date().getFullYear());</script> @yield('Titulo'). This template is made with <i class="icon-heart text-danger" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a>
              
            </p>
            <p>  
              <!-- Contador de Visitas -->
              <span><i class="icon-eye" aria-hidden="true"></i>&nbsp;&nbsp;&nbsp;</span> 
              <span id="sfcy59wy66w3nmxqkxnjrasfyyp253p773f"></span>
              <script type="text/javascript" src="https://counter11.optistats.ovh/private/counter.js?c=y59wy66w3nmxqkxnjrasfyyp253p773f&down=async" async></script>
              <noscript>
                <a href="https://www.contadorvisitasgratis.com" title="gadgets contador de visitas">
                  <img class="float-right" src="https://counter11.optistats.ovh/private/contadorvisitasgratis.php?c=y59wy66w3nmxqkxnjrasfyyp253p773f" border="0" title="gadgets contador de visitas" alt="gadgets contador de visitas">
                </a>
              </noscript>
            </p>  
          </div>

        </div>

      </div>

    </footer>

    

  



  <!-- loader -->

<!--   <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div> -->





  <script src="{{ asset('skillhunt/js/jquery.min.js') }}"></script>

  <script src="{{ asset('skillhunt/js/jquery-migrate-3.0.1.min.js') }}"></script>

  <script src="{{ asset('skillhunt/js/popper.min.js') }}"></script>

  <script src="{{ asset('skillhunt/js/bootstrap.min.js') }}"></script>

  <script src="{{ asset('skillhunt/js/jquery.easing.1.3.js') }}"></script>

  <script src="{{ asset('skillhunt/js/jquery.waypoints.min.js') }}"></script>

  <script src="{{ asset('skillhunt/js/jquery.stellar.min.js') }}"></script>

  <script src="{{ asset('skillhunt/js/owl.carousel.min.js') }}"></script>

  <script src="{{ asset('skillhunt/js/jquery.magnific-popup.min.js') }}"></script>

  <script src="{{ asset('skillhunt/js/aos.js') }}"></script>

  <script src="{{ asset('skillhunt/js/jquery.animateNumber.min.js') }}"></script>

  <script src="{{ asset('skillhunt/js/scrollax.min.js') }}"></script>

  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>

  <script src="{{ asset('skillhunt/js/google-map.js') }}"></script>

  <script src="{{ asset('skillhunt/js/main.js') }}"></script>



  <script>

    $(function(){

      $('a.item-aviso').on('click', function(e){

        e.preventDefault();

        var titulo = $(this).find('h3._titulo-aviso').text();

        var descripcion = $(this).find('p._descripcion-aviso').text();

        var imagen = $(this).find('img._imagen-aviso').attr('src');



        console.log(imagen, descripcion, titulo);

        $('#titulo-aviso').text(titulo);

        $('#descripcion-aviso').text(descripcion);

        $('#imagen-aviso').attr('src', imagen);

        $('#modal-aviso').modal('show');

      });



      $('a.item-producto').on('click', function(e){

        e.preventDefault();

        var titulo = $(this).find('h3._titulo-producto').text();

        var descripcion = $(this).find('p._descripcion-producto').text();

        var imagen = $(this).find('img._imagen-producto').attr('src');



        console.log(imagen, descripcion, titulo);

        $('#titulo-producto').text(titulo);

        $('#descripcion-producto').text(descripcion);

        $('#imagen-producto').attr('src', imagen);

        $('#modal-producto').modal('show');

      });

    })

  </script>

    

  </body>

</html>