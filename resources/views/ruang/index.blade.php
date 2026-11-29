<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Katalog Ruang dan Alat</h1>
                <p class="mt-1 text-sm text-gray-500">Temukan ruang dan alat laboratorium sesuai kebutuhanmu.</p>
            </div>
            @if(auth()->user()->isMahasiswa())
                <a href="{{ route('peminjaman.create') }}"
                   class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Ajukan Peminjaman
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Search Bar & Ketersediaan Sesuai Figma -->
            <form method="GET" action="{{ route('ruang.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="relative flex-1">
                    <input type="text" name="q" value="{{ $filter['q'] ?? '' }}"
                           placeholder="Cari nama ruang, alat, lokasi, atau kategori..."
                           class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder-gray-400 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                </div>
                <div class="w-full sm:w-56">
                    <select name="status" onchange="this.form.submit()"
                            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                        <option value="">Semua ketersediaan</option>
                        @foreach ($daftarStatus as $key => $label)
                            <option value="{{ $key }}" @selected(($filter['status'] ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </form>

            <!-- Tabs: Semua, Ruang, Alat + Total Count Sesuai Figma -->
            <div class="flex items-center justify-between border-b border-transparent pb-1">
                <div class="inline-flex rounded-lg border border-gray-200 bg-white p-1 shadow-sm">
                    <a href="{{ route('ruang.index') }}"
                       class="rounded-md px-5 py-1.5 text-sm font-semibold transition bg-blue-600 text-white">
                        Ruang
                    </a>
                    <a href="{{ route('alat.index') }}"
                       class="rounded-md px-5 py-1.5 text-sm font-medium transition text-gray-700 hover:text-gray-900">
                        Alat
                    </a>
                </div>

                <div class="text-xs text-gray-500 font-medium">
                    Menampilkan {{ $ruang->count() }} dari {{ $ruang->total() }} ruang
                </div>
            </div>

            <!-- Grid Cards Ruang sesuai Figma -->
            @if ($ruang->isEmpty())
                <div class="rounded-xl border border-gray-200 bg-white p-12 text-center shadow-sm">
                    <p class="text-sm text-gray-500">Tidak ada ruang yang sesuai dengan filter pencarian.</p>
                </div>
            @else
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($ruang as $item)
                        <div class="flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition hover:shadow">
                            <!-- Placeholder Foto Sesuai Figma -->
                            <div class="flex h-44 w-full items-center justify-center bg-blue-50/40 text-xs font-medium text-gray-400">
                                @if ($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" class="h-full w-full object-cover">
                                @else
                                    Foto ruang (placeholder)
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col p-5">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400">RUANG</span>
                                <h3 class="mt-1 text-base font-bold text-gray-900">{{ $item->nama }}</h3>
                                <p class="mt-1 text-xs text-gray-500">{{ $item->lokasi }}</p>
                                <p class="mt-1 text-xs text-gray-600">Kapasitas: {{ $item->kapasitas }} orang</p>

                                <div class="mt-6 flex items-center justify-between pt-3 border-t border-gray-100">
                                    @if ($item->isTersedia())
                                        <span class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-semibold text-green-700">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700">
                                            Perbaikan
                                        </span>
                                    @endif

                                    <a href="{{ route('ruang.show', $item) }}"
                                       class="rounded-lg border border-gray-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination Sesuai Figma -->
                <div class="flex justify-end pt-4">
                    {{ $ruang->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
