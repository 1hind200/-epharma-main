<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medication extends Model
{
    protected $fillable = ['pharmacy_id', 'name', 'description', 'price', 'stock', 'image_url'];

    public function pharmacy()
    {
        return $this->belongsTo(Pharmacy::class);
    }
}
