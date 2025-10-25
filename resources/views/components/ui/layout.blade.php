<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        ::-webkit-scrollbar {
            display: none;
        }

        body {
            -webkit-tap-highlight-color: transparent;
            /* background-image: url({{ asset('img/background.png') }}); */
        }
    </style>
    @stack('styles')
</head>

<body class="bg-[#eff0eb] selection:bg-[#151924] selection:text-white">
    <!-- Container utama setengah layar -->
    <div class="text-gray-900 max-w-screen-md mx-auto min-h-screen">
        {{ $slot }}
    </div>
    @stack('scripts')
</body>

</html>
