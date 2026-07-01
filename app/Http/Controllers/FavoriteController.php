<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggle(Request $request, $propertyId)
    {
        $userId = Auth::id();

        $favorite = Favorite::where('user_id', $userId)
            ->where('property_id', $propertyId)
            ->first();

        if ($favorite) {
            $favorite->delete();

            return response()->json([
                'status' => 'done',
                'message' => 'Property removed from favorites'
            ]);
        }

        Favorite::create([
            'user_id' => $userId,
            'property_id' => $propertyId,
        ]);

        return response()->json([
            'status' => 'added',
            'message' => 'Property added to favorites'
        ]);
    }

    public function index()
    {
        $userId = Auth::id();

        $favorites = Property::with(['photos', 'services'])
            ->whereHas('favorites', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->get();

        return response()->json($favorites, 200);
    }
}
