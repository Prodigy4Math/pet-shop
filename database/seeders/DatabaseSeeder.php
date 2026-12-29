<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if ($this->app->environment(['local', 'testing'])) {
            User::updateOrCreate(
                ['email' => 'admin1909@gmail.com'],
                [
                    'name' => 'Admin MIONG',
                    'password' => '12345678',
                    'role' => User::ROLE_ADMIN,
                ]
            );

            User::updateOrCreate(
                ['email' => 'pelanggan@miong.test'],
                [
                    'name' => 'Pelanggan Contoh',
                    'password' => 'password',
                    'role' => User::ROLE_USER,
                ]
            );
        } else {
            $adminEmail = env('MIONG_ADMIN_EMAIL');
            $adminPassword = env('MIONG_ADMIN_PASSWORD');

            if (filled($adminEmail) && filled($adminPassword)) {
                User::updateOrCreate(
                    ['email' => $adminEmail],
                    [
                        'name' => 'Admin MIONG',
                        'password' => Hash::make($adminPassword),
                        'role' => User::ROLE_ADMIN,
                    ]
                );
            }
        }

        $categories = collect([
            'Makanan Kucing',
            'Snack Kucing',
            'Aksesoris Kucing',
            'Mainan Kucing',
            'Perawatan Kucing',
            'Kebersihan Kucing',
            'Kandang & Tempat Tidur Kucing',
        ])
            ->mapWithKeys(fn (string $name) => [$name => Category::firstOrCreate(['name' => $name])]);

        $products = [
            ['Makanan Kucing', 'MIONG Adult Cat Food 1 kg', 'miong-adult-cat-food-1kg', 68000, 30, 1000, 'Nutrisi seimbang untuk kucing dewasa.'],
            ['Makanan Kucing', 'MIONG Kitten Milk 300 g', 'miong-kitten-milk-300g', 52000, 24, 300, 'Susu pendamping bernutrisi untuk anak kucing.'],
            ['Snack Kucing', 'Snack Kucing Salmon 60 g', 'snack-kucing-salmon-60g', 28000, 25, 60, 'Camilan rasa salmon untuk kucing.'],
            ['Aksesoris Kucing', 'Kalung Kucing Adjustable', 'kalung-hewan-adjustable', 35000, 18, 150, 'Kalung nyaman dengan ukuran yang dapat disesuaikan.'],
            ['Mainan Kucing', 'Bola Mainan Kucing', 'mainan-bola-kucing', 18000, 40, 80, 'Bola ringan untuk menemani waktu bermain kucing.'],
            ['Perawatan Kucing', 'Sampo Kucing Lembut 250 ml', 'sampo-hewan-lembut-250ml', 42000, 22, 300, 'Sampo lembut untuk menjaga kebersihan bulu kucing.'],
            ['Kebersihan Kucing', 'Pasir Kucing Gumpal 5 kg', 'pasir-kucing-gumpal-5kg', 45000, 20, 5000, 'Pasir gumpal untuk menjaga kebersihan litter box kucing.'],
            ['Kandang & Tempat Tidur Kucing', 'Tempat Tidur Kucing Medium', 'alas-tidur-hewan-medium', 115000, 10, 800, 'Tempat tidur empuk untuk waktu istirahat kucing.'],
        ];

        foreach ($products as [$categoryName, $name, $slug, $price, $stock, $weight, $description]) {
            Product::firstOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categories[$categoryName]->id,
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'stock' => $stock,
                    'weight_gram' => $weight,
                    'is_active' => true,
                ]
            );
        }
    }
}
