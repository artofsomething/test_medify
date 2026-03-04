<?php

use Illuminate\Support\Facades\Route;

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

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/master-items', [App\Http\Controllers\MasterItemsController::class, 'index']);
Route::get('/master-items/search', [App\Http\Controllers\MasterItemsController::class, 'search']);
Route::get('/master-items/form/{method}/{id?}', [App\Http\Controllers\MasterItemsController::class, 'formView']);
Route::post('/master-items/form/{method}/{id?}', [App\Http\Controllers\MasterItemsController::class, 'formSubmit']);

Route::get('/master-items/view/{kode}', [App\Http\Controllers\MasterItemsController::class, 'singleView']);
Route::get('/master-items/delete/{id}', [App\Http\Controllers\MasterItemsController::class, 'delete']);
Route::get('master-items/export/excel', [App\Http\Controllers\MasterItemsController::class, 'exportExcel'])->name('master_item.exportExcel');
Route::get('master-items/export/excel/filter', [App\Http\Controllers\MasterItemsController::class, 'exportExcelFilter'])->name('master_item.exportExcelFilter');

Route::get('/master-items/update-random-data', [App\Http\Controllers\MasterItemsController::class, 'updateRandomData']);


Route::get('/kategori-items', [App\Http\Controllers\KategoriController::class, 'index']);
Route::get('/kategori-items/search', [App\Http\Controllers\KategoriController::class, 'search']);
Route::get('/kategori-items/form/{method}/{id?}', [App\Http\Controllers\KategoriController::class, 'formView']);
Route::post('/kategori-items/form/{method}/{id?}', [App\Http\Controllers\KategoriController::class, 'formSubmit']);

Route::get('/kategori-items/view/{kode}', [App\Http\Controllers\KategoriController::class, 'singleView']);
Route::get('/kategori-items/delete/{id}', [App\Http\Controllers\KategoriController::class, 'delete']);
Route::post('/kategori-items/attach-item',[App\Http\Controllers\KategoriController::class,'attachItem'])->name('kategori_item.attachItem');
Route::post('/kategori-items/detach-item',[App\Http\Controllers\KategoriController::class,'detachItem'])->name('kategori_item.detachItem');
Route::post('/kategori-items/attach-item-master',[App\Http\Controllers\KategoriController::class,'attachItemMaster'])->name('kategori_item.attachItemMaster');
Route::delete('/kategori-items/detach-item-master',[App\Http\Controllers\KategoriController::class,'detachItemMaster'])->name('kategori_item.detachItemMaster');
Route::get('kategori-items/print/{id}', [App\Http\Controllers\KategoriController::class, 'printPdf'])->name('kategori_item.print');