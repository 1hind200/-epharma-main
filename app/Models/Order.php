<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
   protected $fillable = [
    'client_id',
    'medication_id',
    'quantity',
    'total_price',
    'status',
];

public function medication()
{
    return $this->belongsTo(Medication::class);
}

public function user()
{
    return $this->belongsTo(User::class, 'client_id');
}

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function delivery()
    {
        return $this->hasOne(Delivery::class);
    }
}
