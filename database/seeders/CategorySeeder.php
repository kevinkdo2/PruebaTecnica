<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electrónicos', 'description' => 'Dispositivos electrónicos y gadgets'],
            ['name' => 'Ropa', 'description' => 'Prendas de vestir para dama y caballero'],
            ['name' => 'Hogar', 'description' => 'Artículos para el hogar y decoración'],
            ['name' => 'Deportes', 'description' => 'Equipos y accesorios deportivos'],
            ['name' => 'Libros', 'description' => 'Libros y material de lectura'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert([
                'name' => $category['name'],
                'description' => $category['description'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}