@extends('layouts.admin')

@section('title', 'Detail & Persetujuan Peminjaman #' . $peminjaman->id)

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('admin.peminjaman.index') }}" class="hover:text-blue-600">Persetujuan Peminjaman</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Detail #{{ $peminjaman->id }}</span>
    </div>

    <!-- Header Status -->
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-gray-200 px-6 py-4 gap-4">
            <div>
                <span class="text-xs font-mono font-bold text-gray-400">PENGAJUAN #{{ $peminjaman->id }}</span>
                <h1 class="text-xl font-bold text-gray-900 mt-0.5">Rincian Permohonan Peminjaman</h1>
            </div>
            <div>
                <x-status-badge :status="$peminjaman->status" />
            </div>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Peminjam</span>
                    <p class="mt-1 text-base font-bold text-gray-900">{{ $peminjaman->user->name }}</p>
                    <p class="text-xs text-gray-500 font-mono">{{ $peminjaman->user->nim ?? '-' }} • {{ $peminjaman->user->email }}</p>
                </div>

                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Ruangan Laboratorium</span>
                    @if ($peminjaman->ruang)
                        <p class="mt-1 text-sm font-semibold text-blue-600">
                            {{ $peminjaman->ruang->nama }}
                        </p>
                        <p class="text-xs text-gray-500">{{ $peminjaman->ruang->lokasi }} (Kapasitas: {{ $peminjaman->ruang->kapasitas }} orang)</p>
                    @else
                        <p class="mt-1 text-sm text-gray-500 italic">Hanya meminjam peralatan laboratorium (tanpa ruangan).</p>
                    @endif
                </div>

                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Keperluan</span>
                    <p class="mt-1 text-sm text-gray-700 bg-gray-50 p-3 rounded-lg border border-gray-100 whitespace-pre-line">
                        {{ $peminjaman->keperluan }}
                    </p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Waktu Pelaksanaan</span>
                    <p class="mt-1 text-sm font-bold text-gray-900">
                        {{ \Illuminate\Support\Carbon::parse($peminjaman->tanggal)->translatedFormat('l, d F Y') }}
                    </p>
                    <p class="text-xs font-mono font-bold text-blue-600 mt-0.5">
                        {{ substr($peminjaman->jam_mulai, 0, 5) }} - {{ substr($peminjaman->jam_selesai, 0, 5) }} WITA
                    </p>
                </div>

                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Riwayat Pengajuan</span>
                    <p class="mt-1 text-xs text-gray-600">
                        Diajukan pada: {{ $peminjaman->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                    </p>
                    @if ($peminjaman->pemroses)
                        <p class="mt-1 text-xs text-gray-600">
                            Diproses oleh: <strong>{{ $peminjaman->pemroses->name }}</strong> ({{ $peminjaman->diproses_pada?->translatedFormat('d M Y, H:i') }})
                        </p>
                    @endif
                    @if ($peminjaman->catatan_admin)
                        <div class="mt-2 rounded-lg bg-gray-100 p-2.5 text-xs text-gray-700">
                            <strong>Catatan Admin:</strong> {{ $peminjaman->catatan_admin }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Daftar Alat -->
        @if ($peminjaman->alat->isNotEmpty())
            <div class="border-t border-gray-200 px-6 py-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3">Peralatan yang Diajukan</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-gray-600">
                        <thead class="bg-gray-50 uppercase text-gray-400">
                            <tr>
                                <th class="px-4 py-2">Kode</th>
                                <th class="px-4 py-2">Nama Alat</th>
                                <th class="px-4 py-2 text-center">Jumlah Dipinjam</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($peminjaman->alat as $item)
                                <tr>
                                    <td class="px-4 py-2 font-mono font-bold text-blue-600">{{ $item->kode }}</td>
                                    <td class="px-4 py-2 font-medium text-gray-900">{{ $item->nama }}</td>
                                    <td class="px-4 py-2 text-center font-bold text-gray-900">{{ $item->pivot->jumlah }} Unit</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- Panel Aksi Admin Sesuai Policy & Arahan kaitoprak -->
        <div class="border-t border-gray-200 bg-gray-50 px-6 py-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('admin.peminjaman.index') }}" class="text-sm font-semibold text-gray-600 hover:text-gray-900">
                    ← Kembali ke Daftar
                </a>

                <div class="flex flex-wrap items-center gap-2">
                    {{-- Tombol Setujui --}}
                    @can('setujui', $peminjaman)
                        <form method="POST" action="{{ route('admin.peminjaman.setujui', $peminjaman) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-xs font-bold text-white shadow-sm hover:bg-green-700 transition">
                                Setujui Pengajuan
                            </button>
                        </form>
                    @endcan

                    {{-- Tombol Tolak dengan Catatan --}}
                    @can('tolak', $peminjaman)
                        <div x-data="{ open: false }">
                            <button type="button" @click="open = true" class="rounded-lg bg-red-600 px-4 py-2 text-xs font-bold text-white shadow-sm hover:bg-red-700 transition">
                                Tolak Pengajuan
                            </button>

                            <!-- Modal Catatan Tolak Sesuai Request Backend -->
                            <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" style="display: none;">
                                <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl" @click.outside="open = false">
                                    <h3 class="text-base font-bold text-gray-900">Tolak Pengajuan Peminjaman</h3>
                                    <p class="mt-1 text-xs text-gray-500">Catatan penolakan wajib diisi agar mahasiswa mengetahui alasannya.</p>

                                    <form method="POST" action="{{ route('admin.peminjaman.tolak', $peminjaman) }}" class="mt-4 space-y-4">
                                        @csrf
                                        @method('PATCH')
                                        <div>
                                            <label for="catatan_admin" class="block text-xs font-semibold text-gray-700">Alasan Penolakan *</label>
                                            <textarea name="catatan_admin" id="catatan_admin" rows="3" required
                                                      placeholder="Contoh: Jadwal bentrok dengan kegiatan kuliah resmi lab..."
                                                      class="mt-1 block w-full rounded-lg border-gray-300 text-xs shadow-sm focus:border-red-500 focus:ring-red-500"></textarea>
                                        </div>
                                        <div class="flex justify-end gap-2">
                                            <button type="button" @click="open = false" class="rounded-lg border px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                                Batal
                                            </button>
                                            <button type="submit" class="rounded-lg bg-red-600 px-4 py-1.5 text-xs font-bold text-white hover:bg-red-700">
                                                Konfirmasi Tolak
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endcan

                    {{-- Tombol Serahkan (Status Dipinjam) --}}
                    @can('serahkan', $peminjaman)
                        <form method="POST" action="{{ route('admin.peminjaman.serahkan', $peminjaman) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-bold text-white shadow-sm hover:bg-blue-700 transition">
                                Catat Penyerahan (Status: Dipinjam)
                            </button>
                        </form>
                    @endcan

                    {{-- Tombol Kembalikan (Status Dikembalikan) --}}
                    @can('kembalikan', $peminjaman)
                        <form method="POST" action="{{ route('admin.peminjaman.kembalikan', $peminjaman) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-lg bg-gray-800 px-4 py-2 text-xs font-bold text-white shadow-sm hover:bg-gray-900 transition">
                                Catat Pengembalian (Selesai)
                            </button>
                        </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
