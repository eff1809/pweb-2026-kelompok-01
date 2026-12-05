<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alat', function (Blueprint $table) {
            $table->unsignedInteger('jumlah_baik')->default(0)->after('jumlah_total');
            $table->unsignedInteger('jumlah_rusak_ringan')->default(0)->after('jumlah_baik');
            $table->unsignedInteger('jumlah_rusak_berat')->default(0)->after('jumlah_rusak_ringan');
        });

        // Isi rincian kondisi awal dari kolom kondisi & jumlah_total untuk data yang sudah ada.
        DB::table('alat')->where('kondisi', 'baik')->update([
            'jumlah_baik' => DB::raw('jumlah_total'),
        ]);
        DB::table('alat')->where('kondisi', 'rusak_ringan')->update([
            'jumlah_rusak_ringan' => DB::raw('jumlah_total'),
        ]);
        DB::table('alat')->where('kondisi', 'rusak_berat')->update([
            'jumlah_rusak_berat' => DB::raw('jumlah_total'),
        ]);
    }

    public function down(): void
    {
        Schema::table('alat', function (Blueprint $table) {
            $table->dropColumn(['jumlah_baik', 'jumlah_rusak_ringan', 'jumlah_rusak_berat']);
        });
    }
};
