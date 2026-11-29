<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <a href="{{ route('ruang.index') }}" class="hover:text-blue-600">Katalog Ruang</a>
            <span>/</span>
            <span class="text-gray-900 font-medium">Detail</span>
        </div>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-bold text-gray-900">{{ $ruang->nama }}</h1>
            @if(auth()->user()->isMahasiswa() && $ruang->isTersedia())
                <a href="{{ route('peminjaman.create', ['ruang_id' => $ruang->id]) }}"
                   class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700">
                    Pinjam Ruangan Ini
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="grid grid-cols-1 md:grid-cols-2">
                    <div class="relative bg-gray-100 flex items-center justify-center min-h-[300px]">
                        @if ($ruang->foto)
                            <img src="{{ asset('storage/' . $ruang->foto) }}" alt="{{ $ruang->nama }}"
                                 class="h-full w-full object-cover">
                        @else
                            <div class="p-12 text-center text-gray-400">
                                <svg class="mx-auto h-16 w-16" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                </svg>
                                <p class="mt-2 text-sm">Tidak ada foto ruang</p>
                            </div>
                        @endif
                    </div>

                    <div class="p-6 sm:p-8 flex flex-col justify-between">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Status Ketersediaan</span>
                                @if ($ruang->isTersedia())
                                    <span class="inline-flex items-center rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">
                                        Perbaikan
                                    </span>
                                @endif
                            </div>

                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Lokasi Laboratorium</h3>
                                <p class="mt-1 text-base text-gray-900 font-medium flex items-center gap-1.5">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ $ruang->lokasi }}
                                </p>
                            </div>

                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Kapasitas Maksimal</h3>
                                <p class="mt-1 text-base text-gray-900 font-medium flex items-center gap-1.5">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    {{ $ruang->kapasitas }} Orang
                                </p>
                            </div>

                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Deskripsi & Fasilitas</h3>
                                <div class="mt-2 rounded-lg bg-gray-50 p-4 text-sm text-gray-700 whitespace-pre-line leading-relaxed">
                                    {{ $ruang->deskripsi ?: 'Belum ada rincian fasilitas untuk ruangan ini.' }}
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 pt-4 border-t border-gray-100 flex items-center justify-between">
                            <a href="{{ route('ruang.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                                ← Kembali ke Katalog Ruang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
