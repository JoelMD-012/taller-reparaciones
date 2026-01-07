<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeviceModel extends Model
{
    use HasFactory;

    protected $table = 'models'; // Especificamos la tabla porque el nombre de clase es distinto

    protected $fillable = ['manufacturer_id', 'model'];

    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(Manufacturer::class);
    }

    public function devices(): HasMany
    {
        return $this->hasMany(Device::class, 'model_id');
    }
}