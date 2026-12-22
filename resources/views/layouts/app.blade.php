<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kaffah Store')</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>
<body>
    <div id="app">
        <public-app-layout
            :routes='@json(["home" => route("home"), "fashion" => route("catalog.fashion"), "books" => route("catalog.books"), "dashboard" => route("dashboard"), "login" => route("login")])'
            :authenticated='@json(auth()->check())'
            :year='@json((int) date("Y"))'
        >
            @yield('content')
        </public-app-layout>
    </div>
    <script src="{{ mix('js/app.js') }}"></script>
</body>
</html>
