<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        // Obtener todos los IDs de productos
        $productIds = DB::table('products')->pluck('id')->toArray();

        // Generar 20 ventas distribuidas en el mes actual
        $currentMonth = now()->month;
        $currentYear = now()->year;
        $daysInMonth = now()->daysInMonth;

        for ($i = 0; $i < 20; $i++) {
            // Seleccionar un producto aleatorio
            $productId = $productIds[array_rand($productIds)];
            $product = DB::table('products')->where('id', $productId)->first();
            
            // Datos de la venta
            $quantity = rand(1, 10);
            $totalPrice = $product->price * $quantity;
            
            // Fecha aleatoria dentro del mes actual
            $day = rand(1, $daysInMonth);
            $saleDate = date("$currentYear-$currentMonth-$day");
            
            DB::table('sales')->insert([
                'product_id' => $productId,
                'quantity' => $quantity,
                'total_price' => $totalPrice,
                'sale_date' => $saleDate,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}