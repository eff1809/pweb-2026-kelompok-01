<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Mahasiswa;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RuangController;
use App\Models\Alat;
use App\Models\Ruang;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $statistik = [
        'alat' => 128,
        'ruang' => 8,
        'kategori' => 12,
    ];
    $katalogSorotan = [];

    try {
        if (Schema::hasTable('alat') && Schema::hasTable('ruang')) {
            $jumlahAlat = (int) Alat::sum('jumlah_total');
            $jumlahRuang = Ruang::where('status', '!=', Ruang::STATUS_NONAKTIF)->count();
            $jumlahKategori = Alat::query()->distinct()->count('kategori');

            if ($jumlahAlat > 0 || $jumlahRuang > 0) {
                $statistik = [
                    'alat' => $jumlahAlat,
                    'ruang' => $jumlahRuang,
                    'kategori' => $jumlahKategori,
                ];
            }

            $alatPertama = Alat::orderBy('id')->first();
            $ruangPertama = Ruang::where('status', Ruang::STATUS_TERSEDIA)->orderBy('id')->first();
            $alatKedua = Alat::orderBy('id')->skip(1)->first();

            if ($alatPertama) {
                $katalogSorotan[] = [
                    'kode' => '01 / '.strtoupper($alatPertama->kategori),
                    'nama' => $alatPertama->nama,
                    'deskripsi' => "Kode aset {$alatPertama->kode} dengan total {$alatPertama->jumlah_total} unit tersedia untuk praktikum dan penelitian.",
                    'jenis' => 'Alat laboratorium',
                    'url' => route('alat.show', $alatPertama),
                ];
            }

            if ($ruangPertama) {
                $katalogSorotan[] = [
                    'kode' => '02 / RUANG LAB',
                    'nama' => $ruangPertama->nama,
                    'deskripsi' => $ruangPertama->deskripsi ?: "{$ruangPertama->lokasi} dengan kapasitas {$ruangPertama->kapasitas} orang.",
                    'jenis' => 'Ruang laboratorium',
                    'url' => route('ruang.show', $ruangPertama),
                ];
            }

            if ($alatKedua) {
                $katalogSorotan[] = [
                    'kode' => '03 / '.strtoupper($alatKedua->kategori),
                    'nama' => $alatKedua->nama,
                    'deskripsi' => "Kode aset {$alatKedua->kode} dengan total {$alatKedua->jumlah_total} unit siap digunakan untuk kegiatan lab.",
                    'jenis' => 'Alat laboratorium',
                    'url' => route('alat.show', $alatKedua),
                ];
            }
        }
    } catch (Throwable) {
        // Gunakan data tampilan bawaan bila database belum dimigrasi.
    }

    return view('welcome', [
        'statistik' => $statistik,
        'katalogSorotan' => $katalogSorotan,
    ]);
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'prevent-back-history'])
    ->name('dashboard');

Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Katalog ruang dan alat (Admin dan Mahasiswa)
    Route::get('/ruang', [RuangController::class, 'index'])->name('ruang.index');
    Route::get('/ruang/{ruang}', [RuangController::class, 'show'])->name('ruang.show');
    Route::get('/alat', [AlatController::class, 'index'])->name('alat.index');
    Route::get('/alat/{alat}', [AlatController::class, 'show'])->name('alat.show');

    // Detail peminjaman (Pemilik atau Admin via PeminjamanPolicy)
    Route::get('/peminjaman/{peminjaman}', [Mahasiswa\PeminjamanController::class, 'show'])
        ->whereNumber('peminjaman')
        ->name('peminjaman.show');
});

// Halaman khusus Admin Lab
Route::middleware(['auth', 'prevent-back-history', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // CRUD ruang dan alat
        Route::resource('ruang', Admin\RuangController::class);
        Route::resource('alat', Admin\AlatController::class);

        // Persetujuan, penyerahan, dan pengembalian peminjaman
        Route::get('/peminjaman', [Admin\PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/{peminjaman}', [Admin\PeminjamanController::class, 'show'])->name('peminjaman.show');
        Route::patch('/peminjaman/{peminjaman}/setujui', [Admin\PeminjamanController::class, 'setujui'])->name('peminjaman.setujui');
        Route::patch('/peminjaman/{peminjaman}/tolak', [Admin\PeminjamanController::class, 'tolak'])->name('peminjaman.tolak');
        Route::patch('/peminjaman/{peminjaman}/serahkan', [Admin\PeminjamanController::class, 'serahkan'])->name('peminjaman.serahkan');
        Route::patch('/peminjaman/{peminjaman}/kembalikan', [Admin\PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');

        // Laporan PDF
        Route::get('/laporan/peminjaman/pdf', [Admin\LaporanPeminjamanController::class, 'pdf'])
            ->name('laporan.peminjaman.pdf');
    });

// Halaman khusus Mahasiswa
Route::middleware(['auth', 'prevent-back-history', 'role:mahasiswa'])
    ->group(function () {
        // Pengajuan peminjaman dan riwayat
        Route::get('/peminjaman', [Mahasiswa\PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/create', [Mahasiswa\PeminjamanController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman', [Mahasiswa\PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::get('/peminjaman/{peminjaman}/edit', [Mahasiswa\PeminjamanController::class, 'edit'])->name('peminjaman.edit');
        Route::put('/peminjaman/{peminjaman}', [Mahasiswa\PeminjamanController::class, 'update'])->name('peminjaman.update');
        Route::patch('/peminjaman/{peminjaman}/batal', [Mahasiswa\PeminjamanController::class, 'batal'])->name('peminjaman.batal');
    });

require __DIR__.'/auth.php';
