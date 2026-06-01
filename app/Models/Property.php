<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable=['user_id','property_type_id','title','description','address','city','country','lat','lng','price','currency','for_rent','for_sale','bedrooms','bathrooms','guests','status'];
    public function user() {
        return $this->belongsTo(User::class);}
    public function photos() {
        return $this->hasMany(Photo::class);}
    public function amenities() {
        return $this->belongsToMany(Amenity::class);}
    public function bookings() {
        return $this->hasMany(Booking::class);}
}
