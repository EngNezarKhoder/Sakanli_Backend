<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StorePropertyTypeRequest;
use App\Http\Requests\UpdatePropertyTypeRequest;
use App\Models\Property_type;

class PropertyTypeController extends Controller
{
    public function index()
    {
       $propertytype= Property_type ::all();
       return response()->json($propertytype,200);
    }
    public function store(StorePropertyTypeRequest $request)
    {

      $validatedData= Property_type ::create($request->validated());
     return response()->json( $validatedData,201);
    }
    public function update(UpdatePropertyTypeRequest $request,$id){
        $propertytype=Property_type::findorfail($id);

        $propertytype->update($request->validated());
     return response()->json($propertytype,200);

    }
    public function show($id){
       $propertytype= Property_type ::find($id);
        return response()->json($propertytype,200);
    }
    public function destroy($id){
       $propertytype=Property_type::findorfail($id);
       $propertytype->delete();
        return response()->json(null,204);
    }
}
