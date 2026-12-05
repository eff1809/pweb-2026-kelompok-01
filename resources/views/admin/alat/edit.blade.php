@extends('layouts.admin')

@section('title', 'Ubah Alat: ' . $alat->nama)

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('admin.alat.index') }}" class="hover:text-blue-600">Data Alat</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Ubah Alat</span>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-900">Ubah Data Alat: {{ $alat->nama }}</h2>
            <p class="mt-1 text-sm text-gray-500">Perbarui informasi kode aset, nama, kategori, kondisi, atau jumlah total unit.</p>
        </div>

        <form method="POST" action="{{ route('admin.alat.update', $alat) }}" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Kode & Nama Alat -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                <div>
                    <label for="kode" class="block text-sm font-medium text-gray-700">Kode Alat <span class="text-red-500">*</span></label>
                    <input type="text" name="kode" id="kode" value="{{ old('kode', $alat->kode) }}" required
                           class="mt-1 block w-full uppercase font-mono rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('kode') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror">
                    @error('kode')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="nama" class="block text-sm font-medium text-gray-700">Nama Alat <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $alat->nama) }}" required
                           class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('nama') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror">
                    @error('nama')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Kategori & Jumlah Total -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label for="kategori" class="block text-sm font-medium text-gray-700">Kategori <span class="text-red-500">*</span></label>
                    <input type="text" name="kategori" id="kategori" value="{{ old('kategori', $alat->kategori) }}" required
                           list="kategori-list"
                           class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('kategori') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror">
                    <datalist id="kategori-list">
                        @foreach ($daftarKategori as $kat)
                            <option value="{{ $kat }}"></option>
                        @endforeach
                    </datalist>
                    @error('kategori')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jumlah_total" class="block text-sm font-medium text-gray-700">Jumlah Unit Total <span class="text-red-500">*</span></label>
                    <input type="number" name="jumlah_total" id="jumlah_total" value="{{ old('jumlah_total', $alat->jumlah_total) }}" min="1" max="1000" required
                           class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('jumlah_total') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror">
                    
                    {{-- Wajib menampilkan @error('jumlah_total') terkait aturan A5 --}}
                    @error('jumlah_total')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                    
                    <p class="mt-1 text-xs text-gray-500">
                        Saat ini sedang dipinjam: <strong class="text-amber-600">{{ $alat->jumlahSedangDipinjam() }} unit</strong>. Jumlah total tidak boleh kurang dari jumlah yang sedang dipinjam.
                    </p>
                </div>
            </div>

            <!-- Kondisi -->
            <div>
                <label for="kondisi" class="block text-sm font-medium text-gray-700">Kondisi Alat <span class="text-red-500">*</span></label>
                <select name="kondisi" id="kondisi" required
                        class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('kondisi') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror">
                    @foreach ($daftarKondisi as $key => $label)
                        <option value="{{ $key }}" @selected(old('kondisi', $alat->kondisi) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('kondisi')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Rincian Jumlah Per Kondisi -->
            <div>
                <span class="block text-sm font-medium text-gray-700">Rincian Jumlah Berdasarkan Kondisi</span>
                <div class="mt-2 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label for="jumlah_baik" class="block text-xs font-medium text-green-700">Baik</label>
                        <input type="number" name="jumlah_baik" id="jumlah_baik" value="{{ old('jumlah_baik', $alat->jumlah_baik) }}" min="0" max="1000"
                               class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="jumlah_rusak_ringan" class="block text-xs font-medium text-amber-700">Rusak Ringan</label>
                        <input type="number" name="jumlah_rusak_ringan" id="jumlah_rusak_ringan" value="{{ old('jumlah_rusak_ringan', $alat->jumlah_rusak_ringan) }}" min="0" max="1000"
                               class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="jumlah_rusak_berat" class="block text-xs font-medium text-red-700">Rusak Berat</label>
                        <input type="number" name="jumlah_rusak_berat" id="jumlah_rusak_berat" value="{{ old('jumlah_rusak_berat', $alat->jumlah_rusak_berat) }}" min="0" max="1000"
                               class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- Foto Alat -->
            <x-input-foto :model="$alat" label="Foto Alat" />

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('admin.alat.index') }}"
                   class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none">
                    Batal
                </a>
                <button type="submit" formnovalidate
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Perbarui Alat
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
