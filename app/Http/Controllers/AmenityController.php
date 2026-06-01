<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreAmenityRequest;
use App\Http\Requests\UpdateAmenityRequest;
use Illuminate\Http\Request;
 use App\Models\Amenity;

class AmenityController extends Controller
{
     public function index()
    {
       $amenty= Amenity::all();
       return response()->json($amenty,200);
    }
    public function store(StoreAmenityRequest $request)
    {

      $validatedData= Amenity::create($request->validated());
     return response()->json( $validatedData,201);
    }
    public function update(UpdateAmenityRequest $request,$id){
        $amenty=Amenity::findorfail($id);

        $amenty->update($request->validated());
     return response()->json($amenty,200);

    }
    public function show($id){
       $amenty= Amenity::find($id);
        return response()->json($amenty,200);
    }
    public function destroy($id){
       $amenty= Amenity::findorfail($id);
       $amenty->delete();
        return response()->json(null,204);
    }


}


