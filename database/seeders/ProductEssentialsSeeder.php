<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductEssentialsSeeder extends Seeder
{
    public function run(): void
    {
        // Crear un Tipo por defecto (ID 1)
        DB::table('product_types')->insertOrIgnore([
            ['id' => 1, 'product_type' => 'Disco Duro', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'product_type' => 'SSD', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'product_type' => 'Laptop', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'product_type' => 'Memoria Ram', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'product_type' => 'Fuente de Poder', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'product_type' => 'Placa Madre', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7, 'product_type' => 'Monitor', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 8, 'product_type' => 'Estabilizador', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 9, 'product_type' => 'Pantalla', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 10, 'product_type' => 'Bateria', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 11, 'product_type' => 'Teclado', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 12, 'product_type' => 'Mouse', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 13, 'product_type' => 'Combo', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 14, 'product_type' => 'Cable', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 15, 'product_type' => 'Audifono', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 16, 'product_type' => 'Receptor', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 17, 'product_type' => 'Cargador', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 18, 'product_type' => 'Tinta', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 19, 'product_type' => 'Ventilador', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 20, 'product_type' => 'Parlante', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 21, 'product_type' => 'Impresora', 'created_at' => now(), 'updated_at' => now()]
            
        ]);

        // Crear una Marca por defecto (ID 1)
        DB::table('product_brands')->insertOrIgnore([
            ['id' => 1, 'brand' => 'Sin Marca', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'brand' => 'Crucial', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'brand' => 'Hiksemi', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'brand' => 'Kingston', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'brand' => 'Corsair', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'brand' => 'Western Digital', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7, 'brand' => 'Samsung', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 8, 'brand' => 'LG', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 9, 'brand' => 'Forza', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 10, 'brand' => 'Apollo', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 11, 'brand' => 'Epson', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 12, 'brand' => 'Asus', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 13, 'brand' => 'Biostar', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 14, 'brand' => 'Intel', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 15, 'brand' => 'AMD', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 16, 'brand' => 'Seagate', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 17, 'brand' => 'HP', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 18, 'brand' => 'Lenovo', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 19, 'brand' => 'Xiaomi', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 20, 'brand' => 'Dell', 'created_at' => now(), 'updated_at' => now()]
        ]);
    }
}