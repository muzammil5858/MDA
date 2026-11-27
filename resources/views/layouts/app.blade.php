<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>MDA - AJK</title>
        <link rel="icon" href="{{ asset('favicon.jfif') }}" type="image/png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
        <!-- overlayScrollbars -->
        <link rel="stylesheet" href="{{ asset('plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
        <!-- Theme style -->
        <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">


        <!-- Scripts -->
        <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
        <!-- Bootstrap 4 -->
        <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <!-- overlayScrollbars -->
        <script src="{{ asset('plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
        <!-- AdminLTE App -->
        <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>
        <!-- AdminLTE for demo purposes -->
        <script src="{{ asset('dist/js/demo.js') }}"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        {{-- Any view that does @push('styles') needs this to actually render --}}
        @stack('styles')

        @if(request()->routeIs('one-w.*'))
            @include('one-w.styles')
        @endif
    </head>
    <body class="hold-transition sidebar-mini layout-fixed {{ request()->routeIs('one-w.*') ? 'one-window-page' : '' }}">
        <div class="wrapper">
            @include('layouts.navigation')
            @include('layouts.sidebar')
            <div class="content-wrapper">


                <!-- Main content -->
                <section class="content">
                  {{ $slot }}
                </section>
                <!-- /.content -->
              </div>

        </div>

        {{-- Any view that does @push('scripts') needs this to actually render --}}
        @stack('scripts')

    @if(auth()->check() && auth()->user()->hasRole('user'))
@include('one-w.mobile-portal')
@endif
</body>
</html>
