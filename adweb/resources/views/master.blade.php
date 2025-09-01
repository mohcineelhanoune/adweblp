<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="description" content="Free Web tutorials">
    <meta name="keywords" content="Faites rayonner votre marque avec notre agence de communication à Casablanca. Solutions de marketing digital, branding, design graphique et campagnes publicitaires sur mesure.">
    <meta name="author" content="Adweb Agence de Communication à Casablanca | Marketing Digital & Branding Maroc">
    <link rel="shortcut icon" href="images/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset ( '/css/fontawesome-all.min.css')}}">
    <link rel="stylesheet" href="{{ asset ( '/css/flaticon.css')}}">
    <link rel="stylesheet" href="{{ asset ( '/css/aos.css')}}">
    <link rel="stylesheet" href="{{ asset ( '/css/carousel.css')}}">
    <link rel="stylesheet" href="{{ asset ( '/css/animate.css')}}">
    <link rel="stylesheet" href="{{ asset ( '/css/slick.css')}}">
    <link rel="stylesheet" href="{{ asset ( '/css/jquery.fancybox.min.css')}}">
    <link rel="stylesheet" href="{{ asset ( '/css/meanmenu.css')}}">
    <link rel="stylesheet" href="{{ asset ( '/css/all-animations.css')}}">
    <link rel="stylesheet" href="{{ asset ( '/css/default.css')}}">
    <link rel="stylesheet" href="{{ asset ( '/css/style.css')}}">
    <link rel="stylesheet" href="{{ asset ( '/css/responsive.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" />
    <title>Adweb Agence de Communication à Casablanca | Marketing Digital & Branding Maroc</title>
</head>
<body>
     <!--[if lte IE 9]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
        <![endif]-->
    <!--  ====== preloader=============================================  -->
    <div id="preloader">
        <div id="loading">
            <div id="loading-center">
                <div id="loading-center-absolute">
                    <div class="object" id="object_one"></div>
                    <div class="object" id="object_two"></div>
                    <div class="object" id="object_three"></div>
                </div>
            </div>
        </div>
    </div><!-- /preloader -->
    @include('particals.header')
 <!--  header-area-end  -->
    <div class="body-overlay"></div>
    <!-- header extra info end  -->
        <main class="container-fluid">
            @yield('content')

        </main>

    @include('particals.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{ asset ( '/js/vendor/modernizr-3.5.0.min.js')}}"></script>
        <script src="{{ asset ( '/js/vendor/jquery-1.12.4.min.js')}}"></script>
        <script src="{{ asset ( '/js/isotope.pkgd.min.js')}}"></script>
        <script src="{{ asset ( '/js/image-loaded.min.js')}}"></script>
        <script src="{{ asset ( '/js/jquery.fancybox.min.js')}}"></script>
        <script src="{{ asset ( '/js/waypoint.js')}}"></script>
        <script src="{{ asset ( '/js/counterup-min.js')}}"></script>
        <script src="{{ asset ( '/js/slick.min.js')}}"></script>
        <script src="{{ asset ( '/js/tilt.jquery.min.js')}}"></script>
        <script src="{{ asset ( '/js/aos.js')}}"></script>
        <script src="{{ asset ( '/js/plugins.js')}}"></script>
        <script src="{{ asset ( '/js/jquery.meanmenu.min.js')}}"></script>
        <script src="{{ asset ( '/js/main.js')}}"></script>   
</body>
</html>