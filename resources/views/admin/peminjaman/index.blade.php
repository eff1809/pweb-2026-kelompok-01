@extends('layouts.admin')

@section('title', 'Persetujuan Peminjaman')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Persetujuan Peminjaman</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola persetujuan, penolakan, penyerahan barang, dan rekap laporan peminjaman.</p>
        </div>

        <!-- Tombol Ekspor PDF Rekap Peminjaman Sesuai Arahan Tim -->
        <a href="{{ route('admin.laporan.peminjaman.pdf', request()->only(['q', 'status', 'dari', 'sampai'])) }}"
           target="_blank" rel="noopener"
           class="inline-flex items-center justify-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Ekspor Rekap PDF
        </a>
    </div>

    <!-- Filter & Pencarian -->
    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
        <form method="GET" action="{{ route('admin.peminjaman.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-12 sm:items-end">
            <div class="sm:col-span-6 lg:col-span-4">
                <label for="q" class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Cari Peminjam / Keperluan</label>
                <input type="text" name="q" id="q" value="{{ $filter['q'] ?? '' }}"
                       placeholder="Cari nama peminjam, NIM, atau keperluan..."
                       class="mt-1 block w-full rounded-lg border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div class="sm:col-span-6 lg:col-span-2">
                <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Status</label>
                <select name="status" id="status"
                        class="mt-1 block w-full rounded-lg border-gray-300 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    @foreach ($daftarStatus as $key => $label)
                        <option value="{{ $key }}" @selected(($filter['status'] ?? '') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-5 lg:col-span-2">
                <label for="dari" class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Dari Tanggal</label>
                <input type="date" name="dari" id="dari" value="{{ $filter['dari'] ?? '' }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div class="sm:col-span-5 lg:col-span-2">
                <label for="sampai" class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Sampai Tanggal</label>
                <input type="date" name="sampai" id="sampai" value="{{ $filter['sampai'] ?? '' }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div class="flex gap-2 sm:col-span-2 lg:col-span-2">
                <button type="submit"
                        class="w-full inline-flex items-center justify-center rounded-lg bg-[#102B50] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#102B50]/90">
                    Filter
                </button>
                @if(!empty($filter['q']) || !empty($filter['status']) || !empty($filter['dari']) || !empty($filter['sampai']))
                    <a href="{{ route('admin.peminjaman.index') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50"
                       title="Reset filter">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Pengajuan Peminjaman Admin -->
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        @if ($peminjaman->isEmpty())
            <div class="p-12 text-center text-sm text-gray-500">
                Tidak ada data peminjaman yang sesuai dengan filter.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-gray-200">
                        <tr>
                            <th scope="col" class="px-6 py-3.5">ID / Tanggal</th>
                            <th scope="col" class="px-6 py-3.5">Peminjam</th>
                            <th scope="col" class="px-6 py-3.5">Ruang & Waktu</th>
                            <th scope="col" class="px-6 py-3.5">Alat</th>
                            <th scope="col" class="px-6 py-3.5 text-center">Status</th>
                            <th scope="col" class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($peminjaman as $item)
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="px-6 py-4">
                                    <span class="font-mono text-xs font-bold text-gray-900">#{{ $item->id }}</span>
                                    <p class="text-xs text-gray-500">{{ \Illuminate\Support\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-bold text-gray-900">{{ $item->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $item->user->nim ?? $item->user->email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-900">{{ $item->ruang ? $item->ruang->nama : '(Hanya Alat)' }}</p>
                                    <p class="text-xs text-gray-500 font-mono">{{ substr($item->jam_mulai, 0, 5) }}–{{ substr($item->jam_selesai, 0, 5) }} WITA</p>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($item->alat->isNotEmpty())
                                        <span class="text-xs font-semibold text-gray-800">{{ $item->alat->count() }} jenis alat ({{ $item->alat->sum('pivot.jumlah') }} unit)</span>
                                    @else
                                        <span class="text-xs text-gray-400 italic">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <x-status-badge :status="$item->status" />
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.peminjaman.show', $item) }}"
                                       class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100 transition">
                                        Periksa & Aksi →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-200">
                {{ $peminjaman->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
