<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Page Title' }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    
    <body class="bg-linear-to-r from-black to to-gray-700 h-40 w-full">
        <div class="min-h-screen flex items-center justify-center">
            <div class="w-full max-w-340">
                <div class="rounded-2xl overflow-hidden shadow-lg bg-white text-black p-6 min-h-135">
                    <livewire:users />
                    
                </div>
            </div>
        </div>
    </body>
</html>
