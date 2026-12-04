<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Ruang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_tamu_diarahkan_ke_login_saat_mengakses_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_admin_melihat_dashboard_admin_dengan_statistik_dan_pengajuan_terbaru(): void
    {
        $admin = User::factory()->admin()->create();
        $mahasiswa = User::factory()->create(['name' => 'Budi Santoso']);
        $ruang = Ruang::factory()->create(['nama' => 'Lab Jaringan']);

        Peminjaman::factory()->create([
            'user_id' => $mahasiswa->id,
            'ruang_id' => $ruang->id,
            'tanggal' => now()->toDateString(),
            'keperluan' => 'Praktikum routing statis',
            'status' => Peminjaman::STATUS_DIAJUKAN,
        ]);
        Peminjaman::factory()->dipinjam($admin)->create([
            'tanggal' => now()->toDateString(),
            'keperluan' => 'Sedang dipakai',
        ]);
        Peminjaman::factory()->dikembalikan($admin)->create([
            'tanggal' => now()->subMonth()->toDateString(),
            'keperluan' => 'Sudah selesai',
        ]);
        Peminjaman::factory()->ditolak($admin)->create([
            'tanggal' => now()->toDateString(),
            'keperluan' => 'Pengajuan ditolak',
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk()
            ->assertViewIs('admin.dashboard')
            ->assertSee('Budi Santoso')
            ->assertSee('Lab Jaringan')
            ->assertSee('Praktikum routing statis')
            ->assertDontSee('Pengajuan ditolak');

        $ringkasan = collect($response->viewData('ringkasan'))->pluck('nilai', 'label')->all();
        $this->assertSame(4, $ringkasan['Total Peminjaman']);
        $this->assertSame(1, $ringkasan['Menunggu Persetujuan']);
        $this->assertSame(1, $ringkasan['Sedang Dipinjam']);
        $this->assertSame(1, $ringkasan['Telah Dikembalikan']);
        $this->assertSame(1, $ringkasan['Ditolak']);

        $grafik = $response->viewData('grafikPeminjaman');
        $this->assertCount(6, $grafik['labels']);
        $this->assertCount(6, $grafik['values']);
        // 3 peminjaman yang tidak ditolak/dibatalkan (diajukan + dipinjam + dikembalikan)
        $this->assertSame(3, array_sum($grafik['values']));
    }

    public function test_mahasiswa_hanya_melihat_ringkasan_dan_riwayat_miliknya_sendiri(): void
    {
        $mahasiswa = User::factory()->create();
        $mahasiswaLain = User::factory()->create();
        $alat = Alat::factory()->create(['nama' => 'Osiloskop Digital']);

        $milikSendiri = Peminjaman::factory()->create([
            'user_id' => $mahasiswa->id,
            'ruang_id' => null,
            'keperluan' => 'Pengujian rangkaian listrik',
            'status' => Peminjaman::STATUS_DIAJUKAN,
        ]);
        $milikSendiri->alat()->attach($alat->id, ['jumlah' => 2]);

        Peminjaman::factory()->dikembalikan()->create([
            'user_id' => $mahasiswa->id,
            'keperluan' => 'Praktikum selesai',
        ]);

        Peminjaman::factory()->create([
            'user_id' => $mahasiswaLain->id,
            'keperluan' => 'Milik mahasiswa lain rahasia',
        ]);

        $response = $this->actingAs($mahasiswa)->get(route('dashboard'));

        $response->assertOk()
            ->assertViewIs('dashboard')
            ->assertSee('Osiloskop Digital ×2')
            ->assertSee('Pengujian rangkaian listrik')
            ->assertDontSee('Milik mahasiswa lain rahasia');

        $ringkasan = collect($response->viewData('ringkasan'))->pluck('nilai', 'label')->all();
        $this->assertSame(2, $ringkasan['Total Pengajuan']);
        $this->assertSame(1, $ringkasan['Menunggu Persetujuan']);
        $this->assertSame(0, $ringkasan['Sedang Dipinjam']);
        $this->assertSame(1, $ringkasan['Dikembalikan']);
        $this->assertSame(0, $ringkasan['Ditolak']);
    }

    public function test_dashboard_mahasiswa_baru_tampil_rapi_saat_belum_ada_peminjaman(): void
    {
        $mahasiswaBaru = User::factory()->create();

        $this->actingAs($mahasiswaBaru)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard')
            ->assertSee('Belum ada pengajuan peminjaman.');
    }
}
