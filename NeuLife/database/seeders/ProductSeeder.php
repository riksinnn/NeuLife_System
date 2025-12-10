<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Uniform',
            'description' => 'Used UCLM student uniform in XS size. Perfect condition.',
            'price' => 123.00,
            'condition' => 'New',
            'category' => 'Clothes',
            'image' => 'uploads/products/uni.jpg',
            'stock' => 1,
        ]);

        Product::create([
            'name' => 'Female Uniform',
            'description' => 'UCLM female uniform in size M. Worn only a few times, like new.',
            'price' => 123.00,
            'condition' => 'Like New',
            'category' => 'Clothes',
            'image' => 'uploads/products/uniform.jpg',
            'stock' => 1,
        ]);

        Product::create([
            'name' => 'Earth Science Book',
            'description' => 'Earth Science textbook, 2nd edition. Slightly used but in good condition.',
            'price' => 123.00,
            'condition' => 'Used',
            'category' => 'Books',
            'image' => 'uploads/products/book.jpg',
            'stock' => 1,
        ]);

        Product::create([
            'name' => 'Canon F-789SGA',
            'description' => 'Canon F-789SGA Scientific Calculator, used but in excellent condition.',
            'price' => 1500.00,
            'condition' => 'Used',
            'category' => 'Electronics',
            'image' => 'uploads/products/Canon.jpg',
            'stock' => 1,
            'user_id' => 2,
        ]);

        Product::create([
            'name' => 'FURYCUBE IP98 MIST- PINK 98 KEY MECHANICAL',
            'description' => 'Mechanical Keyboard, used but in excellent condition.',
            'price' => 1500.00,
            'condition' => 'Like New',
            'category' => 'Electronics',
            'image' => 'uploads/products/furycube.jpg',
            'stock' => 1,
            'user_id' => 2,

        ]);

        Product::create([
            'name' => 'ONIKUMA X15 PRO GAMING HEADSET',
            'description' => 'Headset for Online Classes and Gaming, used but in excellent condition.',
            'price' => 1300.00,
            'condition' => 'Like New',
            'category' => 'Electronics',
            'image' => 'uploads/products/onikuma.jpg',
            'stock' => 1,
            'user_id' => 2,
        ]);

        Product::create([
            'name' => 'Black Cowboy Cut Cargo Pants',
            'description' => 'Cargo pants in size M. Great for dancing and casual wear.',
            'price' => 250.00,
            'condition' => 'Used',
            'category' => 'Clothes',
            'image' => 'uploads/products/cargo.jpg',
            'stock' => 1,
            'user_id' => 2,
        ]);

        Product::create([
            'name' => 'Furry Lucky Chloe Headress',
            'description' => 'Headress for cosplay or themed parties. In good condition.',
            'price' => 250.00,
            'condition' => 'New',
            'category' => 'Clothes',
            'image' => 'uploads/products/headress.jpg',
            'stock' => 1,
            'user_id' => 2,
        ]);

        Product::create([
            'name' => 'Newspaper styled vintage croptop',
            'description' => 'Croptop in size M. Stylish and trendy, perfect for casual outings.',
            'price' => 250.00,
            'condition' => 'New',
            'category' => 'Clothes',
            'image' => 'uploads/products/croptop.jpg',
            'stock' => 1,
        ]);

        Product::create([
            'name' => 'Gender and Society AHEA',
            'description' => 'Gender and Society AHEA textbook, 1st edition. Barely used, excellent condition.',
            'price' => 250.00,
            'condition' => 'Used',
            'category' => 'Books',
            'image' => 'uploads/products/ahea.jpg',
            'stock' => 1,
        ]);

        Product::create([
            'name' => 'GenMath Book (1st year)',
            'description' => 'GenMath Book (1st year), 3rd edition. Used but still in good condition.',
            'price' => 350.00,
            'condition' => 'Used',
            'category' => 'Books',
            'image' => 'uploads/products/genmath.jpg',
            'stock' => 1,
        ]);
    }
}
