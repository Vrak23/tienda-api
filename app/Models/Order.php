<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'order';

    protected $fillable = [
        'cliente_id',
        'order_date',
        'total',
        'status',
        'notes',
    ];

    public function client()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }
}