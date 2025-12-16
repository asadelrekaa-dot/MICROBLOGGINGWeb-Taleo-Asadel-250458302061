<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'TALEO') }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles
</head>

<body
    class="min-h-screen bg-cover bg-center bg-no-repeat"
    style="background-image: url('https://i.pinimg.com/736x/f5/40/c4/f540c4b6e97d04b16649d9efe73c16df.jpg');"
>
    <!-- Overlay agar tetap clean -->
    <div class="min-h-screen bg-white/70 backdrop-blur-sm font-sans text-gray-800 antialiased flex items-center justify-center">
        <div class="w-full relative">
            {{ $slot }}
        </div>
    </div>

    @livewireScripts
</body>
</html>
