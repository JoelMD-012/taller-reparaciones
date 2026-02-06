<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Enums\RepairStatus;
use App\Models\RepairMaterial;
use App\Enums\RepairType;

class Repair extends Model
{
    use HasFactory;

    protected $fillable = [
        'admission_date',
        'estimated_delivery_date',
        'total_amount',
        'type',    
        'details',  
        'repair_status',
        'employee_id',
        'device_id',
        'customer_id'
    ];

    protected $casts = [
        'admission_date' => 'datetime',
        'estimated_delivery_date' => 'datetime',
        'repair_status' => RepairStatus::class, // Casteo automático al Enum
        'type' => RepairType::class,
        ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function serviceDetails(): HasMany
    {
        return $this->hasMany(RepairDetail::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(RepairImage::class);
    }
    public function materials(): HasMany
    {
        return $this->hasMany(RepairMaterial::class);
    }
}