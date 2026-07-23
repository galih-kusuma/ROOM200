<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Customer User',
            'email' => 'user@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Categories
        $men = Category::create(['name' => 'Men', 'slug' => 'men']);
        $women = Category::create(['name' => 'Women', 'slug' => 'women']);
        $accessories = Category::create(['name' => 'Accessories', 'slug' => 'accessories']);

        $products = [
            [
                'category_id' => $men->id,
                'name' => 'Classic White T-Shirt',
                'price' => 250000,
                'description' => 'A comfortable 100% cotton t-shirt.',
                'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                'sale_price' => null,
            ],
            [
                'category_id' => $men->id,
                'name' => 'Denim Jeans',
                'price' => 650000,
                'description' => 'Classic fit denim jeans.',
                'image' => 'https://images.unsplash.com/photo-1542272454315-4c01d7abdf4a?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                'sale_price' => null,
            ],
            [
                'category_id' => $women->id,
                'name' => 'Summer Dress',
                'price' => 450000,
                'description' => 'Light and airy summer dress.',
                'image' => 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                'sale_price' => null,
            ],
            [
                'category_id' => $accessories->id,
                'name' => 'Leather Wallet',
                'price' => 350000,
                'description' => 'Genuine leather wallet.',
                'image' => 'https://images.unsplash.com/photo-1627123424574-181ce5171c98?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                'sale_price' => null,
            ],
            [
                'category_id' => $men->id,
                'name' => 'Premium Bomber Jacket',
                'price' => 1200000,
                'sale_price' => 600000,
                'description' => 'High quality bomber jacket for winter.',
                'image' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            ],
            [
                'category_id' => $women->id,
                'name' => 'Elegant Evening Gown',
                'price' => 1500000,
                'sale_price' => null,
                'description' => 'Perfect for special occasions.',
                'image' => 'https://images.unsplash.com/photo-1566174053879-31528523f8ae?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            ],
            [
                'category_id' => $accessories->id,
                'name' => 'Smart Watch',
                'price' => 2500000,
                'sale_price' => 1250000,
                'description' => 'Stay connected in style.',
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            ],
            [
                'category_id' => $men->id,
                'name' => 'Running Shoes',
                'price' => 900000,
                'sale_price' => 450000,
                'description' => 'Lightweight running shoes.',
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            ],
            [
                'category_id' => $men->id,
                'name' => 'Oversized Street Hoodie',
                'price' => 850000,
                'sale_price' => null,
                'description' => 'Heavyweight cotton hoodie with dropped shoulders.',
                'image' => 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            ],
            [
                'category_id' => $women->id,
                'name' => 'Cargo Utility Pants',
                'price' => 550000,
                'sale_price' => null,
                'description' => 'Tactical cargo pants with multiple pockets.',
                'image' => 'https://images.unsplash.com/photo-1517445312882-56fd69f27956?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            ],
            [
                'category_id' => $accessories->id,
                'name' => 'Tech Crossbody Bag',
                'price' => 350000,
                'sale_price' => null,
                'description' => 'Water-resistant crossbody bag for essentials.',
                'image' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            ],
            [
                'category_id' => $men->id,
                'name' => 'Graphic Tee - Rebellion',
                'price' => 275000,
                'sale_price' => null,
                'description' => 'Limited edition graphic t-shirt.',
                'image' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
            ],
        ];

        foreach ($products as $productData) {
            $product = Product::create(array_merge($productData, ['stock' => 0])); // Initial stock 0
            
            $totalStock = 0;
            $sizes = ['S', 'M', 'L', 'XL', 'XXL'];
            
            foreach ($sizes as $size) {
                // Random stock between 5 and 20 for each size
                $stock = rand(5, 20);
                ProductSize::create([
                    'product_id' => $product->id,
                    'size' => $size,
                    'stock' => $stock
                ]);
                $totalStock += $stock;
            }

            // Update product total stock
            $product->update(['stock' => $totalStock]);
        }
    }
}
