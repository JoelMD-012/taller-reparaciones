<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{

    protected $fillable = [
        'quantity', 'unit_cost', 'total_cost', 
        'purchase_id', 'product_id'
    ];

    // Relación con el encabezado de compra (Asumiendo que crearás el modelo Purchase)
    public function purchase() 
    { 
        return $this->belongsTo(Purchase::class); 
    }
    
    public function product() 
    { 
        return $this->belongsTo(Product::class); 
    }
}