<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'The Vigilant Eye') }}</title>
    <link rel="icon" type="image/x-icon" href="/favicon.ico">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased min-h-screen bg-cover bg-center flex items-center justify-center relative"
      style="background-image: url('{{ asset('images/bg.jpg') }}');">

    <!-- DARK OVERLAY -->
    <div class="absolute inset-0 bg-black/60"></div>

    <!-- MAIN CONTENT -->
    <div class="relative z-10 w-full flex flex-col items-center">

        <!-- LOGO -->
        <div class="mb-6">
            <a href="/">
                <x-application-logo class="w-24 h-auto mx-auto drop-shadow-xl" />
            </a>
        </div>

        <!-- CARD -->
        <div class="w-full sm:max-w-md px-6 py-8
                    bg-white/10 backdrop-blur-xl shadow-2xl
                    rounded-2xl text-white">
            {{ $slot }}
        </div>

    </div>

    

</body>
</html>
