<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone_number', 'email'];

    // Dirección Polimórfica
    public function address(): MorphOne
    {
        return $this->morphOne(Address::class, 'addressable');
    }
    
}