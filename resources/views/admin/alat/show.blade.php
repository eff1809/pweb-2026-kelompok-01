@extends('layouts.admin')

@section('title', 'Detail Alat: ' . $alat->nama)

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('admin.alat.index') }}" class="hover:text-blue-600">Data Alat</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Detail Alat</span>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
            <div>
                <span class="font-mono text-xs font-semibold text-blue-600">{{ $alat->kode }}</span>
                <h1 class="text-xl font-bold text-gray-900">{{ $alat->nama }}</h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.alat.edit', $alat) }}"
                   class="inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-3.5 py-2 text-sm font-medium text-amber-700 hover:bg-amber-100 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Ubah
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2">
            <div class="relative bg-gray-100 flex items-center justify-center min-h-[280px]">
                @if ($alat->foto)
                    <img src="{{ asset('storage/' . $alat->foto) }}" alt="{{ $alat->nama }}" class="h-full w-full object-cover">
                @else
                    <div class="p-8 text-center text-gray-400">
                        <svg class="mx-auto h-16 w-16" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 01-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" />
                        </svg>
                        <p class="mt-2 text-xs">Belum ada foto yang diunggah</p>
                    </div>
                @endif
            </div>

            <div class="p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Kategori</span>
                        <p class="mt-1 text-sm font-semibold text-gray-800">{{ $alat->kategori }}</p>
                    </div>
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Kondisi</span>
                        <div class="mt-1">
                            @if ($alat->kondisi === \App\Models\Alat::KONDISI_BAIK)
                                <span class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                                    Baik
                                </span>
                            @elseif ($alat->kondisi === \App\Models\Alat::KONDISI_RUSAK_RINGAN)
                                <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">
                                    Rusak Ringan
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">
                                    Rusak Berat
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3 rounded-lg bg-gray-50 p-4 border border-gray-100">
                    <div>
                        <p class="text-xs text-gray-500">Jumlah Total</p>
                        <p class="mt-1 text-lg font-bold text-gray-900">{{ $alat->jumlah_total }} Unit</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Sedang Dipinjam</p>
                        <p class="mt-1 text-lg font-bold text-amber-600">{{ $alat->jumlahSedangDipinjam() }} Unit</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Tersedia</p>
                        <p class="mt-1 text-lg font-bold text-green-600">{{ $alat->jumlahTersedia() }} Unit</p>
                    </div>
                </div>

                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Rincian Kondisi Alat</span>
                    <div class="mt-2 grid grid-cols-3 gap-3">
                        <div class="rounded-lg border border-green-200 bg-green-50/60 p-3">
                            <p class="text-xs font-medium text-green-700">Baik</p>
                            <p class="mt-1 text-base font-bold text-green-800">{{ $alat->jumlah_baik }} Unit</p>
                        </div>
                        <div class="rounded-lg border border-amber-200 bg-amber-50/60 p-3">
                            <p class="text-xs font-medium text-amber-700">Rusak Ringan</p>
                            <p class="mt-1 text-base font-bold text-amber-800">{{ $alat->jumlah_rusak_ringan }} Unit</p>
                        </div>
                        <div class="rounded-lg border border-red-200 bg-red-50/60 p-3">
                            <p class="text-xs font-medium text-red-700">Rusak Berat</p>
                            <p class="mt-1 text-base font-bold text-red-800">{{ $alat->jumlah_rusak_berat }} Unit</p>
                        </div>
                    </div>
                </div>

                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Kelayakan Peminjaman</span>
                    <p class="mt-1 text-sm text-gray-700">
                        @if ($alat->bisaDipinjam())
                            <span class="text-green-600 font-medium">Dapat dipinjam oleh mahasiswa.</span>
                        @else
                            <span class="text-red-600 font-medium">Tidak dapat dipinjam karena rusak berat.</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-200 bg-gray-50 px-6 py-4 flex items-center justify-between">
            <a href="{{ route('admin.alat.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                ← Kembali ke Daftar Alat
            </a>
            <div x-data>
                <button type="button"
                        @click="$dispatch('open-modal', 'delete-alat-detail')"
                        class="text-sm font-medium text-red-600 hover:text-red-800">
                    Hapus Alat Ini
                </button>

                <x-confirm-delete-modal name="delete-alat-detail"
                                        title="Hapus Alat {{ $alat->nama }}"
                                        message="Apakah Anda yakin ingin menghapus alat {{ $alat->nama }} ({{ $alat->kode }})? Jika memiliki riwayat peminjaman, aksi ini akan ditolak.">
                    <form method="POST" action="{{ route('admin.alat.destroy', $alat) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                            Ya, Hapus
                        </button>
                    </form>
                </x-confirm-delete-modal>
            </div>
        </div>
    </div>
</div>
@endsection
