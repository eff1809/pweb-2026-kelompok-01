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

    </div>
</x-app-layout>
