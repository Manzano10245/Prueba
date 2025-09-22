<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChatSupportController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::resource('categories',CategoryController::class);
Route::resource('chat_supports',ChatSupportController::class);
Route::resource('comments',CommentController::class);
Route::resource('complaints',ComplaintController::class);
Route::resource('images',ImageController::class);
Route::resource('publications',PublicationController::class);
Route::resource('rols',RolController::class);
Route::resource('sellers',SellerController::class);
Route::resource('users',UserController::class);
