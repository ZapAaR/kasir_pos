<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('app', config('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ivory text-charcoal">
    <div class="group/shell min-h-screen" data-nav-shell data-nav="closed" data-desktop-nav="open">
        @include('layouts.navigation')
        @yield('content')
    </div>
    @stack('scripts')
</body>
</html>
