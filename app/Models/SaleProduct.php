<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleProduct extends Model
{
    protected $fillable = [
        'quantity', 'warranty_expires_at', 'unit_price', 
        'unit_cost', 'sale_id', 'product_id'
    ];

    protected $casts = [
        'warranty_expires_at' => 'date',
    ];

    public function sale() { return $this->belongsTo(Sale::class); }
    public function product() { return $this->belongsTo(Product::class); }
}