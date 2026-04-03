<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pharmacy extends Model
{
    protected $fillable = ['user_id', 'name', 'address', ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function medications()
    {
        return $this->hasMany(Medication::class);
    }
}
