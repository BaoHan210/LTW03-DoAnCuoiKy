<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="@yield('description', 'CampusBite - Website đặt món trực tuyến.')">

    <title>@yield('title', 'CampusBite')</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">

    @yield('preload')

    @stack('styles')
</head>

<body class="@yield('body-class')">

    @if(View::exists('partials.khach-hang.header') && View::exists('partials.khach-hang.navigation'))
        @include('partials.khach-hang.header')
        @include('partials.khach-hang.navigation')
    @else
        @yield('header')
        @yield('navigation')
    @endif

    <main>
        @include('partials.doi-mat-khau-link')
        @include('partials.ht04-auth-message')

        @yield('content')
    </main>

    @if(View::exists('partials.khach-hang.footer'))
        @include('partials.khach-hang.footer')
    @else
        @yield('footer')
    @endif

    @stack('scripts')
</body>
</html>
