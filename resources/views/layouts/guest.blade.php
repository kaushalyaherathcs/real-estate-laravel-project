<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col lg:flex-row bg-black">

            
            <div class="w-full lg:w-1/2 flex items-center justify-center px-6 py-10">
                <div class="w-full sm:max-w-md px-6 py-4 bg-white shadow-md border-2 border-gray-300 overflow-hidden rounded-lg">
                    {{ $slot }}
                </div>
            </div>

            
            <div class="hidden lg:block lg:w-1/2">
                <img src="{{ asset('images/house2.webp') }}" alt="Property" class="w-full h-full object-cover">
            </div>

        </div>
    </body>
</html>