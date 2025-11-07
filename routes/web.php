<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AquaController;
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

Route::get('/index',[AquaController::class,'index'] )->name('index');
Route::get('/blog',[AquaController::class,'blog'])->name('blog');
Route::get('/about',[AquaController::class,'about'])->name('about');
Route::get('/contact',[AquaController::class,'contact'])->name('contact');
Route::get('/involved',[AquaController::class,'involved'])->name('involved');
Route::get('/projects',[AquaController::class,'projects'])->name('projects');

Route::post('/contact',[AquaController::class,'store'])->name('store');

Route::get('/retrieve', [AquaController::class, 'retrieve'])->name('retrieve');

Route::get('/edit/{id}', [AquaController::class, 'edit'])->name('edit');
Route::patch('/update/{id}', [AquaController::class, 'update'])->name('update');
Route::delete('/delete/{id}', [AquaController::class, 'delete'])->name('delete'); // delete