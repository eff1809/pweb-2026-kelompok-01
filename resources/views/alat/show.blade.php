<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <a href="{{ route('alat.index') }}" class="hover:text-blue-600">Katalog Alat</a>
            <span>/</span>
            <span class="text-gray-900 font-medium">Detail</span>
        </div>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-mono font-medium text-blue-600">{{ $alat->kode }}</p>
                <h1 class="text-2xl font-bold text-gray-900">{{ $alat->nama }}</h1>
            </div>
            @if(auth()->user()->isMahasiswa() && $alat->bisaDipinjam())
                <a href="{{ route('peminjaman.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700">
                    Ajukan Peminjaman
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="grid grid-cols-1 md:grid-cols-2">
                    <div class="relative bg-gray-100 flex items-center justify-center min-h-[300px]">
                        @if ($alat->foto)
                            <img src="{{ asset('storage/' . $alat->foto) }}" alt="{{ $alat->nama }}"
                                 class="h-full w-full object-cover">
                        @else
                            <div class="p-12 text-center text-gray-400">
                                <svg class="mx-auto h-16 w-16" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 01-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" />
                                </svg>
                                <p class="mt-2 text-sm">Tidak ada foto alat</p>
                            </div>
                        @endif
                    </div>

                    <div class="p-6 sm:p-8 flex flex-col justify-between">
                        <div class="space-y-5">
                            <div class="flex items-center justify-between">
                                <span class="rounded-md bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                    Kategori: {{ $alat->kategori }}
                                </span>
                                @if ($alat->kondisi === \App\Models\Alat::KONDISI_BAIK)
                                    <span class="inline-flex items-center rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                                        Kondisi: Baik
                                    </span>
                                @elseif ($alat->kondisi === \App\Models\Alat::KONDISI_RUSAK_RINGAN)
                                    <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">
                                        Kondisi: Rusak Ringan
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">
                                        Kondisi: Rusak Berat
                                    </span>
                                @endif
                            </div>

                            <div class="grid grid-cols-3 gap-3 rounded-lg bg-gray-50 p-4 border border-gray-100">
                                <div>
                                    <p class="text-xs text-gray-500">Jumlah Total</p>
                                    <p class="mt-1 text-xl font-bold text-gray-900">{{ $alat->jumlah_total }} Unit</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Sedang Dipinjam</p>
                                    <p class="mt-1 text-xl font-bold text-amber-600">{{ $alat->jumlahSedangDipinjam() }} Unit</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Tersedia</p>
                                    <p class="mt-1 text-xl font-bold text-green-600">{{ $alat->jumlahTersedia() }} Unit</p>
                                </div>
                            </div>

                            <div>
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500">Rincian Kondisi Alat</h3>
                                <div class="mt-2 grid grid-cols-3 gap-3">
                                    <div class="rounded-lg border border-green-200 bg-green-50/60 p-3">
                                        <p class="text-xs font-medium text-green-700">Baik</p>
                                        <p class="mt-1 text-lg font-bold text-green-800">{{ $alat->jumlah_baik }} Unit</p>
                                    </div>
                                    <div class="rounded-lg border border-amber-200 bg-amber-50/60 p-3">
                                        <p class="text-xs font-medium text-amber-700">Rusak Ringan</p>
                                        <p class="mt-1 text-lg font-bold text-amber-800">{{ $alat->jumlah_rusak_ringan }} Unit</p>
                                    </div>
                                    <div class="rounded-lg border border-red-200 bg-red-50/60 p-3">
                                        <p class="text-xs font-medium text-red-700">Rusak Berat</p>
                                        <p class="mt-1 text-lg font-bold text-red-800">{{ $alat->jumlah_rusak_berat }} Unit</p>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500">Status Peminjaman</h3>
                                <div class="mt-2 text-sm text-gray-700">
                                    @if ($alat->bisaDipinjam())
                                        <p class="text-green-600 flex items-center gap-1.5 font-medium">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Alat ini dapat dipinjam untuk praktikum atau kegiatan akademik.
                                        </p>
                                    @else
                                        <p class="text-red-600 flex items-center gap-1.5 font-medium">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Alat dalam kondisi rusak berat dan saat ini tidak dapat dipinjam.
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 pt-4 border-t border-gray-100 flex items-center justify-between">
                            <a href="{{ route('alat.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                                ← Kembali ke Katalog Alat
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
