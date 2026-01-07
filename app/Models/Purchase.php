<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\PurchaseStatus;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_date',
        'invoice_number',   
        'total_amount',
        'payment_method',   
        'purchase_status',           
        'supplier_id',
        'employee_id'
    ];

    protected $casts = [
        'purchase_date' => 'datetime',
        'purchase_status' => PurchaseStatus::class,
    ];

    // Relación: Una compra pertenece a un Proveedor
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // Relación: Una compra fue registrada por un Empleado
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // Relación: Una compra tiene muchos detalles (productos)
    // Laravel buscará automáticamente la tabla 'purchase_details'
    public function details()
    {
        return $this->hasMany(PurchaseDetail::class);
    }
    public function productItems()
    {
        return $this->hasMany(ProductItem::class);
    }
}