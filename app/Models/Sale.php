<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\SaleStatus; // Asegúrate de importar tu Enum

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_date', 'employee_id', 'customer_id', 
        'total_amount', 'sale_status', 'payment_method'
    ];

    protected $casts = [
        'sale_date' => 'datetime',
        'sale_status' => SaleStatus::class, // Casteo automático al Enum
    ];

    public function employee() { return $this->belongsTo(Employee::class); }
    public function customer() { return $this->belongsTo(Customer::class); }
    
    public function products()
    {
        return $this->hasMany(SaleProduct::class);
    }
}