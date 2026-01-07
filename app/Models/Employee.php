<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Notifications\Notifiable;

class Employee extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'last_name',
        'gender',
        'phone_number',
        'email',
        'role', 
        'username',
        'password'
    ];

    protected $hidden = [
        'password', 'remember_token', // Ocultar token también
    ];

    protected $casts = [
        'password' => 'hashed', // Encripta automáticamente al guardar
    ];

    // Relaciones
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function repairs(): HasMany
    {
        return $this->hasMany(Repair::class);
    }

    // Dirección Polimórfica (Opcional, si el empleado tiene dirección)
    public function address(): MorphOne
    {
        return $this->morphOne(Address::class, 'addressable');
    }
}