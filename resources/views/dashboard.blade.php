<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Dashboard
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Selamat datang, {{ auth()->user()->name }}.
                Berikut ringkasan peminjaman Anda.
            </p>
        </div>


        @php
            $ringkasan = [
                [
                    'label' => 'Total Pengajuan',
                    'nilai' => 24,
                    'ket' => 'Seluruh pengajuan Anda',
                    'warna' => 'text-[#102B50]',
                ],
                [
                    'label' => 'Menunggu Persetujuan',
                    'nilai' => 5,
                    'ket' => 'Belum diproses admin',
                    'warna' => 'text-amber-600',
                ],
                [
                    'label' => 'Sedang Dipinjam',
                    'nilai' => 3,
                    'ket' => 'Belum dikembalikan',
                    'warna' => 'text-blue-600',
                ],
                [
                    'label' => 'Selesai',
                    'nilai' => 16,
                    'ket' => 'Sudah dikembalikan',
                    'warna' => 'text-green-600',
                ],
            ];
        @endphp

        <section class="grid grid-cols-2 overflow-hidden rounded-md border border-gray-200 bg-white lg:grid-cols-4 lg:divide-x lg:divide-gray-200">
            @foreach ($ringkasan as $item)
                <div class="p-5 {{ $loop->index < 2 ? 'border-b border-gray-200 lg:border-b-0' : '' }} {{ $loop->odd ? 'border-r border-gray-200 lg:border-r-0' : '' }}">
                    <p class="text-sm text-gray-500">
                        {{ $item['label'] }}
                    </p>
                    <p class="mt-2 text-3xl font-bold {{ $item['warna'] }}">
                        {{ $item['nilai'] }}
                    </p>
                    <p class="mt-1 text-xs text-gray-400">
                        {{ $item['ket'] }}
                    </p>
                </div>
            @endforeach
        </section>


        @php
            $terbaru = [
                [
                    'tanggal' => '29 Nov 2026',
                    'waktu' => '09.00 - 11.00',
                    'nama' => 'Laboratorium Komputer 1',
                    'keperluan' => 'Praktikum Pemrograman Web',
                    'status' => 'diajukan',
                ],
                [
                    'tanggal' => '27 Nov 2026',
                    'waktu' => '13.00 - 15.00',
                    'nama' => 'Mikroskop Digital ×2',
                    'keperluan' => 'Praktikum Biomedik',
                    'status' => 'dipinjam',
                ],
                [
                    'tanggal' => '25 Nov 2026',
                    'waktu' => '10.00 - 12.00',
                    'nama' => 'Laboratorium Jaringan',
                    'keperluan' => 'Praktikum Jaringan Komputer',
                    'status' => 'dikembalikan',
                ],
            ];
        @endphp

        <section class="overflow-hidden rounded-md border border-gray-200 bg-white">
            <div class="flex items-center justify-between px-5 py-4">
                <h2 class="text-base font-semibold text-gray-900">
                    Peminjaman Terbaru
                </h2>
                <a href="{{ route('peminjaman.index') }}"
                   class="text-sm font-medium text-blue-600 hover:text-blue-700">
                    Lihat semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="border-y border-gray-200 bg-gray-50 text-xs font-semibold text-gray-500">
                        <tr>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Waktu</th>
                            <th class="px-5 py-3">Ruang / Alat</th>
                            <th class="px-5 py-3">Keperluan</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($terbaru as $p)
                            <tr class="hover:bg-gray-50">
                                <td class="whitespace-nowrap px-5 py-3 text-gray-700">
                                    {{ $p['tanggal'] }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-3 text-gray-700">
                                    {{ $p['waktu'] }}
                                </td>
                                <td class="px-5 py-3 font-medium text-gray-900">
                                    {{ $p['nama'] }}
                                </td>
                                <td class="px-5 py-3 text-gray-700">
                                    {{ $p['keperluan'] }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-3">
                                    <x-status-badge :status="$p['status']" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <h2 class="text-base font-semibold text-gray-900">
                Akses Cepat
            </h2>

            <div class="mt-3 grid gap-px overflow-hidden rounded-md border border-gray-200 bg-gray-200 sm:grid-cols-3">
                <a href="{{ route('ruang.index') }}"
                   class="group block bg-white p-5 transition hover:bg-gray-50">
                    <p class="flex items-center justify-between text-sm font-semibold text-[#102B50]">
                        Ruang
                        <span class="text-gray-400 transition group-hover:translate-x-1">
                            →
                        </span>
                    </p>
                    <p class="mt-1 text-sm text-gray-500">
                        Lihat ruang laboratorium yang tersedia
                    </p>
                </a>

                <a href="{{ route('alat.index') }}"
                   class="group block bg-white p-5 transition hover:bg-gray-50">
                    <p class="flex items-center justify-between text-sm font-semibold text-[#102B50]">
                        Alat
                        <span class="text-gray-400 transition group-hover:translate-x-1">
                            →
                        </span>
                    </p>
                    <p class="mt-1 text-sm text-gray-500">
                        Lihat daftar alat yang bisa dipinjam
                    </p>
                </a>

                <a href="{{ route('peminjaman.index') }}"
                   class="group block bg-white p-5 transition hover:bg-gray-50">
                    <p class="flex items-center justify-between text-sm font-semibold text-[#102B50]">
                        Peminjaman
                        <span class="text-gray-400 transition group-hover:translate-x-1">
                            →
                        </span>
                    </p>
                    <p class="mt-1 text-sm text-gray-500">
                        Ajukan dan pantau peminjaman Anda
                    </p>
                </a>
            </div>
        </section>
    </div>
</x-app-layout>
