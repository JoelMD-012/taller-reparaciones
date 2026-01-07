<?php

namespace App\Enums;

enum PurchaseStatus: string
{
    // CASOS:
    // Valor BD ('completed') -> Valor Código (COMPLETED)
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
    case TO_BE_PICKED_UP = 'to_be_picked_up';

    /**
     * Texto legible para el usuario final en español
     */
    public function label(): string
    {
        return match($this) {
            self::COMPLETED => 'Realizado',
            self::CANCELLED => 'Cancelado',
            self::TO_BE_PICKED_UP => 'Por recoger',
        };
    }

    /**
     * Color semántico para el frontend (Bootstrap/Tailwind)
     */
    public function color(): string
    {
        return match($this) {
            self::COMPLETED => 'success',       // Verde
            self::CANCELLED => 'danger',        // Rojo
            self::TO_BE_PICKED_UP => 'warning', // Amarillo/Naranja
        };
    }
}