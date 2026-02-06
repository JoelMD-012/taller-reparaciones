<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairDetail extends Model
{
    use HasFactory;

    protected $fillable = ['repair_id', 'detail', 'cost', 'price'];

    public function repair(): BelongsTo
    {
        return $this->belongsTo(Repair::class);
    }
}