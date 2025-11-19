<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <meta name="referrer" content="always">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="{{ asset("back/assets/css/main.css") }}" rel="stylesheet">
        <script src="{{ asset('back/assets/js/darkMode.js') }}"></script>
        <script>
            const uploadImageUrl = '{{route('admin.image.upload') }}';
        </script>
        <title>@yield('title') - {{ config('app.name') }}</title>
        @stack('styles')
        <!-- Scripts -->
        <script src="{{ asset('back/assets/tinymce/tinymce.min.js') }}"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>
    <body class="bg-gray-200 dark:bg-gray-800">
    <div x-data="{ sidebarOpen: false }" class="flex h-screen bg-gray-200 font-roboto">
        @include('admin.layouts.inc.sidebar')
        <div class="flex-1 flex flex-col overflow-hidden">
            @include('admin.layouts.inc.header')
            <main class="flex-1 overflow-x-hidden overflow-y-auto dark:bg-gray-700 bg-gray-200">
                <div class="container mx-auto py-1">
                    @yield('body')
                </div>
            </main>
        </div>
    </div>
    <script src="{{ asset('back/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('back/assets/js/scripts.js') }}"></script>
    @stack('scripts')
    </body>
</html>
