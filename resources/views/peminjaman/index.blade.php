<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Riwayat Peminjaman</h1>
            <p class="mt-1 text-sm text-gray-500">Lihat seluruh pengajuan dan pantau status peminjamanmu.</p>
        </div>
    </x-slot>

    @php
        $userPeminjaman = $peminjaman->items();
        $totalSemua = $peminjaman->total();
        $menungguCount = \App\Models\Peminjaman::where('user_id', auth()->id())->where('status', \App\Models\Peminjaman::STATUS_DIAJUKAN)->count();
        $disetujuiCount = \App\Models\Peminjaman::where('user_id', auth()->id())->whereIn('status', [\App\Models\Peminjaman::STATUS_DISETUJUI, \App\Models\Peminjaman::STATUS_DIPINJAM])->count();
        $ditolakCount = \App\Models\Peminjaman::where('user_id', auth()->id())->where('status', \App\Models\Peminjaman::STATUS_DITOLAK)->count();
    @endphp

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- 4 Stat Cards Sesuai Figma (Total Peminjaman, Menunggu, Disetujui, Ditolak) -->
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <span class="text-xs font-medium text-gray-500">Total Peminjaman</span>
                    <p class="mt-2 text-2xl font-bold text-gray-900">{{ $totalSemua }}</p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <span class="text-xs font-medium text-gray-500">Menunggu Persetujuan</span>
                    <p class="mt-2 text-2xl font-bold text-amber-600">{{ $menungguCount }}</p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <span class="text-xs font-medium text-gray-500">Disetujui</span>
                    <p class="mt-2 text-2xl font-bold text-green-600">{{ $disetujuiCount }}</p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <span class="text-xs font-medium text-gray-500">Ditolak</span>
                    <p class="mt-2 text-2xl font-bold text-red-600">{{ $ditolakCount }}</p>
                </div>
            </div>

            <!-- Search & Filter Bar Sesuai Figma -->
            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <form method="GET" action="{{ route('peminjaman.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
                    <div class="relative flex-1">
                        <input type="text" name="q" value="{{ request('q') }}"
                               placeholder="Cari nama ruang, alat, atau ID pengajuan..."
                               class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-800 placeholder-gray-400 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                    </div>

                    <div class="w-full sm:w-48">
                        <select name="status" onchange="this.form.submit()"
                                class="w-full rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-sm text-gray-700 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                            <option value="">Semua status</option>
                            @foreach ($daftarStatus as $key => $label)
                                <option value="{{ $key }}" @selected(($filter['status'] ?? '') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>

            <!-- Table Sesuai Desain Figma (No, Nama Ruang/Alat, Tanggal Peminjaman, Waktu, Tanggal Pengajuan, Status) -->
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                @if ($peminjaman->isEmpty())
                    <div class="p-12 text-center text-sm text-gray-500">
                        Tidak ada riwayat peminjaman yang ditemukan.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="bg-gray-50/75 text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-gray-200">
                                <tr>
                                    <th scope="col" class="px-6 py-4 w-16">No</th>
                                    <th scope="col" class="px-6 py-4">Nama Ruang / Alat</th>
                                    <th scope="col" class="px-6 py-4">Tanggal Peminjaman</th>
                                    <th scope="col" class="px-6 py-4">Waktu</th>
                                    <th scope="col" class="px-6 py-4">Tanggal Pengajuan</th>
                                    <th scope="col" class="px-6 py-4 text-center">Status</th>
                                    <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($peminjaman as $index => $item)
                                    <tr class="hover:bg-gray-50/50 transition">
                                        <td class="px-6 py-4 text-xs font-medium text-gray-400">
                                            {{ $peminjaman->firstItem() + $index }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-gray-900">
                                                @if ($item->ruang)
                                                    {{ $item->ruang->nama }}
                                                @elseif ($item->alat->isNotEmpty())
                                                    {{ $item->alat->first()->nama }}
                                                @else
                                                    Peminjaman Lab
                                                @endif
                                            </div>
                                            <div class="text-xs font-mono text-gray-400 mt-0.5">
                                                PJM-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}
                                                @if ($item->alat->isNotEmpty())
                                                    • {{ $item->alat->sum('pivot.jumlah') }} unit
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-xs font-medium text-gray-800">
                                            {{ \Illuminate\Support\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-xs font-mono text-gray-600">
                                            {{ substr($item->jam_mulai, 0, 5) }}–{{ substr($item->jam_selesai, 0, 5) }}
                                        </td>
                                        <td class="px-6 py-4 text-xs text-gray-500">
                                            {{ $item->created_at?->translatedFormat('d M Y') ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if ($item->status === \App\Models\Peminjaman::STATUS_DIAJUKAN)
                                                <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700">
                                                    Menunggu
                                                </span>
                                            @elseif (in_array($item->status, [\App\Models\Peminjaman::STATUS_DISETUJUI, \App\Models\Peminjaman::STATUS_DIPINJAM]))
                                                <span class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-semibold text-green-700">
                                                    Disetujui
                                                </span>
                                            @elseif ($item->status === \App\Models\Peminjaman::STATUS_DITOLAK)
                                                <span class="inline-flex items-center rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-700">
                                                    Ditolak
                                                </span>
                                            @else
                                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-600">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('peminjaman.show', $item) }}"
                                               class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 shadow-sm hover:bg-gray-50">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Footer Table & Pagination Sesuai Figma -->
                    <div class="flex flex-col sm:flex-row items-center justify-between p-4 border-t border-gray-100 text-xs text-gray-500 gap-4">
                        <div>
                            Menampilkan {{ $peminjaman->count() }} dari {{ $peminjaman->total() }} pengajuan
                        </div>
                        <div>
                            {{ $peminjaman->links() }}
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
