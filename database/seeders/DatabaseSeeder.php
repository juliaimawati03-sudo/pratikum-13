<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // =========================
        // CATEGORY (5 DATA)
        // =========================
        $categories = [
            'Elektronik',
            'Fashion',
            'Makanan',
            'Olahraga',
            'Aksesoris'
        ];

        foreach ($categories as $category) {

            Category::create([
                'name' => $category,
                'description' => 'Kategori ' . $category
            ]);
        }

        // =========================
        // TAG (10 DATA)
        // =========================
        $tagNames = [
            'promo',
            'baru',
            'diskon',
            'gaming',
            'murah',
            'premium',
            'best seller',
            'limited',
            'trending',
            'flash sale'
        ];

        foreach ($tagNames as $tag) {

            Tag::create([
                'name' => $tag
            ]);
        }

        // =========================
        // PRODUCT (20 DATA)
        // =========================
        for ($i = 1; $i <= 20; $i++) {

            $product = Product::create([
                'category_id' => rand(1, 5),
                'name' => 'Produk ' . $i,
                'description' => 'Deskripsi produk ' . $i,
                'price' => rand(50000, 10000000),
                'stock' => rand(1, 50),
                'is_active' => true
            ]);

            // RANDOM TAG
            $randomTags = Tag::inRandomOrder()
                ->take(rand(1, 3))
                ->pluck('id');

            $product->tags()->attach($randomTags);
        }
    }
}