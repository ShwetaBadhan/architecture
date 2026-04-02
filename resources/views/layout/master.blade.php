<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Arcelon Architects</title>
    <link rel="icon" type="image/x-icon" href="{{ url('assets/img/favicon.ico')}}">
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:ital,wght@0,100..900;1,100..900&amp;display=swap">
    <link rel="stylesheet" href="{{ url ('assets/css/plugins.css')}}">
    <link rel="stylesheet" href="{{ url ('assets/css/style.css')}}">
</head>
<body>
@include('components.navbar')
@yield('content')
@include('components.footer')
<!-- jQuery -->
    <script src="{{ url ('assets/js/jquery-3.7.1.min.js')}}"></script>
    <script src="{{ url ('assets/js/jquery-migrate-3.5.0.min.js')}}"></script>
    <script src="{{ url ('assets/js/modernizr-2.6.2.min.js')}}"></script>
    <script src="{{ url ('assets/js/imagesloaded.pkgd.min.js')}}"></script>
    <script src="{{ url ('assets/js/jquery.isotope.v3.0.2.js')}}"></script>
    <script src="{{ url ('assets/js/popper.min.js')}}"></script>
    <script src="{{ url ('assets/js/bootstrap.min.js')}}"></script>
    <script src="{{ url ('assets/js/scrollIt.min.js')}}"></script>
    <script src="{{ url ('assets/js/jquery.waypoints.min.js')}}"></script>
    <script src="{{ url ('assets/js/owl.carousel.min.js')}}"></script>
    <script src="{{ url ('assets/js/jquery.stellar.min.js')}}"></script>
    <script src="{{ url ('assets/js/jquery.magnific-popup.js')}}"></script>
    <script src="{{ url ('assets/js/YouTubePopUp.js')}}"></script>
    
    <script src="{{ url ('assets/js/custom.js')}}"></script>
</body>



</html>