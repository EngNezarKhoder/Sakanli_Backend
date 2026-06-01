<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreWishlistRequest;

use App\Models\Wishlist;

class WishlistController extends Controller
{
 public function store(StoreWishlistRequest $request)
{

 $wishlist=Wishlist::create([
    'user_id' => $request->user_id,
    'property_id' => $request->property_id]);

return response()->json(['message' => 'Amenity added to property'], 201);
}

public function index($user_id)
{
     return Wishlist::where('user_id', $user_id)->get();
}

public function destroy($user_id, $property_id)
{
    Wishlist::where('user_id', $user_id)->where('property_id', $property_id)->delete();
    return response()->json(['message' => 'Amenity removed from property'], 200);
}

}
