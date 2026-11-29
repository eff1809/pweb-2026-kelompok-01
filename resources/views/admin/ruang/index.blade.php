@extends('layouts.admin')

@section('title', 'Data Ruang')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Ruang Laboratorium</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola informasi ruangan laboratorium, kapasitas, status, dan foto.</p>
        </div>
        <a href="{{ route('admin.ruang.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Ruang
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
        <form method="GET" action="{{ route('admin.ruang.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-12 sm:items-end">
            <div class="sm:col-span-6 lg:col-span-7">
                <label for="q" class="block text-xs font-medium uppercase tracking-wider text-gray-500">Cari Ruang</label>
                <div class="relative mt-1">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text" name="q" id="q" value="{{ $filter['q'] ?? '' }}"
                           placeholder="Cari berdasarkan nama atau lokasi..."
                           class="block w-full rounded-lg border-gray-300 pl-9 text-sm text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>

            <div class="sm:col-span-4 lg:col-span-3">
                <label for="status" class="block text-xs font-medium uppercase tracking-wider text-gray-500">Status</label>
                <select name="status" id="status"
                        class="mt-1 block w-full rounded-lg border-gray-300 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    @foreach ($daftarStatus as $key => $label)
                        <option value="{{ $key }}" @selected(($filter['status'] ?? '') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2 sm:col-span-2 lg:col-span-2">
                <button type="submit"
                        class="w-full inline-flex items-center justify-center rounded-lg bg-[#102B50] px-4 py-2.5 text-sm font-medium text-white transition hover:bg-[#102B50]/90 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Filter
                </button>
                @if(!empty($filter['q']) || !empty($filter['status']))
                    <a href="{{ route('admin.ruang.index') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 focus:outline-none"
                       title="Reset filter">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Data Ruang -->
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        @if ($ruang->isEmpty())
            <div class="p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <h3 class="mt-3 text-base font-semibold text-gray-900">Belum ada data ruang</h3>
                <p class="mt-1 text-sm text-gray-500">Mulai tambahkan ruang laboratorium atau sesuaikan filter pencarian Anda.</p>
                <div class="mt-6">
                    <a href="{{ route('admin.ruang.create') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        Tambah Ruang Pertama
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500 border-b border-gray-200">
                        <tr>
                            <th scope="col" class="px-6 py-3.5">Ruang</th>
                            <th scope="col" class="px-6 py-3.5">Lokasi</th>
                            <th scope="col" class="px-6 py-3.5 text-center">Kapasitas</th>
                            <th scope="col" class="px-6 py-3.5 text-center">Status</th>
                            <th scope="col" class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($ruang as $item)
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 shrink-0 overflow-hidden rounded-lg bg-gray-100 border border-gray-200">
                                            @if ($item->foto)
                                                <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" class="h-full w-full object-cover">
                                            @else
                                                <div class="flex h-full w-full items-center justify-center text-gray-400">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.ruang.show', $item) }}" class="font-medium text-gray-900 hover:text-blue-600">
                                                {{ $item->nama }}
                                            </a>
                                            <p class="text-xs text-gray-500 line-clamp-1">{{ $item->deskripsi ?: 'Tidak ada deskripsi' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $item->lokasi }}
                                </td>
                                <td class="px-6 py-4 text-center font-medium text-gray-900">
                                    {{ $item->kapasitas }} orang
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if ($item->status === \App\Models\Ruang::STATUS_TERSEDIA)
                                        <span class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                                            Tersedia
                                        </span>
                                    @elseif ($item->status === \App\Models\Ruang::STATUS_PERBAIKAN)
                                        <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">
                                            Perbaikan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/20">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2" x-data>
                                        <a href="{{ route('admin.ruang.show', $item) }}" class="rounded p-1 text-gray-500 hover:bg-gray-100 hover:text-blue-600" title="Lihat">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('admin.ruang.edit', $item) }}" class="rounded p-1 text-gray-500 hover:bg-gray-100 hover:text-amber-600" title="Ubah">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <button type="button"
                                                @click="$dispatch('open-modal', 'delete-ruang-{{ $item->id }}')"
                                                class="rounded p-1 text-gray-500 hover:bg-gray-100 hover:text-red-600" title="Hapus">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>

                                        <x-confirm-delete-modal name="delete-ruang-{{ $item->id }}"
                                                                title="Hapus Ruang {{ $item->nama }}"
                                                                message="Apakah Anda yakin ingin menghapus ruang {{ $item->nama }}? Jika ruang ini memiliki riwayat peminjaman, sistem akan menolak penghapusan.">
                                            <form method="POST" action="{{ route('admin.ruang.destroy', $item) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                                                    Ya, Hapus
                                                </button>
                                            </form>
                                        </x-confirm-delete-modal>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-200">
                {{ $ruang->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
