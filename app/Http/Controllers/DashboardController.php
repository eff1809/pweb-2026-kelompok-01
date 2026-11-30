<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\User;
use App\Services\DashboardStatistik;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Menampilkan dashboard sesuai peran pengguna (Admin Lab atau Mahasiswa).
 */
class DashboardController extends Controller
{
    public function index(Request $request, DashboardStatistik $statistik): View
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->isAdmin()) {
            return $this->dashboardAdmin($statistik);
        }

        return $this->dashboardMahasiswa($user);
    }

    private function dashboardAdmin(DashboardStatistik $statistik): View
    {
        $hitungStatus = Peminjaman::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalSemua = (int) $hitungStatus->sum();

        $ringkasan = [
            [
                'label' => 'Total Peminjaman',
                'nilai' => $totalSemua,
                'keterangan' => 'Seluruh pengajuan',
                'warna' => 'text-[#102B50]',
            ],
            [
                'label' => 'Menunggu Persetujuan',
                'nilai' => (int) ($hitungStatus[Peminjaman::STATUS_DIAJUKAN] ?? 0),
                'keterangan' => 'Perlu ditinjau',
                'warna' => 'text-amber-600',
            ],
            [
                'label' => 'Sedang Dipinjam',
                'nilai' => (int) ($hitungStatus[Peminjaman::STATUS_DIPINJAM] ?? 0),
                'keterangan' => 'Belum dikembalikan',
                'warna' => 'text-blue-600',
            ],
            [
                'label' => 'Telah Dikembalikan',
                'nilai' => (int) ($hitungStatus[Peminjaman::STATUS_DIKEMBALIKAN] ?? 0),
                'keterangan' => 'Selesai',
                'warna' => 'text-green-600',
            ],
        ];

        $perBulan = $statistik->peminjamanPerBulan(6);

        $grafikPeminjaman = [
            'labels' => $perBulan['labels'],
            'values' => $perBulan['data'],
        ];

        $rentangGrafik = count($perBulan['labels']) >= 2
            ? $perBulan['labels'][0].' – '.end($perBulan['labels'])
            : '';

        $pengajuanTerbaru = Peminjaman::query()
            ->with(['user', 'ruang', 'alat'])
            ->where('status', Peminjaman::STATUS_DIAJUKAN)
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn (Peminjaman $p): array => [
                'id' => sprintf('PJ-%03d', $p->id),
                'url' => route('admin.peminjaman.show', $p),
                'mahasiswa' => $p->user?->name ?? '-',
                'ruangan' => $this->ringkasanObjek($p),
                'tanggal' => $p->tanggal->locale('id')->translatedFormat('d M Y'),
                'waktu' => substr((string) $p->jam_mulai, 0, 5).' - '.substr((string) $p->jam_selesai, 0, 5),
                'keperluan' => $p->keperluan,
                'status' => $p->status,
            ])
            ->all();

        return view('admin.dashboard', [
            'ringkasan' => $ringkasan,
            'grafikPeminjaman' => $grafikPeminjaman,
            'rentangGrafik' => $rentangGrafik,
            'pengajuanTerbaru' => $pengajuanTerbaru,
        ]);
    }

    private function dashboardMahasiswa(User $user): View
    {
        $hitungStatus = Peminjaman::query()
            ->where('user_id', $user->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $ringkasan = [
            [
                'label' => 'Total Pengajuan',
                'nilai' => (int) $hitungStatus->sum(),
                'ket' => 'Seluruh pengajuan Anda',
                'warna' => 'text-[#102B50]',
            ],
            [
                'label' => 'Menunggu Persetujuan',
                'nilai' => (int) ($hitungStatus[Peminjaman::STATUS_DIAJUKAN] ?? 0),
                'ket' => 'Belum diproses admin',
                'warna' => 'text-amber-600',
            ],
            [
                'label' => 'Sedang Dipinjam',
                'nilai' => (int) ($hitungStatus[Peminjaman::STATUS_DIPINJAM] ?? 0),
                'ket' => 'Belum dikembalikan',
                'warna' => 'text-blue-600',
            ],
            [
                'label' => 'Selesai',
                'nilai' => (int) ($hitungStatus[Peminjaman::STATUS_DIKEMBALIKAN] ?? 0),
                'ket' => 'Sudah dikembalikan',
                'warna' => 'text-green-600',
            ],
        ];

        $terbaru = Peminjaman::query()
            ->with(['ruang', 'alat'])
            ->where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn (Peminjaman $p): array => [
                'url' => route('peminjaman.show', $p),
                'tanggal' => $p->tanggal->locale('id')->translatedFormat('d M Y'),
                'waktu' => substr((string) $p->jam_mulai, 0, 5).' - '.substr((string) $p->jam_selesai, 0, 5),
                'nama' => $this->ringkasanObjek($p),
                'keperluan' => $p->keperluan,
                'status' => $p->status,
            ])
            ->all();

        return view('dashboard', [
            'ringkasan' => $ringkasan,
            'terbaru' => $terbaru,
        ]);
    }

    /** Ringkasan nama ruang dan/atau alat pada sebuah peminjaman. */
    private function ringkasanObjek(Peminjaman $peminjaman): string
    {
        $bagian = [];

        if ($peminjaman->ruang !== null) {
            $bagian[] = $peminjaman->ruang->nama;
        }

        if ($peminjaman->alat->isNotEmpty()) {
            $bagian[] = $peminjaman->alat
                ->map(fn ($alat): string => "{$alat->nama} ×{$alat->pivot->jumlah}")
                ->implode(', ');
        }

        return $bagian !== [] ? implode(' + ', $bagian) : '-';
    }
}
