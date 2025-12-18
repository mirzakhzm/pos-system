<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Page Title' }}</title>
        @vite('resources/css/app.css')
    </head>
    <body class="bg-linear-to-r from-black to to-gray-700 h-40 w-full">
        {{-- <livewire:users /> --}}
        <div class="min-h-screen flex items-center justify-center">
            <div class="container max-w-lg mx-auto">
                <div class="rounded-2xl overflow-hidden shadow-lg bg-white text-black max-w-sm mx-auto">
                    <form method="POST">
                        <div class="p-6">
                            <h2 class="text-2xl font-semibold text-center mb-6">Login</h2>
                            <div class="space-y-4">
                                <div>
                                    <label for="username" class="block mb-1 font-medium">Username</label>
                                    <input type="text" name="username" id="username"
                                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"
                                        autocomplete="off" required>
                                </div>

                                <div>
                                    <label for="password" class="block mb-1 font-medium">Password</label>
                                    <input type="password" name="password" id="password"
                                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"
                                        autocomplete="off" required>
                                </div>

                                <div class="mt-6">
                                    <button type="submit" class="w-full bg-blue-500 py-2 text-white rounded-lg hover:bg-blue-600 transition">
                                        Login
                                    </button>
                                </div>

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>