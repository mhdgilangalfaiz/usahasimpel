<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SellerProfile;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // ADMIN
        // ==========================================
        User::create([
            'name'     => 'Admin UsahaSimpel',
            'email'    => 'admin@usahasimpel.id',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'status'   => 'active',
        ]);

        // ==========================================
        // SELLER CONTOH
        // ==========================================
        $seller = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@seller.com',
            'password' => Hash::make('password'),
            'role'     => 'seller',
            'phone'    => '081234567890',
            'status'   => 'active',
        ]);

        SellerProfile::create([
            'user_id'          => $seller->id,
            'store_name'       => 'Toko Batik Budi',
            'store_description'=> 'Menjual batik asli Solo berkualitas tinggi',
            'whatsapp_number'  => '6281234567890',
            'store_city'       => 'Solo',
        ]);

        // ==========================================
        // BUYER CONTOH
        // ==========================================
        User::create([
            'name'     => 'Siti Rahayu',
            'email'    => 'siti@buyer.com',
            'password' => Hash::make('password'),
            'role'     => 'buyer',
            'phone'    => '089876543210',
            'status'   => 'active',
        ]);

        // ==========================================
        // KATEGORI PRODUK
        // ==========================================
        $categories = [
            ['name' => 'Makanan & Minuman',    'slug' => 'makanan-minuman',    'icon' => '🍜'],
            ['name' => 'Fashion & Pakaian',    'slug' => 'fashion-pakaian',    'icon' => '👗'],
            ['name' => 'Kerajinan Tangan',     'slug' => 'kerajinan-tangan',   'icon' => '🎨'],
            ['name' => 'Pertanian & Perkebunan','slug' => 'pertanian',         'icon' => '🌾'],
            ['name' => 'Elektronik',           'slug' => 'elektronik',         'icon' => '📱'],
            ['name' => 'Kecantikan & Perawatan','slug' => 'kecantikan',        'icon' => '💄'],
            ['name' => 'Peralatan Rumah',      'slug' => 'peralatan-rumah',    'icon' => '🏠'],
            ['name' => 'Lainnya',              'slug' => 'lainnya',            'icon' => '📦'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
