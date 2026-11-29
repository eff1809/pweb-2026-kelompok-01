<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'LABORA') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-50 font-sans text-gray-800 antialiased">
        <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="min-h-screen">
            @include('layouts.navigation')

            <div class="lg:pl-60">
                @isset($header)
                    <header class="px-4 pt-6 sm:px-6 lg:px-8">
                        <div class="mx-auto max-w-7xl">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main>
                    <div class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
                        @include('components.flash-message')
                    </div>

                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
