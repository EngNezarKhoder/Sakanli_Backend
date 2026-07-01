<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyService extends Model
{
    protected $fillable = [
        'property_id',
        'type',
        'price',
        'is_active',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
