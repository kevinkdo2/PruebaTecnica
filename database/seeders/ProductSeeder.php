<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Electrónicos (categoría 1)
            ['category_id' => 1, 'name' => 'iPhone 15 Pro Max', 'sku' => 'IPH-15PM', 'stock' => 50, 'price' => 1199.99],
            ['category_id' => 1, 'name' => 'MacBook Pro 14 M3', 'sku' => 'MBP-14M3', 'stock' => 30, 'price' => 1599.00],
            ['category_id' => 1, 'name' => 'Sony WH-1000XM5', 'sku' => 'SNY-XM5', 'stock' => 100, 'price' => 348.00],
            ['category_id' => 1, 'name' => 'iPad Air M2', 'sku' => 'IPD-ARM2', 'stock' => 25, 'price' => 599.99],
            
            // Ropa (categoría 2)
            ['category_id' => 2, 'name' => 'Camisa Levi\'s Classic One', 'sku' => 'LEV-CS01', 'stock' => 80, 'price' => 45.00],
            ['category_id' => 2, 'name' => 'Pantalón Jeans Levi\'s 501', 'sku' => 'LEV-JN501', 'stock' => 60, 'price' => 69.99],
            ['category_id' => 2, 'name' => 'Chaqueta Adidas Tiro Track', 'sku' => 'ADI-CHQT', 'stock' => 40, 'price' => 55.00],
            
            // Hogar (categoría 3)
            ['category_id' => 3, 'name' => 'Lámpara Inteligente Philips Hue', 'sku' => 'PHL-HUELED', 'stock' => 45, 'price' => 49.99],
            ['category_id' => 3, 'name' => 'Juego de Toallas Amazon Basics 6 pzs', 'sku' => 'AMZ-TWL06', 'stock' => 70, 'price' => 22.99],
            ['category_id' => 3, 'name' => 'Vajilla Luminarc Carine 18 piezas', 'sku' => 'LUM-VJ18', 'stock' => 20, 'price' => 44.50],
            
            // Deportes (categoría 4)
            ['category_id' => 4, 'name' => 'Balón de Fútbol Adidas Al Rihla', 'sku' => 'ADI-ALRIH', 'stock' => 35, 'price' => 35.00],
            ['category_id' => 4, 'name' => 'Raqueta Wilson Pro Staff 97', 'sku' => 'WIL-PST97', 'stock' => 15, 'price' => 249.00],
            
            // Libros (categoría 5)
            ['category_id' => 5, 'name' => 'Cien años de soledad - Gabriel García Márquez', 'sku' => 'LIB-GGM01', 'stock' => 50, 'price' => 18.50],
            ['category_id' => 5, 'name' => 'Hábitos Atómicos - James Clear', 'sku' => 'LIB-JCL02', 'stock' => 30, 'price' => 22.50],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert([
                'category_id' => $product['category_id'],
                'name' => $product['name'],
                'sku' => $product['sku'],
                'stock' => $product['stock'],
                'price' => $product['price'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
