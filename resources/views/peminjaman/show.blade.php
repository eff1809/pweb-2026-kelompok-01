<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <a href="{{ route('peminjaman.index') }}" class="hover:text-blue-600">Peminjaman</a>
            <span>/</span>
            <span class="text-gray-900 font-medium">Detail #{{ $peminjaman->id }}</span>
        </div>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold text-gray-900">Pengajuan #{{ $peminjaman->id }}</h1>
                <x-status-badge :status="$peminjaman->status" />
            </div>

            <div class="flex items-center gap-2">
                @can('update', $peminjaman)
                    <a href="{{ route('peminjaman.edit', $peminjaman) }}"
                       class="inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-3.5 py-2 text-sm font-medium text-amber-700 hover:bg-amber-100 transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Ubah Pengajuan
                    </a>
                @endcan

                @can('batal', $peminjaman)
                    <div x-data>
                        <button type="button" @click="$dispatch('open-modal', 'modal-batal-peminjaman')"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3.5 py-2 text-sm font-medium text-red-700 hover:bg-red-100 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Batalkan Pengajuan
                        </button>

                        <x-confirm-delete-modal name="modal-batal-peminjaman"
                                                title="Batalkan Pengajuan Peminjaman"
                                                message="Apakah Anda yakin ingin membatalkan pengajuan peminjaman ini? Tindakan ini tidak dapat diulang.">
                            <form method="POST" action="{{ route('peminjaman.batal', $peminjaman) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                                    Ya, Batalkan
                                </button>
                            </form>
                        </x-confirm-delete-modal>
                    </div>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Informasi Utama -->
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-6 py-4">
                    <h2 class="text-base font-semibold text-gray-900">Rincian Informasi Peminjaman</h2>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Peminjam</span>
                            <p class="mt-1 text-sm font-medium text-gray-900">{{ $peminjaman->user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $peminjaman->user->nim ?? $peminjaman->user->email }}</p>
                        </div>

                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Ruangan Laboratorium</span>
                            @if ($peminjaman->ruang)
                                <p class="mt-1 text-sm font-medium text-blue-600">
                                    <a href="{{ route('ruang.show', $peminjaman->ruang) }}" class="hover:underline">
                                        {{ $peminjaman->ruang->nama }}
                                    </a>
                                </p>
                                <p class="text-xs text-gray-500">Lokasi: {{ $peminjaman->ruang->lokasi }} (Kapasitas: {{ $peminjaman->ruang->kapasitas }} orang)</p>
                            @else
                                <p class="mt-1 text-sm text-gray-600 italic">Tidak meminjam ruangan (Hanya alat).</p>
                            @endif
                        </div>

                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Keperluan</span>
                            <p class="mt-1 text-sm text-gray-700 bg-gray-50 p-3 rounded-lg border border-gray-100 whitespace-pre-line leading-relaxed">
                                {{ $peminjaman->keperluan }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Jadwal Penggunaan</span>
                            <p class="mt-1 text-sm font-medium text-gray-900">
                                {{ \Illuminate\Support\Carbon::parse($peminjaman->tanggal)->translatedFormat('l, d F Y') }}
                            </p>
                            <p class="text-xs font-mono font-medium text-blue-600 mt-0.5">
                                {{ substr($peminjaman->jam_mulai, 0, 5) }} - {{ substr($peminjaman->jam_selesai, 0, 5) }} WITA
                            </p>
                        </div>

                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Waktu Pengajuan</span>
                            <p class="mt-1 text-xs text-gray-600">
                                Diajukan pada: {{ $peminjaman->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                            </p>
                            @if ($peminjaman->pemroses)
                                <p class="mt-1 text-xs text-gray-600">
                                    Diverifikasi oleh: <strong>{{ $peminjaman->pemroses->name }}</strong>
                                </p>
                            @endif
                        </div>

                        @if ($peminjaman->catatan_admin)
                            <div class="rounded-lg bg-red-50 p-4 border border-red-200">
                                <span class="text-xs font-bold text-red-800 uppercase tracking-wider">Catatan Admin / Alasan Penolakan:</span>
                                <p class="mt-1 text-xs text-red-700 leading-relaxed">
                                    {{ $peminjaman->catatan_admin }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Daftar Alat -->
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-6 py-4">
                    <h3 class="text-base font-semibold text-gray-900">Peralatan Laboratorium yang Dipinjam</h3>
                </div>

                @if ($peminjaman->alat->isEmpty())
                    <div class="p-8 text-center text-sm text-gray-500 italic">
                        Pengajuan ini tidak meminjam peralatan tambahan.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500 border-b border-gray-200">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Kode</th>
                                    <th scope="col" class="px-6 py-3">Nama Alat</th>
                                    <th scope="col" class="px-6 py-3">Kategori</th>
                                    <th scope="col" class="px-6 py-3 text-center">Jumlah Dipinjam</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($peminjaman->alat as $item)
                                    <tr class="hover:bg-gray-50/80">
                                        <td class="px-6 py-3.5 font-mono text-xs font-semibold text-blue-600">
                                            {{ $item->kode }}
                                        </td>
                                        <td class="px-6 py-3.5 font-medium text-gray-900">
                                            <a href="{{ route('alat.show', $item) }}" class="hover:text-blue-600">
                                                {{ $item->nama }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-3.5 text-xs text-gray-500">
                                            {{ $item->kategori }}
                                        </td>
                                        <td class="px-6 py-3.5 text-center font-bold text-gray-900">
                                            {{ $item->pivot->jumlah }} Unit
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="pt-2 flex items-center justify-between">
                <a href="{{ route('peminjaman.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                    ← Kembali ke Riwayat Peminjaman
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
