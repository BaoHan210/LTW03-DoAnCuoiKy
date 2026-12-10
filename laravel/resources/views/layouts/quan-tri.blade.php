<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="@yield('description', 'Hệ thống quản trị CampusBite.')">

    <title>@yield('title', 'Quản trị | CampusBite')</title>

    <link rel="icon" type="image/svg+xml"
          href="{{ asset('images/logo.svg') }}">

    <!-- CSS dùng chung -->
    <link rel="stylesheet" href="{{ asset('css/01-bien.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.min.css') }}">

    @hasSection('can-bieu-do')
        <link rel="stylesheet" href="{{ asset('css/09-quan-tri-chart.min.css') }}">
    @endif
    @stack('styles')
</head>

<body class="@yield('body-class', 'admin-page')">

    @include('partials.quan-tri.header')

    @include('partials.quan-tri.navigation')

    <main>
        @include('partials.doi-mat-khau-link')
        @include('partials.ht04-auth-message')

        @yield('content')
    </main>

    @include('partials.quan-tri.footer')

    <!-- JavaScript dùng chung -->
    <script src="{{ asset('js/01-tien-ich.js') }}" defer></script>
    <script src="{{ asset('js/02-api.js') }}" defer></script>

    @hasSection('can-bieu-do')
        <script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}" defer></script>

        <script src="{{ asset('js/24-quan-tri-chart.js') }}" defer></script>
    @endif
    @stack('scripts')

    <script src="{{ asset('js/15-quan-tri-c7.js') }}" defer></script>

</body>
</html>
