<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','code','sale_price', 'cost','quantity','product_brands_id', 'product_types_id'
    ];

    public function type()
    {
        return $this->belongsTo(ProductType::class, 'product_types_id');
    }
    
    // Relaciones con las operaciones
    public function saleDetails()
    {
        return $this->hasMany(SaleProduct::class);
    }
    
    public function purchaseDetails()
    {
        return $this->hasMany(PurchaseDetail::class); // Apunta a sale_purchases
    }
    public function brand()
    {
        return $this->belongsTo(ProductBrand::class, 'product_brands_id');
    }
    public function repairMaterials()
    {
        return $this->hasMany(RepairMaterial::class);
    }
}