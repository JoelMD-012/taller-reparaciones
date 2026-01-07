<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usuario Administrador Principal
        Employee::create([
            'name'         => 'Joel',
            'last_name'    => 'Miranda Dominguez',
            'gender'       => 'Masculino', // O 'Masculino'/'Femenino' según tu lógica
            'email'        => 'joelmiranda006@gmail.com',
            'phone_number' => '71322441',
            'role'         => 'administrador',      // Importante para tus permisos futuros
            'username'     => 'JoelMD',
            'password'     => 'password123', // Laravel la encriptará automáticamente por el cast del Modelo
        ]);

    }
}