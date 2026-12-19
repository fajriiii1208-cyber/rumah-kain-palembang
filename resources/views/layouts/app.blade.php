<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <meta name="theme-color" content="#2a0712">
    <meta name="description" content="@yield('meta_description', 'Rumah Kain Palembang — konfigurator wastra interaktif: rancang busana songket & jumputan di Meja Rancang atau susun Hampers 6 gulungan di Lemari Hampers.')">
    <title>@yield('title', 'Rumah Kain Palembang — Atelier Wastra Interaktif')</title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cpath d='M32 3 58 13v20c0 14-11 23.5-26 29C17 56.5 6 47 6 33V13L32 3Z' fill='%232a0712' stroke='%23d4af37' stroke-width='3'/%3E%3Cpath d='M32 16 46 29H18L32 16Z' fill='%23e7c86e'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;0,900;1,700;1,900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="@yield('body-class', 'rk-body antialiased')">
    @yield('content')
    @stack('scripts')
</body>
</html>
