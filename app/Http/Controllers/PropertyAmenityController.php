<?php

namespace App\Http\Controllers;
use App\Http\Requests\StorePropertyAmenity;

use App\Models\Property_amenity ;
use Illuminate\Http\Request;




class PropertyAmenityController extends Controller
{

public function store(StorePropertyAmenity $request)
{

 $propertyAmenity=Property_amenity::create([
    'property_id' => $request->property_id,
 'amenity_id' => $request->amenity_id,]);
return response()->json(['message' => 'Amenity added to property'], 201);
}

public function index($property_id)
{
     return Property_amenity::where('property_id', $property_id)->get();
}

public function destroy($property_id, $amenity_id)
{
    Property_amenity::where('property_id', $property_id)->where('amenity_id', $amenity_id)->delete();
    return response()->json(['message' => 'Amenity removed from property'], 200);
}





}

