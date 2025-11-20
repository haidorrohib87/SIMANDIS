<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            ['nama_kategori' => 'Surat Keputusan (SK)', 'deskripsi' => 'Surat keputusan resmi dari pimpinan'],
            ['nama_kategori' => 'Surat Undangan', 'deskripsi' => 'Undangan rapat atau kegiatan'],
            ['nama_kategori' => 'Surat Permohonan', 'deskripsi' => 'Permohonan izin, dana, atau fasilitas'],
            ['nama_kategori' => 'Surat Pemberitahuan', 'deskripsi' => 'Pengumuman atau edaran resmi'],
            ['nama_kategori' => 'Berita Acara', 'deskripsi' => 'Laporan hasil kegiatan atau rapat'],
        ];
        foreach ($kategoris as $k) {
            Kategori::create($k);
        }
    }
}
