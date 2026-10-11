<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Portfolio;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Bersihkan data lama agar tidak menumpuk duplikat
        Portfolio::truncate();

        $data = [
            [
                'judul' => 'Food Photography Menu Resto',
                'kategori' => 'Photography',
                'deskripsi' => 'Pemotretan menu makanan untuk buku menu restoran oriental dengan pencahayaan profesional.',
                'klien' => 'Restoran CGV Indonesia',
                'tahun' => '2026',
                'gambar' => 'images/portfolio/c4.jpg',
                'galeri' => json_encode(['images/portfolioindividu/c1.jpg', 'images/portfolioindividu/c2.jpg', 'images/portfolioindividu/c4.jpg'])
            ],
            [
                'judul' => 'Product Commercial',
                'kategori' => 'Photography',
                'deskripsi' => 'Commercial product shoot untuk katalog brand sepatu lokal dengan konsep minimalis studio.',
                'klien' => 'Riman Indonesia',
                'tahun' => '2026',
                'gambar' => 'images/portfolio/r1.jpg',
                'galeri' => json_encode(['images/portfolioindividu/r4.jpg', 'images/portfolioindividu/r2.jpg', 'images/portfolioindividu/r3.jpg'])
            ],
            [
                'judul' => 'Interior Hotel Lobby',
                'kategori' => 'Photography',
                'deskripsi' => 'Dokumentasi fotografi arsitektur dan interior modern untuk promosi hotel bintang empat.',
                'klien' => 'Hotel Millenium',
                'tahun' => '2026',
                'gambar' => 'images/portfolio/m4.jpg',
                'galeri' => json_encode(['images/portfolioindividu/m1.jpg', 'images/portfolioindividu/m2.jpg', 'images/portfolioindividu/m3.jpg'])
            ],
            [
                'judul' => 'Desain Feed Instagram Bloomers',
                'kategori' => 'Design',
                'deskripsi' => 'Pembuatan template desain feed Instagram bertema estetika bersih untuk produk grooming.',
                'klien' => 'Bloomers Indonesia',
                'tahun' => '2026',
                'gambar' => 'images/portfolio/b9.jpg',
                'galeri' => json_encode(['images/portfolioindividu/b4.jpg', 'images/portfolioindividu/b6.jpg', 'images/portfolioindividu/b8.jpg'])
            ],
            [
                'judul' => 'Poster Promo Ice Cream',
                'kategori' => 'Design',
                'deskripsi' => 'Desain poster promosi digital dan cetak untuk peluncuran lini produk skincare.',
                'klien' => 'oh yum flavors',
                'tahun' => '2026',
                'gambar' => 'images/portfolio/o2.jpg',
                'galeri' => json_encode(['images/portfolioindividu/o1.jpg', 'images/portfolioindividu/o2.jpg', 'images/portfolioindividu/o4.jpg'])
            ],
            [
                'judul' => 'Portrait Model Fashion',
                'kategori' => 'Photography',
                'deskripsi' => 'Sesi pemotretan model komersial untuk majalah mode lokal edisi musim gugur.',
                'klien' => 'Haus',
                'tahun' => '2025',
                'gambar' => 'images/portfolio/h1.jpg',
                'galeri' => json_encode(['images/portfolioindividu/h1.jpg', 'images/portfolioindividu/h2.jpg', 'images/portfolioindividu/h3.jpg'])
            ],
            [
                'judul' => 'Coffee Shop Atmosphere',
                'kategori' => 'Photography',
                'deskripsi' => 'Jasa foto liputan suasana kafe dan produk artisan coffee untuk kebutuhan branding.',
                'klien' => 'Spill & Bites',
                'tahun' => '2025',
                'gambar' => 'images/portfolio/s2.jpg',
                'galeri' => json_encode(['images/portfolioindividu/s2.jpg', 'images/portfolioindividu/s4.jpg', 'images/portfolioindividu/s5.jpg'])
            ],
            [
                'judul' => 'Levitation Food Photography',
                'kategori' => 'Photography',
                'deskripsi' => 'Photography untuk acara Kementerian Pariwisata dan Ekonomi Kreatif.',
                'klien' => 'Kemenparekraf',
                'tahun' => '2026',
                'gambar' => 'images/portfolio/k1.jpg',
                'galeri' => json_encode(['images/portfolioindividu/k2.jpg', 'images/portfolioindividu/k3.jpg', 'images/portfolioindividu/k4.jpg'])
            ],
            [
                'judul' => 'Videografi Dokumentasi',
                'kategori' => 'Videografi',
                'deskripsi' => 'Produksi video dokumentasi seminar pengembangan tech.',
                'klien' => 'Biznis.id',
                'tahun' => '2025',
                'gambar' => 'images/portfolio/v2.jpg', // Foto sampul luar
                'galeri' => json_encode(['youtube' => 'ilH7SGBLBic']) // Link YouTube saat diklik
            ],
            [
                'judul' => 'Design Menu',
                'kategori' => 'Photography',
                'deskripsi' => 'Produksi foto makanan untuk keperluan buku menu restaurant golf.',
                'klien' => 'Emeralda Golf',
                'tahun' => '2026',
                'gambar' => 'images/portfolio/e4.jpg',
                'galeri' => json_encode(['images/portfolioindividu/e0.jpg', 'images/portfolioindividu/e1.jpg', 'images/portfolioindividu/e3.jpg'])
            ],
        ];

        foreach ($data as $item) {
            Portfolio::create($item);
        }
    }
}