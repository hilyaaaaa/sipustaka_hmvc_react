<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Buku\Models\Buku;
use Modules\Peminjaman\Models\Peminjaman;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Petugas Perpustakaan',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        User::factory()->create([
            'name' => 'Anggota Perpustakaan',
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $buku = [
            ['Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 5],
            ['Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, 3],
            ['Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia Pustaka Utama', 2009, 4],
            ['Pemrograman Web dengan Laravel', 'Budi Raharjo', 'Informatika', 2023, 6],
            ['Basis Data: Konsep dan Implementasi', 'Fathansyah', 'Informatika', 2018, 4],
            ['Algoritma dan Struktur Data', 'Rinaldi Munir', 'Informatika', 2016, 7],
            ['Rekayasa Perangkat Lunak', 'Rosa A. S.', 'Informatika', 2019, 5],
            ['Sistem Operasi Modern', 'Andrew S. Tanenbaum', 'Pearson', 2015, 2],
            ['Jaringan Komputer', 'Andrew S. Tanenbaum', 'Pearson', 2011, 3],
            ['Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, 8],
            ['Atomic Habits', 'James Clear', 'Gramedia Pustaka Utama', 2019, 6],
            ['Sapiens: Riwayat Singkat Umat Manusia', 'Yuval Noah Harari', 'KPG', 2017, 2],
        ];

        foreach ($buku as [$judul, $penulis, $penerbit, $tahun, $stok]) {
            Buku::create([
                'judul' => $judul,
                'penulis' => $penulis,
                'penerbit' => $penerbit,
                'tahun_terbit' => $tahun,
                'stok' => $stok,
            ]);
        }

        $peminjaman = [
            ['Siti Aminah', 'Laskar Pelangi', '2026-12-01', '2026-12-08', 'Dikembalikan'],
            ['Budi Santoso', 'Pemrograman Web dengan Laravel', '2026-12-10', '2026-12-17', 'Dipinjam'],
            ['Dewi Lestari', 'Atomic Habits', '2026-12-12', '2026-12-19', 'Dipinjam'],
            ['Rudi Hartono', 'Basis Data: Konsep dan Implementasi', '2026-11-28', '2026-12-05', 'Dikembalikan'],
            ['Ani Wulandari', 'Filosofi Teras', '2026-12-14', '2026-12-21', 'Dipinjam'],
        ];

        foreach ($peminjaman as [$nama, $judul, $pinjam, $kembali, $status]) {
            Peminjaman::create([
                'nama_peminjam' => $nama,
                'judul_buku' => $judul,
                'tanggal_pinjam' => $pinjam,
                'tanggal_kembali' => $kembali,
                'status' => $status,
            ]);
        }
    }
}
