<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeviceType extends Model
{
    use HasFactory;

    protected $fillable = ['device_type', 'suggested_features'];

    protected $casts = [
        'suggested_features' => 'array',
    ];

    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }
}