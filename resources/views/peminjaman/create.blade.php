<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Form Peminjaman</h1>
            <p class="mt-1 text-sm text-gray-500">Lengkapi data berikut untuk mengajukan peminjaman ruang atau alat.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start" x-data="figmaPeminjamanForm()">

                <!-- Left Column: Form Peminjaman (8 Cols) -->
                <div class="lg:col-span-8 rounded-xl border border-gray-200 bg-white p-6 sm:p-8 shadow-sm">
                    <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                        <h2 class="text-lg font-bold text-gray-900">Data Peminjaman</h2>
                        <span class="text-xs text-gray-400 font-medium">* Wajib diisi</span>
                    </div>

                    <form method="POST" action="{{ route('peminjaman.store') }}" class="mt-6 space-y-6">
                        @csrf

                        <!-- Jenis Peminjaman Toggle (Ruang / Alat) Sesuai Figma -->
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Jenis peminjaman *</label>
                            <div class="mt-2.5 flex items-center gap-3">
                                <button type="button" @click="jenis = 'ruang'"
                                        :class="jenis === 'ruang' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'"
                                        class="inline-flex items-center gap-2 rounded-lg border px-5 py-2 text-sm font-semibold transition">
                                    <span class="h-2 w-2 rounded-full" :class="jenis === 'ruang' ? 'bg-white' : 'border border-gray-400'"></span>
                                    Ruang
                                </button>
                                <button type="button" @click="jenis = 'alat'"
                                        :class="jenis === 'alat' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'"
                                        class="inline-flex items-center gap-2 rounded-lg border px-5 py-2 text-sm font-semibold transition">
                                    <span class="h-2 w-2 rounded-full" :class="jenis === 'alat' ? 'bg-white' : 'border border-gray-400'"></span>
                                    Alat
                                </button>
                            </div>
                        </div>

                        <!-- Form Jika Memilih Ruang -->
                        <div x-show="jenis === 'ruang'" class="space-y-4">
                            <div>
                                <label for="ruang_id" class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Form Peminjaman Ruang *</label>
                                <select name="ruang_id" id="ruang_id" :required="jenis === 'ruang'" :disabled="jenis !== 'ruang'"
                                        class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-800 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 @error('ruang_id') border-red-300 @enderror">
                                    <option value="">Pilih ruang laboratorium...</option>
                                    @foreach ($ruang as $r)
                                        <option value="{{ $r->id }}" @selected(old('ruang_id', request('ruang_id')) == $r->id)>
                                            {{ $r->nama }} - {{ $r->lokasi }} (Kapasitas: {{ $r->kapasitas }} orang)
                                        </option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-[11px] text-gray-400">Kategori: Ruangan Laboratorium • Status: Tersedia</p>
                                @error('ruang_id')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Form Jika Memilih Alat -->
                        <div x-show="jenis === 'alat'" class="space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                                <div class="sm:col-span-8">
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Pilih alat tersedia *</label>
                                    <select :name="`alat[0][alat_id]`" :required="jenis === 'alat'" :disabled="jenis !== 'alat'"
                                            class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-800 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 @error('alat.0.alat_id') border-red-300 @enderror">
                                        <option value="">Pilih alat...</option>
                                        @foreach ($alat as $a)
                                            <option value="{{ $a->id }}" @selected(old('alat.0.alat_id', request('alat_id')) == $a->id)>
                                                {{ $a->nama }} (Kategori: {{ $a->kategori }} • Stok: {{ $a->jumlah_total }} unit)
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="mt-1 text-[11px] text-gray-400">Kategori: Peralatan Praktikum • Stok tersedia</p>
                                    @error('alat.0.alat_id')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="sm:col-span-4">
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Jumlah alat *</label>
                                    <input type="number" :name="`alat[0][jumlah]`" min="1" max="100" value="{{ old('alat.0.jumlah', 1) }}" :required="jenis === 'alat'" :disabled="jenis !== 'alat'"
                                           class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-800 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 @error('alat.0.jumlah') border-red-300 @enderror">
                                    <p class="mt-1 text-[11px] text-gray-400">Diisi hanya untuk peminjaman alat</p>
                                    @error('alat.0.jumlah')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Tanggal & Jam Peminjaman Sesuai Figma -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label for="tanggal" class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Tanggal peminjaman *</label>
                                <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                                       min="{{ date('Y-m-d') }}"
                                       class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-800 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 @error('tanggal') border-red-300 @enderror">
                                @error('tanggal')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="jam_mulai" class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Waktu mulai *</label>
                                <select name="jam_mulai" id="jam_mulai" required
                                        class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-800 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                    <option value="08:00">08.00 WITA</option>
                                    <option value="09:00">09.00 WITA</option>
                                    <option value="10:00">10.00 WITA</option>
                                    <option value="11:00">11.00 WITA</option>
                                    <option value="13:00">13.00 WITA</option>
                                    <option value="14:00">14.00 WITA</option>
                                    <option value="15:00">15.00 WITA</option>
                                </select>
                                @error('jam_mulai')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="jam_selesai" class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Waktu selesai *</label>
                                <select name="jam_selesai" id="jam_selesai" required
                                        class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-800 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                    <option value="10:00">10.00 WITA</option>
                                    <option value="11:00">11.00 WITA</option>
                                    <option value="12:00">12.00 WITA</option>
                                    <option value="15:00">15.00 WITA</option>
                                    <option value="16:00">16.00 WITA</option>
                                    <option value="17:00">17.00 WITA</option>
                                </select>
                                @error('jam_selesai')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Keperluan Peminjaman -->
                        <div>
                            <label for="keperluan" class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Keperluan peminjaman *</label>
                            <textarea name="keperluan" id="keperluan" rows="3" required
                                      placeholder="Contoh: Praktikum pengamatan sel untuk mata kuliah Biologi Dasar..."
                                      class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white p-3 text-sm text-gray-800 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 @error('keperluan') border-red-300 @enderror">{{ old('keperluan') }}</textarea>
                            @error('keperluan')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Catatan Tambahan -->
                        <div>
                            <label for="catatan" class="block text-xs font-semibold uppercase tracking-wider text-gray-700">Catatan tambahan</label>
                            <input type="text" id="catatan" placeholder="Tambahkan informasi lain jika diperlukan..."
                                   class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-800 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </div>

                        <!-- Button Actions Sesuai Figma -->
                        <div class="flex items-center justify-end gap-3 pt-4">
                            <a href="{{ route('peminjaman.index') }}"
                               class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">
                                Batal
                            </a>
                            <button type="submit"
                                    class="rounded-lg bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                Kirim Pengajuan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Right Column: Card Data Peminjam & Informasi Pengajuan (4 Cols Sesuai Figma) -->
                <div class="lg:col-span-4 space-y-6">
                    <!-- Card Data Peminjam -->
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Data Peminjam</h3>
                        <div class="mt-4 space-y-3 text-xs">
                            <div>
                                <span class="text-gray-400">Nama</span>
                                <p class="font-bold text-gray-800 mt-0.5">{{ auth()->user()->name }}</p>
                            </div>
                            <div>
                                <span class="text-gray-400">NIM</span>
                                <p class="font-bold text-gray-800 mt-0.5">{{ auth()->user()->nim ?? '-' }}</p>
                            </div>
                            <div>
                                <span class="text-gray-400">Program studi</span>
                                <p class="font-bold text-gray-800 mt-0.5">Teknik Informatika</p>
                            </div>
                            <div>
                                <span class="text-gray-400">Email</span>
                                <p class="font-bold text-gray-800 mt-0.5">{{ auth()->user()->email }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Card Informasi Pengajuan Sesuai Figma -->
                    <div class="rounded-xl border border-blue-100 bg-blue-50/30 p-6 shadow-sm">
                        <h3 class="text-sm font-bold text-gray-900">Informasi Pengajuan</h3>
                        <ul class="mt-3 space-y-2 text-xs text-gray-600 list-disc list-inside leading-relaxed">
                            <li>Pilih Ruang untuk memesan ruang, atau Alat untuk meminjam alat.</li>
                            <li>Daftar pilihan hanya memuat ruang atau alat yang tersedia.</li>
                            <li>Jumlah alat tampil ketika jenis Alat dipilih.</li>
                            <li>Pastikan waktu selesai setelah waktu mulai.</li>
                            <li>Pengajuan akan ditinjau oleh Admin sebelum dapat digunakan.</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function figmaPeminjamanForm() {
            return {
                jenis: '{{ request("ruang_id") ? "ruang" : "alat" }}'
            }
        }
    </script>
</x-app-layout>
