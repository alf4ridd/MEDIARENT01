<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminDemoSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = collect(['Kamera & video', 'Proyektor', 'Perangkat audio', 'Aksesori & lainnya'])
            ->mapWithKeys(fn ($n) => [$n => Kategori::unguarded(fn () => Kategori::firstOrCreate(['nama' => $n]))]);

        $alat = collect([
            ['KMR-001', 'Sony Alpha A6400', 'Sony', 'Kamera & video', 6],
            ['KMR-002', 'Canon EOS 80D', 'Canon', 'Kamera & video', 8],
            ['KMR-003', 'GoPro Hero 11', 'GoPro', 'Kamera & video', 5],
            ['PRY-001', 'Epson EB-X500', 'Epson', 'Proyektor', 10],
            ['PRY-002', 'BenQ MW535', 'BenQ', 'Proyektor', 6],
            ['AUD-001', 'Rode Wireless GO II', 'Rode', 'Perangkat audio', 12],
            ['AUD-002', 'Zoom H5 Recorder', 'Zoom', 'Perangkat audio', 8],
            ['AKS-001', 'Tripod Takara', 'Takara', 'Aksesori & lainnya', 15],
            ['AKS-002', 'Lampu LED Godox', 'Godox', 'Aksesori & lainnya', 10],
        ])->map(fn ($a) => Alat::firstOrCreate(['kode' => $a[0]], [
            'nama' => $a[1], 'merek' => $a[2], 'kategori_id' => $kategori[$a[3]]->id, 'stok' => $a[4], 'kondisi' => 'baik',
        ]));

        $users = collect([
            ['Nadia Putri', 'nadia@example.com', 'nadia'],
            ['Rizky Ramadhan', 'rizky@example.com', 'rizky'],
            ['Salsabila Zahra', 'salsa@example.com', 'salsa'],
            ['Fajar Maulana', 'fajar@example.com', 'fajar'],
            ['Bima Saputra', 'bima@example.com', 'bima'],
        ])->map(fn ($u) => User::unguarded(fn () => User::firstOrCreate(['email' => $u[1]], [
            'name' => $u[0], 'username' => $u[2], 'role' => 'peminjam', 'password' => Hash::make('password'),
        ])));

        if (Peminjaman::exists()) {
            return;
        }

        $buat = fn (int $u, int $a, int $jml, $pinjam, $tempo, string $status) => Peminjaman::create([
            'user_id' => $users[$u]->id, 'alat_id' => $alat[$a]->id, 'jumlah' => $jml,
            'tanggal_pinjam' => $pinjam, 'jatuh_tempo' => $tempo, 'status' => $status,
        ]);

        $buat(0, 0, 1, now()->addDay(), now()->addDays(2)->setTime(16, 0), 'menunggu');
        $buat(1, 3, 1, now()->addDay(), now()->addDay()->setTime(16, 0), 'menunggu');
        $buat(2, 5, 2, now()->addDays(2), now()->addDays(3)->setTime(16, 0), 'menunggu');
        $buat(3, 7, 1, now()->addDay(), now()->addDays(3)->setTime(16, 0), 'menunggu');
        $buat(4, 1, 2, now()->addDays(2), now()->addDays(4)->setTime(16, 0), 'menunggu');
        $buat(4, 1, 1, now()->subDays(4), now()->subDays(2)->setTime(16, 0), 'disetujui');
        $buat(1, 3, 1, now()->subDays(3), now()->subDay()->setTime(16, 0), 'disetujui');
        $buat(0, 0, 1, now()->subDay(), now()->setTime(23, 0), 'disetujui');
        $buat(2, 6, 2, now()->subDays(2), now()->addDays(2)->setTime(16, 0), 'disetujui');
    }
}