<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <a href="{{ route('peminjaman.index') }}" class="hover:text-blue-600">Peminjaman</a>
            <span>/</span>
            <a href="{{ route('peminjaman.show', $peminjaman) }}" class="hover:text-blue-600">#{{ $peminjaman->id }}</a>
            <span>/</span>
            <span class="text-gray-900 font-medium">Ubah</span>
        </div>
        <h1 class="text-2xl font-bold text-gray-900">Ubah Pengajuan Peminjaman #{{ $peminjaman->id }}</h1>
        <p class="mt-1 text-sm text-gray-600">Perbarui rincian waktu, ruangan, atau peralatan sebelum disetujui oleh admin.</p>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm"
                 x-data="peminjamanEditForm()">
                <div class="border-b border-gray-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Form Ubah Pengajuan</h2>
                    <p class="mt-1 text-sm text-gray-500">Status saat ini: <x-status-badge :status="$peminjaman->status" /></p>
                </div>

                <form method="POST" action="{{ route('peminjaman.update', $peminjaman) }}" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Pilihan Ruang -->
                    <div>
                        <label for="ruang_id" class="block text-sm font-medium text-gray-700">Pilih Ruangan Laboratorium (Opsional)</label>
                        <select name="ruang_id" id="ruang_id"
                                class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('ruang_id') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror">
                            <option value="">-- Hanya Pinjam Alat (Tanpa Ruang) --</option>
                            @foreach ($ruang as $r)
                                <option value="{{ $r->id }}" @selected(old('ruang_id', $peminjaman->ruang_id) == $r->id)>
                                    {{ $r->nama }} (Kapasitas: {{ $r->kapasitas }} orang - Lokasi: {{ $r->lokasi }})
                                </option>
                            @endforeach
                        </select>
                        @error('ruang_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tanggal & Jam Penggunaan -->
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                        <div>
                            <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal Penggunaan <span class="text-red-500">*</span></label>
                            <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', $peminjaman->tanggal?->format('Y-m-d')) }}" required
                                   min="{{ date('Y-m-d') }}"
                                   class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('tanggal') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror">
                            @error('tanggal')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="jam_mulai" class="block text-sm font-medium text-gray-700">Jam Mulai <span class="text-red-500">*</span></label>
                            <input type="time" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai', substr($peminjaman->jam_mulai, 0, 5)) }}" required
                                   class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('jam_mulai') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror">
                            @error('jam_mulai')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="jam_selesai" class="block text-sm font-medium text-gray-700">Jam Selesai <span class="text-red-500">*</span></label>
                            <input type="time" name="jam_selesai" id="jam_selesai" value="{{ old('jam_selesai', substr($peminjaman->jam_selesai, 0, 5)) }}" required
                                   class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('jam_selesai') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror">
                            @error('jam_selesai')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Keperluan -->
                    <div>
                        <label for="keperluan" class="block text-sm font-medium text-gray-700">Keperluan / Kegiatan <span class="text-red-500">*</span></label>
                        <textarea name="keperluan" id="keperluan" rows="3" required
                                  class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('keperluan') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror">{{ old('keperluan', $peminjaman->keperluan) }}</textarea>
                        @error('keperluan')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Pemilihan Alat (Dynamic List) -->
                    <div class="rounded-xl border border-gray-200 bg-gray-50/50 p-4 sm:p-5 space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-semibold text-gray-900">Daftar Peralatan yang Dipinjam</h3>
                                <p class="text-xs text-gray-500">Opsional jika Anda hanya meminjam ruangan.</p>
                            </div>
                            <button type="button" @click="tambahAlat()"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-white border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 shadow-sm hover:bg-gray-50 transition">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                                Tambah Alat
                            </button>
                        </div>

                        @error('alat')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        <div class="space-y-3">
                            <template x-for="(baris, index) in daftarAlat" :key="index">
                                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 bg-white p-3 rounded-lg border border-gray-200 shadow-sm">
                                    <div class="flex-1 w-full sm:w-auto">
                                        <select :name="`alat[${index}][alat_id]`" x-model="baris.alat_id" required
                                                class="block w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                            <option value="">-- Pilih Alat --</option>
                                            @foreach ($alat as $a)
                                                <option value="{{ $a->id }}">
                                                    {{ $a->nama }} ({{ $a->kode }}) - Tersedia Total: {{ $a->jumlah_total }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="w-full sm:w-32">
                                        <input type="number" :name="`alat[${index}][jumlah]`" x-model="baris.jumlah" min="1" required
                                               placeholder="Jumlah"
                                               class="block w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>

                                    <button type="button" @click="hapusAlat(index)"
                                            class="p-2 text-gray-400 hover:text-red-600 rounded-lg transition" title="Hapus baris alat">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </template>

                            <div x-show="daftarAlat.length === 0" class="py-4 text-center text-xs text-gray-500 italic bg-white rounded-lg border border-dashed border-gray-300">
                                Belum ada alat yang ditambahkan. Klik tombol "Tambah Alat" jika ingin meminjam alat.
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                        <a href="{{ route('peminjaman.show', $peminjaman) }}"
                           class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none">
                            Batal
                        </a>
                        <button type="submit"
                                class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @php
        $existingAlat = old('alat', $peminjaman->alat->map(fn($item) => [
            'alat_id' => (string) $item->id,
            'jumlah' => $item->pivot->jumlah,
        ])->toArray());
    @endphp

    <script>
        function peminjamanEditForm() {
            return {
                daftarAlat: @json($existingAlat),
                tambahAlat() {
                    this.daftarAlat.push({ alat_id: '', jumlah: 1 });
                },
                hapusAlat(index) {
                    this.daftarAlat.splice(index, 1);
                }
            }
        }
    </script>
</x-app-layout>
