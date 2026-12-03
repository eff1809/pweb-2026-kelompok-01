@extends('layouts.admin')

@section('title', 'Tambah Ruang')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('admin.ruang.index') }}" class="hover:text-blue-600">Data Ruang</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Tambah Baru</span>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-900">Form Tambah Ruangan Laboratorium</h2>
            <p class="mt-1 text-sm text-gray-500">Lengkapi formulir di bawah ini untuk menambahkan ruangan baru ke dalam sistem.</p>
        </div>

        <form method="POST" action="{{ route('admin.ruang.store') }}" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf

            <!-- Nama Ruang -->
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama Ruang <span class="text-red-500">*</span></label>
                <input type="text" name="nama" id="nama" value="{{ old('nama') }}" required
                       placeholder="Contoh: Lab Komputer 1"
                       class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('nama') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror">
                @error('nama')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Lokasi & Kapasitas -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label for="lokasi" class="block text-sm font-medium text-gray-700">Lokasi <span class="text-red-500">*</span></label>
                    <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi') }}" required
                           placeholder="Contoh: Gedung B Lantai 2"
                           class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('lokasi') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror">
                    @error('lokasi')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kapasitas" class="block text-sm font-medium text-gray-700">Kapasitas (Orang) <span class="text-red-500">*</span></label>
                    <input type="number" name="kapasitas" id="kapasitas" value="{{ old('kapasitas', 30) }}" min="1" max="500" required
                           class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('kapasitas') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror">
                    @error('kapasitas')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700">Status Ketersediaan <span class="text-red-500">*</span></label>
                <select name="status" id="status" required
                        class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('status') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror">
                    @foreach ($daftarStatus as $key => $label)
                        <option value="{{ $key }}" @selected(old('status', \App\Models\Ruang::STATUS_TERSEDIA) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi & Fasilitas</label>
                <textarea name="deskripsi" id="deskripsi" rows="4"
                          placeholder="Fasilitas AC, Proyektor, 35 PC Core i7, dll..."
                          class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('deskripsi') border-red-300 focus:border-red-500 focus:ring-red-500 @enderror">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Foto Ruang -->
            <x-input-foto label="Foto Ruang" />

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('admin.ruang.index') }}"
                   class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none">
                    Batal
                </a>
                <button type="submit" formnovalidate
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Simpan Ruangan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
