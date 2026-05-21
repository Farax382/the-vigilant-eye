<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Vigilant Eye</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/vigilant_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/vigilant_logo.png') }}">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @vite('resources/css/app.css')
</head>

<body class="bg-cover bg-center min-h-screen flex flex-col justify-center items-center text-white" 
      style="background-image: url('/images/bg.jpg');">

    <div class="text-center text-4xl ">
        <h1 class="mt-4 text-2xl h-10 font-bold drop-shadow-lg">The Vigilant Eye</h1>
        <p class="mt-4 text-lg h-75 text-gray-100">
            An AI-powered surveillance system for real-time face detection and monitoring.
        </p>
        <div class="mt-8">
            <a href="{{ route('login') }}" 
               class="px-6 py-3 bg-blue-600 hover:bg-blue-800 rounded-lg shadow-lg text-lg font-semibold">
               Login
            </a>
            <a href="{{ route('register') }}" 
               class="px-6 py-3 bg-green-600 hover:bg-green-800 rounded-lg shadow-lg text-lg font-semibold ml-4">
               Register
            </a>
        </div>
    </div>

    <footer class="absolute bottom-5 text-sm text-gray-200">
        &copy; {{ date('Y') }} The Vigilant Eye | Smart Security & Monitoring System
    </footer>
</body>
</html>