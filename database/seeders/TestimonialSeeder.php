<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'client_name' => 'Kaniwa Store',
                'company' => 'Kaniwa Store',
                'rating' => 5,
                'message' => 'Untuk kualitas foto, ga nyesel dengan harga yang pas dapat hasil yang oke. Secara keseluruhan saya suka dengan Jasafotojakarta.com, Thank you',
            ],
            [
                'client_name' => 'Clara Claudia',
                'company' => 'Kimikimishop',
                'rating' => 5,
                'message' => 'Thanks to Jasafotojakarta.com crew untuk hasil foto yang bagus, jernih. Editan foto juga bagus. Permintaan selesai pada deadline yang tepat. Sangat profesional. Semoga makin sukses kedepannya. Terima kasih!',
            ],
            [
                'client_name' => 'Ayub',
                'company' => 'PT Deherba Indonesia',
                'rating' => 5,
                'message' => 'Terima kasih untuk pelayanan yang baik dan hasil yang oke banget. Bisnis kami jadi lebih mudah sekarang! Dengan pelayanan yang memuaskan seperti ini, saya yakin Jasafotojakarta.com akan nambah banyak kliennya.',
            ],
            [
                'client_name' => 'Dimas',
                'company' => 'Timoer Shoes',
                'rating' => 5,
                'message' => 'Pas banget hasil foto plus editan untuk ke Timoer Shoes. Hasil fotonya bagus. Editannya detail, jadi look akhirnya mantaap. Pokoknya keren deh. Buat yang lagi nyari studio foto produk langsung aja ke Jasafotojakarta.com. Highly recommended!',
            ],
        ];

        foreach ($items as $item) {
            Testimonial::firstOrCreate(
                ['client_name' => $item['client_name'], 'company' => $item['company']],
                $item
            );
        }
    }
}