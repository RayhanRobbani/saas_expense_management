<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--  Title -->
    <title>{{ config('app.name', 'Deliver-E') }}</title>
    <!--  Favicon -->
    <link rel="shortcut icon" type="image/png" href="{{ asset('user-panel/images/logos/favicon.ico') }}">

    <link rel="stylesheet" href="{{ asset('landing-page/css/style.min.css') }}">

    @stack('style')
</head>

<body>

    @yield('content')

    <script src="{{ asset('user-panel/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('user-panel/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

    @stack('script')
</body>

</html>
