<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreNotificationRequest;
use App\Http\Requests\UpdateNotificationRequest;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
       $notification= Notification ::all();
       return response()->json($notification,200);
    }
    public function store(StoreNotificationRequest $request)
    {

      $validatedData= Notification ::create($request->validated());
     return response()->json( $validatedData,201);
    }
    public function update(UpdateNotificationRequest $request,$id){
        $notification=Notification ::findorfail($id);

        $notification->update($request->validated());
     return response()->json($notification,200);

    }
    public function show($id){
       $notification= Notification ::find($id);
        return response()->json($notification,200);
    }
    public function destroy($id){
       $notification=Notification ::findorfail($id);
       $notification->delete();
        return response()->json(null,204);
    }

}
