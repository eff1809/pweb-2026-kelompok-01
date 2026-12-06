@extends('layouts.landing')

@section('title', 'LABORA - Riset hebat, berawal dari akses mudah')

@php
    use Illuminate\Support\Facades\Route;

    // ---- Link utama (hanya route yang sudah dipastikan ada) ----
    $loginUrl    = Route::has('login') ? route('login') : url('/login');
    $registerUrl = Route::has('register') ? route('register') : url('/register');

    // ---- Katalog ----
    // Belum ada route katalog yang dipastikan. Sementara diarahkan ke section #katalog
    // di halaman ini. Jika route katalog sudah ada, ganti nilai ini, contoh:
    // $catalogUrl = route('nama.route.katalog');
    $catalogUrl = '#katalog';

    // ---- Data statis (nanti bisa diganti data dari model Alat / Ruang) ----
    $stats = [
        ['value' => '128', 'label' => 'Alat laboratorium'],
        ['value' => '8',   'label' => 'Ruang laboratorium'],
        ['value' => '12',  'label' => 'Kategori alat'],
    ];

    $catalog = [
        ['tag' => 'Mikroskopi', 'name' => 'Mikroskop Binokuler', 'desc' => 'Pengamatan sampel untuk praktikum dan penelitian biologi.', 'type' => 'Alat laboratorium'],
        ['tag' => 'Komputasi',  'name' => 'Lab Komputer 1',      'desc' => 'Ruang untuk praktikum komputasi, pemrograman, dan jaringan.', 'type' => 'Ruang laboratorium'],
        ['tag' => 'Elektronika','name' => 'Multimeter Digital',  'desc' => 'Pengukuran tegangan, arus, dan resistansi rangkaian.', 'type' => 'Alat laboratorium'],
    ];

    $steps = [
        ['title' => 'Cari & pilih',          'desc' => 'Jelajahi katalog, lalu pilih alat atau ruang yang sesuai dengan kebutuhanmu.'],
        ['title' => 'Ajukan peminjaman',     'desc' => 'Tentukan jadwal dan lengkapi keperluan penggunaan dalam satu formulir.'],
        ['title' => 'Konfirmasi & gunakan',  'desc' => 'Pantau persetujuan admin, lalu gunakan fasilitas sesuai jadwal yang disetujui.'],
    ];

    $faqs = [
        ['q' => 'Siapa yang dapat menggunakan LABORA?', 'a' => 'LABORA dirancang untuk mahasiswa dan pengelola laboratorium (admin) yang memiliki akun terdaftar. Mahasiswa dapat mendaftar sendiri melalui halaman registrasi.'],
        ['q' => 'Bagaimana cara meminjam alat atau ruang?', 'a' => 'Masuk ke akun, pilih alat atau ruang yang dibutuhkan, tentukan jadwal, lalu kirim pengajuan peminjaman.'],
        ['q' => 'Apakah pengajuan langsung disetujui?', 'a' => 'Tidak. Setiap pengajuan ditinjau admin laboratorium terlebih dahulu sebelum disetujui.'],
        ['q' => 'Di mana saya dapat melihat status pengajuan?', 'a' => 'Status pengajuan dan riwayat peminjaman dapat dilihat di dashboard setelah kamu masuk.'],
    ];

    $days = [['Sen', 15], ['Sel', 16], ['Rab', 17], ['Kam', 18], ['Jum', 19]];
@endphp

@section('content')

{{-- ===== NAVBAR ===== --}}
<header class="bg-white">
    <div class="mx-auto flex h-[68px] max-w-[1200px] items-center justify-between border-b border-slate-100 px-5 sm:px-6">
        <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight">LABORA</a>

        <nav class="hidden items-center gap-10 text-sm text-slate-500 md:flex" aria-label="Navigasi utama">
            <a href="#fitur" class="hover:text-slate-900">Fitur</a>
            <a href="#katalog" class="hover:text-slate-900">Katalog</a>
            <a href="#cara-kerja" class="hover:text-slate-900">Cara kerja</a>
            <a href="#faq" class="hover:text-slate-900">FAQ</a>
        </nav>

        <div class="flex items-center gap-4 sm:gap-6">
            <a href="{{ $loginUrl }}" class="text-sm font-semibold hover:text-blue-600">Masuk</a>
            <a href="{{ $registerUrl }}" class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Mulai sekarang</a>
        </div>
    </div>
</header>

<main>
{{-- ===== HERO ===== --}}
<section class="bg-[#f7faff]">
    <div class="mx-auto grid max-w-[1200px] items-center gap-12 px-5 py-16 sm:px-6 lg:grid-cols-2 lg:py-20">
        <div>
            <span class="inline-block rounded-md bg-blue-50 px-3 py-1.5 text-[11px] font-semibold uppercase tracking-wide text-blue-600">Satu platform, lebih banyak kemungkinan</span>
            <h1 class="mt-6 text-5xl font-bold leading-[1.05] tracking-tight sm:text-6xl">
                Riset hebat,<br>berawal dari<br><span class="text-blue-600">akses mudah.</span>
            </h1>
            <p class="mt-6 max-w-md text-lg leading-relaxed text-slate-500">
                Temukan alat, reservasi ruang, dan kelola peminjaman laboratorium. Semua lebih teratur dalam satu tempat.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ $catalogUrl }}" class="rounded-lg bg-blue-600 px-6 py-3.5 text-sm font-semibold text-white hover:bg-blue-700">Jelajahi katalog</a>
                <a href="#cara-kerja" class="rounded-lg border border-slate-200 bg-white px-6 py-3.5 text-sm font-semibold hover:bg-slate-50">Lihat cara kerja</a>
            </div>
            <p class="mt-6 text-sm text-slate-500">Untuk mahasiswa dan pengelola laboratorium.</p>
        </div>

        {{-- Mockup portal (dekoratif) --}}
        <div class="relative" aria-hidden="true">
            <div class="rounded-3xl bg-[#e8eefb] p-6 sm:p-8">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-blue-600">Ruang untuk ide besar berikutnya</p>
                <div class="mt-5 rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                        <span class="font-bold">LABORA</span>
                        <span class="rounded-full bg-blue-50 px-3 py-1 text-[11px] font-medium text-blue-600">Portal mahasiswa</span>
                    </div>
                    <div class="px-6 pb-8 pt-6">
                        <p class="text-xl font-semibold">Halo, Andi.</p>
                        <p class="mt-1 text-xs text-slate-500">Siap memulai eksperimen berikutnya?</p>
                        <div class="mt-5 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-400">Cari alat atau ruang laboratorium...</div>
                        <div class="mt-4 flex items-end justify-between rounded-xl bg-slate-50 p-4">
                            <div>
                                <span class="rounded-full bg-white px-3 py-1 text-[10px] font-semibold uppercase text-blue-600">Ruang laboratorium</span>
                                <p class="mt-3 text-lg font-semibold">Lab Komputer 1</p>
                                <p class="mt-1 text-xs text-slate-500">30 kursi &middot; Komputer &amp; jaringan</p>
                            </div>
                            <span class="rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white">Reservasi</span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 hidden items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm sm:flex sm:w-64">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-green-50 text-green-600">&#10003;</span>
                    <div>
                        <p class="text-xs font-semibold">Pengajuan tercatat</p>
                        <p class="text-[10px] text-slate-500">Pantau statusnya dari dashboard.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== STATISTIK ===== --}}
<section class="bg-[#111c33] text-white">
    <div class="mx-auto grid max-w-[1200px] gap-8 px-5 py-10 sm:px-6 md:grid-cols-[1.3fr_repeat(3,1fr)] md:items-center">
        <div>
            <p class="text-[11px] uppercase tracking-wide text-slate-400">Sumber daya terhubung</p>
            <p class="mt-2 text-xl font-medium">Satu akses untuk seluruh lab.</p>
        </div>
        @foreach ($stats as $s)
            <div class="border-white/10 md:border-l md:pl-8">
                <p class="text-4xl font-semibold">{{ $s['value'] }}</p>
                <p class="mt-1 text-sm text-slate-400">{{ $s['label'] }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- ===== FITUR ===== --}}
<section id="fitur" class="mx-auto max-w-[1200px] scroll-mt-4 px-5 py-20 sm:px-6">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-wide text-blue-600">Dirancang untuk produktivitas</p>
            <h2 class="mt-3 text-4xl font-bold leading-tight tracking-tight">Lebih sedikit administrasi.<br>Lebih banyak eksplorasi.</h2>
        </div>
        <p class="max-w-xs text-sm leading-relaxed text-slate-500">Dari mencari fasilitas hingga memantau pengajuan, semuanya terhubung dalam satu alur yang jelas.</p>
    </div>

    <div class="mt-10 grid gap-5 md:grid-cols-3">
        <article class="rounded-2xl border border-blue-100 bg-[#f1f6ff] p-6">
            <p class="text-sm font-semibold text-blue-600">01</p>
            <h3 class="mt-4 text-xl font-semibold">Temukan yang kamu butuhkan</h3>
            <p class="mt-3 text-sm leading-relaxed text-slate-500">Telusuri alat dan ruang berdasarkan kebutuhan praktikum atau penelitian.</p>
            <div class="mt-8 flex gap-2 text-xs font-medium text-blue-600">
                <span class="rounded-full bg-white px-3 py-1.5">Alat laboratorium</span>
                <span class="rounded-full bg-white px-3 py-1.5">Ruang</span>
            </div>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-slate-50/60 p-6">
            <p class="text-sm font-semibold text-blue-600">02</p>
            <h3 class="mt-4 text-xl font-semibold">Rencanakan tanpa bentrok</h3>
            <p class="mt-3 text-sm leading-relaxed text-slate-500">Lihat ketersediaan dan tentukan jadwal penggunaan sebelum mengajukan.</p>
            <div class="mt-6 flex gap-2" aria-hidden="true">
                @foreach ($days as $i => [$d, $n])
                    <div class="flex-1 rounded-lg py-2 text-center {{ $i === 2 ? 'bg-blue-600 text-white' : 'bg-white' }}">
                        <p class="text-[10px] {{ $i === 2 ? 'text-blue-100' : 'text-slate-400' }}">{{ $d }}</p>
                        <p class="text-sm font-semibold">{{ $n }}</p>
                    </div>
                @endforeach
            </div>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-slate-50/60 p-6">
            <p class="text-sm font-semibold text-blue-600">03</p>
            <h3 class="mt-4 text-xl font-semibold">Pantau dalam satu tempat</h3>
            <p class="mt-3 text-sm leading-relaxed text-slate-500">Ketahui perkembangan pengajuan dan akses kembali riwayat peminjaman.</p>
            <div class="mt-8 flex items-center gap-3 text-xs" aria-hidden="true">
                <span class="rounded-full bg-white px-4 py-1.5 text-slate-500">Diajukan</span>
                <span class="text-slate-400">&rarr;</span>
                <span class="rounded-full bg-green-100 px-4 py-1.5 font-semibold text-green-700">Disetujui</span>
            </div>
        </article>
    </div>
</section>

{{-- ===== KATALOG ===== --}}
<section id="katalog" class="scroll-mt-4 bg-[#f7faff] py-20">
    <div class="mx-auto max-w-[1200px] px-5 sm:px-6">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wide text-blue-600">Eksplorasi fasilitas</p>
                <h2 class="mt-3 text-4xl font-bold tracking-tight">Kebutuhan risetmu, ada di sini.</h2>
            </div>
            <a href="{{ $catalogUrl }}" class="hidden text-sm font-semibold text-blue-600 hover:underline sm:block">Lihat semua katalog</a>
        </div>

        <div class="mt-10 grid gap-5 md:grid-cols-3">
            @foreach ($catalog as $i => $item)
                <article class="rounded-2xl border border-slate-200 bg-white p-6">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-blue-600">{{ sprintf('%02d', $i + 1) }} / {{ $item['tag'] }}</p>
                    <h3 class="mt-5 text-2xl font-semibold">{{ $item['name'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-500">{{ $item['desc'] }}</p>
                    <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 text-xs">
                        <span class="text-slate-500">{{ $item['type'] }}</span>
                        <a href="{{ $catalogUrl }}" class="font-semibold text-blue-600 hover:underline">Lihat detail</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== CARA KERJA ===== --}}
<section id="cara-kerja" class="mx-auto max-w-[1200px] scroll-mt-4 px-5 py-20 sm:px-6">
    <p class="text-[11px] font-semibold uppercase tracking-wide text-blue-600">Cara kerja</p>
    <h2 class="mt-3 text-4xl font-bold leading-tight tracking-tight">Dari rencana ke eksperimen.<br>Cukup tiga langkah.</h2>

    <ol class="mt-12 grid gap-10 md:grid-cols-3">
        @foreach ($steps as $i => $step)
            <li>
                <div class="flex items-center gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-blue-600 font-semibold text-white">{{ $i + 1 }}</span>
                    @unless ($loop->last)
                        <span class="hidden h-px flex-1 bg-slate-200 md:block" aria-hidden="true"></span>
                    @endunless
                </div>
                <h3 class="mt-6 text-xl font-semibold">{{ $step['title'] }}</h3>
                <p class="mt-3 max-w-xs text-sm leading-relaxed text-slate-500">{{ $step['desc'] }}</p>
            </li>
        @endforeach
    </ol>
</section>

{{-- ===== UNTUK SIAPA ===== --}}
<section class="bg-[#f7faff] py-14">
    <div class="mx-auto grid max-w-[1200px] gap-5 px-5 sm:px-6 md:grid-cols-2">
        <div class="rounded-2xl bg-[#111c33] p-8 text-white">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Untuk mahasiswa</p>
            <h3 class="mt-4 text-3xl font-semibold leading-tight">Fokus pada ide.<br>Bukan urusan administrasi.</h3>
            <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-300">Cari fasilitas, ajukan peminjaman, dan pantau status tanpa harus berpindah-pindah tempat.</p>
            <a href="{{ $catalogUrl }}" class="mt-8 inline-block text-sm font-semibold hover:underline">Jelajahi fasilitas</a>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-8">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-blue-600">Untuk pengelola laboratorium</p>
            <h3 class="mt-4 text-3xl font-semibold leading-tight">Kendali penuh.<br>Operasional lebih teratur.</h3>
            <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-500">Kelola inventaris, tinjau pengajuan, dan lihat riwayat penggunaan melalui satu dashboard admin.</p>
            <a href="{{ $loginUrl }}" class="mt-8 inline-block text-sm font-semibold text-blue-600 hover:underline">Masuk sebagai admin</a>
        </div>
    </div>
</section>

{{-- ===== FAQ ===== --}}
<section id="faq" class="mx-auto grid max-w-[1200px] scroll-mt-4 gap-10 px-5 py-20 sm:px-6 lg:grid-cols-[1fr_1.6fr]">
    <div>
        <p class="text-[11px] font-semibold uppercase tracking-wide text-blue-600">Pertanyaan umum</p>
        <h2 class="mt-3 text-4xl font-bold leading-tight tracking-tight">Sebelum<br>kamu mulai.</h2>
        <p class="mt-4 max-w-[16rem] text-sm leading-relaxed text-slate-500">Hal-hal yang perlu kamu ketahui tentang penggunaan LABORA.</p>
    </div>

    <div class="divide-y divide-slate-200 border-b border-slate-200">
        @foreach ($faqs as $faq)
            <details class="group py-5" @if ($loop->first) open @endif>
                <summary class="flex cursor-pointer items-center justify-between gap-4 text-sm font-semibold">
                    {{ $faq['q'] }}
                    <span class="faq-plus text-blue-600" aria-hidden="true">+</span>
                    <span class="faq-minus text-blue-600" aria-hidden="true">&minus;</span>
                </summary>
                <p class="mt-3 max-w-lg text-sm leading-relaxed text-slate-500">{{ $faq['a'] }}</p>
            </details>
        @endforeach
    </div>
</section>

{{-- ===== CTA ===== --}}
<section class="mx-auto max-w-[1200px] px-5 pb-20 sm:px-6">
    <div class="flex flex-col justify-between gap-8 rounded-2xl bg-blue-600 p-8 text-white sm:p-12 md:flex-row md:items-center">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-wide text-blue-100">Langkah kecil untuk ide besar</p>
            <h2 class="mt-4 text-4xl font-bold leading-tight tracking-tight sm:text-5xl">Eksperimen berikutnya<br>dimulai dari sini.</h2>
            <p class="mt-4 text-sm text-blue-100">Akses fasilitas laboratorium dengan cara yang lebih sederhana.</p>
        </div>
        <div class="md:text-center">
            <a href="{{ $catalogUrl }}" class="inline-block rounded-lg bg-white px-6 py-3.5 text-sm font-semibold text-blue-600 hover:bg-blue-50">Jelajahi katalog</a>
            <p class="mt-3 text-[11px] text-blue-100">Temukan alat dan ruang untuk risetmu.</p>
        </div>
    </div>
</section>
</main>

{{-- ===== FOOTER ===== --}}
<footer class="mx-auto max-w-[1200px] px-5 pb-8 sm:px-6">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-start">
        <div>
            <a href="{{ url('/') }}" class="text-2xl font-bold tracking-tight">LABORA</a>
            <p class="mt-1 text-xs text-slate-500">Manage. Reserve. Research.</p>
        </div>
        <nav class="flex flex-wrap gap-x-10 gap-y-2 text-xs text-slate-500" aria-label="Footer">
            <a href="#fitur" class="hover:text-slate-900">Fitur</a>
            <a href="#katalog" class="hover:text-slate-900">Katalog</a>
            <a href="#cara-kerja" class="hover:text-slate-900">Cara kerja</a>
            <a href="#faq" class="hover:text-slate-900">FAQ</a>
            <a href="{{ $loginUrl }}" class="hover:text-slate-900">Masuk</a>
        </nav>
    </div>
    <div class="mt-8 flex flex-col justify-between gap-2 border-t border-slate-100 pt-6 text-[11px] text-slate-500 sm:flex-row">
        <p>&copy; {{ date('Y') }} LABORA. Laboratory Resource Management.</p>
        <p>Dibuat untuk mendukung eksplorasi.</p>
    </div>
</footer>

@endsection