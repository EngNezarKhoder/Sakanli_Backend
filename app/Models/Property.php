<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'user_id',
        'property_type',
        'user_role',
        'notes',
        'area',
        'facade',
        'ownership_type',
        'bedrooms',
        'bathrooms',
        'toilets',
        'property_age',
        'lat',
        'lng',
        'city',
        'area_name',
        'street',
        'building',
        'floor',
        'property_number',
        'phone',
        'whatsapp',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function photos()
    {
        return $this->hasMany(Photo::class);
    }
    public function services()
    {
        return $this->hasMany(PropertyService::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
}
