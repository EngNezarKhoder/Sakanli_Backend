<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\UpdatePropertyRequest;
use Illuminate\Http\Request;
use App\Models\Property;



class PropertyController extends Controller
{
    public function index()
    {
        $property= Property::all();
       return response()->json($property,200);
    }
    public function store(StorePropertyRequest $request)
    {
         $validatedData=  Property::create($request->validated());
     return response()->json( $validatedData,201);
    }
    public function update(UpdatePropertyRequest $request,$id){
        $property=Property::findorfail($id);

        $property->update($request->validated());
     return response()->json($property,200);

    }
    public function show($id){
       $property= Property::find($id);
        return response()->json($property,200);
    }
    public function destroy($id){
       $property= Property::findorfail($id);
       $property->delete();
        return response()->json(null,204);
    }


}

