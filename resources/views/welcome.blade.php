<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>LABORA — Sistem Informasi Peminjaman Ruang dan Alat Laboratorium</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    @php
        $statistik = $statistik ?? ['alat' => 128, 'ruang' => 8, 'kategori' => 12];

        $katalogItems = ! empty($katalogSorotan) ? $katalogSorotan : [
            [
                'kode' => '01 / MIKROSKOPI',
                'nama' => 'Mikroskop Binokuler',
                'deskripsi' => 'Pengamatan sampel untuk praktikum dan penelitian biologi.',
                'jenis' => 'Alat laboratorium',
                'url' => route('alat.index'),
            ],
            [
                'kode' => '02 / KOMPUTASI',
                'nama' => 'Lab Komputer 1',
                'deskripsi' => 'Ruang untuk praktikum komputasi, pemrograman, dan jaringan.',
                'jenis' => 'Ruang laboratorium',
                'url' => route('ruang.index'),
            ],
            [
                'kode' => '03 / ELEKTRONIKA',
                'nama' => 'Multimeter Digital',
                'deskripsi' => 'Pengukuran tegangan, arus, dan resistansi rangkaian.',
                'jenis' => 'Alat laboratorium',
                'url' => route('alat.index'),
            ],
        ];

        $faqs = [
            [
                'tanya' => 'Siapa yang dapat menggunakan LABORA?',
                'jawab' => 'LABORA dirancang untuk mahasiswa, dosen, dan pengelola laboratorium yang memiliki akun terdaftar.',
            ],
            [
                'tanya' => 'Bagaimana cara meminjam alat atau ruang?',
                'jawab' => 'Masuk ke akunmu, telusuri katalog ruang atau alat yang tersedia, lalu lengkapi formulir pengajuan dengan tanggal, jam penggunaan (07.00–18.00 WITA), dan keperluan.',
            ],
            [
                'tanya' => 'Apakah pengajuan langsung disetujui?',
                'jawab' => 'Tidak. Setiap pengajuan akan ditinjau terlebih dahulu oleh Admin Laboratorium untuk memastikan jadwal ruang dan ketersediaan stok alat tidak bentrok.',
            ],
            [
                'tanya' => 'Di mana saya dapat melihat status pengajuan?',
                'jawab' => 'Kamu dapat memantau perkembangan status pengajuan (Diajukan, Disetujui, Dipinjam, hingga Dikembalikan) langsung melalui halaman Dashboard atau menu Riwayat Peminjaman.',
            ],
        ];
    @endphp
    <body class="bg-white font-sans text-[#0F172A] antialiased">
        <!-- Navbar -->
        <header class="sticky top-0 z-30 border-b border-slate-100 bg-white/95 backdrop-blur">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <a href="/" class="text-lg font-extrabold tracking-tight text-[#0F172A]">
                    LABORA
                </a>

                <nav class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex">
                    <a href="#fitur" class="transition hover:text-[#2563EB]">Fitur</a>
                    <a href="#katalog" class="transition hover:text-[#2563EB]">Katalog</a>
                    <a href="#cara-kerja" class="transition hover:text-[#2563EB]">Cara kerja</a>
                    <a href="#faq" class="transition hover:text-[#2563EB]">FAQ</a>
                </nav>

                <div class="flex items-center gap-4 text-sm">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="rounded-lg bg-[#2563EB] px-4 py-2 font-semibold text-white shadow-sm transition hover:bg-[#1D4ED8]">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-slate-800 transition hover:text-[#2563EB]">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="rounded-lg bg-[#2563EB] px-4 py-2 font-semibold text-white shadow-sm transition hover:bg-[#1D4ED8]">
                                Mulai sekarang
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </header>

        <main>
            <!-- Hero Section -->
            <section class="bg-[#F8FAFD] py-14 sm:py-20">
                <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
                    <!-- Left Copy -->
                    <div class="lg:col-span-6">
                        <span class="inline-flex items-center rounded-full bg-[#EAF1FF] px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-wider text-[#2563EB]">
                            Satu Platform, Lebih Banyak Kemungkinan
                        </span>

                        <h1 class="mt-5 text-4xl font-extrabold leading-[1.1] tracking-tight text-[#0F172A] sm:text-5xl">
                            Riset hebat,<br>
                            berawal dari<br>
                            <span class="text-[#2563EB]">akses mudah.</span>
                        </h1>

                        <p class="mt-5 max-w-md text-base leading-relaxed text-slate-500">
                            Temukan alat, reservasi ruang, dan kelola peminjaman laboratorium. Semua lebih teratur dalam satu tempat.
                        </p>

                        <div class="mt-7 flex flex-wrap items-center gap-3">
                            <a href="{{ auth()->check() ? route('ruang.index') : '#katalog' }}"
                               class="inline-flex items-center gap-2 rounded-lg bg-[#2563EB] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1D4ED8]">
                                Jelajahi katalog
                                <span aria-hidden="true">&#8599;</span>
                            </a>
                            <a href="#cara-kerja"
                               class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                Lihat cara kerja
                            </a>
                        </div>

                        <p class="mt-5 text-xs text-slate-400">
                            Untuk mahasiswa, dosen, dan pengelola laboratorium.
                        </p>
                    </div>

                    <!-- Right Portal Preview Card -->
                    <div class="lg:col-span-6">
                        <div class="relative rounded-3xl bg-[#EBF2FF] p-5 sm:p-7">
                            <p class="mb-3 text-[10px] font-bold uppercase tracking-widest text-[#2563EB]">
                                Ruang Untuk Ide Besar Berikutnya
                            </p>

                            <div class="rounded-2xl border border-blue-100/80 bg-white p-5 shadow-sm">
                                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                    <span class="text-xs font-extrabold tracking-tight text-[#0F172A]">LABORA</span>
                                    <span class="rounded-full bg-[#EEF4FF] px-2.5 py-0.5 text-[10px] font-semibold text-[#2563EB]">
                                        Portal mahasiswa
                                    </span>
                                </div>

                                <div class="mt-4">
                                    <p class="text-lg font-bold text-[#0F172A]">Halo, Andi.</p>
                                    <p class="text-xs text-slate-400">Siap memulai eksperimen berikutnya?</p>
                                </div>

                                <div class="mt-3.5 rounded-lg border border-slate-200 bg-slate-50/70 px-3 py-2 text-xs text-slate-400">
                                    Cari alat atau ruang laboratorium...
                                </div>

                                <div class="mt-4 flex items-center justify-between gap-3 rounded-xl bg-[#F3F7FF] p-4">
                                    <div>
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#2563EB]">
                                            Ruang Laboratorium
                                        </p>
                                        <p class="mt-1 text-sm font-bold text-[#0F172A]">Lab Komputer 1</p>
                                        <p class="mt-0.5 text-[11px] text-slate-500">30 kursi &middot; Komputer &amp; jaringan</p>
                                    </div>
                                    <a href="{{ route('ruang.index') }}"
                                       class="shrink-0 rounded-lg bg-[#2563EB] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#1D4ED8]">
                                        Reservasi
                                    </a>
                                </div>
                            </div>

                            <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                                <div class="relative z-10 flex items-center gap-2.5 rounded-xl border border-slate-100 bg-white px-3.5 py-2.5 shadow-md sm:-mt-7 sm:-ml-3">
                                    <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-xs font-semibold text-[#0F172A]">Pengajuan tercatat</p>
                                        <p class="text-[10px] text-slate-400">Pantau statusnya dari dashboard.</p>
                                    </div>
                                </div>

                                <span class="ml-auto inline-flex items-center rounded-full bg-[#0B172E] px-4 py-2 text-[11px] font-medium text-white shadow-sm">
                                    Jadwal jelas. Riset lebih fokus.
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Dark Stats Bar -->
            <section class="bg-[#0B172E] text-white">
                <div class="mx-auto grid max-w-6xl grid-cols-1 gap-8 px-4 py-10 sm:px-6 lg:grid-cols-12 lg:items-center lg:px-8">
                    <div class="lg:col-span-5">
                        <p class="text-[10px] font-semibold uppercase tracking-widest text-slate-400">
                            Sumber Daya Terhubung
                        </p>
                        <p class="mt-1.5 text-lg font-bold tracking-tight sm:text-xl">
                            Satu akses untuk seluruh lab.
                        </p>
                    </div>

                    <div class="grid grid-cols-3 gap-6 lg:col-span-7">
                        <div class="border-l border-white/10 pl-4 sm:pl-6">
                            <p class="text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $statistik['alat'] }}</p>
                            <p class="mt-1 text-xs text-slate-400">Alat laboratorium</p>
                        </div>
                        <div class="border-l border-white/10 pl-4 sm:pl-6">
                            <p class="text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $statistik['ruang'] }}</p>
                            <p class="mt-1 text-xs text-slate-400">Ruang laboratorium</p>
                        </div>
                        <div class="border-l border-white/10 pl-4 sm:pl-6">
                            <p class="text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $statistik['kategori'] }}</p>
                            <p class="mt-1 text-xs text-slate-400">Kategori alat</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section Fitur -->
            <section id="fitur" class="bg-white py-16 sm:py-20">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#2563EB]">
                        Dirancang Untuk Produktivitas
                    </p>

                    <div class="mt-2 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                        <h2 class="text-2xl font-extrabold leading-tight tracking-tight text-[#0F172A] sm:text-3xl">
                            Lebih sedikit administrasi.<br>
                            Lebih banyak eksplorasi.
                        </h2>
                        <p class="max-w-sm text-sm leading-relaxed text-slate-500">
                            Dari mencari fasilitas hingga memantau pengajuan, semuanya terhubung dalam satu alur yang jelas.
                        </p>
                    </div>

                    <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                        <!-- Card 01 -->
                        <div class="flex flex-col justify-between rounded-2xl border border-blue-100/80 bg-[#F3F7FF] p-6">
                            <div>
                                <span class="text-xs font-bold text-[#2563EB]">01</span>
                                <h3 class="mt-3 text-base font-bold text-[#0F172A]">Temukan yang kamu butuhkan</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-500">
                                    Telusuri alat dan ruang berdasarkan kebutuhan praktikum atau penelitian.
                                </p>
                            </div>
                            <div class="mt-6 flex flex-wrap gap-2">
                                <span class="rounded-lg bg-white px-3 py-1.5 text-xs font-semibold text-[#2563EB] shadow-sm">
                                    Alat laboratorium
                                </span>
                                <span class="rounded-lg bg-white px-3 py-1.5 text-xs font-semibold text-[#2563EB] shadow-sm">
                                    Ruang
                                </span>
                            </div>
                        </div>

                        <!-- Card 02 -->
                        <div class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-6">
                            <div>
                                <span class="text-xs font-bold text-[#2563EB]">02</span>
                                <h3 class="mt-3 text-base font-bold text-[#0F172A]">Rencanakan tanpa bentrok</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-500">
                                    Lihat ketersediaan dan tentukan jadwal penggunaan sebelum mengajukan.
                                </p>
                            </div>
                            <div class="mt-6 grid grid-cols-5 gap-1.5 text-center">
                                <div class="rounded-lg border border-slate-100 bg-slate-50 py-1.5">
                                    <p class="text-[10px] text-slate-400">Sen</p>
                                    <p class="text-xs font-bold text-slate-700">15</p>
                                </div>
                                <div class="rounded-lg border border-slate-100 bg-slate-50 py-1.5">
                                    <p class="text-[10px] text-slate-400">Sel</p>
                                    <p class="text-xs font-bold text-slate-700">16</p>
                                </div>
                                <div class="rounded-lg bg-[#2563EB] py-1.5 text-white shadow-sm">
                                    <p class="text-[10px] text-blue-100">Rab</p>
                                    <p class="text-xs font-bold">17</p>
                                </div>
                                <div class="rounded-lg border border-slate-100 bg-slate-50 py-1.5">
                                    <p class="text-[10px] text-slate-400">Kam</p>
                                    <p class="text-xs font-bold text-slate-700">18</p>
                                </div>
                                <div class="rounded-lg border border-slate-100 bg-slate-50 py-1.5">
                                    <p class="text-[10px] text-slate-400">Jum</p>
                                    <p class="text-xs font-bold text-slate-700">19</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 03 -->
                        <div class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-6">
                            <div>
                                <span class="text-xs font-bold text-[#2563EB]">03</span>
                                <h3 class="mt-3 text-base font-bold text-[#0F172A]">Pantau dalam satu tempat</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-500">
                                    Ketahui perkembangan pengajuan dan akses kembali riwayat peminjaman.
                                </p>
                            </div>
                            <div class="mt-6 flex items-center gap-2.5">
                                <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600">
                                    Diajukan
                                </span>
                                <span class="text-xs text-slate-400" aria-hidden="true">&rarr;</span>
                                <span class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                    Disetujui
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section Katalog -->
            <section id="katalog" class="bg-[#F8FAFD] py-16 sm:py-20">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#2563EB]">
                        Eksplorasi Fasilitas
                    </p>

                    <div class="mt-2 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                        <h2 class="text-2xl font-extrabold tracking-tight text-[#0F172A] sm:text-3xl">
                            Kebutuhan risetmu, ada di sini.
                        </h2>
                        <a href="{{ route('ruang.index') }}"
                           class="inline-flex items-center gap-1 text-sm font-semibold text-[#2563EB] hover:underline">
                            Lihat semua katalog <span aria-hidden="true">&#8599;</span>
                        </a>
                    </div>

                    <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                        @foreach ($katalogItems as $item)
                            <div class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-6 transition hover:shadow-sm">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#2563EB]">
                                        {{ $item['kode'] }}
                                    </p>
                                    <h3 class="mt-2 text-lg font-bold text-[#0F172A]">{{ $item['nama'] }}</h3>
                                    <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-500">
                                        {{ $item['deskripsi'] }}
                                    </p>
                                </div>

                                <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4">
                                    <span class="text-xs text-slate-400">{{ $item['jenis'] }}</span>
                                    <a href="{{ $item['url'] }}"
                                       class="inline-flex items-center gap-1 text-xs font-semibold text-[#2563EB] hover:underline">
                                        Lihat detail <span aria-hidden="true">&#8599;</span>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- Section Cara Kerja -->
            <section id="cara-kerja" class="bg-white py-16 sm:py-20">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#2563EB]">
                        Cara Kerja
                    </p>
                    <h2 class="mt-2 text-2xl font-extrabold leading-tight tracking-tight text-[#0F172A] sm:text-3xl">
                        Dari rencana ke eksperimen.<br>
                        Cukup tiga langkah.
                    </h2>

                    <div class="mt-10 grid grid-cols-1 gap-8 md:grid-cols-3">
                        <div>
                            <div class="flex items-center gap-3">
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#2563EB] text-xs font-bold text-white">
                                    1
                                </span>
                                <div class="h-px flex-1 bg-slate-200"></div>
                            </div>
                            <h3 class="mt-4 text-base font-bold text-[#0F172A]">Cari &amp; pilih</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                                Jelajahi katalog, lalu pilih alat atau ruang yang sesuai dengan kebutuhanmu.
                            </p>
                        </div>

                        <div>
                            <div class="flex items-center gap-3">
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#2563EB] text-xs font-bold text-white">
                                    2
                                </span>
                                <div class="h-px flex-1 bg-slate-200"></div>
                            </div>
                            <h3 class="mt-4 text-base font-bold text-[#0F172A]">Ajukan peminjaman</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                                Tentukan jadwal dan lengkapi keperluan penggunaan dalam satu formulir.
                            </p>
                        </div>

                        <div>
                            <div class="flex items-center gap-3">
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#2563EB] text-xs font-bold text-white">
                                    3
                                </span>
                                <div class="h-px flex-1 bg-slate-200"></div>
                            </div>
                            <h3 class="mt-4 text-base font-bold text-[#0F172A]">Konfirmasi &amp; gunakan</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                                Pantau persetujuan admin, lalu gunakan fasilitas sesuai jadwal yang disetujui.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Role Split Cards -->
            <section class="bg-[#F8FAFD] py-14">
                <div class="mx-auto grid max-w-6xl grid-cols-1 gap-6 px-4 sm:px-6 md:grid-cols-2 lg:px-8">
                    <!-- Mahasiswa & Dosen -->
                    <div class="flex min-h-[230px] flex-col justify-between rounded-2xl bg-[#0B172E] p-8 text-white">
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-widest text-slate-400">
                                Untuk Mahasiswa &amp; Dosen
                            </p>
                            <h3 class="mt-2 text-2xl font-bold leading-snug">
                                Fokus pada ide.<br>
                                Bukan urusan administrasi.
                            </h3>
                            <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-300">
                                Cari fasilitas, ajukan peminjaman, dan pantau status tanpa harus berpindah-pindah tempat.
                            </p>
                        </div>
                        <div class="mt-6">
                            <a href="{{ route('ruang.index') }}"
                               class="inline-flex items-center gap-1.5 text-xs font-semibold text-white hover:underline">
                                Jelajahi fasilitas <span aria-hidden="true">&#8599;</span>
                            </a>
                        </div>
                    </div>

                    <!-- Pengelola Laboratorium -->
                    <div class="flex min-h-[230px] flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-8">
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-widest text-[#2563EB]">
                                Untuk Pengelola Laboratorium
                            </p>
                            <h3 class="mt-2 text-2xl font-bold leading-snug text-[#0F172A]">
                                Kendali penuh.<br>
                                Operasional lebih teratur.
                            </h3>
                            <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-500">
                                Kelola inventaris, tinjau pengajuan, dan lihat riwayat penggunaan melalui satu dashboard admin.
                            </p>
                        </div>
                        <div class="mt-6">
                            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                               class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#2563EB] hover:underline">
                                Masuk sebagai admin <span aria-hidden="true">&#8599;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section FAQ -->
            <section id="faq" class="bg-white py-16 sm:py-20">
                <div class="mx-auto grid max-w-6xl grid-cols-1 gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
                    <div class="lg:col-span-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#2563EB]">
                            Pertanyaan Umum
                        </p>
                        <h2 class="mt-2 text-2xl font-extrabold leading-tight tracking-tight text-[#0F172A] sm:text-3xl">
                            Sebelum<br>
                            kamu mulai.
                        </h2>
                        <p class="mt-3 text-sm leading-relaxed text-slate-500">
                            Hal-hal yang perlu kamu ketahui tentang penggunaan LABORA.
                        </p>
                    </div>

                    <div class="divide-y divide-slate-200 lg:col-span-8" x-data="{ open: 0 }">
                        @foreach ($faqs as $index => $faq)
                            <div class="py-4 first:pt-0">
                                <button type="button"
                                        @click="open = open === {{ $index }} ? null : {{ $index }}"
                                        class="flex w-full items-center justify-between gap-4 text-left">
                                    <span class="text-sm font-bold text-[#0F172A]">{{ $faq['tanya'] }}</span>
                                    <span class="text-lg font-medium text-[#2563EB]" x-text="open === {{ $index }} ? '−' : '+'">+</span>
                                </button>
                                <div x-show="open === {{ $index }}" x-transition class="mt-2.5 pr-8 text-sm leading-relaxed text-slate-500">
                                    {{ $faq['jawab'] }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- Bottom Blue CTA Banner -->
            <section class="bg-white pb-16">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col items-start justify-between gap-6 rounded-3xl bg-[#2563EB] px-8 py-10 text-white sm:px-12 sm:py-12 md:flex-row md:items-center">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-blue-200">
                                Langkah Kecil Untuk Ide Besar
                            </p>
                            <h2 class="mt-2 text-2xl font-extrabold leading-tight sm:text-3xl">
                                Eksperimen berikutnya<br>
                                dimulai dari sini.
                            </h2>
                            <p class="mt-2.5 text-sm text-blue-100">
                                Akses fasilitas laboratorium dengan cara yang lebih sederhana.
                            </p>
                        </div>

                        <div class="flex flex-col items-start md:items-center">
                            <a href="{{ route('ruang.index') }}"
                               class="inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3 text-sm font-semibold text-[#2563EB] shadow-sm transition hover:bg-blue-50">
                                Jelajahi katalog <span aria-hidden="true">&#8599;</span>
                            </a>
                            <p class="mt-2 text-[11px] text-blue-100">
                                Temukan alat dan ruang untuk risetmu.
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="border-t border-slate-100 bg-white py-8">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-6 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-base font-extrabold tracking-tight text-[#0F172A]">LABORA</p>
                        <p class="mt-0.5 text-xs text-slate-400">Manage. Reserve. Research.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-6 text-xs font-medium text-slate-500">
                        <a href="#fitur" class="hover:text-[#2563EB]">Fitur</a>
                        <a href="#katalog" class="hover:text-[#2563EB]">Katalog</a>
                        <a href="#cara-kerja" class="hover:text-[#2563EB]">Cara kerja</a>
                        <a href="#faq" class="hover:text-[#2563EB]">FAQ</a>
                        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="hover:text-[#2563EB]">
                            {{ auth()->check() ? 'Dashboard' : 'Masuk' }}
                        </a>
                    </div>
                </div>

                <div class="mt-5 flex flex-col justify-between gap-2 text-[11px] text-slate-400 sm:flex-row sm:items-center">
                    <span>&copy; {{ date('Y') }} LABORA. Laboratory Resource Management.</span>
                    <span>Dibuat untuk mendukung eksplorasi.</span>
                </div>
            </div>
        </footer>
    </body>
</html>
