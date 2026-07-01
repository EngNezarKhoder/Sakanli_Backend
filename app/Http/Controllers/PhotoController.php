<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePropertyPhotoRequest;
use App\Http\Requests\UpdatePropertyPhoto;
use App\Models\Photo;
use Illuminate\Http\Request;

class PhotoController extends Controller
{
    public function index()
    {
        $propertyPhoto = Photo::all();
        return response()->json($propertyPhoto, 200);
    }
    public function store(StorePropertyPhotoRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('filename')) {
            $path = $request->file('filename')->store('photos', 'public');
            $data['filename'] = $path;
        }
        $photo = Photo::create($data);
        return response()->json($photo, 201);
    }


    public function update(UpdatePropertyPhoto $request, $id)
    {
        $propertyPhoto = Photo::findorfail($id);

        $propertyPhoto->update($request->validated());
        return response()->json($propertyPhoto, 200);
    }
    public function show($id)
    {
        $propertyPhoto = Photo::find($id);
        return response()->json($propertyPhoto, 200);
    }
    public function destroy($id)
    {
        $propertyPhoto = Photo::findorfail($id);
        $propertyPhoto->delete();
        return response()->json(null, 204);
    }
}
