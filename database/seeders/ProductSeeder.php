<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Elektronik', 'Pakaian', 'Makanan', 'Minuman', 'Kesehatan', 'Olahraga', 'Rumah Tangga'];

        $products = [
            'Laptop Gaming', 'Mouse Wireless', 'Keyboard Mechanical', 'Monitor LED', 'Headset Bluetooth',
            'Kaos Polos', 'Celana Jeans', 'Jaket Hoodie', 'Sepatu Sneakers', 'Topi Baseball',
            'Mie Instan', 'Roti Gandum', 'Keripik Kentang', 'Cokelat Batang', 'Biskuit Kaleng',
            'Air Mineral', 'Jus Jeruk', 'Kopi Sachet', 'Teh Kotak', 'Susu UHT',
            'Masker Wajah', 'Vitamin C', 'Hand Sanitizer', 'Obat Batuk', 'Minyak Kayu Putih',
            'Bola Basket', 'Raket Badminton', 'Matras Yoga', 'Dumbbell 5kg', 'Skipping Rope',
            'Sapu Ijuk', 'Ember Plastik', 'Rak Buku', 'Lampu LED', 'Keset Kaki',
            'Webcam HD', 'Flash Drive 32GB', 'Power Bank', 'Charger Fast Charging', 'Kabel HDMI',
            'Kemeja Formal', 'Rok Mini', 'Sandal Jepit', 'Kacamata Hitam', 'Gelang Tangan',
            'Nasi Goreng Instan', 'Sarden Kaleng', 'Selai Kacang', 'Madu Murni', 'Granola Bar',
        ];

        foreach ($products as $index => $name) {
            Product::create([
                'name' => $name,
                'category' => $categories[array_rand($categories)],
                'price' => rand(5000, 5000000),
                'stock' => rand(0, 500),
            ]);
        }
    }
}
