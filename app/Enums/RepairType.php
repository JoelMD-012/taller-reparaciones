<?php

namespace App\Enums;

enum RepairType: string
{
    case REPAIR = 'repair';
    case MAINTENANCE = 'maintenance';
    case INSTALLATION = 'installation';

    // Método para mostrar texto bonito en la vista
    public function label(): string
    {
        return match($this) {
            self::REPAIR => 'Reparación',
            self::MAINTENANCE => 'Mantenimiento',
            self::INSTALLATION => 'Instalación',
        };
    }

    // Método para el icono (FontAwesome)
    public function icon(): string
    {
        return match($this) {
            self::REPAIR => 'fa-solid fa-screwdriver-wrench',
            self::MAINTENANCE => 'fa-solid fa-broom',
            self::INSTALLATION => 'fa-solid fa-download',
        };
    }

    // Método para colores (Opcional, para bordes o fondos)
    public function colorClass(): string
    {
        return match($this) {
            self::REPAIR => 'border-red-500 text-red-500', // Ejemplo clases Tailwind o custom
            self::MAINTENANCE => 'border-yellow-500 text-yellow-500',
            self::INSTALLATION => 'border-blue-500 text-blue-500',
        };
    }
}