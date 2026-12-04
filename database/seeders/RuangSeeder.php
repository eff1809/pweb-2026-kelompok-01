<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RuangSeeder extends Seeder
{
    public function run(): void
    {
        $lokasi = 'Gedung Teknik Informatika, Lt. ';

        // [nama, lantai, kapasitas, deskripsi, status, file_foto]
        $ruang = [
            ['Lab Pemrograman Dasar', 1, 40,
                'Ruang praktikum dengan 40 komputer, proyektor, dan pendingin ruangan.', 'tersedia', 'lab-pemrograman.jpg'],
            ['Lab Jaringan Komputer', 2, 30,
                'Dilengkapi rak jaringan, router, switch, dan meja kerja untuk praktikum konfigurasi jaringan.', 'tersedia', 'lab-jaringan.jpg'],
            ['Lab Basis Data', 2, 36,
                'Ruang praktikum basis data dengan server lokal dan komputer yang terhubung jaringan LAN.', 'tersedia', 'lab-basis-data.jpg'],
            ['Lab Rekayasa Perangkat Lunak', 3, 32,
                'Ruang kerja kelompok dengan papan tulis besar dan layar presentasi.', 'tersedia', 'lab-rpl.jpg'],
            ['Lab Multimedia', 3, 25,
                'Ruang produksi konten digital dengan komputer berspesifikasi tinggi dan peredam suara.', 'tersedia', 'lab-multimedia.jpg'],
            // Contoh status lain agar terlihat pada halaman admin
            ['Lab IoT', 3, 20,
                'Ruang praktikum mikrokontroler dan sensor. Sedang dalam perbaikan instalasi listrik.', 'perbaikan', 'lab-iot.jpg'],
            ['Lab Keamanan Siber', 1, 24,
                'Ruang praktikum keamanan jaringan. Belum dibuka untuk peminjaman.', 'nonaktif', 'lab-keamanan-siber.jpg'],
        ];

        $rows = [];
        foreach ($ruang as [$nama, $lantai, $kapasitas, $deskripsi, $status, $fileFoto]) {
            $fotoPath = $this->salinFotoSeed('ruang', $fileFoto);

            $rows[] = [
                'nama' => $nama,
                'lokasi' => $lokasi.$lantai,
                'kapasitas' => $kapasitas,
                'deskripsi' => $deskripsi,
                'foto' => $fotoPath,
                'status' => $status,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('ruang')->insert($rows);
    }

    private function salinFotoSeed(string $folder, string $file): ?string
    {
        $sumber = public_path("images/seed/{$folder}/{$file}");
        if (! is_file($sumber)) {
            return null;
        }

        $tujuan = "{$folder}/{$file}";
        Storage::disk('public')->put($tujuan, file_get_contents($sumber));

        return $tujuan;
    }
}
