<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create Admin User
        $admin = \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@luxury.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create Alice (Customer)
        $alice = \App\Models\User::create([
            'name' => 'Zoe',
            'email' => 'zoe@luxury.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        // Create Bob (Customer)
        $bob = \App\Models\User::create([
            'name' => 'Bob',
            'email' => 'bob@luxury.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        // Create Brands
        $brands = [
            \App\Models\Brand::create(['name' => 'LUXURY', 'slug' => 'luxury', 'description' => 'Premium luxury fashion', 'is_active' => true]),
            \App\Models\Brand::create(['name' => 'NOIR', 'slug' => 'noir', 'description' => 'Dark elegance', 'is_active' => true]),
            \App\Models\Brand::create(['name' => 'ARGENT', 'slug' => 'argent', 'description' => 'Silver sophistication', 'is_active' => true]),
        ];

        // Create Collections
        $collections = [
            \App\Models\Collection::create([
                'name' => 'Fall/Winter 2026',
                'slug' => 'fw-2026',
                'description' => 'Our latest collection featuring dark, sophisticated pieces',
                'release_date' => '2026-01-15',
                'is_featured' => true,
                'is_active' => true,
            ]),
            \App\Models\Collection::create([
                'name' => 'Spring/Summer 2026',
                'slug' => 'ss-2026',
                'description' => 'Light and elegant pieces for the new season',
                'release_date' => '2026-03-01',
                'is_featured' => true,
                'is_active' => true,
            ]),
            \App\Models\Collection::create([
                'name' => 'Limited Edition',
                'slug' => 'limited-edition',
                'description' => 'Exclusive limited pieces',
                'release_date' => '2026-02-01',
                'is_featured' => false,
                'is_active' => true,
            ]),
        ];

        // Create Products
        $products = [
            ['name' => 'Obsidian Coat', 'price' => 1299.00, 'description' => 'A timeless black coat crafted from premium wool', 'story' => 'Inspired by the midnight sky, this coat represents the duality of light and darkness.', 'brand_id' => $brands[0]->id, 'collection_id' => $collections[0]->id],
            ['name' => 'Midnight Blazer', 'price' => 899.00, 'description' => 'Slim-fit blazer with satin lapels', 'brand_id' => $brands[1]->id, 'collection_id' => $collections[0]->id],
            ['name' => 'Silver Ensemble', 'price' => 1599.00, 'description' => 'Full silver ensemble for special occasions', 'brand_id' => $brands[2]->id, 'collection_id' => $collections[2]->id],
            ['name' => 'Noir Dress', 'price' => 749.00, 'description' => 'Elegant black dress with subtle details', 'brand_id' => $brands[1]->id, 'collection_id' => $collections[1]->id],
            ['name' => 'Platinum Suit', 'price' => 2499.00, 'description' => 'Full tailored suit in platinum finish', 'brand_id' => $brands[2]->id, 'collection_id' => $collections[0]->id],
            ['name' => 'Charcoal Trench', 'price' => 1099.00, 'description' => 'Classic trench coat in charcoal grey', 'brand_id' => $brands[0]->id, 'collection_id' => $collections[1]->id],
        ];

        foreach ($products as $productData) {
            $product = \App\Models\Product::create(array_merge($productData, [
                'slug' => \Illuminate\Support\Str::slug($productData['name']),
                'sku' => 'LUX-' . strtoupper(\Illuminate\Support\Str::random(6)),
                'is_featured' => true,
                'is_active' => true,
            ]));

            // Create variants
            $sizes = ['XS', 'S', 'M', 'L', 'XL'];
            foreach ($sizes as $size) {
                $variant = \App\Models\ProductVariant::create([
                    'product_id' => $product->id,
                    'size' => $size,
                    'color' => 'Black',
                    'color_code' => '#000000',
                    'sku' => $product->sku . '-' . $size,
                    'price' => $product->price,
                    'is_active' => true,
                ]);

                \App\Models\Inventory::create([
                    'product_variant_id' => $variant->id,
                    'quantity' => rand(5, 20),
                    'reserved_quantity' => 0,
                    'low_stock_threshold' => 5,
                ]);
            }
        }

        // Create wishlists for alice and bob
        \App\Models\Wishlist::create(['user_id' => $alice->id, 'name' => 'My Wishlist']);
        \App\Models\Wishlist::create(['user_id' => $bob->id, 'name' => 'My Wishlist']);

        // Create Categories
        $categories = [
            \App\Models\Category::create(['name' => 'Fashion', 'slug' => 'fashion', 'description' => 'Latest fashion trends and style tips', 'is_active' => true]),
            \App\Models\Category::create(['name' => 'Lifestyle', 'slug' => 'lifestyle', 'description' => 'Modern living and lifestyle content', 'is_active' => true]),
            \App\Models\Category::create(['name' => 'Design', 'slug' => 'design', 'description' => 'Design inspiration and creativity', 'is_active' => true]),
            \App\Models\Category::create(['name' => 'Trends', 'slug' => 'trends', 'description' => 'What\'s hot in the fashion world', 'is_active' => true]),
        ];

        // Create 20 Posts
        \App\Models\Post::factory()->count(20)->create();

        echo "Seeded: Admin, Alice, Bob, 3 Brands, 3 Collections, 6 Products, 4 Categories, 20 Posts\n";
    }
}
