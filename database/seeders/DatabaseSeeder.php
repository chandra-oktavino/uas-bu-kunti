<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Level;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Level
        Level::create(['level' => 'manager']);
        Level::create(['level' => 'cashier']);
        Level::create(['level' => 'admin']);

        // User
        User::create([
            'level_id' => 1,
            'name' => 'Chandra Oktavino Wibowo',
            'username' => 'manager',
            'password' => bcrypt('manager'),
            'email' => 'chandraoktavino@gmail.com',
            'picture' => 'avatars-1.png'
        ]);

        User::create([
            'level_id' => 2,
            'name' => 'Griselda Atha Calesya Mahmud',
            'username' => 'cashier',
            'password' => bcrypt('kasir'),
            'email' => 'griseldaatha12@gmail.com',
            'picture' => 'avatars-2.png'
        ]);

        User::create([
            'level_id' => 3,
            'name' => 'Anisya Puspita Dewi',
            'username' => 'admin',
            'password' => bcrypt('admin'),
            'email' => 'anisyapuspitadewi@gmail.com',
            'picture' => 'avatars-3.png'
        ]);

        // Menu data
        $menuData = [
            [
                'name' => 'Carne Guisada',
                'modal' => 68000,
                'price' => 80000,
                'description' => 'Rice with beef cut into small pieces and cooked in spices.',
                'category' => 'food'
            ],
            [
                'name' => 'Shrimp Paella',
                'modal' => 100000,
                'price' => 150000,
                'description' => 'Paella rice served with fresh shrimp, saffron, paprika, and vegetables.',
                'category' => 'food'
            ],
            [
                'name' => 'Matcha',
                'modal' => 10000,
                'price' => 15000,
                'description' => 'Japanese green tea powder drink.',
                'category' => 'drink'
            ],
        ];

        $imageUrls = [
            'https://i.ibb.co/cydkjWp/03r-Iwzuawxd-Zc-Hc-J6skw-Mcec-Y5i-GUOj-MPUgq-I1f-W.png',
            'https://i.ibb.co/p1bSnsZ/4dj3-FQt-Rpa-Ovt-VUXI2g8g-RHz-LRUe-Vv-VHnx7-Wif-El.png',
            'https://i.ibb.co/c6HvFFL/8-N4-Dc-RN4u-Ofvv-EOLKGt4a-XFl-Oj-Fi-WFj8-SOn-Ld-GKp.png',
        ];

        foreach ($menuData as $key => $menu) {
            $filename = Str::random(40) . '.png';

            // Ambil gambar via Http client Laravel
            $response = Http::get($imageUrls[$key]);
            Storage::put('public/menu/' . $filename, $response->body());

            // Simpan path gambar ke DB
            $menu['picture'] = 'menu/' . $filename;

            Menu::create($menu);
        }
    }
}