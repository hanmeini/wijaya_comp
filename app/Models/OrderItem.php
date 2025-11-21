<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = ['order_id', 'laptop_id', 'quantity', 'price'];

    public function laptop()
    {
        return $this->belongsTo(Laptop::class);
    }
}
