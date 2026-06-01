<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
     public function index()
    {
       $booking= Booking::all();
       return response()->json($booking,200);
    }
    public function store(StoreBookingRequest $request)
    {

      $validatedData= Booking::create($request->validated());
     return response()->json( $validatedData,201);
    }
    public function update(UpdateBookingRequest $request,$id){
        $booking=Booking::findorfail($id);

        $booking->update($request->validated());
     return response()->json($booking,200);

    }
    public function show($id){
       $booking= Booking::find($id);
        return response()->json($booking,200);
    }
    public function destroy($id){
       $booking= Booking::findorfail($id);
       $booking->delete();
        return response()->json(null,204);
    }

}
