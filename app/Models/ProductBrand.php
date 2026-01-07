<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductBrand extends Model
{
    use HasFactory;

    // Laravel buscará automáticamente la tabla 'product_brands'
    
    protected $fillable = ['brand'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}