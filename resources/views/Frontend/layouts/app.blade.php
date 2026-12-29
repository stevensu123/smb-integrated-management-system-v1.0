<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Awaiken Theme">
	
    <title>@yield('title', 'School Website')</title>

    <link href="https://fonts.googleapis.com/css?family=Bubblegum+Sans|Roboto" rel="stylesheet">
    <link href="{{ asset('Frontend/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('Frontend/css/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('Frontend/css/flaticon.css') }}" rel="stylesheet">
    <link href="{{ asset('Frontend/css/swiper.min.css') }}" rel="stylesheet">
    <link href="{{ asset('Frontend/css/animate.css') }}" rel="stylesheet">
    <link href="{{ asset('Frontend/css/magnific-popup.css') }}" rel="stylesheet">
    <link href="{{ asset('Frontend/css/slicknav.css') }}" rel="stylesheet">
    <link href="{{ asset('Frontend/css/custom.css') }}" rel="stylesheet">

    @stack('css')
</head>
<body data-spy="scroll" data-target="#main-navbar" data-offset="71">

@include('frontend.partials.topbar')
@include('frontend.partials.navbar')

@yield('content')

@include('frontend.partials.footer')
@include('frontend.partials.scripts')

@stack('js')
</body>
</html>
