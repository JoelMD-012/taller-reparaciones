<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_detail', 
        'serial_number', 
        'model_id', 
        'customer_id', 
        'device_type_id',
        'specifications'
    ];
    protected $casts = [
        'specifications' => 'array', // <--- Mágia de Laravel
    ];

    public function model(): BelongsTo
    {
        return $this->belongsTo(DeviceModel::class, 'model_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(DeviceType::class, 'device_type_id');
    }

    public function repairs(): HasMany
    {
        return $this->hasMany(Repair::class);
    }
}