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
        $data = [
            [
                'judul' => 'Food Photography Menu Resto',
                'kategori' => 'Photography',
                'deskripsi' => 'Pemotretan menu makanan untuk buku menu restoran oriental dengan pencahayaan profesional.',
                'klien' => 'Restoran CGV Indonesia',
                'tahun' => '2026',
                'gambar' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c'
            ],
            [
                'judul' => 'Product Commercial',
                'kategori' => 'Photography',
                'deskripsi' => 'Commercial product shoot untuk katalog brand sepatu lokal dengan konsep minimalis studio.',
                'klien' => 'Riman Indonesia',
                'tahun' => '2026',
                'gambar' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff'
            ],
            [
                'judul' => 'Interior Hotel Lobby',
                'kategori' => 'Photography',
                'deskripsi' => 'Dokumentasi fotografi arsitektur dan interior modern untuk promosi hotel bintang empat.',
                'klien' => 'Hotel Millenium',
                'tahun' => '2026',
                'gambar' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6'
            ],
            [
                'judul' => 'Desain Feed Instagram Bloomers',
                'kategori' => 'Design',
                'deskripsi' => 'Pembuatan template desain feed Instagram bertema estetika bersih untuk produk grooming.',
                'klien' => 'Bloomers Indonesia',
                'tahun' => '2026',
                'gambar' => 'https://images.unsplash.com/photo-1611162617474-5b21e879e113'
            ],
            [
                'judul' => 'Poster Promo Ice Cream',
                'kategori' => 'Design',
                'deskripsi' => 'Desain poster promosi digital dan cetak untuk peluncuran lini produk skincare.',
                'klien' => 'oh yum flavors',
                'tahun' => '2026',
                'gambar' => 'https://images.unsplash.com/photo-1572357115039-389366113b5e'
            ],
            [
                'judul' => 'Portrait Model Fashion',
                'kategori' => 'Photography',
                'deskripsi' => 'Sesi pemotretan model komersial untuk majalah mode lokal edisi musim gugur.',
                'klien' => 'Haus',
                'tahun' => '2025',
                'gambar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb'
            ],
            [
                'judul' => 'Coffee Shop Atmosphere',
                'kategori' => 'Photography',
                'deskripsi' => 'Jasa foto liputan suasana kafe dan produk artisan coffee untuk kebutuhan branding.',
                'klien' => 'Spill & Bites',
                'tahun' => '2025',
                'gambar' => 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb'
            ],
            [
                'judul' => 'Levitation Food Photography',
                'kategori' => 'Photography',
                'deskripsi' => 'Photography untuk acara Kementerian Pariwisata dan Ekonomi Kreatif .',
                'klien' => 'Kemenparekraf',
                'tahun' => '2026',
                'gambar' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87'
            ],
            [
                'judul' => 'Videografi Company Profile',
                'kategori' => 'Videografi',
                'deskripsi' => 'Produksi video profil perusahaan manufaktur dari proses produksi hingga gudang.',
                'klien' => 'Biznis.id',
                'tahun' => '2025',
                'gambar' => 'https://images.unsplash.com/photo-1492691527719-9d1e07e534b4'
            ],
            [
                'judul' => 'Design Menu',
                'kategori' => 'Photography',
                'deskripsi' => 'Produksi foto makanan untuk keperluan buku menu restaurant golf.',
                'klien' => 'Emeralda Golf',
                'tahun' => '2026',
                'gambar' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9'
            ],
        ];

        foreach ($data as $item) {
            Portfolio::create($item);
        }
    }
}