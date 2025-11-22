<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $flavors = [
            [
                'slug' => 'vanilla-bean',
                'name' => 'Vanilla Bean',
                'image' => 'flavor1.jpg',
                'price' => 500,
                'stock' => 100,
                'featured' => 1,
                'description' => 'Classic and creamy vanilla made with real vanilla pods.',
            ],
            [
                'slug' => 'chocolate-fudge',
                'name' => 'Chocolate Fudge',
                'image' => 'flavor2.jpg',
                'price' => 1000,
                'stock' => 100,
                'featured' => 1,
                'description' => 'Rich chocolate ice cream with fudge swirls and chunks.',
            ],
            [
                'slug' => 'strawberry-swirl',
                'name' => 'Strawberry Swirl',
                'image' => 'flavor3.jpg',
                'price' => 1300,
                'stock' => 100,
                'featured' => 1,
                'description' => 'Fresh strawberries folded into creamy delight.',
            ],
            [
                'slug' => 'mint-chocolate',
                'name' => 'Mint Chocolate',
                'image' => 'flavor4.jpg',
                'price' => 1500,
                'stock' => 100,
                'featured' => 0,
                'description' => 'Refreshing mint with chocolate chips for crunch.',
            ],
            [
                'slug' => 'mango-delight',
                'name' => 'Mango Delight',
                'image' => 'flavor5.jpg',
                'price' => 1888,
                'stock' => 100,
                'featured' => 0,
                'description' => 'Tropical mango puree blended with creamy yogurt.',
            ],
            [
                'slug' => 'cookies-and-cream',
                'name' => 'Cookies & Cream',
                'image' => 'flavor6.jpg',
                'price' => 1000,
                'stock' => 100,
                'featured' => 0,
                'description' => 'Creamy base loaded with crushed chocolate cookies.',
            ],
        ];

        foreach ($flavors as $flavor) {
            Product::create($flavor);
        }
    }
}
