<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Tenant;
use App\Models\Fruit;
use App\Models\Menu;
use App\Models\Recipe;
use App\Models\WarehouseStock;
use Illuminate\Support\Facades\Hash;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {

        User::create([
            'name' => 'Admin Gudang',
            'email' => 'admin@gudang.com',
            'password' => Hash::make('password'),
            'role' => 'admin_gudang',
        ]);

        User::create([
            'name' => 'Owner',
            'email' => 'owner@jus.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        User::create([
            'name' => 'Kurir Anton',
            'email' => 'kurir@jus.com',
            'password' => Hash::make('password'),
            'role' => 'kurir',
        ]);

        User::create([
            'name' => 'Kurir Budi',
            'email' => 'kurir2@jus.com',
            'password' => Hash::make('password'),
            'role' => 'kurir',
        ]);

        $fruitsData = ['Mangga', 'Alpukat', 'Jeruk', 'Naga', 'Apel', 'Sirsak', 'Melon', 'Semangka'];
        $fruits = [];
        foreach ($fruitsData as $f) {
            $fruit = Fruit::create(['nama' => $f, 'satuan' => 'kg']);
            $fruits[$f] = $fruit;

            WarehouseStock::create([
                'fruit_id' => $fruit->id,
                'jumlah_kg' => rand(80, 150),
            ]);
        }

        $menusData = [
            ['nama' => 'Jus Mangga Segar', 'harga' => 15000, 'recipes' => [['fruit' => 'Mangga', 'gram' => 200]]],
            ['nama' => 'Jus Alpukat Coklat', 'harga' => 18000, 'recipes' => [['fruit' => 'Alpukat', 'gram' => 250]]],
            ['nama' => 'Jus Jeruk Peras', 'harga' => 12000, 'recipes' => [['fruit' => 'Jeruk', 'gram' => 300]]],
            ['nama' => 'Jus Naga Merah', 'harga' => 15000, 'recipes' => [['fruit' => 'Naga', 'gram' => 200]]],
            ['nama' => 'Jus Apel Hijau', 'harga' => 14000, 'recipes' => [['fruit' => 'Apel', 'gram' => 250]]],
            ['nama' => 'Mix Tropis', 'harga' => 20000, 'recipes' => [['fruit' => 'Mangga', 'gram' => 100], ['fruit' => 'Jeruk', 'gram' => 100], ['fruit' => 'Naga', 'gram' => 80]]],
        ];

        foreach ($menusData as $mData) {
            $menu = Menu::create([
                'nama_jus' => $mData['nama'],
                'harga' => $mData['harga'],
            ]);

            foreach ($mData['recipes'] as $recipeData) {
                Recipe::create([
                    'menu_id' => $menu->id,
                    'fruit_id' => $fruits[$recipeData['fruit']]->id,
                    'gram_per_cup' => $recipeData['gram'],
                ]);
            }
        }
    }
}
