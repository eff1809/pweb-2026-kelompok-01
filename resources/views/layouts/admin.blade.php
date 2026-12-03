<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Dashboard') - {{ config('app.name', 'LABORA') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    @php
        $user = auth()->user();

        // Path ikon SVG gaya outline, dipakai ulang oleh sidebar
        $icons = [
            'home'      => 'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V10',
            'room'      => 'M3 21h18M5 21V5a2 2 0 012-2h10a2 2 0 012 2v16M9 7h2M13 7h2M9 11h2M13 11h2M10 21v-4h4v4',
            'flask'     => 'M9 3h6M10 3v6.5L5 19a1.5 1.5 0 001.3 2.2h11.4A1.5 1.5 0 0019 19l-5-9.5V3',
            'clipboard' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2M9 5h6M9 12h6M9 16h4',
            'document'  => 'M7 3h7l5 5v13H7V3zM14 3v5h5M10 13h6M10 17h6',
            'user'      => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0',
            'logout'    => 'M17 16l4-4m0 0l-4-4m4 4H9m4 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1',
        ];

        // Daftar menu sidebar. 'newTab' dipakai untuk link yang mengunduh/membuka file.
        $menu = [
            ['label' => 'Dashboard',  'href' => route('dashboard'),                  'active' => request()->routeIs('dashboard'),          'icon' => 'home'],
            ['label' => 'Data Ruang', 'href' => route('admin.ruang.index'),          'active' => request()->routeIs('admin.ruang.*'),      'icon' => 'room'],
            ['label' => 'Data Alat',  'href' => route('admin.alat.index'),           'active' => request()->routeIs('admin.alat.*'),       'icon' => 'flask'],
            ['label' => 'Peminjaman', 'href' => route('admin.peminjaman.index'),     'active' => request()->routeIs('admin.peminjaman.*'), 'icon' => 'clipboard'],
            ['label' => 'Laporan',    'href' => route('admin.laporan.peminjaman.pdf', ['preview' => 1]), 'active' => false,                                  'icon' => 'document', 'newTab' => true],
        ];
    @endphp

    <body class="bg-gray-50 font-sans text-gray-800 antialiased">
        <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">

            {{-- Latar gelap di belakang drawer, hanya mobile --}}
            <div x-show="sidebarOpen" x-transition.opacity style="display: none;"
                 @click="sidebarOpen = false"
                 class="fixed inset-0 z-30 bg-black/50 lg:hidden"></div>

            <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                   class="fixed inset-y-0 left-0 z-40 flex w-60 flex-col bg-[#102B50] text-white transition-transform duration-200 lg:translate-x-0">

                <div class="flex h-16 items-center justify-between px-5">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('images/labora-logo.png') }}" alt="LABORA" class="h-8 w-auto">
                    </a>
                    <button type="button" @click="sidebarOpen = false"
                            class="rounded p-1 text-blue-100 hover:bg-white/10 lg:hidden" aria-label="Tutup menu">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>
                </div>

                <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                    @foreach ($menu as $item)
                        <a href="{{ $item['href'] }}"
                           @if (! empty($item['newTab'])) target="_blank" rel="noopener" @endif
                           @if ($item['active']) aria-current="page" @endif
                           class="flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition
                                  {{ $item['active'] ? 'bg-blue-600 text-white' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="{{ $icons[$item['icon']] }}" />
                            </svg>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="border-t border-white/10 p-4">
                    <p class="truncate text-sm font-semibold">{{ $user?->name }}</p>
                    <p class="truncate text-xs text-blue-200/80">{{ $user?->email }}</p>

                    <div class="mt-3 space-y-1">
                        @if (Route::has('profile.edit'))
                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-3 rounded-md px-3 py-2 text-sm transition
                                      {{ request()->routeIs('profile.*') ? 'bg-blue-600 text-white' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="{{ $icons['user'] }}" />
                                </svg>
                                Profil
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="flex w-full items-center gap-3 rounded-md px-3 py-2 text-sm text-blue-100/80 transition hover:bg-white/10 hover:text-white">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="{{ $icons['logout'] }}" />
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <div class="lg:pl-60">
                <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-gray-200 bg-white px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3">
                        <button type="button" @click="sidebarOpen = true"
                                class="rounded p-2 text-gray-600 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 lg:hidden"
                                aria-label="Buka menu">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>

                        <nav aria-label="Breadcrumb" class="text-sm">
                            <span class="font-semibold text-[#102B50]">LABORA</span>
                            <span class="mx-1 text-gray-400">/</span>
                            <span class="text-gray-600">@yield('title', 'Dashboard')</span>
                        </nav>
                    </div>

                    <div class="text-right text-sm leading-tight">
                        <p class="font-medium text-gray-800">{{ $user?->name }}</p>
                        <p class="text-xs text-gray-500">Admin</p>
                    </div>
                </header>

                <main class="px-4 py-6 sm:px-6 lg:px-8">
                    <div class="mx-auto max-w-7xl">
                        @include('components.flash-message')
                    </div>

                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>