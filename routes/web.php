<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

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

/* Route::get('/', function () {
    return view('welcome');
}); */

Route::get('/signup',function(){
    return view('signup');
});
Route::get('/',function(){
    return view('welcome');
})->name('loginview');

Route::get('/allpost',function(){
    return view('dashboard');
});
/* Route::post('/signup',[ProfileController::class,'signup'])->name('signup');
Route::post('/login',[ProfileController::class,'login'])->name('login');
Route::get('/dashboard',[ProfileController::class,'dashboard'])->name('dashboard'); */


