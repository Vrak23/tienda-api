<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Order;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'client';

    protected $fillable = [
        'name',
        'lastname',
        'email',
        'phone',
        'address',
        'birthdate',
        'status',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class, 'cliente_id');
    }
}