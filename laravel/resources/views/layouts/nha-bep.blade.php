
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="description"
          content="@yield('description', 'Hệ thống nhà bếp CampusBite.')">

    <title>@yield('title', 'Nhà bếp | CampusBite')</title>

    <link rel="icon" type="image/svg+xml"
          href="{{ asset('images/logo.svg') }}">

    <link rel="stylesheet" href="{{ asset('css/01-bien.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/07-nha-bep-c4.min.css') }}">

    @stack('styles')
</head>

<body class="@yield('body-class', 'kitchen-page')">

    @include('partials.nha-bep.header')

    @include('partials.nha-bep.navigation')

    <main>
        @include('partials.doi-mat-khau-link')
        @include('partials.ht04-auth-message')

        @yield('content')
    </main>

    @include('partials.nha-bep.footer')

    <script src="{{ asset('js/01-tien-ich.js') }}"></script>
    <script src="{{ asset('js/02-api.js') }}"></script>

    @stack('scripts')

    <script src="{{ asset('js/11-dieu-huong-c5.js') }}"></script>

    @stack('after-navigation-scripts')

</body>
</html>
