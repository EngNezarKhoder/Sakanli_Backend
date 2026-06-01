<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\AmenityController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PropertyAmenityController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PropertyPhototController;
use App\Http\Controllers\PropertyTypeController;
use App\Http\Controllers\WishlistController;




Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');





Route::get('property',[PropertyController::class,'index']);
Route::post('property',[PropertyController::class,'store']);
Route::put('property/{id}',[PropertyController::class,'update']);
Route::get('property/{id}',[PropertyController::class,'show']);
Route::delete('property/{id}',[PropertyController::class,'destroy']);




Route::get('amenity',[AmenityController::class,'index']);
Route::post('amenity',[AmenityController::class,'store']);
Route::put('amenity/{id}',[AmenityController::class,'update']);
Route::get('amenity/{id}',[AmenityController::class,'show']);
Route::delete('amenity/{id}',[AmenityController::class,'destroy']);





Route::get('properties/{property_id}/amenities', [PropertyAmenityController::class, 'index']);
Route::post('properties/{property_id}/amenities', [PropertyAmenityController::class, 'store']);
Route::delete('properties/{property_id}/amenities/{amenity_id}', [PropertyAmenityController::class, 'destroy']);









Route::get('notification',[NotificationController::class,'index']);
Route::post('notification',[NotificationController::class,'store']);
Route::put('notification/{id}',[NotificationController::class,'update']);
Route::get('notification/{id}',[NotificationController::class,'show']);
Route::delete('notification/{id}',[NotificationController::class,'destroy']);











Route::get('propertyphoto',[PropertyPhototController::class,'index']);
Route::post('propertyphoto',[PropertyPhototController::class,'store']);
Route::put('propertyphoto/{id}',[PropertyPhototController::class,'update']);
Route::get('propertyphoto/{id}',[PropertyPhototController::class,'show']);
Route::delete('propertyphoto/{id}',[PropertyPhototController::class,'destroy']);










Route::get('propertytype',[PropertyTypeController::class,'index']);
Route::post('propertytype',[PropertyTypeController::class,'store']);
Route::put('propertytype/{id}',[PropertyTypeController::class,'update']);
Route::get('propertytype/{id}',[PropertyTypeController::class,'show']);
Route::delete('propertytype/{id}',[PropertyTypeController::class,'destroy']);






Route::get('users/{user_id}/properties',[WishlistController::class,'index']);
Route::post('users/{user_id}/properties',[WishlistController::class,'store']);
Route::delete('users/{user_id}/properties/{property_id}',[WishlistController::class,'destroy']);






