<?php

namespace App\Http\Controllers;
use App\Http\Requests\StorePropertyPhotoRequest;
use App\Http\Requests\UpdatePropertPhoto;
use App\Models\Property_photot;
use Illuminate\Http\Request;

class PropertyPhototController extends Controller
{
    public function index()
    {
       $propertyphoto= Property_photot ::all();
       return response()->json($propertyphoto,200);
    }
    public function store(StorePropertyPhotoRequest $request)
    {
        $data=$request->validated();
        if($request->hasfile('filename')){
         $path=$request->file('filename')->store('photos','public');
         $data['filename']=$path;

        }


      $photo= Property_photot ::create($request->validated());
     return response()->json( $photo,201);}


    public function update(UpdatePropertPhoto $request,$id){
        $propertyphoto=Property_photot::findorfail($id);

        $propertyphoto->update($request->validated());
     return response()->json($propertyphoto,200);

    }
    public function show($id){
       $propertyphoto= Property_photot ::find($id);
        return response()->json($propertyphoto,200);
    }
    public function destroy($id){
       $propertyphoto=Property_photot::findorfail($id);
       $propertyphoto->delete();
        return response()->json(null,204);
    }
}
