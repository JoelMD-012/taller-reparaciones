<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RepairMaterial extends Model
{
    protected $fillable = [
        'quantity', 'unit_price', 'unit_cost', 
        'repair_id', 'product_id'
    ];

    public function repair() { return $this->belongsTo(Repair::class); }
    public function product() { return $this->belongsTo(Product::class); }
}