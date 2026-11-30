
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

                @php
            $pengajuanTerbaru = [
                [
                    'id' => 'PJ-001',
                    'mahasiswa' => 'Andi Saputra',
                    'ruangan' => 'Laboratorium Komputer 1',
                    'tanggal' => '29 Nov 2026',
                    'waktu' => '09.00 - 11.00',
                    'keperluan' => 'Praktikum Pemrograman Web',
                    'status' => 'diajukan',
                ],
                [
                    'id' => 'PJ-002',
                    'mahasiswa' => 'Siti Rahma',
                    'ruangan' => 'Laboratorium Jaringan',
                    'tanggal' => '29 Nov 2026',
                    'waktu' => '13.00 - 15.00',
                    'keperluan' => 'Praktikum Jaringan Komputer',
                    'status' => 'diajukan',
                ],
                [
                    'id' => 'PJ-003',
                    'mahasiswa' => 'Muhammad Fajar',
                    'ruangan' => 'Laboratorium Multimedia',
                    'tanggal' => '30 Nov 2026',
                    'waktu' => '10.00 - 12.00',
                    'keperluan' => 'Pengerjaan Proyek Multimedia',
                    'status' => 'diajukan',
                ],
            ];
        @endphp

        <section class="overflow-hidden rounded-md border border-gray-200 bg-white">
            <div class="flex flex-col gap-2 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        Pengajuan Peminjaman Terbaru
                    </h2>
                    <p class="text-sm text-gray-500">
                        Daftar pengajuan yang menunggu persetujuan
                    </p>
                </div>

                <a
                    href="{{ route('admin.peminjaman.index') }}"
                    class="text-sm font-medium text-[#102B50] hover:underline"
                >
                    Lihat semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Mahasiswa
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Ruangan
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Jadwal
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Keperluan
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Status
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse ($pengajuanTerbaru as $pengajuan)
                            <tr class="hover:bg-gray-50">
                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ $pengajuan['mahasiswa'] }}
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        {{ $pengajuan['id'] }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ $pengajuan['ruangan'] }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="text-sm text-gray-700">
                                        {{ $pengajuan['tanggal'] }}
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        {{ $pengajuan['waktu'] }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 text-sm text-gray-600">
                                    {{ $pengajuan['keperluan'] }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <x-status-badge :status="$pengajuan['status']" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-sm text-gray-500">
                                    Belum ada pengajuan peminjaman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
