<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Test')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>
    
    <div class="fon-bg"></div>

    <div class="wrapper">
        <x-header />
        <x-menu />

        <main>
            @yield('content')
        </main>

        <x-footer />
    </div>

    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
