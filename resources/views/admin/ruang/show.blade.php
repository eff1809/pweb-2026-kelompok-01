@extends('layouts.admin')

@section('title', 'Detail Ruang: ' . $ruang->nama)

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('admin.ruang.index') }}" class="hover:text-blue-600">Data Ruang</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Detail Ruang</span>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900">{{ $ruang->nama }}</h1>
                <p class="text-xs text-gray-500">Dibuat: {{ $ruang->created_at?->format('d M Y H:i') ?? '-' }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.ruang.edit', $ruang) }}"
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
                @if ($ruang->foto)
                    <img src="{{ asset('storage/' . $ruang->foto) }}" alt="{{ $ruang->nama }}" class="h-full w-full object-cover">
                @else
                    <div class="p-8 text-center text-gray-400">
                        <svg class="mx-auto h-16 w-16" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                        <p class="mt-2 text-xs">Belum ada foto yang diunggah</p>
                    </div>
                @endif
            </div>

            <div class="p-6 space-y-4">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Status Ruang</span>
                    <div class="mt-1">
                        @if ($ruang->status === \App\Models\Ruang::STATUS_TERSEDIA)
                            <span class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                                Tersedia
                            </span>
                        @elseif ($ruang->status === \App\Models\Ruang::STATUS_PERBAIKAN)
                            <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">
                                Perbaikan
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/20">
                                Nonaktif
                            </span>
                        @endif
                    </div>
                </div>

                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Lokasi</span>
                    <p class="mt-1 text-sm text-gray-900 font-medium">{{ $ruang->lokasi }}</p>
                </div>

                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Kapasitas</span>
                    <p class="mt-1 text-sm text-gray-900 font-medium">{{ $ruang->kapasitas }} Orang</p>
                </div>

                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Deskripsi / Fasilitas</span>
                    <p class="mt-1 text-sm text-gray-700 whitespace-pre-line bg-gray-50 p-3 rounded-lg border border-gray-100">
                        {{ $ruang->deskripsi ?: 'Tidak ada deskripsi' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-200 bg-gray-50 px-6 py-4 flex items-center justify-between">
            <a href="{{ route('admin.ruang.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                ← Kembali ke Daftar Ruang
            </a>
            <div x-data>
                <button type="button"
                        @click="$dispatch('open-modal', 'delete-ruang-detail')"
                        class="text-sm font-medium text-red-600 hover:text-red-800">
                    Hapus Ruangan Ini
                </button>

                <x-confirm-delete-modal name="delete-ruang-detail"
                                        title="Hapus Ruang {{ $ruang->nama }}"
                                        message="Apakah Anda yakin ingin menghapus ruang {{ $ruang->nama }}? Jika memiliki riwayat peminjaman, aksi ini akan ditolak.">
                    <form method="POST" action="{{ route('admin.ruang.destroy', $ruang) }}">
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
