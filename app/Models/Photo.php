<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $fillable = [
        'property_id',
        'path',
        'is_main',
        'sort_order',
    ];
    protected $table = 'property_photos';

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
