<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode_buku' => 'BK-001', 'judul_buku' => 'Pemrograman Laravel: Panduan Lengkap',       'penulis' => 'Septa Wijaya',      'stok' => 8],
            ['kode_buku' => 'BK-002', 'judul_buku' => 'Dasar-Dasar Basis Data & SQL',               'penulis' => 'Budi Santoso',      'stok' => 0],
            ['kode_buku' => 'BK-003', 'judul_buku' => 'Algoritma & Struktur Data',                  'penulis' => 'Rina Marlina',      'stok' => 3],
            ['kode_buku' => 'BK-004', 'judul_buku' => 'Jaringan Komputer Modern',                   'penulis' => 'Ahmad Fauzi',       'stok' => 0],
            ['kode_buku' => 'BK-005', 'judul_buku' => 'Sistem Operasi: Teori & Praktik',            'penulis' => 'Dina Puspita',      'stok' => 10],
            ['kode_buku' => 'BK-006', 'judul_buku' => 'Kecerdasan Buatan & Machine Learning',       'penulis' => 'Dr. Hendra Kusuma', 'stok' => 2],
            ['kode_buku' => 'BK-007', 'judul_buku' => 'Matematika Diskrit untuk Informatika',       'penulis' => 'Prof. Sari Dewi',   'stok' => 6],
            ['kode_buku' => 'BK-008', 'judul_buku' => 'Keamanan Sistem Informasi',                  'penulis' => 'Yusuf Hidayat',     'stok' => 0],
            ['kode_buku' => 'BK-009', 'judul_buku' => 'Pemrograman Web dengan PHP & MySQL',         'penulis' => 'Siti Aminah',       'stok' => 5],
            ['kode_buku' => 'BK-010', 'judul_buku' => 'Rekayasa Perangkat Lunak',                   'penulis' => 'Andika Pratama',    'stok' => 4],
        ];

        foreach ($data as $item) {
            Buku::firstOrCreate(['kode_buku' => $item['kode_buku']], $item);
        }
    }
}
