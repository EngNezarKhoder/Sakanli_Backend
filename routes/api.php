<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\DashBoardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MainShellController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\UserProfileController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/signup', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);
Route::post('/verify', [UserController::class, 'verifyCode']);
Route::delete('/logout', [UserController::class, 'logout'])->middleware('auth:sanctum');
Route::post('/resendCode', [UserController::class, 'resendCode']);
Route::put('/resetPassword', [UserController::class, 'resetPassword']);
Route::delete('/deleteAccount', [UserController::class, 'deleteAccount'])
    ->middleware('auth:sanctum');

Route::get('/myProperties', [PropertyController::class, 'myProperties'])->middleware('auth:sanctum');
Route::get('properties', [PropertyController::class, 'index'])->middleware('auth:sanctum');
Route::post('property', [PropertyController::class, 'store'])->middleware('auth:sanctum');
Route::put('property/{id}', [PropertyController::class, 'update']);
Route::get('property/{id}', [PropertyController::class, 'show'])->middleware('auth:sanctum');
Route::delete('property/{id}', [PropertyController::class, 'destroy'])->middleware('auth:sanctum');

Route::post(
    '/properties/{propertyId}/favorite',
    [FavoriteController::class, 'toggle']
)->middleware('auth:sanctum');
Route::get('/favorites', [FavoriteController::class, 'index'])->middleware('auth:sanctum');


Route::get('/profile', [UserProfileController::class, 'show'])->middleware('auth:sanctum');
Route::put('/profile/update', [UserProfileController::class, 'update'])
    ->middleware('auth:sanctum');


Route::get('propertyPhoto', [PhotoController::class, 'index']);
Route::post('propertyPhoto', [PhotoController::class, 'store']);
Route::post('property/{id}', [PropertyController::class, 'update'])
    ->middleware('auth:sanctum');
Route::get('propertyPhoto/{id}', [PhotoController::class, 'show']);
Route::delete('propertyPhoto/{id}', [PhotoController::class, 'destroy']);

Route::get('/mapProperties', [PropertyController::class, 'mapProperties'])->middleware('auth:sanctum');

Route::prefix('admin')->group(function () {
    Route::post('/login', [AdminAuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout']);
    });
});



Route::get('/mainShell/stats', [DashBoardController::class, 'getPropertyStats'])->middleware('auth:sanctum');
Route::get('/mainShell/dashBoard', [DashBoardController::class, 'getPropertyStatsDash'])->middleware('auth:sanctum');
Route::post('/property/{id}/approve', [DashBoardController::class, 'approveProperty'])->middleware('auth:sanctum');
Route::post('/property/{id}/reject', [DashBoardController::class, 'rejectProperty'])->middleware('auth:sanctum');


// php artisan serve --host=0.0.0.0 --port=8000
// C:\ngrok\ngrok.exe http 8000
// use App\Models\User;
// use Illuminate\Support\Facades\Hash;

// User::create([
//     'name' => 'Nezar Khoder',
//     'email' => 'nezarkhoder60@gmail.com',
//     'phone' => '0992455209',
//     'password' => Hash::make('Nezar@12'),
//     'is_verified' => true,
//     'role' => 'admin',
// ]);
// php artisan tinker
