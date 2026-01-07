<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DeviceType;
use App\Models\Manufacturer;
use App\Models\DeviceModel;

class DeviceEssentialsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // database/seeders/DeviceEssentialsSeeder.php
    public function run(): void
    {
        // 1. Tipos de Dispositivo (Con sus características sugeridas)
        // Usamos un array asociativo: 'Nombre' => ['Array', 'De', 'Specs']
        $typesDefinitions = [
            'Celular'       => ['Almacenamiento', 'Memoria RAM', 'Batería', 'IMEI'],
            'Laptop'        => ['Procesador', 'Memoria RAM', 'Disco Duro', 'Tarjeta Gráfica'],
            'PC Escritorio' => ['Procesador', 'Placa Madre', 'RAM', 'Fuente', 'GPU'],
            'Tablet'        => ['Almacenamiento', 'Pantalla'],
            'Consola'       => ['Almacenamiento', 'Edición'],
            'Impresora'     => ['Tipo (Tinta/Láser)', 'Conectividad'],
            'Mando'         => [],
            'Parlante'      => [],
        ];

        foreach($typesDefinitions as $name => $features) {
            // updateOrCreate: Busca por el primer array, si encuentra, actualiza con el segundo.
            DeviceType::updateOrCreate(
                ['device_type' => $name], // Búsqueda: Si existe este nombre...
                ['suggested_features' => $features] // Acción: Actualiza/Inserta esto
            );
        }

        // 2. Fabricantes
        $apple = Manufacturer::firstOrCreate(['manufacturer' => 'Apple']);
        $samsung = Manufacturer::firstOrCreate(['manufacturer' => 'Samsung']);
        $dell = Manufacturer::firstOrCreate(['manufacturer' => 'Dell']);
        $hp = Manufacturer::firstOrCreate(['manufacturer' => 'HP']);
        $lenovo = Manufacturer::firstOrCreate(['manufacturer' => 'Lenovo']);
        $xiaomi = Manufacturer::firstOrCreate(['manufacturer' => 'Xiaomi']);

        // 3. Modelos (Usamos firstOrCreate para no duplicar si corres el seeder varias veces)
        
        // Apple
        DeviceModel::firstOrCreate(['manufacturer_id' => $apple->id, 'model' => 'iPhone 13']);
        DeviceModel::firstOrCreate(['manufacturer_id' => $apple->id, 'model' => 'iPhone 14 Pro']);
        DeviceModel::firstOrCreate(['manufacturer_id' => $apple->id, 'model' => 'MacBook Air M1']);

        // Samsung
        DeviceModel::firstOrCreate(['manufacturer_id' => $samsung->id, 'model' => 'Galaxy S23']);
        DeviceModel::firstOrCreate(['manufacturer_id' => $samsung->id, 'model' => 'Galaxy A54']);
        DeviceModel::firstOrCreate(['manufacturer_id' => $samsung->id, 'model' => 'Galaxy A55']);
        
        // Otros (Para tener variedad en las pruebas)
        DeviceModel::firstOrCreate(['manufacturer_id' => $xiaomi->id, 'model' => 'Redmi Note 12']);
        DeviceModel::firstOrCreate(['manufacturer_id' => $dell->id, 'model' => 'Inspiron 15']);
    }
}