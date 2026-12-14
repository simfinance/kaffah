<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - Kaffah Apps</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>
<body>
    <div id="app">
        <login-page
            login-url="{{ route('login.submit') }}"
            home-url="{{ route('home') }}"
            logo-url="{{ asset('images/kaffah_hijab.png') }}"
            csrf-token="{{ csrf_token() }}"
            old-username="{{ old('username') }}"
            error-message="{{ $errors->first('username') }}"
            status-message="{{ session('status') }}"
        ></login-page>
    </div>
    <script src="{{ mix('js/app.js') }}"></script>
</body>
</html>
