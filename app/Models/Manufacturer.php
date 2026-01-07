<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Manufacturer extends Model
{
    use HasFactory;

    protected $fillable = ['manufacturer'];

    public function models(): HasMany
    {
        return $this->hasMany(DeviceModel::class); // Usaré ProductModel para evitar conflicto con la clase Model base
    }
}