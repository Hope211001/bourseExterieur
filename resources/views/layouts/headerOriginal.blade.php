<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    
        <!-- Fonts -->
        <link rel="dns-prefetch" href="//fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
        <link href="{{ asset('css/style.css') }}" rel="stylesheet">
        <link href="{{ asset('webfonts/fontawesome.css') }}" rel="stylesheet">
        {{-- @yield('link') --}}
        <title>laravel</title>   
        <!-- Scripts -->
        @vite(['resources/sass/app.scss', 'resources/js/app.js', 'resources/js/jquery-3.6.0.min.js', 'resources/js/jquery.inputmask.bundle.min.js'])
    </head>
<body>
    @yield('nav')
</body>
    {{-- @yield('script') --}}
</html>