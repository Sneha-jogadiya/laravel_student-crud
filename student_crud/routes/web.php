<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\studentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('students/index',[studentController::class,'index'])->name('students.index');
Route::get('students/create',[studentController::class,'create'])->name('students.create');
Route::get('students/{id}/edit',[studentController::class,'edit'])->name('students.edit');
Route::post('students/store',[studentController::class,'store'])->name('students.store');
Route::put('students/{id}',[studentController::class,'update'])->name('students.update');
Route::delete('students/{id}',[studentController::class,'destroy'])->name('students.destroy');

