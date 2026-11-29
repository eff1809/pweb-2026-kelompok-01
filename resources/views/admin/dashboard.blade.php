
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Dashboard
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Selamat datang, {{ auth()->user()->name }}.
                Berikut ringkasan aktivitas laboratorium.
            </p>
        </div>


        @php
            $ringkasan = [
                [
                    'label' => 'Total Peminjaman',
                    'nilai' => 128,
                    'keterangan' => 'Seluruh pengajuan',
                    'warna' => 'text-[#102B50]',
                ],
                [
                    'label' => 'Menunggu Persetujuan',
                    'nilai' => 12,
                    'keterangan' => 'Perlu ditinjau',
                    'warna' => 'text-amber-600',
                ],
                [
                    'label' => 'Sedang Dipinjam',
                    'nilai' => 9,
                    'keterangan' => 'Belum dikembalikan',
                    'warna' => 'text-blue-600',
                ],
                [
                    'label' => 'Telah Dikembalikan',
                    'nilai' => 96,
                    'keterangan' => 'Selesai',
                    'warna' => 'text-green-600',
                ],
            ];
        @endphp

        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($ringkasan as $item)
                <div class="rounded-md border border-gray-200 bg-white p-5">
                    <p class="text-sm font-medium text-gray-500">
                        {{ $item['label'] }}
                    </p>

                    <p class="mt-3 text-3xl font-bold {{ $item['warna'] }}">
                        {{ $item['nilai'] }}
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        {{ $item['keterangan'] }}
                    </p>
                </div>
            @endforeach
        </section>
        
        @php
            $grafikPeminjaman = [
                'labels' => ['Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov'],
                'values' => [12, 19, 15, 25, 20, 30],
            ];
        @endphp

        <section class="rounded-md border border-gray-200 bg-white p-5">
            <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        Statistik Peminjaman
                    </h2>
                    <p class="text-sm text-gray-500">
                        Jumlah peminjaman dalam 6 bulan terakhir
                    </p>
                </div>

                <span class="text-xs font-medium text-gray-400">
                    Juni – November 2026
                </span>
            </div>

            <div class="mt-6 h-72">
                <canvas
                    id="grafik-peminjaman"
                    data-labels='@json($grafikPeminjaman["labels"])'
                    data-values='@json($grafikPeminjaman["values"])'
                    aria-label="Grafik jumlah peminjaman dalam enam bulan terakhir"
                    role="img"
                ></canvas>
            </div>
        </section>
    </div>
@endsection
