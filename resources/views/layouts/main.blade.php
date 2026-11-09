<!DOCTYPE html>
<html lang="vi" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title>@yield('title', 'Quản lý sự kiện CLB | UniClub')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    @include('layouts.header')

    <main class="page-content">
        @yield('content')
    </main>

    @hasSection('hideDefaultFooter')
    @else
        @include('layouts.footer')
    @endif

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
