<?php

namespace App\Enums;

enum RepairStatus: string
{
    case IN_PROCESS = 'in_process';
    case WAITING_FOR_PARTS = 'waiting_for_parts';
    case DELIVERED = 'delivered';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::IN_PROCESS => 'En proceso',
            self::WAITING_FOR_PARTS => 'En espera repuesto',
            self::DELIVERED => 'Entregado',
            self::CANCELLED => 'Cancelado',
        };
    }

    // --- AQUÍ ESTÁ EL ERROR: DEBE DEVOLVER HEXADECIMALES ---
    public function color(): string
    {
        return match($this) {
            self::IN_PROCESS => '#3b82f6',       // Azul (Antes era 'primary')
            self::WAITING_FOR_PARTS => '#f59e0b', // Naranja (Antes era 'warning')
            self::DELIVERED => '#10b981',        // Verde (Antes era 'success')
            self::CANCELLED => '#ef4444',        // Rojo (Antes era 'danger')
        };
    }
}