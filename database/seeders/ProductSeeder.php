<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::truncate(); // Bersihkan data lama

        Product::insert([
            [
                'name' => 'Mixue Ice Cream Cone',
                'category' => 'Ice Cream',
                'price' => 'Rp 8.000',
                'description' => 'Es krim vanila lembut nan manis yang disajikan dalam cone renyah.',
                'image' => 'img/ice cream cone.jpg',
                'rating' => 4.9
            ],
            [
                'name' => 'Boba Sundae',
                'category' => 'Ice Cream',
                'price' => 'Rp 16.000',
                'description' => 'Es krim vanila creamy dipadu dengan topping boba kenyal dan saus manis.',
                'image' => 'img/boba sundae.jpg',
                'rating' => 4.8
            ],
            [
                'name' => 'Fresh Lemonade',
                'category' => 'Real Fruit Tea',
                'price' => 'Rp 10.000',
                'description' => 'Minuman teh dengan perasan buah lemon segar asli yang menyegarkan.',
                'image' => 'img/fresh lemonade.jpg',
                'rating' => 4.7
            ],
            [
                'name' => 'Pearl Milk Tea',
                'category' => 'Milk Tea',
                'price' => 'Rp 19.000',
                'description' => 'Milk tea otentik khas Mixue yang kaya rasa disajikan dengan boba.',
                'image' => 'img/milk tea.jpg',
                'rating' => 4.8
            ],
            [
                'name' => 'Supreme Milk Tea',
                'category' => 'Milk Tea',
                'price' => 'Rp 22.000',
                'description' => 'Kombinasi milk tea nikmat dengan aneka topping melimpah.',
                'image' => 'img/Supreme Milk Tea.jpg',
                'rating' => 4.9
            ],
            [
                'name' => 'Mango Oats Jasmine Tea',
                'category' => 'Real Fruit Tea',
                'price' => 'Rp 16.000',
                'description' => 'Perpaduan kesegaran teh melati dengan rasa mangga manis dan oats.',
                'image' => 'img/Mango Oats Jasmine Tea.jpg',
                'rating' => 4.6
            ],
            [
                'name' => 'Lucky Sundae Strawberry',
                'category' => 'Ice Cream',
                'price' => 'Rp 16.000',
                'description' => 'Sundae manis dipadu dengan saus strawberi segar dan renyahnya topping.',
                'image' => 'img/Lucky Sundae Strawberry.jpg', // Bisa pakai gambar sundae yang ada
                'rating' => 4.8
            ],
            [
                'name' => 'Peach Tea',
                'category' => 'Real Fruit Tea',
                'price' => 'Rp 16.000',
                'description' => 'Teh persik manis nan segar lengkap dengan potongan buah asli.',
                'image' => 'img/Peach Tea.jpg',
                'rating' => 4.7
            ],
            [
                'name' => 'Roasted Milk Tea',
                'category' => 'Milk Tea',
                'price' => 'Rp 19.000',
                'description' => 'Milk tea dengan aroma roasted unik yang kaya akan cita rasa khas.',
                'image' => 'img/Roasted Milk Tea.jpg',
                'rating' => 4.6
            ],
            [
                'name' => 'Chocolate Sundae',
                'category' => 'Ice Cream',
                'price' => 'Rp 16.000',
                'description' => 'Es krim vanila dengan siraman saus cokelat melimpah.',
                'image' => 'img/Chocolate Sundae.jpg',
                'rating' => 4.9
            ],
        ]);
    }
}