<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AlatSeeder extends Seeder
{
    public function run(): void
    {
        // [kategori, kode, nama, jumlah_total, kondisi, jumlah_baik, jumlah_rusak_ringan, jumlah_rusak_berat]
        $alat = [
            ['Mikrokontroler & IoT', 'MCU-001', 'Arduino Uno R3', 15, 'baik', 12, 2, 1],
            ['Mikrokontroler & IoT', 'MCU-002', 'ESP32 DevKit V1', 12, 'baik', 10, 2, 0],
            ['Mikrokontroler & IoT', 'MCU-003', 'Raspberry Pi 4 Model B', 6, 'baik', 5, 1, 0],
            ['Mikrokontroler & IoT', 'MCU-004', 'Sensor Ultrasonik HC-SR04', 20, 'baik', 17, 2, 1],
            ['Mikrokontroler & IoT', 'MCU-005', 'Breadboard dan Kabel Jumper (set)', 20, 'baik', 16, 3, 1],

            ['Jaringan Komputer', 'NET-001', 'Router MikroTik RB951', 5, 'baik', 4, 1, 0],
            ['Jaringan Komputer', 'NET-002', 'Switch Cisco 24 Port', 3, 'baik', 3, 0, 0],
            ['Jaringan Komputer', 'NET-003', 'Crimping Tool dan Kabel UTP (set)', 8, 'rusak_ringan', 5, 2, 1],

            ['Instrumen Ukur', 'INS-001', 'Multimeter Digital', 10, 'baik', 8, 1, 1],
            ['Instrumen Ukur', 'INS-002', 'Osiloskop Digital', 2, 'baik', 2, 0, 0],
            ['Instrumen Ukur', 'INS-003', 'Power Supply DC Variabel', 4, 'baik', 3, 1, 0],
            ['Instrumen Ukur', 'INS-004', 'Solder Station', 6, 'baik', 4, 2, 0],

            ['Perangkat Presentasi', 'PRS-001', 'Proyektor LCD', 3, 'baik', 2, 1, 0],
            ['Perangkat Presentasi', 'PRS-002', 'Layar Proyektor Portabel', 2, 'baik', 2, 0, 0],

            ['Komputer & Aksesori', 'KOM-001', 'Laptop Praktikum', 10, 'baik', 8, 1, 1],
            ['Komputer & Aksesori', 'KOM-002', 'Webcam Eksternal', 2, 'rusak_berat', 0, 0, 2],
        ];

        $rows = [];
        foreach ($alat as [$kategori, $kode, $nama, $jumlah, $kondisi, $baik, $rusakRingan, $rusakBerat]) {
            $fotoPath = $this->salinFotoSeed('alat', strtolower($kode).'.jpg');

            $rows[] = [
                'nama' => $nama,
                'kode' => $kode,
                'kategori' => $kategori,
                'jumlah_total' => $jumlah,
                'jumlah_baik' => $baik,
                'jumlah_rusak_ringan' => $rusakRingan,
                'jumlah_rusak_berat' => $rusakBerat,
                'kondisi' => $kondisi,
                'foto' => $fotoPath,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('alat')->insert($rows);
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
