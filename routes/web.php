<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\RegisterController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//registers table jo database may hy os ka route hy 
Route::get('/',[MainController::class,'index']);
Route::post('/insertRecord',[MainController::class,'insert']);
Route::post('/update',[MainController::class,'updates']);
Route::get('/deleteRecord/{id}',[MainController::class,'delete']);
Route::get('/updateRecord/{id}',[MainController::class,'update']);


//ecommerces table jo database may hy os ka route hy 
Route::get('/register',[RegisterController::class,'register']);
Route::post('/insertregister',[RegisterController::class,'insertregister']);
Route::get('/deleteR/{idR}',[RegisterController::class,'deleteR']);
Route::get('/update_register/{idR}',[RegisterController::class,'update_register']);
Route::post('/updateidR',[RegisterController::class,'update_registerid']);
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');